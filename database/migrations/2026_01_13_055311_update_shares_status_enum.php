<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE shares MODIFY COLUMN status ENUM('active', 'pending', 'frozen', 'pending_sale') NOT NULL DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE shares MODIFY COLUMN status ENUM('active', 'pending', 'frozen') NOT NULL DEFAULT 'active'");
    }
};
