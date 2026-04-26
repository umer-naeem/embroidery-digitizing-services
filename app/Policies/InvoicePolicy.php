<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        $invoice->loadMissing('order');
        $order = $invoice->order;

        return $user->is_admin || ($order && $order->user_id === $user->id);
    }
}
