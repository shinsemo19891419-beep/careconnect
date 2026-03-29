<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop in reverse FK order
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('nurse_wallets');
        Schema::dropIfExists('payments');
    }

    public function down(): void
    {
        // No restore — payment system has been intentionally removed
    }
};
