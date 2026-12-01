<?php

namespace Database\Seeders;

use App\Models\PregnancyMilestone;
use Illuminate\Database\Seeder;

class PregnancyMilestoneSeeder extends Seeder
{
    public function run(): void
    {
        $milestones = [
            ['week_number' => 6, 'title' => 'İlk kalp atışları', 'description' => 'Ultrasonla bebeğin kalp atışları görülebilir.', 'type' => 'scan', 'is_critical' => false, 'sort_order' => 1],
            ['week_number' => 8, 'title' => 'İlk ultrason', 'description' => 'Bebek boyutu ve gelişimi kontrol edilir.', 'type' => 'scan', 'is_critical' => true, 'sort_order' => 2],
            ['week_number' => 11, 'title' => 'İkili test', 'description' => 'Down sendromu ve diğer kromozom anomalileri taraması.', 'type' => 'test', 'is_critical' => true, 'sort_order' => 3],
            ['week_number' => 12, 'title' => 'Ense kalınlığı ölçümü', 'description' => 'NT taraması ile risk değerlendirmesi.', 'type' => 'scan', 'is_critical' => true, 'sort_order' => 4],
            ['week_number' => 16, 'title' => 'Üçlü/Dörtlü test', 'description' => 'Genetik tarama testleri.', 'type' => 'test', 'is_critical' => false, 'sort_order' => 5],
            ['week_number' => 20, 'title' => 'Detaylı ultrason (Anatomik tarama)', 'description' => 'Tüm organlar detaylı incelenir. Cinsiyet belirlenebilir.', 'type' => 'scan', 'is_critical' => true, 'sort_order' => 6],
            ['week_number' => 24, 'title' => 'Şeker yükleme testi', 'description' => 'Gestasyonel diyabet taraması. 50-75g glukoz testi.', 'type' => 'test', 'is_critical' => true, 'sort_order' => 7],
            ['week_number' => 28, 'title' => 'Tepe hareketi takibine başlayın', 'description' => 'Günde en az 10 bebek hareketi sayın.', 'type' => 'important', 'is_critical' => true, 'sort_order' => 8],
            ['week_number' => 32, 'title' => 'Büyüme ultrasonu', 'description' => 'Bebek büyümesi ve amniyon sıvısı kontrolü.', 'type' => 'scan', 'is_critical' => false, 'sort_order' => 9],
            ['week_number' => 35, 'title' => 'GBS (Group B Strep) testi', 'description' => 'Doğum kanalı kültürü. Pozitifse doğumda antibiyotik gerekir.', 'type' => 'test', 'is_critical' => true, 'sort_order' => 10],
            ['week_number' => 36, 'title' => 'Haftalık kontroller başlar', 'description' => '37. haftaya kadar haftalık NST ve muayene.', 'type' => 'important', 'is_critical' => true, 'sort_order' => 11],
            ['week_number' => 37, 'title' => 'Tam süre (Term)', 'description' => 'Bebek artık dünyaya gelmeye hazır kabul edilir.', 'type' => 'important', 'is_critical' => false, 'sort_order' => 12],
            ['week_number' => 40, 'title' => 'Tahmini doğum tarihi', 'description' => 'Doğum her an başlayabilir. Kasılmaları takip edin.', 'type' => 'important', 'is_critical' => false, 'sort_order' => 13],
        ];

        foreach ($milestones as $m) {
            PregnancyMilestone::updateOrCreate(
                ['week_number' => $m['week_number'], 'title' => $m['title']],
                $m
            );
        }
    }
}
