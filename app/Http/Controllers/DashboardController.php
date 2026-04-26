<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderMessage;
use App\Models\QuoteRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $ordersQuery = Order::query()->with(['files', 'invoices'])->latest();
        if (! $user->is_admin) {
            $ordersQuery->where('user_id', $user->id);
        }
        $orders = $ordersQuery->limit(50)->get();

        $quotesQuery = QuoteRequest::query()->latest();
        if (! $user->is_admin) {
            $quotesQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('email', $user->email);
            });
        }
        $quotes = $quotesQuery->limit(30)->get();

        $invoicesQuery = Invoice::query()->with('order')->latest();
        if (! $user->is_admin) {
            $invoicesQuery->whereHas('order', fn ($q) => $q->where('user_id', $user->id));
        }
        $invoices = $invoicesQuery->limit(30)->get();

        $messagesQuery = OrderMessage::query()->with('order')->latest();
        if (! $user->is_admin) {
            $messagesQuery->whereHas('order', fn ($q) => $q->where('user_id', $user->id));
        }
        $messages = $messagesQuery->limit(25)->get();

        return view('dashboard', compact('orders', 'quotes', 'invoices', 'messages'));
    }
}
