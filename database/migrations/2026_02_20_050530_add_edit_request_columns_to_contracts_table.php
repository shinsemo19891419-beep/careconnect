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
        Schema::table('contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('edit_request_by')->nullable()->after('status');
            $table->timestamp('edit_request_at')->nullable()->after('edit_request_by');
            $table->enum('edit_request_status', ['pending', 'rejected'])->nullable()->after('edit_request_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['edit_request_by', 'edit_request_at', 'edit_request_status']);
        });
    }
};
