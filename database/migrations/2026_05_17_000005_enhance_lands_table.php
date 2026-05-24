<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: enhance_lands_table
 * Adds missing fields: soil_type, irrigation_type, current_crop, survey_number, ownership_doc
 * Syllabus: Migrations
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lands', function (Blueprint $table) {
            if (!Schema::hasColumn('lands', 'survey_number')) {
                $table->string('survey_number')->nullable()->after('id');
            }
            if (!Schema::hasColumn('lands', 'soil_type')) {
                $table->string('soil_type')->nullable()->after('land_type');
            }
            if (!Schema::hasColumn('lands', 'irrigation_type')) {
                $table->string('irrigation_type')->nullable()->after('soil_type');
            }
            if (!Schema::hasColumn('lands', 'current_crop')) {
                $table->string('current_crop')->nullable()->after('irrigation_type');
            }
            if (!Schema::hasColumn('lands', 'ownership_document')) {
                $table->string('ownership_document')->nullable()->after('current_crop');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lands', function (Blueprint $table) {
            $table->dropColumnIfExists(['survey_number', 'soil_type', 'irrigation_type', 'current_crop', 'ownership_document']);
        });
    }
};
