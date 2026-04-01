<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->is_admin, 403);

        return view('admin.orders.index', [
            'orders' => Order::query()->latest()->get(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()?->is_admin, 403);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in-progress,completed,delivered'],
            'quoted_price' => ['nullable', 'numeric', 'min:0'],
            'admin_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $statusChanged = $order->status !== $validated['status'];

        $order->update($validated);

        if ($statusChanged) {
            Mail::to($order->email)->send(new OrderStatusUpdatedMail($order->fresh()));
        }

        return back()->with('status', "Order {$order->reference} was updated.");
    }
}
