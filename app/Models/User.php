<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function houses(): BelongsToMany
    {
        return $this->belongsToMany(House::class, 'house_members')
            ->withPivot('role', 'joined_at');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMemberOf(House $house): bool
    {
        return $house->members()->whereKey($this->id)->exists();
    }

    public function isTreasurerOf(House $house): bool
    {
        return $house->members()
            ->whereKey($this->id)
            ->wherePivot('role', 'bendahara')
            ->exists();
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->name))[0];
    }
}
