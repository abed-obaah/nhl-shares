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
        Schema::table('user_settings', function (Blueprint $table) {
            $table->boolean('email_notifications')->default(true)->after('withdrawal_email_confirmation');
            $table->boolean('push_notifications')->default(true)->after('email_notifications');
            $table->boolean('market_alerts')->default(true)->after('push_notifications');
            $table->boolean('transaction_updates')->default(true)->after('market_alerts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn([
                'email_notifications',
                'push_notifications',
                'market_alerts',
                'transaction_updates'
            ]);
        });
    }
};
