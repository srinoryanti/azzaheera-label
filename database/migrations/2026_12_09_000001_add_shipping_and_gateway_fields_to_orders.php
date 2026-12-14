<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE transactions MODIFY COLUMN mode ENUM('cod','card','paypal','transfer','midtrans') NOT NULL");
        }
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->string('shipping_courier')->nullable();
            $table->string('shipping_service')->nullable();
            $table->string('shipping_etd')->nullable();
            $table->string('payment_token')->nullable();
            $table->string('payment_redirect_url', 1024)->nullable();
        });
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
            \Illuminate\Support\Facades\DB::statement("UPDATE transactions SET mode='transfer' WHERE mode='midtrans'");
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE transactions MODIFY COLUMN mode ENUM('cod','card','paypal','transfer') NOT NULL");
        }
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_cost', 'shipping_courier', 'shipping_service', 'shipping_etd', 'payment_token', 'payment_redirect_url']);
        });
    }
};
