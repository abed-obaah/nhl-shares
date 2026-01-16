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
        Schema::create('broadcasts', function (Blueprint $column) {
            $column->id();
            $column->string('subject');
            $column->text('content');
            $column->string('type')->default('announcement'); // announcement, update, promotion, alert, newsletter
            $column->string('priority')->default('normal'); // normal, high, urgent
            $column->string('recipients_type')->default('all'); // all, verified, team, custom
            $column->json('recipients_filter')->nullable();
            $column->string('status')->default('draft'); // draft, scheduled, sending, sent, failed
            $column->timestamp('scheduled_at')->nullable();
            $column->timestamp('sent_at')->nullable();
            $column->integer('delivered_count')->default(0);
            $column->integer('opened_count')->default(0);
            $column->integer('clicked_count')->default(0);
            $column->integer('bounced_count')->default(0);
            $column->foreignId('user_id')->constrained()->onDelete('cascade'); // Admin who created it
            $column->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broadcasts');
    }
};
