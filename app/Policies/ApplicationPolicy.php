<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('applications.view');
    }

    public function view(User $user, Application $application): bool
    {
        if (! $user->hasPermission('applications.view')) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }

        return $application->assigned_to === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('applications.create');
    }

    public function update(User $user, Application $application): bool
    {
        if (! $user->hasPermission('applications.update')) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }

        return $application->assigned_to === $user->id;
    }

    public function transition(User $user, Application $application): bool
    {
        return $this->update($user, $application);
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->isAdmin();
    }
}
