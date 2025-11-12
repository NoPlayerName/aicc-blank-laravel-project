<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function access($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_access');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_read');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_add');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete($id, User $user): bool
    {
        return $user->hasAccess($id, permission: 'can_delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function approve1($id, User $user,): bool
    {
        return $user->hasAccess($id, 'can_approve1');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function approve2($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_approve2');;
    }
    /**
     * Determine whether the user can permanently delete the model.
     */
    public function approve3($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_approve3');;
    }
    /**
     * Determine whether the user can permanently delete the model.
     */
    public function approve4($id, User $user): bool
    {
        return $user->hasAccess($id, 'can_approve4');;
    }
}
