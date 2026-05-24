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
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('scheme_inapp')->default(true);
            $table->boolean('scheme_email')->default(true);
            $table->boolean('ndvi_inapp')->default(true);
            $table->boolean('ndvi_email')->default(false);
            $table->boolean('deadline_inapp')->default(true);
            $table->boolean('deadline_email')->default(true);
            $table->boolean('document_inapp')->default(true);
            $table->boolean('document_email')->default(false);
            $table->boolean('system_inapp')->default(true);
            $table->boolean('system_email')->default(false);
            $table->string('digest_frequency')->default('instant');
            $table->string('alert_email')->nullable();
            $table->time('quiet_from')->nullable();
            $table->time('quiet_to')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
