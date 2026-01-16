<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shares', function (Blueprint $table) {
            $table->id();
            $table->string('share_id')->unique();
            $table->string('team_code', 10);
            $table->string('team_name');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('value', 12, 2);
            $table->enum('status', ['active', 'pending', 'frozen'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamp('purchase_date')->nullable();
            $table->timestamp('expiration_date')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('team_code');
            $table->index('status');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shares');
    }
};