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
        Schema::table('nurse_profiles', function (Blueprint $table) {
            $table->string('full_name', 100)->after('user_id')->nullable();
            $table->string('phone_number', 20)->after('full_name')->nullable();
            $table->string('profile_picture')->after('phone_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nurse_profiles', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'phone_number', 'profile_picture']);
        });
    }
};
