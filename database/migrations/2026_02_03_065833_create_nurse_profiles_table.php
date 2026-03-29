<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nurse_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('profile_headline', 100)->nullable();
            $table->text('written_bio')->nullable();
            $table->string('video_introduction_url')->nullable();
            $table->json('education_history')->nullable();
            $table->json('credentials_licenses')->nullable();
            $table->json('work_history')->nullable();
            $table->json('specializations')->nullable();
            $table->json('skills_checklist')->nullable();
            $table->json('languages')->nullable();
            $table->enum('availability_start_type', [
                'immediately',
                '2_weeks_notice',
                'custom'
            ])->default('immediately');
            $table->date('custom_start_date')->nullable();
            $table->json('service_type_preferences')->nullable();
            $table->json('availability_schedule')->nullable();
            $table->string('address_line');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('postal_code', 20);
            $table->integer('max_travel_distance')->nullable();
            $table->json('transportation_details')->nullable();
            $table->enum('background_check_status', [
                'not_submitted',
                'pending',
                'clear',
                'rejected'
            ])->default('not_submitted');
            $table->json('references_list')->nullable();
            $table->decimal('base_rate_hourly_min', 10, 2)->nullable();
            $table->decimal('base_rate_hourly_max', 10, 2)->nullable();
            $table->decimal('base_rate_daily_min', 10, 2)->nullable();
            $table->decimal('base_rate_daily_max', 10, 2)->nullable();
            $table->decimal('base_rate_live_in_min', 10, 2)->nullable();
            $table->decimal('base_rate_live_in_max', 10, 2)->nullable();
            $table->json('premium_rates')->nullable();
            $table->json('contract_preferences')->nullable();
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nurse_profiles');
    }
};
