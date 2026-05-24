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
        Schema::create('trajectories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('land_id')->constrained('lands')->onDelete('cascade');
            $table->string('drone_id')->nullable();
            $table->string('pilot_name')->nullable();
            $table->dateTime('flight_date');
            $table->integer('duration')->nullable(); // in minutes
            $table->float('altitude')->nullable(); // in meters
            $table->float('speed')->nullable(); // km/h
            $table->string('status')->default('Completed');
            $table->float('ndvi_score')->nullable();
            $table->float('coverage_area')->nullable(); // in ha
            $table->string('weather')->nullable();
            $table->text('notes')->nullable();
            $table->json('images')->nullable();
            $table->string('path_file')->nullable();
            $table->json('trajectory_points')->nullable(); // JSON array of lat/lng pairs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trajectories');
    }
};
