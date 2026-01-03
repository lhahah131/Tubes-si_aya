<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Aybi’s Supermarket</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        /* Custom scrollbar for sidebar */
        aside::-webkit-scrollbar { width: 4px; }
        aside::-webkit-scrollbar-track { background: transparent; }
        aside::-webkit-scrollbar-thumb { background: #E38BAE; border-radius: 4px; }
        /* Hide scrollbar for main content in some browsers for cleaner look */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Header (Visible only on mobile) -->
    <header class="md:hidden flex items-center justify-between bg-white px-6 py-4 shadow-sm z-50 fixed top-0 w-full font-playfair text-xl font-bold text-dusty-rose">
        Aybi's Admin
        <button onclick="toggleSidebar()" class="text-gray-600 focus:outline-none p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </header>

    <!-- Sidebar (Fixed on Desktop, Off-canvas on Mobile) -->
    <aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-100 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-2xl md:shadow-none flex flex-col pt-20 md:pt-0">
        <!-- Brand (Desktop) -->
        <div class="hidden md:flex h-20 items-center justify-center border-b border-gray-100 bg-white sticky top-0 z-10">
            <span class="text-2xl font-bold font-playfair text-dusty-rose-dark">Aybi's Admin</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1 custom-scrollbar">
            <div class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Utama</div>
            
            <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-pastel-pink text-dusty-rose-dark font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-dusty-rose' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-dusty-rose-dark' : 'text-gray-400 group-hover:text-dusty-rose' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            
            <a href="{{ route('admin.products') }}" class="group flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.products') ? 'bg-pastel-pink text-dusty-rose-dark font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-dusty-rose' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.products') ? 'text-dusty-rose-dark' : 'text-gray-400 group-hover:text-dusty-rose' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Produk
            </a>

            <a href="{{ route('admin.orders') }}" class="group flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.orders') ? 'bg-pastel-pink text-dusty-rose-dark font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-dusty-rose' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.orders') ? 'text-dusty-rose-dark' : 'text-gray-400 group-hover:text-dusty-rose' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Pesanan
            </a>

            <div class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6">Manajemen</div>

            <a href="{{ route('admin.users') }}" class="group flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('admin.users') ? 'bg-pastel-pink text-dusty-rose-dark font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-dusty-rose' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.users') ? 'text-dusty-rose-dark' : 'text-gray-400 group-hover:text-dusty-rose' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                User
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-100 bg-gray-50/50">
             <a href="/" target="_blank" class="flex items-center gap-3 px-4 py-3 mb-2 text-sm font-medium rounded-xl text-gray-600 hover:bg-white hover:shadow-sm hover:text-blue-500 transition-all group">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Lihat Website
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-red-500 hover:bg-red-50 hover:text-red-600 transition-all w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden backdrop-blur-sm transition-opacity opacity-0"></div>

    <!-- Main Content Wrapper -->
    <div class="flex-1 md:ml-64 flex flex-col min-h-screen transition-all duration-300">
        
        <!-- Sticky Admin Header -->
        <header class="bg-white/90 backdrop-blur-md sticky top-0 z-20 border-b border-gray-100 px-6 py-4 flex items-center justify-between pt-20 md:pt-4">
             <div>
                <!-- Page Title populated from View -->
                <h2 class="text-xl font-bold font-playfair text-gray-800">@yield('title')</h2>
                <p class="text-xs text-gray-500 mt-0.5 hidden sm:block">@yield('subtitle')</p>
            </div>

            <div class="flex items-center gap-6">


                <!-- Notification Bell (Removed) -->
                
                <!-- Profile -->
                <div class="flex items-center gap-3 pl-6 border-l border-gray-100 cursor-pointer group">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-bold text-gray-700 group-hover:text-dusty-rose transition-colors">Admin Aybi</div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-wider font-bold">Super Admin</div>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin+Aybi&background=ffb7b2&color=fff&bold=true" alt="Admin" class="h-10 w-10 rounded-full shadow-md ring-2 ring-white group-hover:ring-dusty-rose/20 transition-all">
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6 md:p-8 bg-gray-50 w-full overflow-x-hidden">
            @yield('content')
        </main>


    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                // Open sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => { overlay.classList.remove('opacity-0'); }, 10);
            } else {
                // Close sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => { overlay.classList.add('hidden'); }, 300);
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
