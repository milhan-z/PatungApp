<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color'];

    /**
     * Emoji penanda kategori, ditebak dari nama supaya kategori buatan admin tetap dapat ikon.
     */
    public function emoji(): string
    {
        $name = mb_strtolower($this->name);

        foreach ([
            'listrik' => '⚡', 'wifi' => '📶', 'internet' => '📶', 'galon' => '💧', 'air' => '💧',
            'gas' => '🔥', 'bersih' => '🧹', 'sampah' => '🧹', 'dapur' => '🛒', 'belanja' => '🛒',
            'makan' => '🍜', 'aman' => '🛡️', 'laundry' => '🧺', 'cuci' => '🧺', 'sewa' => '🏠',
            'kos' => '🏠', 'parkir' => '🛵', 'lainnya' => '📦',
        ] as $keyword => $emoji) {
            if (str_contains($name, $keyword)) {
                return $emoji;
            }
        }

        return '🧾';
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
