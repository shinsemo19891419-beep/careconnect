<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('logged_by_user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('log_timestamp')->useCurrent();
            $table->integer('bp_systolic')->nullable();
            $table->integer('bp_diastolic')->nullable();
            $table->integer('blood_sugar_value')->nullable();
            $table->enum('blood_sugar_type', ['fasting', 'post_meal', 'random'])->nullable();
            $table->decimal('oxygen_saturation', 5, 2)->nullable();
            $table->integer('pulse_rate')->nullable();
            $table->decimal('body_temperature', 4, 1)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
