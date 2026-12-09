<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingUpdate extends Model
{
    protected $fillable = ['donation_id', 'courier', 'tracking_number', 'proof_image', 'status'];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }
}
