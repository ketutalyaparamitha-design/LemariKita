<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    protected $fillable = [
        'user_id',
        'disaster_id',
        'donation_type',
        'amount',
        'bank_name',
        'transfer_proof',
        'receipt_image',
        'clothing_type',
        'quantity',
        'recipient_name',
        'recipient_address',
        'recipient_phone',
        'proof_image',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function disaster(): BelongsTo
    {
        return $this->belongsTo(Disaster::class);
    }

    public function shippingUpdates(): HasMany
    {
        return $this->hasMany(ShippingUpdate::class);
    }
}
