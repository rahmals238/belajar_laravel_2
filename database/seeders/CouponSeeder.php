<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('coupons')->insert([

            [
                'code' => 'DISKON10',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'min_order' => 100000,
                'expires_at' => Carbon::now()->addDays(30),
                'usage_limit' => 100,
                'used_count' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'code' => 'HEMAT50',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_order' => 300000,
                'expires_at' => Carbon::now()->addDays(10),
                'usage_limit' => 50,
                'used_count' => 18,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'code' => 'WELCOME',
                'discount_type' => 'percent',
                'discount_value' => 15,
                'min_order' => 50000,
                'expires_at' => Carbon::now()->subDays(5),
                'usage_limit' => 200,
                'used_count' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'code' => 'FLASHSALE',
                'discount_type' => 'fixed',
                'discount_value' => 25000,
                'min_order' => 150000,
                'expires_at' => Carbon::now()->subDays(20),
                'usage_limit' => 150,
                'used_count' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}