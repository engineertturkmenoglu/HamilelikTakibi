<?php

namespace Database\Seeders;

use App\Models\PregnancyMonth;
use Illuminate\Database\Seeder;

class PregnancyMonthSeeder extends Seeder
{
    public function run(): void
    {
        $months = [
            [
                'month_number' => 1,
                'title' => '1. Ay',
                'week_range' => '1-4',
                'summary' => 'Döllenme, implantasyon ve embriyo gelişimi. Nöral tüp oluşumu.',
                'baby_development' => 'Zigot blastosiste dönüşür, rahime yerleşir. Kalp atışları başlar. Beyin, omurilik, kalp ve iç organların temelleri atılır.',
                'mother_changes' => 'Adet gecikmesi, hafif lekelenme, yorgunluk, göğüs hassasiyeti, sabah bulantıları başlayabilir.',
                'recommendations' => 'Folik asit 400-800 mcg/gün başlayın. İlk prenatal randevunuzu planlayın. Alkol ve sigaradan kaçının. Dengeli beslenme ve düzenli uyku.',
                'tests_and_scans' => 'Hamilelik testi, ilk prenatal kontrol, kan tahlilleri (kan grubu, Rh, tam kan sayımı, HIV, hepatit, rubella).',
                'nutrition_focus' => 'Folik asit kritik (nöral tüp defekti önleme). B12, demir, kalsiyum. Yeşil yapraklı sebzeler, tahıllar, baklagiller.',
                'avoid_list' => 'Alkol, sigara, kafein fazlası (200mg/gün max), çiğ et, pastörize edilmemiş süt, yüksek cıva içeren balıklar.',
                'sort_order' => 1,
            ],
            [
                'month_number' => 2,
                'title' => '2. Ay',
                'week_range' => '5-8',
                'summary' => 'Organogenez devam eder. Tüm temel organlar oluşur.',
                'baby_development' => 'Yüz özellikleri, parmaklar, kulaklar şekillenir. Kemikler sertleşmeye başlar. İlk hareketler (henüz hissedilmez).',
                'mother_changes' => 'Bulantı ve kusma zirvede. Yorgunluk, sık idrara çıkma. Memeler büyür.',
                'recommendations' => 'Sık küçük öğünler. Zencefil bulantıyı hafifletebilir. İlk ultrason (6-8. hafta). Demir takviyesi doktor önerisiyle.',
                'tests_and_scans' => 'İlk ultrason (kalp atışı, gebelik kesesi).',
                'nutrition_focus' => 'Protein, B6 vitamini (bulantı), demir. Kuru kraker, muz, pirinç.',
                'avoid_list' => 'Retinol (A vitamini yüksek doz), kedi kumu (toksoplazma), ilaç (doktor onayı olmadan).',
                'sort_order' => 2,
            ],
            [
                'month_number' => 3,
                'title' => '3. Ay',
                'week_range' => '9-13',
                'summary' => 'İlk trimester sonu. Fetüs aşaması. Düşük riski azalır.',
                'baby_development' => 'Cinsel organlar şekillenir (ultrasonla henüz net görünmez). Tırnaklar oluşur. Bebek emme yapabilir.',
                'mother_changes' => 'Bulantı genellikle azalır. Enerji artar. Bel çevresi kalınlaşabilir.',
                'recommendations' => 'İkili test (11-14. hafta) planlayın. Doğum hastanesi araştırması. Egzersiz (doktor onayıyla).',
                'tests_and_scans' => 'İkili test, ense kalınlığı (NT) ölçümü. Down sendromu taraması.',
                'nutrition_focus' => 'Folik asit devam. Demir, kalsiyum. Omega-3.',
                'avoid_list' => 'Ağır kaldırma, tehlikeli kimyasallar. Seyahat (doktor onayı).',
                'sort_order' => 3,
            ],
            [
                'month_number' => 4,
                'title' => '4. Ay',
                'week_range' => '14-17',
                'summary' => 'İkinci trimester başlangıcı. Genellikle en rahat dönem.',
                'baby_development' => 'Bebek hareketleri başlayabilir (ilk kez 16-22. hafta arası hissedilebilir). Saç, kaş çıkar. Kemikler sertleşir.',
                'mother_changes' => 'Enerji artışı. Mide yanması başlayabilir. Ciltte değişiklikler.',
                'recommendations' => 'Üçlü/dörtlü test (16-18. hafta). Bebek hareketlerini takip etmeye başlayın. Doğum hazırlık kursu araştırması.',
                'tests_and_scans' => 'Üçlü veya dörtlü tarama testi. Serbest fetal DNA (NIPT) — isteğe bağlı.',
                'nutrition_focus' => 'Demir, kalsiyum, protein artırın. Lif (kabızlık önleme).',
                'avoid_list' => 'Sırt üstü uzun süre yatma (2. trimester sonrası).',
                'sort_order' => 4,
            ],
            [
                'month_number' => 5,
                'title' => '5. Ay',
                'week_range' => '18-22',
                'summary' => 'Cinsiyet tayini yapılabilir. Detaylı ultrason dönemi.',
                'baby_development' => 'Cinsiyet ultrasonla görülebilir (18-22. hafta). Bebek duyabilir. Vernix (koruyucu tabaka) oluşur.',
                'mother_changes' => 'Bebek hareketleri belirginleşir. Kilo alımı hızlanır. Göbek belirginleşir.',
                'recommendations' => 'Detaylı ultrason (anatomik tarama) 20. haftada. Bebek odası planlaması. Bebek isim listesi.',
                'tests_and_scans' => 'Detaylı ultrason / anatomik tarama (20. hafta). Tüm organlar incelenir. Cinsiyet belirlenebilir.',
                'nutrition_focus' => 'Kalsiyum 1000mg/gün. D vitamini. Omega-3 (beyin gelişimi).',
                'avoid_list' => 'Yüksek ısı, uzun ayakta durma. Stres.',
                'sort_order' => 5,
            ],
            [
                'month_number' => 6,
                'title' => '6. Ay',
                'week_range' => '23-27',
                'summary' => 'İkinci trimester sonu. Bebek yaşayabilir (yoğun bakım gerekir).',
                'baby_development' => 'Akciğerler olgunlaşmaya başlar. Bebek uyku-uyanıklık döngüsü oluşturur. Gözler açılır.',
                'mother_changes' => 'Braxton Hicks kasılmaları başlayabilir. Mide yanması, bacak krampları. Nefes darlığı.',
                'recommendations' => 'Şeker yükleme testi (24-28. hafta). Demir takviyesi devam. Sırt üstü yatmayın.',
                'tests_and_scans' => 'Gestasyonel diyabet taraması (OGTT 50-75g glukoz). 24-28. hafta arası.',
                'nutrition_focus' => 'Demir kritik. Protein, kalsiyum. Şeker tüketimini dengeleyin.',
                'avoid_list' => 'Uzun yolculuk (doktor onayı). Aşırı tuz.',
                'sort_order' => 6,
            ],
            [
                'month_number' => 7,
                'title' => '7. Ay',
                'week_range' => '28-31',
                'summary' => 'Üçüncü trimester. Tepe hareketi takibi başlar.',
                'baby_development' => 'Bebek ışığa tepki verir. Beyin hızla gelişir. Kemik iliği kan üretir.',
                'mother_changes' => 'Tepe hareketleri günlük takip edilmeli. Uyku zorlaşabilir. Sık idrara çıkma.',
                'recommendations' => 'Günde en az 10 bebek hareketi sayın. Hastane çantası hazırlığı. Doğum planı.',
                'tests_and_scans' => 'Büyüme ultrasonu. Kan sayımı (anemi kontrolü).',
                'nutrition_focus' => 'Demir, kalsiyum. Küçük sık öğünler (reflü için).',
                'avoid_list' => 'Uzun süre ayakta. Aşırı egzersiz.',
                'sort_order' => 7,
            ],
            [
                'month_number' => 8,
                'title' => '8. Ay',
                'week_range' => '32-36',
                'summary' => 'Haftalık kontroller başlar. Doğuma hazırlık.',
                'baby_development' => 'Bebek baş aşağı döner (çoğunlukla). Akciğerler olgunlaşır. Bağışıklık gelişir.',
                'mother_changes' => 'Braxton Hicks sıklaşabilir. Yürüme zorlaşır. Pelvik baskı.',
                'recommendations' => 'GBS (Group B Strep) testi 35-37. hafta. Haftalık NST. Hastane çantası tamamla.',
                'tests_and_scans' => 'GBS vajinal-rektal kültür. NST (non-stres test). Haftalık muayene.',
                'nutrition_focus' => 'Protein. Kolay sindirilen gıdalar. Bol sıvı.',
                'avoid_list' => 'Uzak seyahat. Ağır iş.',
                'sort_order' => 8,
            ],
            [
                'month_number' => 9,
                'title' => '9. Ay',
                'week_range' => '37-40',
                'summary' => 'Tam süre (term). Doğum her an başlayabilir.',
                'baby_development' => '37. haftada bebek dünyaya gelmeye hazır. Akciğerler olgun. Doğum kanalına yerleşim.',
                'mother_changes' => 'Kasılmalar, nişan gelmesi, su gelmesi belirtileri. Doğum belirtilerini bilin.',
                'recommendations' => 'Kasılma zamanlayıcı kullanın. Hastaneye gitme planı. Doğum belirtilerini tanıyın.',
                'tests_and_scans' => 'Haftalık/haftada 2 muayene. NST. Bebek pozisyonu kontrolü.',
                'nutrition_focus' => 'Hafif, sık öğünler. Enerji depolayın.',
                'avoid_list' => 'Tek başına uzak yerlere gitme. Stres.',
                'sort_order' => 9,
            ],
        ];

        foreach ($months as $month) {
            PregnancyMonth::updateOrCreate(
                ['month_number' => $month['month_number']],
                $month
            );
        }
    }
}
