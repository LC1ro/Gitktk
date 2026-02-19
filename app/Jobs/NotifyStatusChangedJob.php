<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyStatusChangedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;

    public function __construct(
        public readonly Submission $submission,
        public readonly string     $oldStatus,
        public readonly string     $newStatus,
    ) {
    }

    public function handle(): void
    {
        $submission = $this->submission->load('user', 'contest');

        $data = [
            'submission_id'    => $submission->id,
            'submission_title' => $submission->title,
            'contest_title'    => $submission->contest->title,
            'old_status'       => $this->oldStatus,
            'new_status'       => $this->newStatus,
            'changed_at'       => now()->toIso8601String(),
        ];

        // 1. Записываем уведомление в БД
        Notification::create([
            'user_id' => $submission->user_id,
            'type'    => 'submission_status_changed',
            'data'    => $data,
        ]);

        // 2. Логируем
        Log::info('NotifyStatusChangedJob: status changed', $data);

        // 3. Отправляем email (через log-mailer в dev-режиме)
        $this->sendEmail($submission, $data);
    }

    private function sendEmail(Submission $submission, array $data): void
    {
        try {
            $user    = $submission->user;
            $subject = "Статус заявки «{$submission->title}» изменён";
            $body    = view('emails.submission_status_changed', $data)->render();

            Mail::html($body, function ($message) use ($user, $subject) {
                $message->to($user->email, $user->name)
                        ->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('NotifyStatusChangedJob: email failed', ['error' => $e->getMessage()]);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('NotifyStatusChangedJob: failed', [
            'submission_id' => $this->submission->id,
            'error'         => $exception->getMessage(),
        ]);
    }
}
