<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id', 'recipient_name', 'phone', 'street', 'exterior_number',
    'interior_number', 'neighborhood', 'postal_code', 'municipality',
    'state', 'country', 'references',
])]
class OrderAddress extends Model
{
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
