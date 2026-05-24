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
            $table->string('parcel_id')->nullable()->after('khasra_number');
            $table->string('status')->default('active')->after('land_type');
            $table->string('primary_crop')->nullable()->after('status');
            $table->decimal('ndvi_score', 5, 2)->default(0.00)->after('primary_crop');
            $table->boolean('ndvi_alerted')->default(false)->after('ndvi_score');
            $table->date('document_expiry')->nullable()->after('ndvi_alerted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lands', function (Blueprint $table) {
            $table->dropColumn(['parcel_id', 'status', 'primary_crop', 'ndvi_score', 'ndvi_alerted', 'document_expiry']);
        });
    }
};
