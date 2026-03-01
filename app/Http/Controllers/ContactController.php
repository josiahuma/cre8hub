<?php

namespace App\Http\Controllers;

use App\Mail\Cre8HubQuoteReceived;
use App\Mail\Cre8HubQuoteSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Honeypot (bots fill hidden fields)
        if ($request->filled('company')) {
            return back()->with('success', 'Thanks! Your request has been sent.');
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'budget'  => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $payload = [
            ...$data,
            'ip'           => $request->ip(),
            'submitted_at' => now()->format('d M Y, H:i'),
            'user_agent'   => (string) $request->userAgent(),
        ];

        try {
            // Send to you
            Mail::to(config('mail.quote_to', env('QUOTE_TO', 'hello@cre8hub.com')))
                ->send(new Cre8HubQuoteSubmitted($payload));

            // Auto reply to sender (optional, still nice)
            Mail::to($data['email'])->send(new Cre8HubQuoteReceived($payload));
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'message' => 'Sorry — we could not send your request right now. Please try again later.',
                ]);
        }

        return back()->with('success', 'Thanks! Your request has been sent.');
    }
}