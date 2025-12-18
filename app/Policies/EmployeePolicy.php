<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;
use App\Models\Project;

class EmployeePolicy
{
    public function viewAny(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function view(User $user, Employee $employee): bool
    {
        return $user->id === $employee->project->user_id;
    }

    public function create(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->id === $employee->project->user_id;
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->id === $employee->project->user_id;
    }

    public function restore(User $user, Employee $employee): bool
    {
        return $user->id === $employee->project->user_id;
    }

    public function forceDelete(User $user, Employee $employee): bool
    {
        return $user->id === $employee->project->user_id;
    }
}
