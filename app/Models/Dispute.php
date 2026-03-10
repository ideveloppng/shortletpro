<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dispute extends Model
{
    protected $fillable = ['booking_id', 'user_id', 'subject', 'status'];

    /**
     * Relationship: A dispute belongs to a specific Booking.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Relationship: A dispute was opened by a specific User (Guest).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A dispute contains many chat messages.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(DisputeMessage::class);
    }
}