@extends('layouts.app')

@section('title', 'Panel')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.css"/>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.js.iife.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (!localStorage.getItem('hamilelik_takibi_tour_seen')) {
        setTimeout(function() {
            if (window.startHamilelikTakibiTour) window.startHamilelikTakibiTour();
        }, 800);
        localStorage.setItem('hamilelik_takibi_tour_seen', 'true');
    }
});
</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="font-display text-3xl font-semibold text-gray-800 mb-6" id="tour-welcome">Hoş geldiniz, {{ auth()->user()->name }}</h1>

    {{-- Sağlık Uyarıları (Kritik) --}}
    @if($healthAlerts->isNotEmpty())
    <div class="mb-6 space-y-3">
        @foreach($healthAlerts as $alert)
        <div class="rounded-xl border-l-4 p-4 {{ $alert['type'] === 'critical' ? 'bg-red-50 border-red-500' : ($alert['type'] === 'warning' ? 'bg-amber-50 border-amber-500' : 'bg-blue-50 border-blue-500') }}">
            <p class="font-semibold {{ $alert['type'] === 'critical' ? 'text-red-800' : ($alert['type'] === 'warning' ? 'text-amber-800' : 'text-blue-800') }}">{{ $alert['icon'] }} {{ $alert['title'] }}</p>
            <p class="text-sm mt-1 {{ $alert['type'] === 'critical' ? 'text-red-700' : ($alert['type'] === 'warning' ? 'text-amber-700' : 'text-blue-700') }}">{{ $alert['message'] }}</p>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Bu Hafta Uyarıları --}}
    @if($currentWeekInfo && ($currentWeekInfo->warnings || $currentWeekInfo->when_to_call_doctor))
    <div class="card p-6 mb-6 bg-rose-50/50 border-rose-200">
        <h3 class="font-semibold text-rose-800 mb-3">Bu Hafta Dikkat Edilmesi Gerekenler</h3>
        @if($currentWeekInfo->warnings)
        <p class="text-sm text-rose-700 mb-2"><strong>Uyarılar:</strong> {{ $currentWeekInfo->warnings }}</p>
        @endif
        @if($currentWeekInfo->when_to_call_doctor)
        <p class="text-sm text-rose-700"><strong>Doktora başvurun:</strong> {{ $currentWeekInfo->when_to_call_doctor }}</p>
        @endif
    </div>
    @endif

    {{-- Hamilelik Özeti --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8" id="tour-summary">
        <div class="card p-6 lg:col-span-2">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-semibold text-gray-800 mb-1">
                        Hafta {{ $pregnancy->current_week }} — {{ $pregnancy->baby_name ?: 'Bebeğiniz' }}
                    </h2>
                    <p class="text-gray-600">Trimester {{ $pregnancy->trimester }} • {{ $pregnancy->days_remaining }} gün kaldı</p>
                    <p class="text-sm text-gray-500 mt-1">Tahmini doğum: {{ $pregnancy->due_date->translatedFormat('d F Y') }}</p>
                </div>
                <div class="flex-shrink-0">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-rose-200 to-rose-300 flex items-center justify-center">
                        <span class="text-2xl font-bold text-rose-800">{{ $pregnancy->current_week }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-6">
                <div class="flex justify-between text-sm mb-1">
                    <span>İlerleme</span>
                    <span>%{{ $pregnancy->progress_percent }}</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-rose-400 to-rose-500 rounded-full transition-all" style="width: {{ $pregnancy->progress_percent }}%"></div>
                </div>
            </div>
        </div>

        <div class="card p-6" id="tour-quick-access">
            <h3 class="font-semibold text-gray-800 mb-4">Hızlı Erişim</h3>
            <div class="space-y-2">
                <a href="{{ route('pregnancies.show', $pregnancy) }}" class="block px-4 py-3 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition font-medium">Hamilelik Detayı</a>
                <a href="{{ route('pregnancies.appointments.create', $pregnancy) }}" class="block px-4 py-3 rounded-xl bg-teal-50 text-teal-700 hover:bg-teal-100 transition font-medium">Randevu Ekle</a>
                <a href="{{ route('pregnancies.health-logs.create', $pregnancy) }}" class="block px-4 py-3 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 transition font-medium">Sağlık Kaydı</a>
                <a href="{{ route('pregnancies.notes.create', $pregnancy) }}" class="block px-4 py-3 rounded-xl bg-violet-50 text-violet-700 hover:bg-violet-100 transition font-medium">Not Ekle</a>
            </div>
        </div>
    </div>

    {{-- Acil Durum Uyarıları (Daraltılabilir) --}}
    <details class="card p-4 mb-6">
        <summary class="font-semibold text-amber-800 cursor-pointer flex items-center gap-2">
            <span>⚠️</span> Acil Durumlarda Ne Yapmalı?
        </summary>
        <ul class="mt-4 space-y-2 text-sm">
            @foreach($emergencyWarnings as $w)
            <li class="flex justify-between gap-4 py-2 border-b border-amber-100 last:border-0">
                <span class="text-gray-700">{{ $w['symptom'] }}</span>
                <span class="text-amber-700 font-medium shrink-0">{{ $w['action'] }}</span>
            </li>
            @endforeach
        </ul>
    </details>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Trimester Kontrol Listesi --}}
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Trimester {{ $pregnancy->trimester }} Kontrol Listesi</h3>
                <span class="text-sm text-gray-500">{{ count(array_filter($completedIds)) }}/{{ $checklistItems->count() }} tamamlandı</span>
            </div>
            @if($checklistItems->isEmpty())
                <p class="text-gray-500 text-sm py-4">Bu trimester için görev bulunamadı.</p>
            @else
                <ul class="space-y-3">
                    @foreach($checklistItems as $item)
                    <li class="flex items-start gap-3 py-2">
                        <form action="{{ route('pregnancies.checklist.toggle', [$pregnancy, $item->id]) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="w-6 h-6 rounded border-2 flex items-center justify-center transition {{ in_array($item->id, $completedIds) ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 hover:border-rose-400' }}">
                                @if(in_array($item->id, $completedIds))
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @endif
                            </button>
                        </form>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 {{ in_array($item->id, $completedIds) ? 'line-through text-gray-500' : '' }}">{{ $item->title }}</p>
                            @if($item->description)
                            <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($item->description, 80) }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Yaklaşan Hatırlatmalar --}}
        <div class="card p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Hatırlatmalar</h3>
            @if($upcomingReminders->isEmpty())
                <p class="text-gray-500 text-sm py-4">Yaklaşan hatırlatma yok.</p>
            @else
                <ul class="space-y-3">
                    @foreach($upcomingReminders as $rem)
                    <li class="flex items-start gap-3 py-2">
                        <span class="shrink-0 w-8 h-8 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center text-sm">🔔</span>
                        <div>
                            <p class="font-medium text-gray-800">{{ $rem->title }}</p>
                            <p class="text-xs text-gray-500">{{ $rem->remind_at->translatedFormat('d M Y, H:i') }}</p>
                            @if($rem->message)
                            <p class="text-xs text-gray-600 mt-1">{{ $rem->message }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Yaklaşan Önemli Tarihler --}}
        <div class="card p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Yaklaşan Önemli Tarihler</h3>
            @if($upcomingMilestones->isEmpty())
                <p class="text-gray-500 text-sm py-4">Bu haftadan sonra planlanmış önemli tarih yok.</p>
            @else
                <ul class="space-y-3">
                    @foreach($upcomingMilestones as $m)
                    <li class="flex items-start gap-3 py-2">
                        <span class="shrink-0 w-10 h-10 rounded-lg {{ $m->is_critical ? 'bg-rose-100 text-rose-700' : 'bg-teal-100 text-teal-700' }} flex items-center justify-center text-sm font-bold">{{ $m->week_number }}</span>
                        <div>
                            <p class="font-medium text-gray-800">{{ $m->title }}{{ $m->is_critical ? ' (Zorunlu)' : '' }}</p>
                            @if($m->description)
                            <p class="text-xs text-gray-500">{{ Str::limit($m->description, 60) }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Yaklaşan Randevular --}}
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Yaklaşan Randevular</h3>
                <a href="{{ route('pregnancies.appointments.index', $pregnancy) }}" class="text-sm text-rose-600 hover:text-rose-700 font-medium">Tümü</a>
            </div>
            @if($upcomingAppointments->isEmpty())
                <p class="text-gray-500 text-sm py-4">Yaklaşan randevu yok</p>
            @else
                <ul class="space-y-3">
                    @foreach($upcomingAppointments as $apt)
                    <li class="flex justify-between items-center py-3 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="font-medium text-gray-800">{{ $apt->title }}</p>
                            <p class="text-sm text-gray-500">{{ $apt->appointment_date->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <a href="{{ route('pregnancies.appointments.edit', [$pregnancy, $apt]) }}" class="text-sm text-rose-600 hover:text-rose-700">Düzenle</a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Son Sağlık Kayıtları --}}
        <div class="card p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Son Sağlık Kayıtları</h3>
                <a href="{{ route('pregnancies.health-logs.index', $pregnancy) }}" class="text-sm text-rose-600 hover:text-rose-700 font-medium">Tümü</a>
            </div>
            @if($recentHealthLogs->isEmpty())
                <p class="text-gray-500 text-sm py-4">Henüz sağlık kaydı yok</p>
                <a href="{{ route('pregnancies.health-logs.create', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 text-sm font-medium">İlk kaydı ekleyin →</a>
            @else
                <ul class="space-y-3">
                    @foreach($recentHealthLogs as $log)
                    <li class="flex justify-between items-center py-3 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="font-medium text-gray-800">{{ $log->log_date->translatedFormat('d M Y') }}</p>
                            <p class="text-sm text-gray-500">
                                @if($log->weight) {{ $log->weight }} kg @endif
                                @if($log->blood_pressure_systolic) • Tansiyon: {{ $log->blood_pressure_systolic }}/{{ $log->blood_pressure_diastolic }} @endif
                                @if($log->kick_count) • Tepe: {{ $log->kick_count }} @endif
                            </p>
                        </div>
                        <a href="{{ route('pregnancies.health-logs.edit', [$pregnancy, $log]) }}" class="text-sm text-rose-600 hover:text-rose-700">Düzenle</a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
