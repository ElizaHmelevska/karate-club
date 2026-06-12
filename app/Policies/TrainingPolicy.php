<?php

namespace App\Policies;

use App\Models\Training;
use App\Models\User;

class TrainingPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Training $training): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isCoach();
    }

    public function update(User $user, Training $training): bool
    {
        return $user->isCoach() && $user->id === $training->coach_id;
    }

    public function delete(User $user, Training $training): bool
    {
        return $user->isCoach() && $user->id === $training->coach_id;
    }
}