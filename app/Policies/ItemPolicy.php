<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

/**
 * Ownership checks (anti-IDOR):
 * a standard user can only touch their own items, an admin can touch all.
 */
class ItemPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // the query itself is scoped per user in the controller
    }

    public function view(User $user, Item $item): bool
    {
        return $user->isAdmin() || (int) $item->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Item $item): bool
    {
        return $this->view($user, $item);
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->view($user, $item);
    }
}
