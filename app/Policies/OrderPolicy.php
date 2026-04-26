<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->is_admin || $order->user_id === $user->id;
    }

    public function message(User $user, Order $order): bool
    {
        return $this->view($user, $order);
    }

    public function downloadFile(User $user, Order $order): bool
    {
        return $this->view($user, $order);
    }
}
