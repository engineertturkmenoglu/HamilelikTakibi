<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hamilelik Takibi') - Hamilelik Takibi</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: #e8a4b8;
            --color-primary-dark: #d4859e;
            --color-secondary: #9dd9d2;
            --color-accent: #ffb5a7;
            --color-background: #fef7f9;
            --color-surface: #ffffff;
            --color-text: #2d3142;
            --color-text-muted: #6b7280;
            --color-border: #f3e5e8;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--color-background); color: var(--color-text); min-height: 100vh; }
        .font-display { font-family: 'Playfair Display', serif; }
        .btn-primary { background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark)); color: white; border: none; padding: 0.6rem 1.25rem; border-radius: 12px; font-weight: 500; transition: transform 0.2s; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(232, 164, 184, 0.4); }
        .card { background: var(--color-surface); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid var(--color-border); overflow: hidden; }
        .nav-link { color: var(--color-text-muted); padding: 0.5rem 1rem; border-radius: 10px; transition: all 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--color-primary-dark); background: rgba(232, 164, 184, 0.15); }
        @media (max-width: 768px) { .btn-primary, .nav-link { min-height: 44px; min-width: 44px; display: inline-flex; align-items: center; justify-content: center; } }
    </style>
    @stack('styles')
</head>
<body class="antialiased">
    @auth
    <nav class="border-b border-gray-200/60 bg-white/80 backdrop-blur-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-4 sm:gap-8">
                    <a href="{{ route('dashboard') }}" class="font-display text-lg sm:text-xl font-semibold text-gray-800 shrink-0">Hamilelik Takibi</a>
                    <div id="nav-menu" class="hidden md:flex gap-1">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Panel</a>
                        @if($activePregnancy = auth()->user()->activePregnancy())
                        <a href="{{ route('pregnancies.show', $activePregnancy) }}" class="nav-link {{ request()->routeIs('pregnancies.show') ? 'active' : '' }}">Hamileliğim</a>
                        <a href="{{ route('pregnancies.appointments.index', $activePregnancy) }}" class="nav-link {{ request()->routeIs('pregnancies.appointments.*') ? 'active' : '' }}">Randevular</a>
                        <a href="{{ route('pregnancies.health-logs.index', $activePregnancy) }}" class="nav-link {{ request()->routeIs('pregnancies.health-logs.*') ? 'active' : '' }}">Sağlık</a>
                        <a href="{{ route('pregnancies.notes.index', $activePregnancy) }}" class="nav-link {{ request()->routeIs('pregnancies.notes.*') ? 'active' : '' }}">Notlar</a>
                        @endif
                        <a href="{{ route('pregnancies.index') }}" class="nav-link {{ request()->routeIs('pregnancies.index') ? 'active' : '' }}">Tüm Hamilelikler</a>
                        <a href="#" id="tour-trigger-desktop" class="nav-link">Rehber</a>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <button id="nav-toggle" type="button" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 touch-manipulation" aria-label="Menüyü aç">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <span class="hidden sm:inline text-sm text-gray-500 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-rose-600 transition px-2 py-1 touch-manipulation min-h-[44px]">Çıkış</button>
                    </form>
                </div>
            </div>
            {{-- Mobil menü --}}
            <div id="nav-dropdown" class="hidden md:hidden py-4 border-t border-gray-100">
                <div class="flex flex-col gap-1">
                    <a href="{{ route('dashboard') }}" class="nav-link py-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}">Panel</a>
                    @if($activePregnancy = auth()->user()->activePregnancy())
                    <a href="{{ route('pregnancies.show', $activePregnancy) }}" class="nav-link py-3 {{ request()->routeIs('pregnancies.show') ? 'active' : '' }}">Hamileliğim</a>
                    <a href="{{ route('pregnancies.appointments.index', $activePregnancy) }}" class="nav-link py-3 {{ request()->routeIs('pregnancies.appointments.*') ? 'active' : '' }}">Randevular</a>
                    <a href="{{ route('pregnancies.health-logs.index', $activePregnancy) }}" class="nav-link py-3 {{ request()->routeIs('pregnancies.health-logs.*') ? 'active' : '' }}">Sağlık</a>
                    <a href="{{ route('pregnancies.notes.index', $activePregnancy) }}" class="nav-link py-3 {{ request()->routeIs('pregnancies.notes.*') ? 'active' : '' }}">Notlar</a>
                    @endif
                    <a href="{{ route('pregnancies.index') }}" class="nav-link py-3 {{ request()->routeIs('pregnancies.index') ? 'active' : '' }}">Tüm Hamilelikler</a>
                    <a href="#" id="tour-trigger" class="nav-link py-3">Rehberi Başlat</a>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <main class="@auth py-8 @endauth">
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mb-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl">{{ session('success') }}</div>
        </div>
        @endif
        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mb-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">{{ session('error') }}</div>
        </div>
        @endif
        @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 mb-4">
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl">{{ session('info') }}</div>
        </div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-auto py-8 text-center text-sm text-gray-500 border-t border-gray-100">
        <p>Hamilelik Takibi &copy; {{ date('Y') }} — Sağlıklı hamilelikler dileriz</p>
    </footer>

    @auth
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('nav-toggle');
        const dropdown = document.getElementById('nav-dropdown');
        if (toggle && dropdown) {
            toggle.addEventListener('click', () => dropdown.classList.toggle('hidden'));
        }

        const tourTrigger = document.getElementById('tour-trigger');
        const tourTriggerDesktop = document.getElementById('tour-trigger-desktop');
        window.startHamilelikTakibiTour = function() {
            if (window.driver && window.driver.js && window.driver.js.driver) {
                const driverFn = window.driver.js.driver;
                const driverObj = driverFn({
                    showProgress: true,
                    steps: [
                        { element: '#tour-welcome', popover: { title: 'Hoş Geldiniz', description: 'Hamilelik Takibi uygulamasına hoş geldiniz. Bu rehber ile paneli tanıyacaksınız.' }},
                        { element: '#tour-summary', popover: { title: 'Hamilelik Özeti', description: 'Hamilelik haftanız, trimester ve tahmini doğum tarihiniz burada görünür.' }},
                        { element: '#tour-quick-access', popover: { title: 'Hızlı Erişim', description: 'Hamilelik detayı, randevu ekleme, sağlık kaydı ve not ekleme için hızlı bağlantılar.' }},
                        { popover: { title: 'Rehber Tamamlandı', description: 'Menüden "Rehber" veya "Rehberi Başlat" ile bu turu tekrar görebilirsiniz. Sağlıklı hamilelikler dileriz!' }}
                    ]
                });
                driverObj.drive();
            }
        };
        if (tourTrigger) tourTrigger.addEventListener('click', (e) => { e.preventDefault(); window.startHamilelikTakibiTour(); });
        if (tourTriggerDesktop) tourTriggerDesktop.addEventListener('click', (e) => { e.preventDefault(); window.startHamilelikTakibiTour(); });
    });
    </script>
    @endauth

    @stack('scripts')
</body>
</html>
