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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // e.g., 'login', 'deposit', 'withdrawal', 'security'
            $table->string('action'); // e.g., 'Login Successful', 'Password Changed'
            $table->string('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            // For visual consistency with existing UI
            $table->string('icon')->default('activity'); 
            $table->string('color')->default('text-gray-400');
            $table->string('bg_color')->default('bg-gray-400/10');
            
            // Transaction meta (optional)
            $table->string('amount_display')->nullable(); // e.g. "+$500.00"
            $table->string('amount_sub_display')->nullable(); // e.g. "500 USDT"
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
