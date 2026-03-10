<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'apartment_id', 'user_id', 'guest_name', 'guest_email', 
        'check_in', 'check_out', 'total_nights', 'total_price', 
        'status', 'payment_status', 'receipt_path'
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Updated to HasMany: A booking can have multiple dispute tickets.
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class);
    }
}