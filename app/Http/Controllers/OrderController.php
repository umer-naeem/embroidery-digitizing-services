<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class OrderController extends Controller
{
    public function create(Request $request): View
    {
        return view('site.order', [
            'selectedService' => $request->string('service')->value(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'design_name' => ['required', 'string', 'max:255'],
            'width' => ['required', 'string', 'max:50'],
            'height' => ['required', 'string', 'max:50'],
            'fabric_type' => ['required', 'string', Rule::in(array_keys(config('embroidery.fabric_types')))],
            'service_type' => ['required', 'string', Rule::in(array_keys(config('embroidery.order_service_types')))],
            'delivery_time' => ['required', 'string', Rule::in(array_keys(config('embroidery.delivery_options')))],
            'instructions' => ['nullable', 'string', 'max:8000'],
            'design_files' => ['required', 'array', 'min:1', 'max:15'],
            'design_files.*' => [File::types(['png', 'jpg', 'jpeg', 'pdf', 'ai', 'eps', 'zip'])->max(20 * 1024)],
        ]);

        $firstPath = null;
        $order = Order::create([
            'user_id' => $request->user()->id,
            'reference' => 'ORD-'.strtoupper(Str::random(8)),
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'design_name' => $validated['design_name'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'fabric_type' => $validated['fabric_type'],
            'service_type' => $validated['service_type'],
            'delivery_time' => $validated['delivery_time'],
            'tracking_step' => 'order_placed',
            'service' => $validated['service_type'],
            'turnaround' => $validated['delivery_time'],
            'status' => 'pending',
            'instructions' => $validated['instructions'] ?? null,
            'design_file_path' => null,
        ]);

        foreach ($request->file('design_files') as $uploaded) {
            $stored = $uploaded->store('order-designs');
            $firstPath ??= $stored;

            OrderFile::create([
                'order_id' => $order->id,
                'disk' => 'local',
                'path' => $stored,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime' => $uploaded->getClientMimeType(),
                'size' => $uploaded->getSize(),
                'kind' => 'upload',
            ]);
        }

        if ($firstPath) {
            $order->update(['design_file_path' => $firstPath]);
        }

        Mail::to($order->email)->send(new OrderConfirmationMail($order->fresh(['files'])));

        return redirect()->route('orders.show', $order)->with('status', "Order {$order->reference} was placed successfully.");
    }
}
