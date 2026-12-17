<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Standard Delivery',
                'code' => 'STANDARD',
                'description' => 'Delivery within 3-5 business days',
                'cost' => 250,
                'free_shipping_min' => 5000,
                'estimated_delivery' => '3-5 business days',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Express Delivery',
                'code' => 'EXPRESS',
                'description' => 'Fast delivery within 1-2 business days',
                'cost' => 500,
                'free_shipping_min' => null,
                'estimated_delivery' => '1-2 business days',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Free Pickup',
                'code' => 'PICKUP',
                'description' => 'Pick up from store',
                'cost' => 0,
                'free_shipping_min' => null,
                'estimated_delivery' => 'Same day',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($methods as $method) {
            ShippingMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
