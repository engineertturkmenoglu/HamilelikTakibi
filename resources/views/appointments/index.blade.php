@extends('layouts.app')

@section('title', 'Randevular')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('pregnancies.show', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Hamileliğe Dön
        </a>
        <a href="{{ route('pregnancies.appointments.create', $pregnancy) }}" class="btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Randevu Ekle
        </a>
    </div>

    <h1 class="font-display text-3xl font-semibold text-gray-800 mb-6">Randevular</h1>

    @if($appointments->isEmpty())
    <div class="card p-12 text-center">
        <p class="text-gray-500 mb-4">Henüz randevu eklenmemiş.</p>
        <a href="{{ route('pregnancies.appointments.create', $pregnancy) }}" class="btn-primary inline-block">Randevu Ekle</a>
    </div>
    @else
    {{-- Mobil: Kart görünümü --}}
    <div class="md:hidden space-y-4">
        @foreach($appointments as $apt)
        <div class="card p-4">
            <div class="flex justify-between items-start mb-2">
                <span class="font-medium text-gray-800">{{ $apt->title }}</span>
                <span class="px-2 py-1 rounded text-xs font-medium
                    {{ $apt->status == 'scheduled' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $apt->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                    {{ $apt->status == 'cancelled' ? 'bg-gray-100 text-gray-600' : '' }}">
                    {{ $apt->status == 'scheduled' ? 'Planlandı' : ($apt->status == 'completed' ? 'Tamamlandı' : 'İptal') }}
                </span>
            </div>
            <p class="text-sm text-gray-600 mb-2">{{ $apt->appointment_date->translatedFormat('d M Y, H:i') }}</p>
            @if($apt->doctor_name)
            <p class="text-sm text-gray-500 mb-3">{{ $apt->doctor_name }}</p>
            @endif
            <div class="flex gap-3 text-sm">
                <a href="{{ route('pregnancies.appointments.edit', [$pregnancy, $apt]) }}" class="text-rose-600 font-medium">Düzenle</a>
                <form action="{{ route('pregnancies.appointments.destroy', [$pregnancy, $apt]) }}" method="POST" class="inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600">Sil</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    {{-- Masaüstü: Tablo --}}
    <div class="hidden md:block card overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tarih</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Randevu</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Doktor</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Durum</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($appointments as $apt)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-800">{{ $apt->appointment_date->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $apt->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $apt->doctor_name ?: '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $apt->status == 'scheduled' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $apt->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $apt->status == 'cancelled' ? 'bg-gray-100 text-gray-600' : '' }}">
                            {{ $apt->status == 'scheduled' ? 'Planlandı' : ($apt->status == 'completed' ? 'Tamamlandı' : 'İptal') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('pregnancies.appointments.edit', [$pregnancy, $apt]) }}" class="text-rose-600 hover:text-rose-700 text-sm font-medium">Düzenle</a>
                        <form action="{{ route('pregnancies.appointments.destroy', [$pregnancy, $apt]) }}" method="POST" class="inline ml-2" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
