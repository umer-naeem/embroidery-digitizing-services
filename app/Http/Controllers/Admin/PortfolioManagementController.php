<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PortfolioManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio.index', [
            'items' => PortfolioItem::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function edit(PortfolioItem $portfolioItem): View
    {
        $item = $portfolioItem;

        return view('admin.portfolio.edit', compact('item'));
    }

    public function update(Request $request, PortfolioItem $portfolioItem): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'before_image_label' => ['required', 'string', 'max:255'],
            'after_image_label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:8000'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ]);

        $portfolioItem->update([
            ...$validated,
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        return redirect()->route('admin.portfolio.index')->with('status', 'Portfolio item updated.');
    }
}
