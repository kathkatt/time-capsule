<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Capsule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'recipient_name',
        'recipient_email',
        'message_body',
        'image_path',
        'mood_tag',
        'unlock_at',
        'is_public',
        'share_code',
    ];

    protected function casts(): array
    {
        return [
            'unlock_at' => 'datetime',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Capsule $capsule) {
            if (empty($capsule->share_code)) {
                $capsule->share_code = static::generateShareCode();
            }
        });
    }

    public static function generateShareCode(): string
    {
        do {
            $code = Str::lower(Str::random(12));
        } while (static::where('share_code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isUnlocked(): bool
    {
        return $this->unlock_at->isPast();
    }

    public function getUnlockStatusLabelAttribute(): string
    {
        return $this->isUnlocked() ? 'Unlocked' : 'Sealed';
    }

    public function scopePublicUnlocked($query)
    {
        return $query->where('is_public', true)->where('unlock_at', '<=', now());
    }

    public function scopeSealed($query)
    {
        return $query->where('unlock_at', '>', now());
    }

    public function scopeUnlocked($query)
    {
        return $query->where('unlock_at', '<=', now());
    }
}
