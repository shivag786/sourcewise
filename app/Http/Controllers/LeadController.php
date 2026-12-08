<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'role'      => ['required', 'string', 'max:100'],
            'team_size' => ['required', 'in:1,2-5,6+'],
            'email'     => ['required', 'email', 'max:150'],
        ], [
            'role.required'  => 'Please choose the role you need.',
            'email.required' => 'Please enter a valid work email.',
            'email.email'    => 'Please enter a valid work email.',
        ]);

        // TODO: Lead::create($data);  or  Mail::to(...)->send(...)

        return redirect(route('home') . '#get-started')
            ->with('lead_role', $data['role'])
            ->with('lead_email', $data['email']);
    }
}