<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Buyer, RoleName::Seller, RoleName::Admin);
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->hasRole(RoleName::Admin) || $order->buyer_id === $user->id) {
            return true;
        }

        return $user->hasRole(RoleName::Seller)
            && $order->items()->where('seller_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Buyer);
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->hasRole(RoleName::Seller)
            && $order->items()->where('seller_id', $user->id)->exists();
    }
}
