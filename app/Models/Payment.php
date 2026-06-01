<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'listing_id',
        'owner_id',
        'amount',
        'status',
        'card_last_four',
        'transaction_id',
        'paid_at',
        'released_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function isHeld(): bool
    {
        return $this->status === 'held_by_admin';
    }

    public function isReleased(): bool
    {
        return $this->status === 'released_to_owner';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function release(): void
    {
        $this->status = 'released_to_owner';
        $this->released_at = now();
        $this->save();
    }

    public function refund(): void
    {
        $this->status = 'refunded';
        $this->save();
    }
}
