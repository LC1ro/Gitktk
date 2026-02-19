<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Submission $submission): bool
    {
        // Жюри и администраторы видят все
        if ($user->isJury() || $user->isAdmin()) {
            return true;
        }

        // Участник видит только свои
        return $submission->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isParticipant();
    }

    public function update(User $user, Submission $submission): bool
    {
        return $submission->user_id === $user->id && $submission->isEditable();
    }

    public function submit(User $user, Submission $submission): bool
    {
        return $submission->user_id === $user->id
            && in_array($submission->status, ['draft', 'needs_fix']);
    }

    public function changeStatus(User $user, Submission $submission): bool
    {
        return $user->isJury() || $user->isAdmin();
    }

    public function addComment(User $user, Submission $submission): bool
    {
        if ($user->isJury() || $user->isAdmin()) {
            return true;
        }

        return $submission->user_id === $user->id;
    }
}
