<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aybi’s Supermarket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-bg-white min-h-screen text-text-main font-outfit antialiased selection:bg-primary-pink/30 selection:text-primary-pink">

<header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-50">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-2xl font-bold font-playfair text-text-main hover:text-primary-pink transition-all">
            Aybi's <span class="text-primary-pink">Supermarket</span>
        </a>
        
        <nav class="hidden md:flex items-center gap-10">
            <a href="#" onclick="showSection('home'); return false;" class="text-sm font-bold uppercase tracking-widest text-text-muted hover:text-primary-pink transition-colors relative group">
                Home
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-pink transition-all group-hover:w-full"></span>
            </a>
            <a href="#" onclick="showSection('katalog'); return false;" class="text-sm font-bold uppercase tracking-widest text-text-muted hover:text-primary-pink transition-colors relative group">
                Katalog
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-pink transition-all group-hover:w-full"></span>
            </a>
            <a href="#" onclick="showSection('info'); return false;" class="text-sm font-bold uppercase tracking-widest text-text-muted hover:text-primary-pink transition-colors relative group">
                Info
                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-pink transition-all group-hover:w-full"></span>
            </a>
            
            @if(session('user'))
            <a href="{{ route('orders.index') }}" class="text-sm font-bold uppercase tracking-widest text-text-muted hover:text-primary-pink transition-colors relative group {{ request()->routeIs('orders.index') ? 'text-primary-pink' : '' }}">
                Pesanan
                <span class="absolute -bottom-1 left-0 h-0.5 bg-primary-pink transition-all {{ request()->routeIs('orders.index') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
            </a>
            @endif



            <!-- Auth Links -->
            @if(session('user'))
                <div class="relative group cursor-pointer">
                    <span class="text-sm font-bold uppercase tracking-widest text-text-main flex items-center gap-2 hover:text-primary-pink">
                        👤 {{ session('user')['name'] }}
                    </span>
                    <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-deep border border-gray-100 hidden group-hover:block p-2 text-left z-50">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-sm font-bold uppercase tracking-widest text-text-muted hover:text-primary-pink transition-colors">
                    Masuk
                </a>
            @endif
            
            <a href="#" onclick="openCartSidebar(); return false;" class="relative group p-2.5 rounded-2xl bg-bg-card hover:bg-primary-pink/5 transition-all">
                <span class="text-xl group-hover:scale-110 transition-transform block">🛒</span>
                @php
                    $cartCount = count(session()->get('cart', []));
                @endphp
                @if($cartCount > 0)
                    <span id="cart-badge" class="absolute -top-1.5 -right-1.5 bg-primary-pink text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-soft animate-bounce">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </nav>

        <!-- Mobile Menu Button (Optional, simple placeholder) -->
        <button class="md:hidden text-2xl text-text-main">☰</button>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-8">
    @yield('content')
</main>

<footer class="py-12 text-center text-text-muted bg-bg-card border-t border-primary-pink/5">
    <p class="font-bold text-sm tracking-widest uppercase">© 2025 Aybi’s Supermarket • Melayani dengan Hati 🌸</p>
</footer>

@yield('scripts')
</body>
</html>
