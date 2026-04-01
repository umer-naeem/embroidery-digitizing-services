<?php

namespace App\Http\Controllers;

use App\Mail\ContactSubmissionReceivedMail;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\File;

class ContactSubmissionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', File::types(['jpg', 'jpeg', 'png', 'pdf', 'ai', 'eps'])->max(10240)],
        ]);

        $submission = ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
            'attachment_path' => $request->file('attachment')?->store('contact-attachments'),
        ]);

        Mail::to(config('embroidery.admin_email'))->send(new ContactSubmissionReceivedMail($submission));

        return back()->with('status', 'Your message has been sent successfully. We will get back to you shortly.');
    }
}
