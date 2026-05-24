<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: enhance_beneficiary_schemes_table
 * Adds: eligibility_criteria, subsidy_amount, last_date
 * Syllabus: Migrations
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiary_schemes', function (Blueprint $table) {
            if (!Schema::hasColumn('beneficiary_schemes', 'eligibility_criteria')) {
                $table->text('eligibility_criteria')->nullable()->after('description');
            }
            if (!Schema::hasColumn('beneficiary_schemes', 'subsidy_amount')) {
                $table->decimal('subsidy_amount', 15, 2)->nullable()->after('amount');
            }
            if (!Schema::hasColumn('beneficiary_schemes', 'last_date')) {
                $table->date('last_date')->nullable()->after('subsidy_amount');
            }
            if (!Schema::hasColumn('beneficiary_schemes', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('last_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beneficiary_schemes', function (Blueprint $table) {
            $table->dropColumnIfExists(['eligibility_criteria', 'subsidy_amount', 'last_date', 'is_active']);
        });
    }
};
