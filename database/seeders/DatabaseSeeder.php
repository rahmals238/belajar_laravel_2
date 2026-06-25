<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Coupon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
        AdminUserSeeder::class,
        UserSeeder::class,
        CategorySeeder::class,
        ProductSeeder::class,
        OrderSeeder::class,
    ]);

        Review::factory()
            ->count(300)
            ->create();

        Coupon::factory()
            ->count(20)
            ->create();
    }
}