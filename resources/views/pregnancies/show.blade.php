@extends('layouts.app')

@section('title', 'Hamilelik Detayı')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('dashboard') }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Panele Dön
        </a>
        <div class="flex gap-2">
            <a href="{{ route('pregnancies.edit', $pregnancy) }}" class="px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">Düzenle</a>
        </div>
    </div>

    {{-- Hamilelik Özeti --}}
    <div class="card p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="font-display text-2xl font-semibold text-gray-800 mb-2">
                    Hafta {{ $pregnancy->current_week }} — {{ $pregnancy->baby_name ?: 'Hamileliğiniz' }}
                </h1>
                <p class="text-gray-600">Trimester {{ $pregnancy->trimester }} • {{ $pregnancy->days_remaining }} gün kaldı</p>
                <p class="text-sm text-gray-500 mt-2">Tahmini doğum: {{ $pregnancy->due_date->translatedFormat('d F Y') }}</p>
            </div>
            <div class="flex gap-4">
                <div class="text-center px-6 py-3 bg-rose-50 rounded-xl">
                    <p class="text-2xl font-bold text-rose-700">{{ $pregnancy->current_week }}</p>
                    <p class="text-xs text-rose-600">Hafta</p>
                </div>
                <div class="text-center px-6 py-3 bg-teal-50 rounded-xl">
                    <p class="text-2xl font-bold text-teal-700">{{ $pregnancy->days_remaining }}</p>
                    <p class="text-xs text-teal-600">Gün Kaldı</p>
                </div>
                <div class="text-center px-6 py-3 bg-amber-50 rounded-xl">
                    <p class="text-2xl font-bold text-amber-700">%{{ $pregnancy->progress_percent }}</p>
                    <p class="text-xs text-amber-600">İlerleme</p>
                </div>
            </div>
        </div>
        <div class="mt-6">
            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-rose-400 to-rose-500 rounded-full transition-all" style="width: {{ $pregnancy->progress_percent }}%"></div>
            </div>
        </div>
    </div>

    {{-- Cinsiyet Tayini (Global Standartlar) --}}
    @if($pregnancy->current_week >= 14)
    <div class="card p-6 mb-8 bg-gradient-to-br from-sky-50 to-teal-50 border border-sky-100">
        <h2 class="font-display text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <span class="text-2xl">👶</span> Bebek Cinsiyeti Ne Zaman Belli Olur?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div class="space-y-3">
                <h3 class="font-semibold text-sky-800">Ultrason ile Cinsiyet Tayini</h3>
                <p class="text-gray-700"><strong>18-22. hafta</strong> arasında yapılan detaylı ultrason (anatomik tarama) ile cinsiyet %95+ doğrulukla belirlenebilir. WHO ve ACOG önerilerine göre bu dönem ideal.</p>
                <p class="text-gray-600">Bebeğin pozisyonuna göre 16. haftada da görülebilir, ancak 20. hafta civarı daha net sonuç verir.</p>
            </div>
            <div class="space-y-3">
                <h3 class="font-semibold text-sky-800">NIPT (Non-invaziv Prenatal Test)</h3>
                <p class="text-gray-700"><strong>10. haftadan itibaren</strong> yapılabilen kan testi. Cinsiyet kromozomları analiz edilir. %99+ doğruluk. Ek olarak Down sendromu ve diğer kromozom anomalileri taraması yapar.</p>
                <p class="text-gray-600">İsteğe bağlı testtir. Doktorunuzla görüşün.</p>
            </div>
        </div>
        @if($pregnancy->current_week >= 18 && $pregnancy->current_week <= 24)
        <p class="mt-4 text-sky-700 font-medium text-sm">→ Şu an cinsiyet tayini için ideal haftalardasınız. Detaylı ultrason randevunuzu planlayın.</p>
        @elseif($pregnancy->current_week < 18)
        <p class="mt-4 text-gray-600 text-sm">→ Cinsiyet tayini için 18-22. hafta arası detaylı ultrason önerilir. Yaklaşık {{ 18 - $pregnancy->current_week }} hafta sonra.</p>
        @endif
    </div>
    @endif

    {{-- Bu Ay Özeti (Hamilelik Ayları) --}}
    @if($currentMonthInfo)
    <div class="card p-6 mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-800 mb-4">{{ $currentMonthInfo->title }} — Genel Bakış (Hafta {{ $currentMonthInfo->week_range }})</h2>
        <p class="text-gray-700 mb-4">{{ $currentMonthInfo->summary }}</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-4 bg-rose-50 rounded-xl">
                <h3 class="font-semibold text-rose-800 mb-2">Bebek Gelişimi</h3>
                <p class="text-rose-700 text-sm">{{ $currentMonthInfo->baby_development }}</p>
            </div>
            <div class="p-4 bg-teal-50 rounded-xl">
                <h3 class="font-semibold text-teal-800 mb-2">Sizdeki Değişiklikler</h3>
                <p class="text-teal-700 text-sm">{{ $currentMonthInfo->mother_changes }}</p>
            </div>
        </div>
        <div class="mt-4 p-4 bg-amber-50 rounded-xl border border-amber-200">
            <h3 class="font-semibold text-amber-800 mb-2">Bu Ay Öneriler</h3>
            <p class="text-amber-800 text-sm">{{ $currentMonthInfo->recommendations }}</p>
        </div>
        @if($currentMonthInfo->tests_and_scans)
        <div class="mt-4 p-4 bg-sky-50 rounded-xl">
            <h3 class="font-semibold text-sky-800 mb-2">Testler ve Taramalar</h3>
            <p class="text-sky-700 text-sm">{{ $currentMonthInfo->tests_and_scans }}</p>
        </div>
        @endif
        @if($currentMonthInfo->nutrition_focus)
        <div class="mt-4 p-4 bg-emerald-50 rounded-xl">
            <h3 class="font-semibold text-emerald-800 mb-2">Beslenme Odağı</h3>
            <p class="text-emerald-700 text-sm">{{ $currentMonthInfo->nutrition_focus }}</p>
        </div>
        @endif
    </div>
    @endif

    {{-- Bu Hafta Bebeğiniz --}}
    @if($weekInfo)
    <div class="card p-6 mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-800 mb-4">Bu Hafta Bebeğiniz (Hafta {{ $weekInfo->week_number }})</h2>
        <p class="text-gray-700 mb-4">{{ $weekInfo->baby_description }}</p>
        @if($weekInfo->baby_size || $weekInfo->baby_weight)
        <p class="text-sm text-gray-600 mb-4">
            @if($weekInfo->baby_size) Boyut: {{ $weekInfo->baby_size }} @endif
            @if($weekInfo->baby_weight) • Ağırlık: {{ $weekInfo->baby_weight }} @endif
        </p>
        @endif
        @if($weekInfo->mother_changes)
        <div class="mt-4 p-4 bg-rose-50 rounded-xl">
            <h3 class="font-semibold text-rose-800 mb-2">Sizdeki Değişiklikler</h3>
            <p class="text-rose-700 text-sm">{{ $weekInfo->mother_changes }}</p>
        </div>
        @endif
        @if($weekInfo->tips)
        <div class="mt-4 p-4 bg-teal-50 rounded-xl">
            <h3 class="font-semibold text-teal-800 mb-2">İpuçları</h3>
            <p class="text-teal-700 text-sm">{{ $weekInfo->tips }}</p>
        </div>
        @endif
        @if($weekInfo->warnings)
        <div class="mt-4 p-4 bg-amber-50 rounded-xl border border-amber-200">
            <h3 class="font-semibold text-amber-800 mb-2">⚠️ Bu Hafta Dikkat Edilmesi Gerekenler</h3>
            <p class="text-amber-800 text-sm">{{ $weekInfo->warnings }}</p>
        </div>
        @endif
        @if($weekInfo->when_to_call_doctor)
        <div class="mt-4 p-4 bg-rose-50 rounded-xl">
            <h3 class="font-semibold text-rose-800 mb-2">Doktora Başvurulması Gereken Durumlar</h3>
            <p class="text-rose-700 text-sm">{{ $weekInfo->when_to_call_doctor }}</p>
        </div>
        @endif
        <a href="{{ route('pregnancies.week', [$pregnancy, $pregnancy->current_week]) }}" class="inline-block mt-4 text-rose-600 hover:text-rose-700 font-medium text-sm">Detaylı bilgi ve beslenme önerileri →</a>
    </div>
    @endif

    {{-- Hamilelik Ayları Rehberi --}}
    @if($pregnancyMonths->isNotEmpty())
    <div class="card p-6 mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-800 mb-4">Hamilelik Aylarına Göre Rehber (Global Standartlar)</h2>
        <p class="text-gray-600 text-sm mb-4">WHO ve uluslararası obstetrik dernekleri önerilerine göre hazırlanmıştır.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($pregnancyMonths as $month)
            <div class="p-4 rounded-xl border transition {{ $month->month_number == $currentMonth ? 'bg-rose-50 border-rose-200 ring-2 ring-rose-200' : 'bg-gray-50 border-gray-100 hover:bg-gray-100' }}">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-semibold text-gray-800">{{ $month->title }}</h3>
                    @if($month->month_number == $currentMonth)
                    <span class="text-xs bg-rose-200 text-rose-800 px-2 py-0.5 rounded-full">Şu an</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mb-2">Hafta {{ $month->week_range }}</p>
                <p class="text-sm text-gray-700 line-clamp-2">{{ $month->summary }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Hafta Seçimi (1-40) --}}
    <div class="card p-6 mb-8">
        <h2 class="font-display text-xl font-semibold text-gray-800 mb-4">Hafta Hafta Detaylı Gelişim</h2>
        <div class="flex flex-wrap gap-2">
            @for($w = 1; $w <= 40; $w++)
            <a href="{{ route('pregnancies.week', [$pregnancy, $w]) }}" 
                class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-medium transition {{ $w == $pregnancy->current_week ? 'bg-rose-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-rose-100 hover:text-rose-700' }}">
                {{ $w }}
            </a>
            @endfor
        </div>
    </div>

    {{-- Hızlı Bağlantılar --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('pregnancies.appointments.index', $pregnancy) }}" class="card p-6 hover:shadow-lg transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center text-2xl">📅</div>
            <div>
                <h3 class="font-semibold text-gray-800">Randevular</h3>
                <p class="text-sm text-gray-500">{{ $pregnancy->appointments()->count() }} randevu</p>
            </div>
        </a>
        <a href="{{ route('pregnancies.health-logs.index', $pregnancy) }}" class="card p-6 hover:shadow-lg transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-2xl">💝</div>
            <div>
                <h3 class="font-semibold text-gray-800">Sağlık Kayıtları</h3>
                <p class="text-sm text-gray-500">{{ $pregnancy->healthLogs()->count() }} kayıt</p>
            </div>
        </a>
        <a href="{{ route('pregnancies.notes.index', $pregnancy) }}" class="card p-6 hover:shadow-lg transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center text-2xl">📝</div>
            <div>
                <h3 class="font-semibold text-gray-800">Notlar</h3>
                <p class="text-sm text-gray-500">{{ $pregnancy->notes()->count() }} not</p>
            </div>
        </a>
    </div>
</div>
@endsection
