<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Services\QuotePriceCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class QuoteController extends Controller
{
    public function create(): View
    {
        return view('site.quote');
    }

    public function store(Request $request, QuotePriceCalculator $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'stitch_estimate' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'size' => ['nullable', 'string', Rule::in(array_keys(config('embroidery.quote_pricing.size_bumps', [])))],
            'complexity' => ['required', 'string', Rule::in(['simple', 'medium', 'complex'])],
            'design_files' => ['nullable', 'array', 'max:6'],
            'design_files.*' => [File::types(['png', 'jpg', 'jpeg', 'pdf', 'ai', 'eps', 'zip'])->max(20 * 1024)],
        ]);

        $paths = [];
        if ($request->hasFile('design_files')) {
            foreach ($request->file('design_files') as $uploaded) {
                $paths[] = $uploaded->store('quote-designs');
            }
        }

        $estimate = $calculator->estimate(
            $validated['stitch_estimate'] ?? null,
            $validated['size'] ?? null,
            $validated['complexity']
        );

        QuoteRequest::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'stitch_estimate' => $validated['stitch_estimate'] ?? null,
            'size' => $validated['size'] ?? null,
            'complexity' => $validated['complexity'],
            'estimated_price' => $estimate,
            'status' => 'pending',
            'design_paths' => $paths ?: null,
        ]);

        $redirect = $request->user()
            ? redirect()->route('dashboard')
            : redirect()->route('quote.create');

        return $redirect->with('status', 'Quote request received. Your estimated price is $'.number_format($estimate, 2).' USD. We will follow up by email.');
    }
}
