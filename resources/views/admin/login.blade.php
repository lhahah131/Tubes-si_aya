<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Aybi’s Supermarket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center font-outfit antialiased selection:bg-primary-pink/30 selection:text-primary-pink p-4">

    <!-- Background Pattern -->
    <div class="fixed inset-0 z-0 opacity-40 pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-pastel-pink/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-100/30 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
    </div>

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl p-8 md:p-12 border border-white/50 relative overflow-hidden z-10 backdrop-blur-sm">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="mb-4 inline-block p-4 bg-gray-50 rounded-full">
               <span class="text-4xl">🔐</span>
            </div>
            <h1 class="font-playfair font-bold text-3xl text-text-main mb-2">Admin Portal</h1>
            <p class="text-text-muted text-sm">Masuk untuk mengelola sistem supermarket.</p>
        </div>

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
            @csrf
            
            @if(session('error'))
                <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl text-center font-bold border border-red-100 animate-pulse">
                    🚫 {{ session('error') }}
                </div>
            @endif

            <div class="space-y-2">
                <label for="username" class="text-xs font-bold uppercase tracking-widest text-text-muted ml-1">Username / ID</label>
                <div class="relative group">
                    <input type="text" name="username" id="username" required 
                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-primary-pink/30 rounded-2xl focus:ring-0 focus:bg-white transition-all font-bold text-text-main placeholder-gray-300 outline-none"
                        placeholder="Masukkan ID Admin">
                    <span class="absolute right-5 top-1/2 -translate-y-1/2 text-xl opacity-50 grayscale group-focus-within:grayscale-0 group-focus-within:opacity-100 transition-all">🛡️</span>
                </div>
            </div>

            <div class="space-y-2">
                <label for="password" class="text-xs font-bold uppercase tracking-widest text-text-muted ml-1">Kunci Akses</label>
                <div class="relative group">
                    <input type="password" name="password" id="password" required 
                        class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-primary-pink/30 rounded-2xl focus:ring-0 focus:bg-white transition-all font-bold text-text-main placeholder-gray-300 outline-none"
                        placeholder="••••••••">
                    <span class="absolute right-5 top-1/2 -translate-y-1/2 text-xl opacity-50 grayscale group-focus-within:grayscale-0 group-focus-within:opacity-100 transition-all">🔑</span>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-text-main hover:bg-black text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 transform active:scale-95">
                Masuk ke Dashboard
            </button>
            
            <div class="text-center mt-8 pt-8 border-t border-gray-100">
                <a href="{{ url('/') }}" class="text-xs font-bold text-text-muted hover:text-primary-pink transition-colors inline-flex items-center gap-2">
                   <span>🏠</span> Kembali ke Halaman Utama
                </a>
            </div>
        </form>
    </div>

</body>
</html>
