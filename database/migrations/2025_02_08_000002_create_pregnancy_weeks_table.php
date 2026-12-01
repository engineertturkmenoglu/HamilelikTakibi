<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancy_weeks', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('week_number');
            $table->string('title');
            $table->text('baby_description');
            $table->text('mother_changes')->nullable();
            $table->text('tips')->nullable();
            $table->string('baby_size')->nullable(); // e.g. "Bir susam tanesi kadar"
            $table->string('baby_weight')->nullable();
            $table->timestamps();

            $table->unique('week_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancy_weeks');
    }
};
