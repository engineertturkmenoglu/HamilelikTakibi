@extends('layouts.app')

@section('title', 'Ana Sayfa')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
        <h1 class="font-display text-5xl md:text-6xl font-semibold text-gray-800 mb-4">Hamilelik Takibi</h1>
        <p class="text-xl text-gray-600 mb-10">Hamileliğinizin her anını takip edin. Doğum tarihinizi hesaplayın, bebeğinizin gelişimini izleyin.</p>
        
        @auth
            <a href="{{ route('dashboard') }}" class="btn-primary inline-block text-lg px-8 py-3">Panele Git</a>
        @else
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}" class="btn-primary inline-block text-lg px-8 py-3 text-center">Giriş Yap</a>
                <a href="{{ route('register') }}" class="inline-block text-lg px-8 py-3 rounded-xl border-2 border-rose-200 text-rose-700 hover:bg-rose-50 transition text-center">Kayıt Ol</a>
            </div>
        @endauth
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 max-w-4xl w-full">
        <div class="card p-6 text-center">
            <div class="w-14 h-14 rounded-full bg-rose-100 flex items-center justify-center mx-auto mb-3 text-2xl">📅</div>
            <h3 class="font-semibold text-gray-800 mb-2">Doğum Tarihi Hesaplama</h3>
            <p class="text-sm text-gray-600">Son adet tarihinize göre tahmini doğum tarihinizi hesaplayın</p>
        </div>
        <div class="card p-6 text-center">
            <div class="w-14 h-14 rounded-full bg-teal-100 flex items-center justify-center mx-auto mb-3 text-2xl">👶</div>
            <h3 class="font-semibold text-gray-800 mb-2">Haftalık Gelişim</h3>
            <p class="text-sm text-gray-600">Her hafta bebeğinizin gelişimi hakkında bilgi alın</p>
        </div>
        <div class="card p-6 text-center">
            <div class="w-14 h-14 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-3 text-2xl">💝</div>
            <h3 class="font-semibold text-gray-800 mb-2">Sağlık Takibi</h3>
            <p class="text-sm text-gray-600">Kilo, randevu ve notlarınızı tek yerde tutun</p>
        </div>
    </div>
</div>
@endsection
