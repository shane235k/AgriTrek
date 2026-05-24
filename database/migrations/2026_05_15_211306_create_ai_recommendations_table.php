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
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('land_id')->nullable()->constrained()->onDelete('set null');
            $table->string('crop_type');
            $table->string('soil_type');
            $table->string('season');
            $table->string('district');
            $table->decimal('ndvi_score', 3, 2);
            $table->string('severity');
            $table->text('problem_description');
            $table->text('ai_response');
            $table->text('diagnosis')->nullable();
            $table->text('immediate_action')->nullable();
            $table->text('fertilizer_advice')->nullable();
            $table->text('yield_impact')->nullable();
            $table->integer('user_rating')->nullable();
            $table->string('status')->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
    }
};
