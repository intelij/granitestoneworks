<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\Stone;
use App\Notifications\QuoteRequestReceived;
use App\Support\Content;
use App\Support\StructuredData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class QuoteRequestController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('Quote/Create', [
            'seo' => [
                'title' => 'Request a Quote | '.config('site.name'),
                'description' => 'Request a quote for granite kitchen tops, countertops, tombstones and memorials in Zimbabwe — from anywhere in the world.',
                'canonical' => route('quote.create'),
            ],
            'jsonLd' => [StructuredData::breadcrumbs([
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Request a Quote', 'url' => route('quote.create')],
            ])],
            'serviceOptions' => Content::serviceOptions(),
            'countries' => Content::countries(),
            'stones' => Stone::published()->orderBy('name')->pluck('name'),
            'prefill' => [
                'service' => $request->query('service'),
                'message' => $request->query('message'),
            ],
        ]);
    }

    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        // Silently accept bot submissions that trip the honeypot.
        if ($request->isBot()) {
            return back()->with('success', 'Thank you — your quote request has been received. We will be in touch soon.');
        }

        $validated = $request->safe()->only([
            'name', 'whatsapp', 'email', 'country', 'city', 'service',
            'project_location', 'preferred_stone', 'dimensions', 'budget', 'message',
        ]);

        $attachments = [];

        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('quote-attachments');

            $attachments[] = [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
            ];
        }

        $quote = QuoteRequest::create([
            ...$validated,
            'details' => array_filter($request->serviceDetails()),
            'attachments' => $attachments ?: null,
            'status' => QuoteRequest::STATUS_NEW,
            'ip_address' => $request->ip(),
        ]);

        if ($email = config('site.quote_notify_email')) {
            Notification::route('mail', $email)->notify(new QuoteRequestReceived($quote));
        }

        return redirect()
            ->route('quote.create')
            ->with('success', 'Thank you, '.$quote->name.' — your quote request has been received. We will be in touch soon.');
    }
}
