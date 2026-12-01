@extends('layouts.app')

@section('title', 'Sağlık Kaydı Düzenle')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('pregnancies.health-logs.index', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Sağlık Kayıtlarına Dön
        </a>
    </div>

    <div class="card p-8">
        <h1 class="font-display text-2xl font-semibold text-gray-800 mb-6">Sağlık Kaydı Düzenle</h1>

        <form method="POST" action="{{ route('pregnancies.health-logs.update', [$pregnancy, $healthLog]) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="log_date" class="block text-sm font-medium text-gray-700 mb-1">Tarih *</label>
                <input type="date" name="log_date" id="log_date" value="{{ old('log_date', $healthLog->log_date->format('Y-m-d')) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('log_date') border-red-300 @enderror">
                @error('log_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Kilo (kg)</label>
                <input type="number" step="0.01" name="weight" id="weight" value="{{ old('weight', $healthLog->weight) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('weight') border-red-300 @enderror">
                @error('weight')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="blood_pressure_systolic" class="block text-sm font-medium text-gray-700 mb-1">Tansiyon (Büyük)</label>
                    <input type="number" name="blood_pressure_systolic" id="blood_pressure_systolic" value="{{ old('blood_pressure_systolic', $healthLog->blood_pressure_systolic) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('blood_pressure_systolic') border-red-300 @enderror">
                    @error('blood_pressure_systolic')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="blood_pressure_diastolic" class="block text-sm font-medium text-gray-700 mb-1">Tansiyon (Küçük)</label>
                    <input type="number" name="blood_pressure_diastolic" id="blood_pressure_diastolic" value="{{ old('blood_pressure_diastolic', $healthLog->blood_pressure_diastolic) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('blood_pressure_diastolic') border-red-300 @enderror">
                    @error('blood_pressure_diastolic')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="kick_count" class="block text-sm font-medium text-gray-700 mb-1">Bebek Tepe Hareketi Sayısı</label>
                <input type="number" name="kick_count" id="kick_count" value="{{ old('kick_count', $healthLog->kick_count) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('kick_count') border-red-300 @enderror">
                @error('kick_count')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notlar</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('notes') border-red-300 @enderror">{{ old('notes', $healthLog->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-primary px-8 py-3">Güncelle</button>
                <a href="{{ route('pregnancies.health-logs.index', $pregnancy) }}" class="px-8 py-3 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
