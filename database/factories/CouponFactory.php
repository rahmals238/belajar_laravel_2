<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        $active = fake()->boolean(60); // 60% aktif, 40% kadaluarsa

        return [
            'code' => strtoupper(fake()->unique()->bothify('DISC-####')),

            'discount_type' => fake()->randomElement([
                'percent',
                'fixed'
            ]),

            'discount_value' => fake()->randomElement([
                10,15,20,25,50000,100000
            ]),

            'min_order' => fake()->numberBetween(50000,500000),

            'expires_at' => $active
                ? now()->addDays(fake()->numberBetween(5,90))
                : now()->subDays(fake()->numberBetween(1,60)),

            'usage_limit' => fake()->numberBetween(50,300),

            'used_count' => fake()->numberBetween(0,250),
        ];
    }
}