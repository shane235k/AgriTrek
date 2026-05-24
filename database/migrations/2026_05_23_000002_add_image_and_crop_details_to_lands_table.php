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
        Schema::table('lands', function (Blueprint $table) {
            if (!Schema::hasColumn('lands', 'image_path')) {
                $table->string('image_path')->nullable()->after('survey_number');
            }
            if (!Schema::hasColumn('lands', 'crop_types')) {
                $table->string('crop_types')->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('lands', 'crop_count')) {
                $table->integer('crop_count')->default(1)->after('crop_types');
            }
            if (!Schema::hasColumn('lands', 'exact_crops')) {
                $table->string('exact_crops')->nullable()->after('crop_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lands', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'crop_types', 'crop_count', 'exact_crops']);
        });
    }
};
