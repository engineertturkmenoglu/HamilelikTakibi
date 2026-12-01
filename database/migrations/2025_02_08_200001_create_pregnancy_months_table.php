<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancy_months', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month_number'); // 1-9
            $table->string('title');
            $table->string('week_range'); // "1-4" or "5-8"
            $table->text('summary');
            $table->text('baby_development');
            $table->text('mother_changes');
            $table->text('recommendations');
            $table->text('tests_and_scans')->nullable();
            $table->text('nutrition_focus')->nullable();
            $table->text('avoid_list')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique('month_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancy_months');
    }
};
