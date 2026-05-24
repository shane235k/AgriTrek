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
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('related_type')->nullable()->after('message'); // farmer|scheme|land
            $table->unsignedBigInteger('related_id')->nullable()->after('related_type');
            $table->string('url')->nullable()->after('related_id');
            $table->timestamp('read_at')->nullable()->after('read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['related_type', 'related_id', 'url', 'read_at']);
        });
    }
};
