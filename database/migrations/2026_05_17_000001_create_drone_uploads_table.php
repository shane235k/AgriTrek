<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_drone_uploads_table
 * Syllabus: Migrations, Models
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drone_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->onDelete('cascade');
            $table->foreignId('land_id')->constrained()->onDelete('cascade');
            $table->string('file_path');
            $table->string('file_type')->default('image'); // image | video
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size')->nullable(); // bytes
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'processing', 'analyzed', 'failed'])->default('pending');
            $table->timestamp('upload_date')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drone_uploads');
    }
};
