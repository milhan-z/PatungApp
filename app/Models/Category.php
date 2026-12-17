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
     * Nama ikon kategori (lihat komponen x-icon), ditebak dari nama supaya kategori buatan admin tetap dapat ikon.
     */
    public function icon(): string
    {
        $name = mb_strtolower($this->name);

        foreach ([
            'listrik' => 'bolt', 'wifi' => 'wifi', 'internet' => 'wifi', 'galon' => 'drop', 'air' => 'drop',
            'gas' => 'fire', 'bersih' => 'trash', 'sampah' => 'trash', 'dapur' => 'cart', 'belanja' => 'cart',
            'makan' => 'cart', 'sewa' => 'home', 'kos' => 'home',
        ] as $keyword => $icon) {
            if (str_contains($name, $keyword)) {
                return $icon;
            }
        }

        return 'receipt';
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
