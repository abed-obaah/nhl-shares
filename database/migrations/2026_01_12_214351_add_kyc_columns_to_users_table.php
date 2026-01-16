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
        Schema::table('users', function (Blueprint $table) {
            $table->string('kyc_status')->nullable()->index(); // null, 'pending', 'approved', 'rejected'
            $table->string('kyc_document_path')->nullable();
            $table->text('kyc_notes')->nullable();
            $table->timestamp('kyc_submitted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['kyc_status', 'kyc_document_path', 'kyc_notes', 'kyc_submitted_at']);
        });
    }
};
