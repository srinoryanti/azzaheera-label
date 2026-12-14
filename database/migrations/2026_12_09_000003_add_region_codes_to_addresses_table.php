<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->string('province_code', 10)->nullable();
            $table->string('regency_code', 10)->nullable();
            $table->string('district_code', 15)->nullable();
            $table->string('village_code', 20)->nullable();
            $table->string('village_name', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('addresses', fn (Blueprint $table) => $table->dropColumn(['province_code', 'regency_code', 'district_code', 'village_code', 'village_name']));
    }
};
