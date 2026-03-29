<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('nurse_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('assignment_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('rating')->unsigned(); // 1-5
            $table->text('feedback')->nullable();
            $table->timestamps();

            // Ensure one review per assignment
            $table->unique(['patient_profile_id', 'nurse_profile_id', 'assignment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
