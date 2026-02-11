<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'customer_address',
        'notes',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_proof',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'payment_status' => 'string',
        'status' => 'string',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
