<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false)->after('notes');
            $table->decimal('agreed_rate_per_day', 10, 2)->nullable()->after('is_paid');
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['is_paid', 'agreed_rate_per_day']);
        });
    }
};
