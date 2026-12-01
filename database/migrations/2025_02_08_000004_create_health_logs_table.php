<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');
            $table->decimal('weight', 5, 2)->nullable(); // kg
            $table->unsignedSmallInteger('blood_pressure_systolic')->nullable();
            $table->unsignedSmallInteger('blood_pressure_diastolic')->nullable();
            $table->json('symptoms')->nullable(); // ["bulantı", "yorgunluk"]
            $table->unsignedInteger('kick_count')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['pregnancy_id', 'log_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_logs');
    }
};
