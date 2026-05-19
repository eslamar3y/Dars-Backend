<?php

namespace App\Policies;

use App\Models\Session;
use App\Models\User;

class SessionPolicy
{
    public function view(User $user, Session $session): bool
    {
        return $user->isAdmin() || $session->lesson->course->instructor_id === $user->id;
    }

    public function update(User $user, Session $session): bool
    {
        return $user->isAdmin() || $session->lesson->course->instructor_id === $user->id;
    }

    public function delete(User $user, Session $session): bool
    {
        return $user->isAdmin() || $session->lesson->course->instructor_id === $user->id;
    }
}
