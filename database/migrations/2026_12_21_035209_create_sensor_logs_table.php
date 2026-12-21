<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_log', function (Blueprint $table) {
            $table->id();
            $table->decimal('suhu_1', 6, 2);
            $table->decimal('suhu_2', 6, 2);
            $table->decimal('volt', 6, 2);
            $table->decimal('ampere', 6, 3);
            $table->decimal('watt', 7, 2);
            $table->decimal('wh_siklus', 8, 3);
            $table->decimal('kwh_total', 9, 5);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_log');
    }
};