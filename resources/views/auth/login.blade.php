@extends('layouts.app')

@section('title', 'Giriş Yap')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4">
    <div class="card w-full max-w-md p-8">
        <h1 class="font-display text-2xl font-semibold text-gray-800 mb-6 text-center">Giriş Yap</h1>

        <div class="mb-6 rounded-xl border border-rose-100 bg-rose-50/70 p-4">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-600">Demo hesap</p>
                    <p class="mt-2 text-sm text-gray-700">
                        E-posta: <span class="select-all font-mono font-semibold text-gray-900">test@example.com</span><br>
                        Şifre: <span class="select-all font-mono font-semibold text-gray-900">password</span>
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Gebelik haftası, kontroller ve kayıtlarla dolu örnek hesap.</p>
                </div>
                <button type="button"
                        onclick="document.getElementById('email').value='test@example.com';document.getElementById('password').value='password';"
                        class="shrink-0 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-100">
                    Bilgileri doldur
                </button>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-posta</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('email') border-red-300 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Şifre</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-300 @error('password') border-red-300 @enderror">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                <label for="remember" class="ml-2 text-sm text-gray-600">Beni hatırla</label>
            </div>

            <button type="submit" class="btn-primary w-full py-3">Giriş Yap</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Hesabınız yok mu? <a href="{{ route('register') }}" class="text-rose-600 hover:text-rose-700 font-medium">Kayıt olun</a>
        </p>
    </div>
</div>
@endsection
