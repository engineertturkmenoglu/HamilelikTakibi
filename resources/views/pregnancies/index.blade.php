@extends('layouts.app')

@section('title', 'Tüm Hamilelikler')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="font-display text-3xl font-semibold text-gray-800">Hamilelik Kayıtlarım</h1>
        <a href="{{ route('pregnancies.create') }}" class="btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Yeni Hamilelik Ekle
        </a>
    </div>

    @if($pregnancies->isEmpty())
    <div class="card p-12 text-center">
        <p class="text-gray-500 mb-4">Henüz hamilelik kaydınız yok.</p>
        <a href="{{ route('pregnancies.create') }}" class="btn-primary inline-block">İlk Hamileliğinizi Ekleyin</a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pregnancies as $preg)
        <div class="card p-6 {{ $preg->status == 'active' ? 'ring-2 ring-rose-200' : '' }}">
            <div class="flex justify-between items-start mb-4">
                <span class="px-2 py-1 rounded text-xs font-medium 
                    {{ $preg->status == 'active' ? 'bg-rose-100 text-rose-700' : '' }}
                    {{ $preg->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                    {{ $preg->status == 'lost' ? 'bg-gray-100 text-gray-600' : '' }}">
                    {{ $preg->status == 'active' ? 'Aktif' : ($preg->status == 'completed' ? 'Tamamlandı' : 'Kayıp') }}
                </span>
                <div class="flex gap-2">
                    <a href="{{ route('pregnancies.edit', $preg) }}" class="text-sm text-gray-500 hover:text-rose-600">Düzenle</a>
                </div>
            </div>
            <h3 class="font-semibold text-gray-800 mb-2">{{ $preg->baby_name ?: 'Hamilelik' }} — Hafta {{ $preg->current_week }}</h3>
            <p class="text-sm text-gray-600 mb-4">Tahmini doğum: {{ $preg->due_date->translatedFormat('d M Y') }}</p>
            <a href="{{ route('pregnancies.show', $preg) }}" class="text-rose-600 hover:text-rose-700 font-medium text-sm flex items-center gap-1">
                Detaylı görüntüle
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $pregnancies->links() }}
    </div>
    @endif
</div>
@endsection
