<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Contact');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return to_route('contact')->with('success', 'Thank you for reaching out. Your message has been received.');
        }

        $validated = $request->safe()->only(['name', 'email', 'subject', 'message']);

        $contactMessage = ContactMessage::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => 'new',
        ]);

        try {
            $recipient = (string) config('portfolio.owner.email');

            if ($recipient !== '') {
                Mail::to($recipient)->send(new ContactInquiryMail($contactMessage));
                $contactMessage->update(['status' => 'emailed']);
            }
        } catch (\Throwable $exception) {
            report($exception);
            \Illuminate\Support\Facades\Log::error('Mail send failed: ' . $exception->getMessage());
            $contactMessage->update(['status' => 'mail_failed']);
        }

        return to_route('contact')->with('success', 'Thank you for reaching out. Your message has been received.');
    }
}
