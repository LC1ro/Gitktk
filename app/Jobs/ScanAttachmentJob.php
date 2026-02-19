<?php

namespace App\Jobs;

use App\Models\Attachment;
use App\Services\AttachmentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ScanAttachmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(public readonly Attachment $attachment)
    {
    }

    public function handle(AttachmentService $service): void
    {
        $attachment = $this->attachment->fresh();

        // Если файл уже обработан — пропускаем
        if ($attachment->status !== Attachment::STATUS_PENDING) {
            return;
        }

        Log::info('ScanAttachmentJob: scanning', [
            'attachment_id' => $attachment->id,
            'original_name' => $attachment->original_name,
        ]);

        // Проверяем расширение файла
        $ext = strtolower(pathinfo($attachment->original_name, PATHINFO_EXTENSION));
        if (! in_array($ext, AttachmentService::ALLOWED_EXTS)) {
            $service->reject($attachment, "Недопустимое расширение файла: .{$ext}");
            Log::warning('ScanAttachmentJob: rejected (bad extension)', ['id' => $attachment->id]);
            return;
        }

        // Проверяем MIME-тип
        if (! in_array($attachment->mime, AttachmentService::ALLOWED_MIMES)) {
            $service->reject($attachment, "Недопустимый тип файла: {$attachment->mime}");
            Log::warning('ScanAttachmentJob: rejected (bad mime)', ['id' => $attachment->id]);
            return;
        }

        // Проверяем размер
        if ($attachment->size > AttachmentService::MAX_SIZE_BYTES) {
            $maxMb = AttachmentService::MAX_SIZE_BYTES / 1024 / 1024;
            $service->reject($attachment, "Файл превышает максимальный размер {$maxMb} MB.");
            Log::warning('ScanAttachmentJob: rejected (too large)', ['id' => $attachment->id]);
            return;
        }

        // Проверяем, что файл существует в хранилище
        if (! Storage::disk('s3')->exists($attachment->storage_key)) {
            $service->reject($attachment, 'Файл не найден в хранилище.');
            Log::error('ScanAttachmentJob: file not found in storage', ['id' => $attachment->id]);
            return;
        }

        // Всё в порядке — помечаем как проверенный
        $service->markScanned($attachment);

        Log::info('ScanAttachmentJob: scanned OK', ['attachment_id' => $attachment->id]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ScanAttachmentJob: failed', [
            'attachment_id' => $this->attachment->id,
            'error'         => $exception->getMessage(),
        ]);

        // Помечаем как отклонённый при критической ошибке
        $this->attachment->update([
            'status'           => Attachment::STATUS_REJECTED,
            'rejection_reason' => 'Ошибка при проверке файла.',
        ]);
    }
}
