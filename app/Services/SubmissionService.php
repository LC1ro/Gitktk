<?php

namespace App\Services;

use App\Jobs\NotifyStatusChangedJob;
use App\Models\Contest;
use App\Models\Submission;
use App\Models\SubmissionComment;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class SubmissionService
{
    public function create(User $user, Contest $contest, array $data): Submission
    {
        if (! $contest->isAcceptingSubmissions()) {
            throw ValidationException::withMessages([
                'contest' => 'Конкурс не принимает заявки.',
            ]);
        }

        return Submission::create([
            'contest_id'  => $contest->id,
            'user_id'     => $user->id,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => Submission::STATUS_DRAFT,
        ]);
    }

    public function update(Submission $submission, array $data): Submission
    {
        if (! $submission->isEditable()) {
            throw ValidationException::withMessages([
                'status' => 'Заявку нельзя редактировать в текущем статусе.',
            ]);
        }

        $submission->update([
            'title'       => $data['title']       ?? $submission->title,
            'description' => $data['description'] ?? $submission->description,
        ]);

        return $submission->fresh();
    }

    public function submit(Submission $submission): Submission
    {
        if (! in_array($submission->status, [Submission::STATUS_DRAFT, Submission::STATUS_NEEDS_FIX])) {
            throw ValidationException::withMessages([
                'status' => 'Заявку нельзя отправить из текущего статуса.',
            ]);
        }

        if (! $submission->hasScannedAttachment()) {
            throw ValidationException::withMessages([
                'attachments' => 'Для отправки заявки необходим хотя бы один проверенный файл.',
            ]);
        }

        $oldStatus = $submission->status;
        $submission->update(['status' => Submission::STATUS_SUBMITTED]);

        NotifyStatusChangedJob::dispatch($submission, $oldStatus, Submission::STATUS_SUBMITTED);

        return $submission->fresh();
    }

    public function changeStatus(Submission $submission, string $newStatus, User $actor, ?string $comment = null): Submission
    {
        if (! $submission->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => 'Недопустимый переход статуса.',
            ]);
        }

        $oldStatus = $submission->status;
        $submission->update(['status' => $newStatus]);

        // Если жюри оставил комментарий — сохраняем
        if ($comment) {
            $this->addComment($submission, $actor, $comment);
        }

        NotifyStatusChangedJob::dispatch($submission, $oldStatus, $newStatus);

        return $submission->fresh();
    }

    public function addComment(Submission $submission, User $user, string $body): SubmissionComment
    {
        return SubmissionComment::create([
            'submission_id' => $submission->id,
            'user_id'       => $user->id,
            'body'          => $body,
        ]);
    }
}
