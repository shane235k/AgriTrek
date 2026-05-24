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
        Schema::create('disease_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('land_id')->nullable()->constrained()->onDelete('set null');
            $table->string('crop_type');
            $table->decimal('ndvi_score', 4, 2);
            $table->decimal('humidity', 5, 2);
            $table->decimal('temperature', 5, 2);
            $table->decimal('rainfall', 8, 2);
            $table->string('soil_type');
            $table->string('predicted_disease')->nullable();
            $table->decimal('outbreak_probability', 5, 2);
            $table->string('pest_risk_level');
            $table->string('severity_level');
            $table->text('ai_recommendation')->nullable();
            $table->text('prevention_steps')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disease_predictions');
    }
};
