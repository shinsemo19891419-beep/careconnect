<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // MySQL: modify enum to include auto_resp
        DB::statement("ALTER TABLE sos_alerts MODIFY trigger_type ENUM('manual','auto_bp','auto_sugar','auto_spo2','auto_resp') NOT NULL DEFAULT 'manual'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE sos_alerts MODIFY trigger_type ENUM('manual','auto_bp','auto_sugar','auto_spo2') NOT NULL DEFAULT 'manual'");
    }
};
