<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundExpense extends Model
{
    protected $fillable = [
        'admin_id',
        'disaster_id',
        'title',
        'description',
        'amount',
        'expense_date',
        'proof_image',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function disaster(): BelongsTo
    {
        return $this->belongsTo(Disaster::class);
    }
}
