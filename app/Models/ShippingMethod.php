<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name', 'code', 'description', 'cost', 'free_shipping_min', 'estimated_delivery', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'free_shipping_min' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
