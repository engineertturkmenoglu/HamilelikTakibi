<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // appointment, weekly_tip, supplement, kick_count, test
            $table->string('title');
            $table->text('message')->nullable();
            $table->dateTime('remind_at');
            $table->boolean('is_completed')->default(false);
            $table->foreignId('related_id')->nullable(); // appointment_id etc
            $table->string('related_type')->nullable();
            $table->timestamps();

            $table->index(['pregnancy_id', 'remind_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
