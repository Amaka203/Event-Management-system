<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transactions extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'transaction_reference',
        'payment_method',
        'channel',
        'amount',
        'status',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventBooking(): BelongsTo
    {
        return $this->belongsTo(EventBooking::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function idPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}
