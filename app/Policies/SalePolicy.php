<?php

namespace App\Policies;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('sales.viewAny');
    }

    public function view(User $user, Sale $sale): bool
    {
        return $user->can('sales.view');
    }

    public function create(User $user): bool
    {
        return $user->can('sales.create');
    }

    public function refund(User $user, Sale $sale): bool
    {
        return $user->can('sales.refund')
            && $sale->status === SaleStatus::Completed;
    }

    public function cancel(User $user, Sale $sale): bool
    {
        return $user->can('sales.cancel')
            && in_array($sale->status, [SaleStatus::Pending, SaleStatus::Completed]);
    }
}
