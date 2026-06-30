<?php

namespace App\Http\Controllers\Home\Applications;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class GCApplicationController extends Controller
{
    public function index()
    {
        return view('pages.templates.applications.gc-application.index');
    }


   public function store(Request $request)
{
    $validated = $request->validate([

        // Personal
        'first_name' => 'required|string|max:100',
        'middle_name' => 'nullable|string|max:100',
        'last_name' => 'required|string|max:100',

        // Contact
        'email' => 'required|email|max:255',
        'confirm_email' => 'required|same:email',
        'phone' => 'nullable|string|max:20',

        // Address
        'street' => 'required|string|max:255',
        'street2' => 'nullable|string|max:255',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'zip' => 'required|string|max:20',
        'country' => 'required|string|max:100',

        // Academic
        'program' => 'required|string|max:100',
        'entrance_term' => 'required|string|max:100',
        'enrollment' => 'required|in:Full Time,Part Time',

    ]);

    unset($validated['confirm_email']);

    Application::create($validated);

    return redirect()
        ->route('programs')
        ->with('success', true)
        ->with('success_title', 'Application Submitted!')
        ->with('success_message', 'Thank you for applying to Zakat Foundation Institute. Your application has been received successfully. Our admissions team will contact you soon.');
}
}
