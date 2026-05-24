<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_logs', function (Blueprint $table) {
            $table->id();
            $table->string('district')->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('temperature', 5, 2)->nullable();
            $table->decimal('humidity', 5, 2)->nullable();
            $table->decimal('rainfall', 8, 2)->default(0);
            $table->decimal('rain_probability', 5, 2)->nullable();
            $table->decimal('uv_index', 4, 2)->nullable();
            $table->decimal('wind_speed', 6, 2)->nullable();
            $table->decimal('pressure', 7, 2)->nullable();
            $table->integer('cloud_coverage')->nullable();
            $table->string('weather_condition')->nullable();
            $table->string('weather_icon')->nullable();
            $table->timestamp('sunrise_at')->nullable();
            $table->timestamp('sunset_at')->nullable();
            $table->string('risk_level')->default('low');
            $table->decimal('crop_risk_score', 5, 2)->nullable();
            $table->json('forecast_data')->nullable();
            $table->json('ai_insights')->nullable();
            $table->timestamp('recorded_at')->useCurrent()->index();
            $table->timestamps();

            $table->index(['district', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_logs');
    }
};
