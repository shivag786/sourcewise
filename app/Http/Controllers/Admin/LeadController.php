<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $leads = $this->filtered($request)->latest()->paginate(25)->withQueryString();

        $counts = Lead::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.leads.index', compact('leads', 'counts'));
    }

    public function show(Lead $lead)
    {
        $others = Lead::where('email', $lead->email)->whereKeyNot($lead->id)->latest()->get();

        return view('admin.leads.show', compact('lead', 'others'));
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Lead::STATUSES))],
            'notes'  => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', 'Enquiry deleted.');
    }

    /** Download the (filtered) enquiries as a CSV file that opens in Excel. */
    public function export(Request $request)
    {
        $leads = $this->filtered($request)->latest()->get();
        $columns = ['Received', 'Name', 'Email', 'Phone', 'Company', 'Role', 'Team size', 'Message', 'Status', 'Notes', 'UTM source', 'UTM medium', 'UTM campaign', 'Referrer', 'Page'];

        return response()->streamDownload(function () use ($leads, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads £ and accents correctly
            fputcsv($out, $columns);
            foreach ($leads as $l) {
                fputcsv($out, array_map(
                    // Stop spreadsheet apps treating user text as a formula
                    fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v,
                    [$l->created_at->format('Y-m-d H:i'), $l->name, $l->email, $l->phone, $l->company, $l->role, $l->team_size, $l->message, $l->status_label, $l->notes, $l->utm_source, $l->utm_medium, $l->utm_campaign, $l->referrer, $l->page_url]
                ));
            }
            fclose($out);
        }, 'enquiries-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request)
    {
        return Lead::query()
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('q'), function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%$term%")
                    ->orWhere('email', 'like', "%$term%")
                    ->orWhere('phone', 'like', "%$term%")
                    ->orWhere('company', 'like', "%$term%")
                    ->orWhere('role', 'like', "%$term%"));
            });
    }
}
