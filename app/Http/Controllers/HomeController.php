<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $data = Cache::remember('home.page', 3600, function () {
            $q = fn ($table) => DB::table($table)->orderBy('sort')->orderBy('id');
            $s = DB::table('settings')->pluck('value', 'key');

            $roles = DB::table('roles')->orderBy('id')->get()->groupBy('department_id');
            $departments = DB::table('departments')->orderBy('id')->get()
                ->mapWithKeys(fn ($d) => [$d->slug => [
                    'label' => $d->label,
                    'roles' => ($roles[$d->id] ?? collect())->pluck('name')->all(),
                ]])->all();

            return [
                'price'       => $s['price'],
                'pics'        => [
                    'hero'      => $s['img_hero'],
                    'compare'   => $s['img_compare'],
                    'guarantee' => $s['img_guarantee'],
                    'cta'       => $s['img_cta'],
                ],
                'departments' => $departments,

                'services' => $q('services')->where('is_active', 1)->get()
                    ->map(fn ($r) => [$r->num, $r->title, $r->image, $r->alt, $r->description, json_decode($r->tags, true)])->all(),

                'spots' => $q('spotlights')->where('is_active', 1)->get()
                    ->map(fn ($r) => [
                        'label' => $r->label, 'h1' => $r->h1, 'h2' => $r->h2, 'body' => $r->body,
                        'checks' => json_decode($r->checks, true), 'cta' => $r->cta,
                        'img' => $r->image, 'alt' => $r->alt, 'tags' => $r->tags,
                    ])->all(),

                'cases' => $q('case_studies')->where('is_active', 1)->get()
                    ->map(fn ($r) => [
                        'label' => $r->label, 'industry' => $r->industry, 'client' => $r->client,
                        'dept' => $r->dept, 'lead' => $r->lead, 'rest' => $r->rest,
                        'img' => $r->image, 'alt' => $r->alt,
                    ])->all(),

                'steps' => $q('steps')->get()
                    ->map(fn ($r) => [$r->num, $r->when, $r->title, $r->text])->all(),

                'guarantees' => $q('guarantees')->get()
                    ->map(fn ($r) => [$r->big, $r->title, $r->text])->all(),

                'faqs' => $q('faqs')->where('is_active', 1)->get()
                    ->map(fn ($r) => [$r->question, $r->answer])->all(),

                'rows' => $q('comparison_rows')->get()
                    ->map(fn ($r) => [$r->label, $r->us, (bool) $r->is_ok, $r->inhouse, $r->freelancer])->all(),

                'sec' => $q('security_items')->get()
                    ->map(fn ($r) => [$r->title, $r->text, $r->icon])->all(),

                'quotes' => $q('testimonials')->where('is_active', 1)->get()
                    ->map(fn ($r) => [$r->quote, $r->name, $r->title])->all(),
            ];
        });

        return view('home', $data);
    }
}