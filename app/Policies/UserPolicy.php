<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function adminAccess(User $user){
        return $user->role === 'Admin';
        // return true;
    }

    public function agentAccess(User $user){
        return $user->role === 'Agent';
    }
}
