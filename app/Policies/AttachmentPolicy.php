<?php

namespace App\Policies;

use App\Models\Attachment;
use App\Models\Submission;
use App\Models\User;

class AttachmentPolicy
{
    public function upload(User $user, Submission $submission): bool
    {
        return $submission->user_id === $user->id && $submission->isEditable();
    }

    public function delete(User $user, Attachment $attachment): bool
    {
        return $attachment->user_id === $user->id
            && $attachment->submission->isEditable();
    }

    public function download(User $user, Attachment $attachment): bool
    {
        if ($user->isJury() || $user->isAdmin()) {
            return true;
        }

        return $attachment->submission->user_id === $user->id;
    }
}
