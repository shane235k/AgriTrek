<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('alert_type')->index();
            $table->string('severity')->default('medium');
            $table->string('district')->index();
            $table->text('alert_message');
            $table->string('alert_status')->default('active');
            $table->json('metadata')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['alert_status', 'district']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_alerts');
    }
};
