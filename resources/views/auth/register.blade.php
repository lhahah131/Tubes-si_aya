@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12">
    <div class="w-full max-w-md bg-white rounded-[2rem] p-10 shadow-deep border border-gray-50 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 opacity-5 rotate-12">
            <span class="text-[12rem]">📝</span>
        </div>

        <div class="text-center mb-10 relative z-10">
            <h2 class="text-4xl font-bold font-playfair text-text-main mb-2">Daftar Akun</h2>
            <p class="text-text-muted font-medium">Bergabunglah dengan Aybi's Premium</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-500 p-4 rounded-2xl mb-6 text-sm font-medium border border-red-100/50">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-5 relative z-10">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-text-main mb-2 ml-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full px-5 py-4 rounded-2xl border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink bg-bg-card transition-all placeholder:text-gray-300 font-medium" placeholder="Nama Anda">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-text-main mb-2 ml-1">Email</label>
                <input type="email" name="email" required class="w-full px-5 py-4 rounded-2xl border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink bg-bg-card transition-all placeholder:text-gray-300 font-medium" placeholder="user@example.com">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-text-main mb-2 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required class="w-full px-5 py-4 rounded-2xl border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink bg-bg-card transition-all placeholder:text-gray-300 font-medium pr-12" placeholder="••••••••">
                    <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-400 hover:text-primary-pink focus:outline-none transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="icon-password">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-text-main mb-2 ml-1">Konfirmasi Password</label>
                 <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-5 py-4 rounded-2xl border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink bg-bg-card transition-all placeholder:text-gray-300 font-medium pr-12" placeholder="••••••••">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation')" class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-400 hover:text-primary-pink focus:outline-none transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="icon-password_confirmation">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-5 bg-primary-pink text-white font-bold rounded-2xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all mt-4">
                Daftar Sekarang ✨
            </button>
        </form>

        <p class="mt-10 text-center text-text-muted text-sm relative z-10 font-medium">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-primary-pink font-bold hover:underline">Masuk Disini</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePasswordVisibility(id) {
        const input = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
        }
    }
</script>
@endsection
