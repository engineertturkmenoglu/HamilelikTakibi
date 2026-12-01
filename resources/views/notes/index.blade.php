@extends('layouts.app')

@section('title', 'Notlar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="{{ route('pregnancies.show', $pregnancy) }}" class="text-rose-600 hover:text-rose-700 font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Hamileliğe Dön
        </a>
        <a href="{{ route('pregnancies.notes.create', $pregnancy) }}" class="btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Not Ekle
        </a>
    </div>

    <h1 class="font-display text-3xl font-semibold text-gray-800 mb-6">Notlar</h1>

    @if($notes->isEmpty())
    <div class="card p-12 text-center">
        <p class="text-gray-500 mb-4">Henüz not eklenmemiş.</p>
        <a href="{{ route('pregnancies.notes.create', $pregnancy) }}" class="btn-primary inline-block">İlk Notu Ekleyin</a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($notes as $note)
        <div class="card p-6 hover:shadow-lg transition">
            <p class="text-sm text-gray-500 mb-2">{{ $note->note_date->translatedFormat('d M Y') }}</p>
            <h3 class="font-semibold text-gray-800 mb-2">{{ $note->title ?: 'Not' }}</h3>
            <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ Str::limit($note->content, 120) }}</p>
            <div class="flex gap-2">
                <a href="{{ route('pregnancies.notes.edit', [$pregnancy, $note]) }}" class="text-rose-600 hover:text-rose-700 text-sm font-medium">Düzenle</a>
                <form action="{{ route('pregnancies.notes.destroy', [$pregnancy, $note]) }}" method="POST" class="inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Sil</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $notes->links() }}</div>
    @endif
</div>
@endsection
