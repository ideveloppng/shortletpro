<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apartment extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'address', 
        'price_per_night', 
        'status', 
        'user_id', 
        'images',
        'cleaning_status'
    ];

    /**
     * The attributes that should be cast.
     * This automatically turns the JSON string from the database into a PHP array.
     */
    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Relationship: An apartment belongs to a Host (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: An apartment can have many bookings.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}