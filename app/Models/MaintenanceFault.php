<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceFault extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'listing_id',
        'owner_id',
        'category',
        'description',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    public function markAsInProgress(): void
    {
        $this->status = 'in_progress';
        $this->save();
    }

    public function markAsResolved(): void
    {
        $this->status = 'resolved';
        $this->save();
    }

    public function getCategoryLabel(): string
    {
        return match($this->category) {
            'plumbing' => 'Plumbing',
            'electrical' => 'Electrical',
            'structural' => 'Structural',
            'appliance' => 'Appliance',
            'other' => 'Other',
            default => 'Unknown',
        };
    }
}
