<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qc_diameter', function (Blueprint $table) {
            $table->id();
            $table->integer('meter_ke');
            $table->decimal('diameter_mm', 4, 2);
            $table->decimal('suhu_nozzle', 6, 2);
            $table->string('status_qc', 30);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qc_diameter');
    }
};