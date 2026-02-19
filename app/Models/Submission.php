<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    public const STATUS_DRAFT      = 'draft';
    public const STATUS_SUBMITTED  = 'submitted';
    public const STATUS_NEEDS_FIX  = 'needs_fix';
    public const STATUS_ACCEPTED   = 'accepted';
    public const STATUS_REJECTED   = 'rejected';

    /**
     * Допустимые переходы статусов: [из_статуса => [доступные_статусы]]
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_SUBMITTED => [
            self::STATUS_ACCEPTED,
            self::STATUS_REJECTED,
            self::STATUS_NEEDS_FIX,
        ],
        self::STATUS_NEEDS_FIX => [
            self::STATUS_SUBMITTED,
        ],
    ];

    protected $fillable = [
        'contest_id',
        'user_id',
        'title',
        'description',
        'status',
    ];

    // Relations
    public function contest(): BelongsTo
    {
        return $this->belongsTo(Contest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(SubmissionComment::class)->orderBy('created_at');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    // Business helpers
    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_NEEDS_FIX]);
    }

    public function hasScannedAttachment(): bool
    {
        return $this->attachments()->where('status', Attachment::STATUS_SCANNED)->exists();
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($newStatus, $allowed);
    }
}
