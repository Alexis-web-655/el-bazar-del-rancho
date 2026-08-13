<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id', 'state_id', 'label', 'recipient_name', 'phone', 'street',
    'exterior_number', 'interior_number', 'neighborhood', 'postal_code',
    'municipality', 'country', 'references', 'is_default',
])]
class Address extends Model
{
    use SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }
}
