<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view transactions');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Transaction $transaction): bool
    {
        return $user->can('view transactions');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create transactions');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Transaction $transaction): bool
    {
        if (!$user->can('edit transactions')) {
            return false;
        }

        return !in_array($transaction->status, [
            Transaction::STATUS_APPROVED,
            Transaction::STATUS_VOID,
        ], true);
    }

    public function approve(User $user, Transaction $transaction): bool
    {
        return $user->can('approve transactions')
            && $transaction->status === Transaction::STATUS_PENDING;
    }

    public function reject(User $user, Transaction $transaction): bool
    {
        return $user->can('approve transactions')
            && $transaction->status === Transaction::STATUS_PENDING;
    }

    public function void(User $user, Transaction $transaction): bool
    {
        return $user->can('void transactions')
            && $transaction->status === Transaction::STATUS_APPROVED;
    }
}
