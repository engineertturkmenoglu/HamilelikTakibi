@extends('layouts.app')

@section('title', 'Randevu Düzenle')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('pregnancies.appointments.index', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Randevulara Dön
        </a>
    </div>

    <div class="card p-8">
        <h1 class="font-display text-2xl font-semibold text-gray-800 mb-6">Randevu Düzenle</h1>

        <form method="POST" action="{{ route('pregnancies.appointments.update', [$pregnancy, $appointment]) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Tarih ve Saat *</label>
                <input type="datetime-local" name="appointment_date" id="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d\TH:i')) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('appointment_date') border-red-300 @enderror">
                @error('appointment_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Randevu Türü *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $appointment->title) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('title') border-red-300 @enderror">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="doctor_name" class="block text-sm font-medium text-gray-700 mb-1">Doktor Adı</label>
                <input type="text" name="doctor_name" id="doctor_name" value="{{ old('doctor_name', $appointment->doctor_name) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('doctor_name') border-red-300 @enderror">
                @error('doctor_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Adres / Hastane</label>
                <input type="text" name="location" id="location" value="{{ old('location', $appointment->location) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('location') border-red-300 @enderror">
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Durum</label>
                <select name="status" id="status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('status') border-red-300 @enderror">
                    <option value="scheduled" {{ old('status', $appointment->status) == 'scheduled' ? 'selected' : '' }}>Planlandı</option>
                    <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                    <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>İptal</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notlar</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('notes') border-red-300 @enderror">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-primary px-8 py-3">Güncelle</button>
                <a href="{{ route('pregnancies.appointments.index', $pregnancy) }}" class="px-8 py-3 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
