<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contest extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'deadline_at' => 'datetime',
            'is_active'   => 'boolean',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function isAcceptingSubmissions(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->deadline_at && $this->deadline_at->isPast()) {
            return false;
        }

        return true;
    }
}
