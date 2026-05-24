<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_trajectory_clusters_table
 * Syllabus: Migrations, Eloquent ORM, Models
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajectory_clusters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detected_object_id')->nullable()->constrained()->onDelete('set null');
            $table->string('object_type')->nullable();
            $table->json('trajectory_path');  // Array of [lat, lng, timestamp] points
            $table->decimal('speed', 8, 2)->nullable(); // km/h
            $table->string('direction')->nullable(); // N, NE, E, SE, S, SW, W, NW
            $table->integer('cluster_id')->nullable(); // Cluster group number
            $table->enum('cluster_type', [
                'Pest Hotspot', 'Irrigation Hotspot',
                'Repeated Tractor Route', 'Animal Intrusion Zone', 'Unknown'
            ])->default('Unknown');
            $table->decimal('center_lat', 10, 7)->nullable();
            $table->decimal('center_lng', 10, 7)->nullable();
            $table->integer('point_count')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajectory_clusters');
    }
};
