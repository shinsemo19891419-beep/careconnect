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
        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('patient_full_name', 50)->nullable();
            $table->string('relationship_to_patient', 50)->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('primary_need_category', 100);
            $table->text('current_medications')->nullable();
            $table->text('allergies')->nullable();
            $table->string('primary_physician_name')->nullable();
            $table->string('primary_physician_contact', 50)->nullable();
            $table->text('recent_hospitalizations')->nullable();
            $table->enum('urgency_level', ['immediate', 'urgent', 'planning']);
            $table->date('planned_start_date')->nullable();
            $table->string('primary_language', 50);
            $table->boolean('needs_translator')->default(false);
            $table->boolean('needs_sign_language')->default(false);
            $table->text('other_comm_needs')->nullable();
            $table->enum('medication_assistance_level', [
                'self_managed',
                'reminders_only',
                'assistance_organization',
                'full_administration'
            ]);
            $table->text('medication_details')->nullable();
            $table->enum('mobility_level', [
                'independent',
                'cane_walker',
                'wheelchair',
                'bed_bound'
            ]);
            $table->json('mobility_assistance_needs')->nullable();
            $table->enum('service_type', [
                'live_in',
                'full_time',
                'part_time',
                'shift_based'
            ]);
            $table->integer('part_time_hours_per_day')->nullable();
            $table->json('shift_preferences')->nullable();
            $table->string('address_line');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('postal_code', 20);
            $table->string('residence_type', 100)->nullable();
            $table->boolean('parking_available')->nullable();
            $table->boolean('elevator_access')->nullable();
            $table->decimal('budget_min_rate', 10, 2)->nullable();
            $table->decimal('budget_max_rate', 10, 2)->nullable();
            $table->enum('budget_rate_period', ['hour', 'day', 'week', 'month']);
            $table->enum('nurse_gender_preference', [
                'no_preference',
                'female',
                'male'
            ])->default('no_preference');
            $table->enum('nurse_driver_license_pref', [
                'required',
                'preferred',
                'not_needed'
            ])->default('not_needed');
            $table->unsignedBigInteger('qualification_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->json('emergency_contacts')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_profiles');
    }
};
