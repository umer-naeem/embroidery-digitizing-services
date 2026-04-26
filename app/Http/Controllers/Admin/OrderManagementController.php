<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Models\OrderFile;
use App\Models\OrderMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class OrderManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::query()->withCount(['files', 'messages'])->latest()->get(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['files', 'messages.user', 'invoices']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in-progress,completed,delivered'],
            'tracking_step' => ['required', 'string', Rule::in(array_keys(config('embroidery.tracking_steps')))],
            'quoted_price' => ['nullable', 'numeric', 'min:0'],
            'admin_notes' => ['nullable', 'string', 'max:4000'],
        ]);

        $statusChanged = $order->status !== $validated['status'];

        $data = $validated;
        if ($validated['status'] === 'delivered') {
            $data['tracking_step'] = 'delivered';
        }

        $order->update($data);

        if ($statusChanged) {
            Mail::to($order->email)->send(new OrderStatusUpdatedMail($order->fresh()));
        }

        return back()->with('status', "Order {$order->reference} was updated.");
    }

    public function storeMessage(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:8000'],
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'is_from_admin' => true,
            'body' => $validated['body'],
        ]);

        return back()->with('status', 'Message sent to customer.');
    }

    public function storeDeliveryFiles(Request $request, Order $order): RedirectResponse
    {
        $fields = [
            'delivery_dst' => ['dst'],
            'delivery_pes' => ['pes'],
            'delivery_emb' => ['emb'],
            'delivery_exp' => ['exp'],
            'delivery_pdf' => ['pdf'],
        ];

        $rules = [];
        foreach ($fields as $field => $ext) {
            $rules[$field] = ['nullable', File::types($ext)->max(20 * 1024)];
        }

        $request->validate($rules);

        foreach ($fields as $field => $ext) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $uploaded = $request->file($field);
            $path = $uploaded->store('order-deliveries');

            OrderFile::create([
                'order_id' => $order->id,
                'disk' => 'local',
                'path' => $path,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime' => $uploaded->getClientMimeType(),
                'size' => $uploaded->getSize(),
                'kind' => $field,
            ]);
        }

        return back()->with('status', 'Delivery files saved.');
    }
}
