<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact');
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // Store lead
        \App\Models\Lead::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'] ?? null,
            'source'  => 'contact_form',
            'notes'   => "[Subject: {$validated['subject']}]\n\n{$validated['message']}",
            'status'  => 'new',
        ]);

        return redirect()->route('contact')->with('success', 'Thank you for reaching out! We\'ll get back to you within 24 hours.');
    }
}
