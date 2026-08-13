<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Seller);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Seller);
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasRole(RoleName::Seller) && $product->seller_id === $user->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    public function restore(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
