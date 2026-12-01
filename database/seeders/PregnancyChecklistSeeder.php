<?php

namespace Database\Seeders;

use App\Models\PregnancyChecklistItem;
use Illuminate\Database\Seeder;

class PregnancyChecklistSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Trimester 1
            ['trimester' => 1, 'title' => 'Prenatal vitamin ve folik asit kullanımı', 'description' => 'Günde 400-800 mcg folik asit alın. Doktor önerisiyle prenatal vitamin başlayın.', 'category' => 'medical', 'sort_order' => 1],
            ['trimester' => 1, 'title' => 'İlk prenatal randevu', 'description' => 'Hamileliğinizi doğrulayan ilk kontrol ve kan tahlilleri.', 'category' => 'medical', 'sort_order' => 2],
            ['trimester' => 1, 'title' => 'Down sendromu taraması (11-14. hafta)', 'description' => 'İkili test ve ense kalınlığı ölçümü. Doktorunuzla görüşün.', 'category' => 'medical', 'sort_order' => 3],
            ['trimester' => 1, 'title' => 'Alkol ve sigarayı bırakın', 'description' => 'Hamilelikte alkol ve sigara kullanımı bebeğe zararlıdır.', 'category' => 'lifestyle', 'sort_order' => 4],
            ['trimester' => 1, 'title' => 'Kafein alımını azaltın', 'description' => 'Günde 200 mg (2 fincan kahve) ile sınırlandırın.', 'category' => 'lifestyle', 'sort_order' => 5],
            ['trimester' => 1, 'title' => 'Besin güvenliği kuralları', 'description' => 'Çiğ et, pastörize edilmemiş süt, çiğ yumurta tüketmeyin. Listeria riski taşıyan gıdalardan kaçının.', 'category' => 'nutrition', 'sort_order' => 6],
            ['trimester' => 1, 'title' => 'Egzersiz programı', 'description' => 'Doktor onayıyla yürüyüş, yüzme gibi hafif egzersizlere başlayın.', 'category' => 'lifestyle', 'sort_order' => 7],
            // Trimester 2
            ['trimester' => 2, 'title' => 'İkili/Üçlü tarama testleri', 'description' => 'Genetik tarama testleri için randevu alın.', 'category' => 'medical', 'sort_order' => 1],
            ['trimester' => 2, 'title' => 'Detaylı ultrason (20. hafta)', 'description' => 'Bebek organlarının detaylı incelendiği anatomik tarama.', 'category' => 'medical', 'sort_order' => 2],
            ['trimester' => 2, 'title' => 'Şeker yükleme testi (24-28. hafta)', 'description' => 'Gestasyonel diyabet taraması. Zorunlu prenatal test.', 'category' => 'medical', 'sort_order' => 3],
            ['trimester' => 2, 'title' => 'Bebek odası hazırlığı', 'description' => 'Bebek odası veya köşesi için planlama yapın.', 'category' => 'preparation', 'sort_order' => 4],
            ['trimester' => 2, 'title' => 'Doğum hastanesi seçimi', 'description' => 'Doğum yapacağınız hastaneyi belirleyin ve gezin.', 'category' => 'preparation', 'sort_order' => 5],
            ['trimester' => 2, 'title' => 'Doğum hazırlık kursu', 'description' => 'Hamilelik kurslarına kayıt olun.', 'category' => 'preparation', 'sort_order' => 6],
            ['trimester' => 2, 'title' => 'Demir takviyesi', 'description' => 'Doktor önerisiyle demir desteği alın. Anemi önleme için önemli.', 'category' => 'medical', 'sort_order' => 7],
            // Trimester 3
            ['trimester' => 3, 'title' => 'Tepe hareketi takibi', 'description' => '28. haftadan itibaren günde en az 10 bebek hareketi sayın.', 'category' => 'medical', 'sort_order' => 1],
            ['trimester' => 3, 'title' => 'Group B streptokok (GBS) testi', 'description' => '35-37. hafta arası yapılır. Doğumda antibiyotik gerekliliğini belirler.', 'category' => 'medical', 'sort_order' => 2],
            ['trimester' => 3, 'title' => 'Hastane çantası hazırlığı', 'description' => 'Sizin ve bebeğinizin ihtiyaçlarını içeren çantayı 36. haftaya kadar hazırlayın.', 'category' => 'preparation', 'sort_order' => 3],
            ['trimester' => 3, 'title' => 'Doğum planı', 'description' => 'Epidural, doğum pozisyonu gibi tercihlerinizi belirleyin ve doktorunuzla paylaşın.', 'category' => 'preparation', 'sort_order' => 4],
            ['trimester' => 3, 'title' => 'Bebek eşyaları listesi', 'description' => 'Araba koltuğu, bebek bezi, giysiler gibi temel ihtiyaçları listeleyin.', 'category' => 'shopping', 'sort_order' => 5],
            ['trimester' => 3, 'title' => 'Kasılma zamanlayıcı', 'description' => 'Kasılmalar başladığında kullanacağınız uygulama veya yöntem belirleyin.', 'category' => 'preparation', 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            PregnancyChecklistItem::updateOrCreate(
                ['trimester' => $item['trimester'], 'title' => $item['title']],
                $item
            );
        }
    }
}
