<?php

namespace App\Http\Controllers\Home\Contact;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Display the Contact Us page.
     */
    public function index(): View
    {
        return view('pages.templates.contact.index');
    }


    /**
     * Store Contact Us form submission.
     */
    public function store(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Honeypot Spam Protection
        |--------------------------------------------------------------------------
        |
        | "website" is the hidden field in your contact form.
        | Normal users will leave it empty.
        |
        */

        if ($request->filled('website')) {
            return back()->with(
                'success',
                'Thank you for contacting ZFI. Your message has been received.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Validate Contact Form
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'full_name' => [
                    'required',
                    'string',
                    'max:150',
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'max:50',
                ],

                'inquiry_type' => [
                    'required',

                    Rule::in([
                        'admissions',
                        'programs',
                        'fellowship',
                        'training',
                        'research',
                        'partnership',
                        'technical',
                        'other',
                    ]),
                ],

                'subject' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'message' => [
                    'required',
                    'string',
                    'max:2000',
                ],

                'consent' => [
                    'required',
                    'accepted',
                ],
            ],
            [
                /*
                |--------------------------------------------------------------------------
                | Custom Validation Messages
                |--------------------------------------------------------------------------
                */

                'full_name.required' =>
                    'Please enter your full name.',

                'full_name.max' =>
                    'Your name may not be greater than 150 characters.',


                'email.required' =>
                    'Please enter your email address.',

                'email.email' =>
                    'Please enter a valid email address.',


                'phone.max' =>
                    'The phone number may not be greater than 50 characters.',


                'inquiry_type.required' =>
                    'Please select an inquiry type.',

                'inquiry_type.in' =>
                    'Please select a valid inquiry type.',


                'subject.required' =>
                    'Please enter the subject of your inquiry.',

                'subject.max' =>
                    'The subject may not be greater than 255 characters.',


                'message.required' =>
                    'Please enter your message.',

                'message.max' =>
                    'Your message may not be greater than 2000 characters.',


                'consent.required' =>
                    'Please provide consent before submitting the form.',

                'consent.accepted' =>
                    'Please provide consent before submitting the form.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Save Contact Message
        |--------------------------------------------------------------------------
        */

        ContactUs::create([
            'full_name' => $validated['full_name'],

            'email' => $validated['email'],

            'phone' => $validated['phone'] ?? null,

            'inquiry_type' => $validated['inquiry_type'],

            'subject' => $validated['subject'],

            'message' => $validated['message'],

            'consent' => true,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Return Success Message
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Thank you for contacting ZFI. Your message has been submitted successfully.'
        );
    }
}