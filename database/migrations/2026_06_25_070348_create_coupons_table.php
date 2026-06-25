<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {

            $table->id();

            // Kode voucher
            $table->string('code')->unique();

            // Jenis diskon
            $table->enum('discount_type', [
                'percent',
                'fixed'
            ]);

            // Nilai diskon
            $table->decimal('discount_value', 10, 2);

            // Minimum transaksi
            $table->decimal('min_order', 12, 2)->default(0);

            // Tanggal kadaluarsa
            $table->timestamp('expires_at')->nullable();

            // Maksimal penggunaan
            $table->unsignedInteger('usage_limit')->default(1);

            // Sudah dipakai berapa kali
            $table->unsignedInteger('used_count')->default(0);

            $table->timestamps();

            /*
             |------------------------------------
             | Index
             |------------------------------------
             */

            $table->index('expires_at');
            $table->index('discount_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};