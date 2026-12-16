<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class House extends Model
{
    use HasFactory;

    // Tanpa O/0/I/1 supaya kode tidak salah baca saat didikte lewat chat.
    public const INVITE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    protected $fillable = ['name', 'address', 'invite_code', 'payment_info', 'created_by'];

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'house_members')
            ->withPivot('role', 'joined_at')
            ->orderBy('users.id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public static function generateInviteCode(): string
    {
        do {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= self::INVITE_ALPHABET[random_int(0, strlen(self::INVITE_ALPHABET) - 1)];
            }
        } while (self::where('invite_code', $code)->exists());

        return $code;
    }

    public function log(User $user, string $description): void
    {
        $this->activityLogs()->create([
            'user_id' => $user->id,
            'description' => $description,
        ]);
    }
}
