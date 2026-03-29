<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('health_records', function (Blueprint $table) {
            // Clinical Assessments
            $table->integer('respiratory_rate')->nullable()->after('weight');
            $table->integer('pain_level')->nullable()->after('respiratory_rate');
            $table->string('pain_location')->nullable()->after('pain_level');
            $table->enum('mobility_status', ['independent', 'assisted', 'limited', 'immobile'])->nullable()->after('pain_location');
            $table->integer('mobility_distance')->nullable()->after('mobility_status');

            // Daily Wellness
            $table->decimal('sleep_hours', 3, 1)->nullable()->after('mobility_distance');
            $table->enum('sleep_quality', ['excellent', 'good', 'fair', 'poor'])->nullable()->after('sleep_hours');
            $table->integer('nutrition_calories')->nullable()->after('sleep_quality');
            $table->decimal('nutrition_hydration', 3, 1)->nullable()->after('nutrition_calories');
        });
    }

    public function down(): void
    {
        Schema::table('health_records', function (Blueprint $table) {
            $table->dropColumn([
                'respiratory_rate',
                'pain_level',
                'pain_location',
                'mobility_status',
                'mobility_distance',
                'sleep_hours',
                'sleep_quality',
                'nutrition_calories',
                'nutrition_hydration',
            ]);
        });
    }
};
