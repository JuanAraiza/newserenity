<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Serenity Rentals')</title>
    <meta name="description" content="@yield('meta_description', 'Vacation rentals y long term stays en Serenity Rentals.')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', trim((string) View::yieldContent('title', 'Serenity Rentals')))">
    <meta property="og:description" content="@yield('og_description', trim((string) View::yieldContent('meta_description', 'Vacation rentals y long term stays en Serenity Rentals.')))">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('favicon.ico'))">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', trim((string) View::yieldContent('og_title', View::yieldContent('title', 'Serenity Rentals'))))">
    <meta name="twitter:description" content="@yield('twitter_description', trim((string) View::yieldContent('og_description', View::yieldContent('meta_description', 'Vacation rentals y long term stays en Serenity Rentals.'))))">
    <meta name="twitter:image" content="@yield('twitter_image', trim((string) View::yieldContent('og_image', asset('favicon.ico'))))">

    @yield('structured_data')

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-stone-100 text-slate-900 antialiased">
    <div class="bg-slate-900 text-stone-100 text-xs border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-2">
            <p class="hidden sm:block">Serenity Vacation Rentals · San Miguel de Allende</p>
            <p class="sm:hidden text-[11px] tracking-wide">Serenity Vacation Rentals</p>
            <div class="flex items-center gap-3 text-stone-300">
                <span class="hidden sm:inline">Currency: USD</span>
                <span class="hidden sm:inline">English (US)</span>
                <span class="hidden md:inline">+52 415 152 7395</span>
                <span class="sm:hidden">USD</span>
                <span>❤</span>
                <span class="hidden sm:inline">Favorites</span>
            </div>
        </div>
    </div>

    <header class="bg-white/95 backdrop-blur border-b border-stone-300 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3 sm:py-4 grid grid-cols-2 lg:grid-cols-3 items-center gap-3 sm:gap-4">
            <div class="hidden lg:flex items-center gap-2 text-[11px] uppercase tracking-[0.16em] text-slate-500">
                <span>Serenity</span>
                <span>•</span>
                <span>Vacation Rentals</span>
            </div>
            <a href="{{ route('home') }}" class="text-base sm:text-xl font-semibold tracking-tight justify-self-start lg:justify-self-center">Serenity Rentals</a>
            <nav class="flex items-center gap-3 sm:gap-6 text-xs sm:text-sm font-medium justify-self-end">
                <a href="{{ route('home') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('home') ? 'text-amber-700' : 'text-slate-700' }}">Inicio</a>
                <a href="{{ route('properties.index') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('properties.*') ? 'text-amber-700' : 'text-slate-700' }}">Rentals</a>
                <a href="{{ route('properties.index') }}" class="hidden sm:inline text-slate-700 hover:text-amber-700 transition-colors">Favorites</a>
            </nav>
        </div>
        <div class="max-w-7xl mx-auto px-4 pb-3 sm:pb-4">
            <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-700 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                @yield('header_actions')
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 pb-3 hidden sm:block">
            <nav class="flex flex-wrap items-center gap-x-5 gap-y-1 text-[11px] uppercase tracking-[0.16em] text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-stone-900">FAQ</a>
                <a href="{{ route('home') }}" class="hover:text-stone-900">About Us</a>
                <a href="{{ route('home') }}" class="hover:text-stone-900">San Miguel de Allende</a>
                <a href="{{ route('home') }}" class="hover:text-stone-900">Contact</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-5 sm:py-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 p-3 text-sm">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-10 border-t border-stone-300 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-4 gap-8 text-sm">
            <div>
                <h3 class="font-semibold text-base mb-2">Serenity Vacation Rentals</h3>
                <p class="text-slate-600">Jesús 11, Centro</p>
                <p class="text-slate-600">San Miguel de Allende, GTO México</p>
            </div>
            <div>
                <h3 class="font-semibold text-base mb-2">Contacto</h3>
                <p class="text-slate-600">+52 415 152 7395</p>
                <p class="text-slate-600">rental@serenitysanmiguel.com</p>
            </div>
            <div>
                <h3 class="font-semibold text-base mb-2">Navegación</h3>
                <div class="space-y-1 text-slate-600">
                    <a href="{{ route('home') }}" class="block hover:text-stone-900">Inicio</a>
                    <a href="{{ route('properties.index') }}" class="block hover:text-stone-900">Propiedades</a>
                    <a href="{{ route('properties.index') }}" class="block hover:text-stone-900">Favorites</a>
                </div>
            </div>
            <div>
                <h3 class="font-semibold text-base mb-2">Legal</h3>
                <div class="space-y-1 text-slate-600">
                    <a href="#" class="block hover:text-stone-900">General conditions</a>
                    <a href="#" class="block hover:text-stone-900">Cookies policy</a>
                    <a href="#" class="block hover:text-stone-900">Legal Notice</a>
                    <a href="#" class="block hover:text-stone-900">Privacy policy</a>
                </div>
            </div>
        </div>
        <div class="border-t border-stone-200">
            <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                <p>Powered by Serenity Rentals</p>
                <div class="flex items-center gap-2 uppercase tracking-wide">
                    <span class="rounded border border-slate-300 px-2 py-1">Bank transfer</span>
                    <span class="rounded border border-slate-300 px-2 py-1">Stripe</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
