<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class OrderController extends Controller
{
    public function create(Request $request): View
    {
        return view('site.order', [
            'services' => config('embroidery.services'),
            'selectedService' => $request->string('service')->value(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'service' => ['required', 'string', 'in:' . implode(',', array_keys(config('embroidery.services')))],
            'turnaround' => ['required', 'string', 'in:standard,rush,same-day'],
            'instructions' => ['nullable', 'string', 'max:8000'],
            'design_file' => ['required', File::types(['jpg', 'jpeg', 'png', 'pdf', 'dst', 'emb', 'pes', 'ai', 'eps'])->max(10240)],
        ]);

        $order = Order::create([
            'user_id' => $request->user()?->id,
            'reference' => 'ORD-' . strtoupper(Str::random(8)),
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service' => $validated['service'],
            'turnaround' => $validated['turnaround'],
            'status' => 'pending',
            'instructions' => $validated['instructions'] ?? null,
            'design_file_path' => $request->file('design_file')->store('order-designs'),
        ]);

        Mail::to($order->email)->send(new OrderConfirmationMail($order));

        return redirect()->route('dashboard')->with('status', "Order {$order->reference} was placed successfully.");
    }
}
