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
        Schema::create('land_telemetries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('land_id')->constrained()->cascadeOnDelete();
            $table->integer('nitrogen_level')->default(0);
            $table->integer('phosphorus_level')->default(0);
            $table->integer('potassium_level')->default(0);
            $table->integer('performance_score')->default(0);
            $table->integer('health_score')->default(0);
            $table->integer('moisture_level')->default(0);
            $table->string('pesticide_use')->default('Low');
            $table->date('planting_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('land_telemetries');
    }
};
