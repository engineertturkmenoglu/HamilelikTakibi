# Hamilelik Takibi

Profesyonel hamilelik takip uygulaması — Laravel ile geliştirilmiştir.

## Özellikler

- **Kullanıcı Yönetimi**: Kayıt, giriş, çıkış
- **Hamilelik Kaydı**: Doğum tarihi, son adet tarihi, bebek adı
- **Hafta Hesaplama**: Otomatik hamilelik haftası ve trimester hesaplama
- **Haftalık Gelişim**: Her hafta bebek gelişimi bilgileri (1-40. hafta)
- **Randevu Takibi**: Doktor randevuları oluşturma ve yönetme
- **Sağlık Kayıtları**: Kilo, tansiyon, bebek tepe hareketleri
- **Notlar**: Kişisel notlar ve günlük

## Gereksinimler

- PHP 8.2+
- Composer
- Node.js & npm (frontend için)
- SQLite / MySQL / PostgreSQL

## Kurulum

1. Bağımlılıkları yükleyin:
```bash
composer install
npm install
```

2. Ortam dosyasını oluşturun:
```bash
cp .env.example .env
php artisan key:generate
```

3. Veritabanını hazırlayın (SQLite varsayılan):
```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

4. Frontend'i derleyin:
```bash
npm run build
```

5. Uygulamayı çalıştırın:
```bash
php artisan serve
```

Tarayıcıda `http://localhost:8000` adresine gidin.

## Test Hesabı

Seed sonrası:
- **E-posta**: test@example.com
- **Şifre**: password

## Teknolojiler

- Laravel 12
- Tailwind CSS
- Vite
- SQLite (varsayılan)

## Lisans

MIT
