<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancy_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('trimester'); // 1, 2, 3
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable(); // medical, preparation, shopping, etc.
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('pregnancy_checklist_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregnancy_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('pregnancy_checklist_item_id');
            $table->foreign('pregnancy_checklist_item_id', 'preg_check_item_fk')->references('id')->on('pregnancy_checklist_items')->cascadeOnDelete();
            $table->date('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['pregnancy_id', 'pregnancy_checklist_item_id'], 'preg_check_complete_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancy_checklist_completions');
        Schema::dropIfExists('pregnancy_checklist_items');
    }
};
