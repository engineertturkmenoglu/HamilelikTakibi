@extends('layouts.app')

@section('title', 'Hamilelik Düzenle')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('pregnancies.show', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Geri
        </a>
    </div>

    <div class="card p-8">
        <h1 class="font-display text-2xl font-semibold text-gray-800 mb-6">Hamilelik Düzenle</h1>

        <form method="POST" action="{{ route('pregnancies.update', $pregnancy) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Tahmini Doğum Tarihi *</label>
                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $pregnancy->due_date?->format('Y-m-d')) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('due_date') border-red-300 @enderror">
                @error('due_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_period_date" class="block text-sm font-medium text-gray-700 mb-1">Son Adet Tarihi</label>
                <input type="date" name="last_period_date" id="last_period_date" value="{{ old('last_period_date', $pregnancy->last_period_date?->format('Y-m-d')) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('last_period_date') border-red-300 @enderror">
                @error('last_period_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="conception_date" class="block text-sm font-medium text-gray-700 mb-1">Döllenme Tarihi</label>
                <input type="date" name="conception_date" id="conception_date" value="{{ old('conception_date', $pregnancy->conception_date?->format('Y-m-d')) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('conception_date') border-red-300 @enderror">
                @error('conception_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="baby_name" class="block text-sm font-medium text-gray-700 mb-1">Bebek Adı</label>
                <input type="text" name="baby_name" id="baby_name" value="{{ old('baby_name', $pregnancy->baby_name) }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('baby_name') border-red-300 @enderror">
                @error('baby_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Durum</label>
                <select name="status" id="status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('status') border-red-300 @enderror">
                    <option value="active" {{ old('status', $pregnancy->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="completed" {{ old('status', $pregnancy->status) == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                    <option value="lost" {{ old('status', $pregnancy->status) == 'lost' ? 'selected' : '' }}>Kayıp</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notlar</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('notes') border-red-300 @enderror">{{ old('notes', $pregnancy->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="btn-primary px-8 py-3">Güncelle</button>
                <a href="{{ route('pregnancies.show', $pregnancy) }}" class="px-8 py-3 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
