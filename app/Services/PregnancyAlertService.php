<?php

namespace App\Services;

use App\Models\HealthLog;
use App\Models\Pregnancy;
use Illuminate\Support\Collection;

class PregnancyAlertService
{
    /**
     * Sağlık verilerine göre uyarıları analiz et
     */
    public function analyzeHealth(Pregnancy $pregnancy): Collection
    {
        $alerts = collect();
        $logs = $pregnancy->healthLogs()->orderByDesc('log_date')->take(10)->get();

        // Tansiyon analizi - Preeklampsi uyarısı (140/90 üzeri)
        foreach ($logs as $log) {
            if ($log->blood_pressure_systolic && $log->blood_pressure_systolic >= 140) {
                $alerts->push([
                    'type' => 'critical',
                    'icon' => '⚠️',
                    'title' => 'Yüksek Tansiyon Uyarısı',
                    'message' => $log->log_date->format('d.m.Y') . ' kaydınızda tansiyon ' . $log->blood_pressure_systolic . '/' . ($log->blood_pressure_diastolic ?? '-') . ' olarak görünüyor. 140/90 üzeri tansiyon preeklampsi belirtisi olabilir. Doktorunuza başvurun.',
                ]);
                break;
            }
            if ($log->blood_pressure_diastolic && $log->blood_pressure_diastolic >= 90) {
                $alerts->push([
                    'type' => 'critical',
                    'icon' => '⚠️',
                    'title' => 'Yüksek Tansiyon Uyarısı',
                    'message' => 'Küçük tansiyon değeriniz yüksek. Doktorunuza danışın.',
                ]);
                break;
            }
        }

        // Kilo trendi - Hızlı kilo artışı (1 haftada 1.5 kg üzeri)
        if ($logs->count() >= 2) {
            $recent = $logs->first();
            $previous = $logs->get(1);
            if ($recent->weight && $previous->weight) {
                $daysDiff = $recent->log_date->diffInDays($previous->log_date);
                $weightDiff = $recent->weight - $previous->weight;
                if ($daysDiff > 0 && ($weightDiff / $daysDiff) * 7 > 1.5) {
                    $alerts->push([
                        'type' => 'warning',
                        'icon' => '📊',
                        'title' => 'Hızlı Kilo Artışı',
                        'message' => 'Son haftalarda kilo artışınız hızlı görünüyor. Hamilelikte haftalık 0.5-1 kg artış normaldir. Doktorunuza danışın.',
                    ]);
                }
            }
        }

        // Haftalık kilo ve tansiyon kaydı hatırlatması
        $lastWeekLog = $pregnancy->healthLogs()
            ->where('log_date', '>=', now()->subDays(7))
            ->orderByDesc('log_date')
            ->first();

        if (! $lastWeekLog) {
            $lastEverLog = $pregnancy->healthLogs()->orderByDesc('log_date')->first();
            $daysAgo = $lastEverLog ? now()->diffInDays($lastEverLog->log_date) : 999;
            $alerts->push([
                'type' => 'info',
                'icon' => '📋',
                'title' => 'Haftalık Sağlık Kaydı',
                'message' => 'Bu hafta kilo ve tansiyon kaydı eklemeniz önerilir. ' . ($lastEverLog ? "Son kaydınız {$daysAgo} gün önce." : 'Henüz kayıt eklemediniz.'),
            ]);
        } elseif (! $lastWeekLog->weight && ! $lastWeekLog->blood_pressure_systolic) {
            $alerts->push([
                'type' => 'info',
                'icon' => '📋',
                'title' => 'Haftalık Sağlık Kaydı',
                'message' => 'Son kaydınızda kilo veya tansiyon bilgisi eksik. Hamilelik takibi için haftalık kilo ve tansiyon girişi önemlidir.',
            ]);
        }

        // Bebek tepe hareketleri - 28. hafta sonrası önemli
        if ($pregnancy->current_week >= 28) {
            $todayLog = $pregnancy->healthLogs()->whereDate('log_date', today())->first();
            if (! $todayLog || ! $todayLog->kick_count) {
                $alerts->push([
                    'type' => 'info',
                    'icon' => '👶',
                    'title' => 'Tepe Hareketi Takibi',
                    'message' => '28. haftadan itibaren günde en az 10 bebek hareketi saymanız önerilir. Bugün için kayıt eklediniz mi?',
                ]);
            }
        }

        return $alerts->unique(fn ($a) => $a['title']);
    }

    /**
     * Genel acil durum uyarıları (her zaman göster)
     */
    public static function getEmergencyWarnings(): array
    {
        return [
            [
                'symptom' => 'Şiddetli karın ağrısı',
                'action' => 'Acil servise gidin veya 112\'yi arayın',
            ],
            [
                'symptom' => 'Vajinal kanama',
                'action' => 'Derhal doktorunuza başvurun veya acile gidin',
            ],
            [
                'symptom' => 'Bebeğin hareketlerinde belirgin azalma (28. hafta sonrası)',
                'action' => '2 saat içinde 10 hareket hissetmezseniz doktora gidin',
            ],
            [
                'symptom' => 'Sürekli baş ağrısı + görme bulanıklığı',
                'action' => 'Preeklampsi belirtisi olabilir, acil başvurun',
            ],
            [
                'symptom' => 'Suyunuzun gelmesi',
                'action' => 'Doğum başlayabilir, hastaneye gidin',
            ],
            [
                'symptom' => 'Sık ve düzenli kasılmalar (37. hafta öncesi)',
                'action' => 'Erken doğum riski, hemen hastaneye gidin',
            ],
        ];
    }
}
