<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

/**
 * Privileged columns (level, points, wallet_points, company_id, avatar_path) are intentionally
 * NOT mass assignable; set them explicitly with forceFill() or property access.
 */
#[Fillable(['name', 'email', 'password', 'department_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const LEVEL_ADMIN = 1;

    public const LEVEL_EMPLOYEE = 2;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'level' => 'integer',
            'points' => 'float',
            'wallet_points' => 'float',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->level === self::LEVEL_ADMIN;
    }

    public function avatarUrl(int $size = 64): string
    {
        // Read raw: freshly created models may not have the column loaded yet.
        $path = $this->attributes['avatar_path'] ?? null;
        if ($path) {
            return Storage::disk('public')->url($path);
        }

        return 'https://ui-avatars.com/api/?'.http_build_query([
            'background' => 'random',
            'rounded' => 'true',
            'size' => $size,
            'name' => $this->name,
        ]);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function sender(): HasMany
    {
        return $this->hasMany(Transaction::class, 'sender_id');
    }

    public function receiver(): HasMany
    {
        return $this->hasMany(Transaction::class, 'receiver_id');
    }
}
