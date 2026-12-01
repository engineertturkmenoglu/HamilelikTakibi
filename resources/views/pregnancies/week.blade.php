@extends('layouts.app')

@section('title', 'Hafta ' . $weekInfo->week_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('pregnancies.show', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Hamilelik Detayına Dön
        </a>
    </div>

    <div class="card p-8 mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-rose-200 to-rose-300 flex items-center justify-center">
                <span class="text-2xl font-bold text-rose-800">{{ $weekInfo->week_number }}</span>
            </div>
            <div>
                <h1 class="font-display text-2xl font-semibold text-gray-800">{{ $weekInfo->title }}</h1>
                <p class="text-gray-600">Hamileliğinizin {{ $weekInfo->week_number }}. haftası</p>
            </div>
        </div>

        <div class="prose prose-rose max-w-none">
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Bebeğinizin Gelişimi</h2>
            <p class="text-gray-700">{{ $weekInfo->baby_description }}</p>

            @if($weekInfo->baby_size || $weekInfo->baby_weight)
            <div class="flex gap-4 mt-4 p-4 bg-rose-50 rounded-xl">
                @if($weekInfo->baby_size)<p><strong>Boyut:</strong> {{ $weekInfo->baby_size }}</p>@endif
                @if($weekInfo->baby_weight)<p><strong>Ağırlık:</strong> {{ $weekInfo->baby_weight }}</p>@endif
            </div>
            @endif

            @if($weekInfo->mother_changes)
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Sizdeki Değişiklikler</h2>
            <p class="text-gray-700">{{ $weekInfo->mother_changes }}</p>
            @endif

            @if($weekInfo->symptoms)
            <div class="mt-6 p-6 bg-blue-50 rounded-xl border border-blue-100">
                <h2 class="text-lg font-semibold text-blue-800 mb-2">Bu Hafta Beklenen Belirtiler</h2>
                <p class="text-blue-800">{{ $weekInfo->symptoms }}</p>
            </div>
            @endif

            @if($weekInfo->tips)
            <div class="mt-6 p-6 bg-teal-50 rounded-xl border border-teal-100">
                <h2 class="text-lg font-semibold text-teal-800 mb-2">Bu Hafta İpuçları</h2>
                <p class="text-teal-800">{{ $weekInfo->tips }}</p>
            </div>
            @endif

            @if($weekInfo->nutrition_tips)
            <div class="mt-6 p-6 bg-emerald-50 rounded-xl border border-emerald-100">
                <h2 class="text-lg font-semibold text-emerald-800 mb-2">Beslenme Önerileri</h2>
                <p class="text-emerald-800">{{ $weekInfo->nutrition_tips }}</p>
            </div>
            @endif

            @if($weekInfo->avoid_list)
            <div class="mt-6 p-6 bg-amber-50 rounded-xl border border-amber-200">
                <h2 class="text-lg font-semibold text-amber-800 mb-2">Kaçınılması Gerekenler</h2>
                <p class="text-amber-800">{{ $weekInfo->avoid_list }}</p>
            </div>
            @endif

            @if($weekInfo->warnings)
            <div class="mt-6 p-6 bg-red-50 rounded-xl border border-red-200">
                <h2 class="text-lg font-semibold text-red-800 mb-2">⚠️ Uyarılar</h2>
                <p class="text-red-800">{{ $weekInfo->warnings }}</p>
            </div>
            @endif

            @if($weekInfo->when_to_call_doctor)
            <div class="mt-6 p-6 bg-rose-100 rounded-xl border border-rose-200">
                <h2 class="text-lg font-semibold text-rose-900 mb-2">Doktora Ne Zaman Başvurulmalı?</h2>
                <p class="text-rose-900">{{ $weekInfo->when_to_call_doctor }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Hafta Navigasyonu --}}
    <div class="flex justify-between">
        @if($weekInfo->week_number > 1)
        <a href="{{ route('pregnancies.week', [$pregnancy, $weekInfo->week_number - 1]) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Hafta {{ $weekInfo->week_number - 1 }}
        </a>
        @else
        <span></span>
        @endif
        @if($weekInfo->week_number < 40)
        <a href="{{ route('pregnancies.week', [$pregnancy, $weekInfo->week_number + 1]) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            Hafta {{ $weekInfo->week_number + 1 }}
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        @else
        <span></span>
        @endif
    </div>
</div>
@endsection
