<?php

namespace App\Policies;

use App\Models\DbJob;
use App\Models\User;

class DbJobPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, DbJob $dbJob): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, DbJob $dbJob): bool
    {
        return $user->id === (int) $dbJob->created_by;
    }

    public function delete(User $user, DbJob $dbJob): bool
    {
        return $user->id === (int) $dbJob->created_by;
    }
}


