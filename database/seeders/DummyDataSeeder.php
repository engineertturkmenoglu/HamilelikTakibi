<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\HealthLog;
use App\Models\Note;
use App\Models\Pregnancy;
use App\Models\PregnancyChecklistCompletion;
use App\Models\PregnancyChecklistItem;
use App\Models\Reminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Ayşe Yılmaz',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Aktif hamilelik - 15. hafta
        $lastPeriod = Carbon::today()->subWeeks(15);
        $pregnancy = Pregnancy::updateOrCreate(
            ['user_id' => $user->id, 'status' => 'active'],
            [
                'due_date' => $lastPeriod->copy()->addWeeks(40),
                'last_period_date' => $lastPeriod,
                'conception_date' => $lastPeriod->copy()->addDays(14),
                'baby_name' => 'Bebek',
                'status' => 'active',
                'notes' => 'İlk hamilelik. Her şey yolunda gidiyor.',
            ]
        );

        // Randevular
        $appointments = [
            ['Ultrason', Carbon::today()->addDays(3)->setTime(10, 0), 'Dr. Fatma Demir', 'Özel Hastane A'],
            ['Kontrol', Carbon::today()->addDays(14)->setTime(14, 30), 'Dr. Fatma Demir', null],
            ['İkili test sonucu', Carbon::today()->addDays(21)->setTime(9, 0), null, 'Lab'],
            ['Detaylı ultrason (20. hafta)', Carbon::today()->addWeeks(5)->setTime(11, 0), 'Dr. Fatma Demir', 'Özel Hastane A'],
            ['Şeker yükleme', Carbon::today()->addWeeks(10)->setTime(8, 0), null, 'Lab'],
        ];

        foreach ($appointments as $apt) {
            Appointment::updateOrCreate(
                [
                    'pregnancy_id' => $pregnancy->id,
                    'appointment_date' => $apt[1],
                    'title' => $apt[0],
                ],
                [
                    'doctor_name' => $apt[2],
                    'location' => $apt[3],
                    'status' => 'scheduled',
                    'notes' => 'Randevu notu.',
                ]
            );
        }

        // Tamamlanmış randevular
        Appointment::updateOrCreate(
            [
                'pregnancy_id' => $pregnancy->id,
                'title' => 'İlk kontrol',
                'appointment_date' => Carbon::today()->subWeeks(10),
            ],
            [
                'doctor_name' => 'Dr. Fatma Demir',
                'status' => 'completed',
                'notes' => 'Hamilelik doğrulandı. Folik asit reçetelendi.',
            ]
        );

        // Sağlık kayıtları - kilo ve tansiyon trendi
        $baseWeight = 62;
        $weeksAgo = [0, 1, 2, 3, 4, 5];
        foreach ($weeksAgo as $w) {
            $date = Carbon::today()->subWeeks($w);
            HealthLog::updateOrCreate(
                [
                    'pregnancy_id' => $pregnancy->id,
                    'log_date' => $date,
                ],
                [
                    'weight' => $baseWeight + ($w * 0.3) + (rand(0, 5) / 10),
                    'blood_pressure_systolic' => 110 + rand(0, 10),
                    'blood_pressure_diastolic' => 70 + rand(0, 5),
                    'symptoms' => $w === 0 ? ['Yorgunluk', 'Hafif mide yanması'] : null,
                    'notes' => $w === 0 ? 'Kendimi iyi hissediyorum.' : null,
                ]
            );
        }

        // Tepe hareketi kaydı (28. hafta sonrası için - 15. haftada örnek olsun diye)
        HealthLog::updateOrCreate(
            [
                'pregnancy_id' => $pregnancy->id,
                'log_date' => Carbon::today()->subDay(),
            ],
            [
                'weight' => 63.2,
                'kick_count' => 12,
                'notes' => 'Bebek hareketleri normal.',
            ]
        );

        // Notlar
        $notes = [
            ['İlk heyecan', Carbon::today()->subWeeks(8), 'Hamile olduğumu öğrendiğim gün. Çok mutluyum!'],
            ['Ultrason anısı', Carbon::today()->subWeeks(6), 'İlk kez bebeğin kalp atışını gördüm. Gözyaşlarına boğuldum.'],
            ['İsim listesi', Carbon::today()->subWeeks(2), 'Kız: Elif, Zeynep, Defne. Erkek: Emre, Arda, Deniz.'],
            ['Alışveriş notu', Carbon::today()->subDays(3), 'Bebek odası için mobilya araştırması yapılacak.'],
            ['Doktor önerileri', Carbon::today(), 'Bol su, yürüyüş, dinlenme. Demir takviyesi devam.'],
        ];

        foreach ($notes as $n) {
            Note::updateOrCreate(
                [
                    'pregnancy_id' => $pregnancy->id,
                    'note_date' => $n[1],
                    'title' => $n[0],
                ],
                ['content' => $n[2]]
            );
        }

        // Checklist tamamlamaları - Trimester 2 için
        $trimester2Items = PregnancyChecklistItem::where('trimester', 2)->limit(4)->pluck('id');
        foreach ($trimester2Items as $itemId) {
            PregnancyChecklistCompletion::updateOrCreate(
                [
                    'pregnancy_id' => $pregnancy->id,
                    'pregnancy_checklist_item_id' => $itemId,
                ],
                ['completed_at' => Carbon::today()->subDays(rand(1, 14))]
            );
        }

        // Trimester 1 tamamlamaları (geçmiş)
        $trimester1Items = PregnancyChecklistItem::where('trimester', 1)->limit(5)->pluck('id');
        foreach ($trimester1Items as $itemId) {
            PregnancyChecklistCompletion::updateOrCreate(
                [
                    'pregnancy_id' => $pregnancy->id,
                    'pregnancy_checklist_item_id' => $itemId,
                ],
                ['completed_at' => Carbon::today()->subWeeks(rand(5, 12))]
            );
        }

        // Hatırlatmalar
        Reminder::updateOrCreate(
            [
                'pregnancy_id' => $pregnancy->id,
                'type' => 'appointment',
                'remind_at' => Carbon::today()->addDays(3)->setTime(9, 0),
            ],
            [
                'title' => 'Ultrason randevusu',
                'message' => 'Yarın saat 10:00\'da ultrason randevunuz var.',
                'is_completed' => false,
            ]
        );

        Reminder::updateOrCreate(
            [
                'pregnancy_id' => $pregnancy->id,
                'type' => 'supplement',
                'remind_at' => Carbon::tomorrow()->setTime(8, 0),
            ],
            [
                'title' => 'Prenatal vitamin',
                'message' => 'Sabah prenatal vitamininizi almayı unutmayın.',
                'is_completed' => false,
            ]
        );

        // Tamamlanmış hamilelik (geçmiş kayıt)
        $oldPregnancy = Pregnancy::updateOrCreate(
            [
                'user_id' => $user->id,
                'due_date' => Carbon::today()->subMonths(24),
            ],
            [
                'last_period_date' => Carbon::today()->subMonths(24)->subWeeks(40),
                'baby_name' => 'Elif',
                'status' => 'completed',
                'notes' => 'İlk çocuğum. Sağlıklı doğdu.',
            ]
        );

        $this->command->info('Dummy veriler eklendi. test@example.com / password ile giriş yapın.');
    }
}
