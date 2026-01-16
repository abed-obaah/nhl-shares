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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('login_notifications')->default(true);
            $table->boolean('withdrawal_email_confirmation')->default(true);
            $table->boolean('api_access_enabled')->default(false);
            $table->boolean('session_timeout_enabled')->default(true);
            $table->string('language')->default('en');
            $table->string('timezone')->default('UTC');
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
