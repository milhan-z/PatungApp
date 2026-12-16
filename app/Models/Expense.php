<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id', 'category_id', 'paid_by', 'created_by', 'title', 'amount',
        'expense_date', 'split_type', 'receipt_path', 'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'expense_date' => 'date',
        ];
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shares(): HasMany
    {
        return $this->hasMany(ExpenseShare::class);
    }

    /**
     * Anggota yang keluar dari kos saldonya nol. Mengubah atau menghapus pengeluaran yang
     * melibatkan mereka akan menggeser saldo itu, jadi pengeluaran seperti ini dikunci.
     */
    public function involvesFormerMember(): bool
    {
        $memberIds = $this->house->members()->pluck('users.id');

        return $this->shares->pluck('user_id')->push($this->paid_by)->diff($memberIds)->isNotEmpty();
    }

    /**
     * Batas akhir dibuat "kurang dari hari berikutnya" supaya tanggal akhir ikut terhitung
     * baik di MySQL maupun SQLite (yang menyimpan tanggal beserta jamnya).
     */
    public function scopeBetweenDates(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query->where('expense_date', '>=', $from->toDateString())
            ->where('expense_date', '<', $to->copy()->addDay()->toDateString());
    }
}
