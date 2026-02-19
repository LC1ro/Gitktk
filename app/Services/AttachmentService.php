<?php

namespace App\Services;

use App\Jobs\ScanAttachmentJob;
use App\Models\Attachment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AttachmentService
{
    public const MAX_ATTACHMENTS = 3;
    public const MAX_SIZE_BYTES  = 10 * 1024 * 1024; // 10 MB
    public const ALLOWED_MIMES   = ['application/pdf', 'application/zip', 'image/png', 'image/jpeg'];
    public const ALLOWED_EXTS    = ['pdf', 'zip', 'png', 'jpg', 'jpeg'];

    public function upload(Submission $submission, User $user, UploadedFile $file): Attachment
    {
        // Проверяем лимит файлов
        $count = $submission->attachments()->count();
        if ($count >= self::MAX_ATTACHMENTS) {
            throw ValidationException::withMessages([
                'file' => 'Максимальное количество файлов на заявку — ' . self::MAX_ATTACHMENTS . '.',
            ]);
        }

        // Генерируем уникальный ключ хранения
        $ext        = $file->getClientOriginalExtension();
        $storageKey = sprintf(
            'submissions/%d/%s.%s',
            $submission->id,
            Str::uuid(),
            $ext
        );

        // Загружаем файл в S3/MinIO
        Storage::disk('s3')->put($storageKey, $file->getContent(), 'private');

        // Создаём запись в БД
        $attachment = Attachment::create([
            'submission_id' => $submission->id,
            'user_id'       => $user->id,
            'original_name' => $file->getClientOriginalName(),
            'mime'          => $file->getMimeType(),
            'size'          => $file->getSize(),
            'storage_key'   => $storageKey,
            'status'        => Attachment::STATUS_PENDING,
        ]);

        // Запускаем задачу сканирования
        ScanAttachmentJob::dispatch($attachment);

        return $attachment;
    }

    public function markScanned(Attachment $attachment): void
    {
        $attachment->update([
            'status'           => Attachment::STATUS_SCANNED,
            'rejection_reason' => null,
        ]);
    }

    public function reject(Attachment $attachment, string $reason): void
    {
        $attachment->update([
            'status'           => Attachment::STATUS_REJECTED,
            'rejection_reason' => $reason,
        ]);
    }

    public function getDownloadUrl(Attachment $attachment): string
    {
        return Storage::disk('s3')->temporaryUrl(
            $attachment->storage_key,
            now()->addMinutes(30)
        );
    }

    public function delete(Attachment $attachment): void
    {
        Storage::disk('s3')->delete($attachment->storage_key);
        $attachment->delete();
    }
}
