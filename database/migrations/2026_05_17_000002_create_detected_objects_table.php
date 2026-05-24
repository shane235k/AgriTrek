<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_detected_objects_table
 * Syllabus: Migrations, Eloquent ORM, Models
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detected_objects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drone_upload_id')->constrained()->onDelete('cascade');
            $table->enum('object_type', [
                'Crop Zone', 'Pest Area', 'Waterlogged Area',
                'Dry Patch', 'Tractor', 'Animal', 'Worker'
            ]);
            $table->decimal('confidence_score', 5, 2)->default(0.00); // 0.00 - 100.00
            $table->decimal('coord_x', 10, 6)->nullable(); // Bounding box X
            $table->decimal('coord_y', 10, 6)->nullable(); // Bounding box Y
            $table->decimal('width', 10, 6)->nullable();
            $table->decimal('height', 10, 6)->nullable();
            $table->json('metadata')->nullable(); // Additional detection data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detected_objects');
    }
};
