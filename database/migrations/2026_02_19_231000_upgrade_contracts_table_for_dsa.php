<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Step 1: Update status enum to include new DSA states
        DB::statement("ALTER TABLE contracts MODIFY COLUMN status ENUM('draft', 'pending_signature', 'signed', 'declined', 'nurse_signed', 'fully_signed') DEFAULT 'draft'");

        // Step 2: Add new DSA columns (only if they don't already exist)
        if (!Schema::hasColumn('contracts', 'agreement_uid')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->string('agreement_uid')->nullable()->unique()->after('id');
                $table->json('scope_of_work')->nullable()->after('special_terms');
                $table->decimal('negotiated_rate', 10, 2)->nullable()->after('scope_of_work');
                $table->string('rate_period')->default('hourly')->after('negotiated_rate');
                $table->json('shift_schedule')->nullable()->after('rate_period');
                $table->json('standard_clauses')->nullable()->after('shift_schedule');
                $table->text('custom_clauses')->nullable()->after('standard_clauses');
                $table->string('nurse_ip')->nullable()->after('patient_signature_date');
                $table->string('patient_ip')->nullable()->after('nurse_ip');
            });
        }
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn([
                'agreement_uid',
                'scope_of_work',
                'negotiated_rate',
                'rate_period',
                'shift_schedule',
                'standard_clauses',
                'custom_clauses',
                'nurse_ip',
                'patient_ip',
            ]);
        });

        DB::statement("ALTER TABLE contracts MODIFY COLUMN status ENUM('draft', 'pending_signature', 'signed', 'declined') DEFAULT 'draft'");
    }
};
