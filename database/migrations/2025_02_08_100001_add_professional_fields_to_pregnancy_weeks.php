<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pregnancy_weeks', function (Blueprint $table) {
            $table->text('warnings')->nullable()->after('tips'); // Acil durum uyarıları
            $table->text('when_to_call_doctor')->nullable()->after('warnings'); // Doktora ne zaman başvurulmalı
            $table->text('avoid_list')->nullable()->after('when_to_call_doctor'); // Kaçınılması gerekenler
            $table->text('nutrition_tips')->nullable()->after('avoid_list'); // Beslenme önerileri
            $table->text('symptoms')->nullable()->after('nutrition_tips'); // Bu hafta beklenen semptomlar
        });
    }

    public function down(): void
    {
        Schema::table('pregnancy_weeks', function (Blueprint $table) {
            $table->dropColumn(['warnings', 'when_to_call_doctor', 'avoid_list', 'nutrition_tips', 'symptoms']);
        });
    }
};
