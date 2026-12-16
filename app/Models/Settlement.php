<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'house_id', 'from_user_id', 'to_user_id', 'amount', 'paid_at',
        'proof_path', 'note', 'status', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'date',
            'responded_at' => 'datetime',
        ];
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function receiptNumber(): string
    {
        return sprintf('PA-%s-%04d', $this->paid_at->format('Ym'), $this->id);
    }

    /**
     * Batas akhir dibuat "kurang dari hari berikutnya" supaya tanggal akhir ikut terhitung
     * baik di MySQL maupun SQLite (yang menyimpan tanggal beserta jamnya).
     */
    public function scopeBetweenDates(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query->where('paid_at', '>=', $from->toDateString())
            ->where('paid_at', '<', $to->copy()->addDay()->toDateString());
    }
}
