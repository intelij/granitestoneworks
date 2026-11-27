<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuoteRequestController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status');

        $quotes = QuoteRequest::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Quotes/Index', [
            'quotes' => $quotes,
            'activeStatus' => $status,
            'counts' => [
                'all' => QuoteRequest::count(),
                'new' => QuoteRequest::where('status', QuoteRequest::STATUS_NEW)->count(),
            ],
        ]);
    }

    public function show(QuoteRequest $quoteRequest): Response
    {
        return Inertia::render('Admin/Quotes/Show', [
            'quote' => $quoteRequest,
            'statuses' => [
                QuoteRequest::STATUS_NEW,
                QuoteRequest::STATUS_CONTACTED,
                QuoteRequest::STATUS_QUOTED,
                QuoteRequest::STATUS_CLOSED,
            ],
        ]);
    }

    public function update(Request $request, QuoteRequest $quoteRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                QuoteRequest::STATUS_NEW,
                QuoteRequest::STATUS_CONTACTED,
                QuoteRequest::STATUS_QUOTED,
                QuoteRequest::STATUS_CLOSED,
            ])],
        ]);

        $quoteRequest->update($validated);

        return back()->with('success', 'Quote request updated.');
    }

    /**
     * Stream a private quote attachment to an authenticated admin user.
     */
    public function attachment(QuoteRequest $quoteRequest, int $index): StreamedResponse
    {
        $attachment = $quoteRequest->attachments[$index] ?? null;

        abort_unless($attachment !== null && $attachment['path'] !== '', 404);
        abort_unless(Storage::exists($attachment['path']), 404);

        return Storage::response(
            $attachment['path'],
            $attachment['name'] ?? 'attachment',
            ['Content-Type' => $attachment['mime'] ?? 'application/octet-stream']
        );
    }
}
