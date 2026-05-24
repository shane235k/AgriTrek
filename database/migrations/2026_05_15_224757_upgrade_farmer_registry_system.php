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
        // Upgrade farmers table
        Schema::table('farmers', function (Blueprint $table) {
            if (!Schema::hasColumn('farmers', 'unique_farmer_id')) {
                $table->string('unique_farmer_id')->unique()->after('id')->nullable();
            }
            if (Schema::hasColumn('farmers', 'name')) {
                $table->renameColumn('name', 'full_name');
            }
            if (!Schema::hasColumn('farmers', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('farmers', 'gender')) {
                $table->string('gender')->nullable()->after('email');
            }
            if (!Schema::hasColumn('farmers', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('gender');
            }
            if (Schema::hasColumn('farmers', 'aadhar_number')) {
                $table->renameColumn('aadhar_number', 'aadhaar_number');
            }
            if (!Schema::hasColumn('farmers', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('aadhaar_number');
            }
            if (!Schema::hasColumn('farmers', 'farming_experience')) {
                $table->integer('farming_experience')->nullable()->after('pincode');
            }
            if (!Schema::hasColumn('farmers', 'primary_crop')) {
                $table->string('primary_crop')->nullable()->after('farming_experience');
            }
            if (!Schema::hasColumn('farmers', 'farming_type')) {
                $table->string('farming_type')->nullable()->after('primary_crop');
            }
            if (!Schema::hasColumn('farmers', 'annual_income')) {
                $table->decimal('annual_income', 15, 2)->nullable()->after('farming_type');
            }
            if (!Schema::hasColumn('farmers', 'registration_status')) {
                $table->string('registration_status')->default('pending')->after('annual_income');
            }
            if (!Schema::hasColumn('farmers', 'verification_status')) {
                $table->string('verification_status')->default('unverified')->after('registration_status');
            }
            if (!Schema::hasColumn('farmers', 'sustainability_score')) {
                $table->integer('sustainability_score')->default(0)->after('verification_status');
            }
        });

        // Create farmer_documents table
        Schema::create('farmer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->onDelete('cascade');
            $table->string('document_type');
            $table->string('document_path');
            $table->date('expiry_date')->nullable();
            $table->string('verification_status')->default('pending');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });

        // Create farmer_activity_logs table
        Schema::create('farmer_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained()->onDelete('cascade');
            $table->string('activity');
            $table->string('ip_address')->nullable();
            $table->text('device_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_activity_logs');
        Schema::dropIfExists('farmer_documents');
        
        Schema::table('farmers', function (Blueprint $table) {
            // Reverting columns would require more complex logic, usually we just drop the table in a full rollback
            // But here we'll just remove the new columns if needed.
        });
    }
};
