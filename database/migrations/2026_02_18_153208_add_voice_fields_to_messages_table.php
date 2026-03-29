<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('type')->default('text')->after('message');
            $table->string('voice_path')->nullable()->after('type');
            $table->integer('voice_duration')->nullable()->after('voice_path');
            $table->text('message')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['type', 'voice_path', 'voice_duration']);
            $table->text('message')->nullable(false)->change();
        });
    }
};
