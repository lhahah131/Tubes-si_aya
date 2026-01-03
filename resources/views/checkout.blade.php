@extends('layouts.app')

@section('content')
<div class="min-h-screen py-10 bg-gray-50/50">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Headers/Steps -->
        <div class="mb-12 text-center animate-fadeIn">
            <h1 class="text-4xl font-bold font-playfair text-text-main mb-4">Checkout Aman 🔒</h1>
            <div class="flex items-center justify-center gap-4 text-xs font-bold uppercase tracking-widest text-text-muted">
                <span class="text-primary-pink border-b-2 border-primary-pink pb-1">1. Pengiriman</span>
                <span class="text-gray-300">——</span>
                <span class="text-gray-400">2. Pembayaran</span>
                <span class="text-gray-300">——</span>
                <span class="text-gray-400">3. Selesai</span>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-12 items-start animate-fadeIn" style="animation-delay: 0.1s;">
            
            <!-- Left Column: Form -->
            <div class="lg:col-span-7 space-y-8">
               <!-- Form Card -->
               <div class="bg-white rounded-[2rem] p-8 shadow-soft border border-gray-50">
                   <h3 class="text-2xl font-bold text-text-main font-playfair mb-6 flex items-center gap-3">
                       <span class="w-10 h-10 rounded-full bg-primary-pink/10 text-primary-pink flex items-center justify-center text-lg border border-primary-pink/20">1</span>
                       Informasi Pengiriman
                   </h3>
                   
                   @if(session('error'))
                       <div class="bg-red-50 text-red-500 p-4 rounded-2xl mb-6 text-sm font-medium border border-red-100 flex items-center gap-3">
                           <span>⚠️</span> {{ session('error') }}
                       </div>
                   @endif

                   <form id="checkout-form" action="{{ url('/checkout') }}" method="POST" class="space-y-6">
                       @csrf
                       
                       <div class="grid md:grid-cols-2 gap-6">
                           <div class="space-y-2">
                               <label class="text-xs font-bold uppercase tracking-widest text-text-main ml-1">Nama Lengkap</label>
                               <input type="text" name="name" value="{{ session('user')['name'] ?? '' }}" required 
                                      class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-bg-card focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all font-medium placeholder:text-gray-300"
                                      placeholder="Nama Penerima">
                           </div>
                           <div class="space-y-2">
                               <label class="text-xs font-bold uppercase tracking-widest text-text-main ml-1">Nomor Telepon</label>
                               <input type="tel" name="phone" required placeholder="08xxxxxxxxxx"
                                      class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-bg-card focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all font-medium placeholder:text-gray-300">
                           </div>
                       </div>

                       <div class="space-y-2">
                           <label class="text-xs font-bold uppercase tracking-widest text-text-main ml-1">Alamat Lengkap</label>
                           <textarea name="address" rows="3" required placeholder="Nama Jalan, Nomor Rumah, Kecamatan, Kota..."
                                     class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-bg-card focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all font-medium placeholder:text-gray-300"></textarea>
                       </div>
                       
                       <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100/50 flex gap-4 items-start">
                           <span class="text-2xl">ℹ️</span>
                           <div>
                               <h5 class="font-bold text-blue-800 text-sm mb-1">Catatan Pengiriman</h5>
                               <p class="text-xs text-blue-600 leading-relaxed">Pastikan alamat yang anda masukkan benar dan lengkap agar kurir kami dapat mengantar pesanan anda dengan cepat dan tepat.</p>
                           </div>
                       </div>
                   </form>
               </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="lg:col-span-5 space-y-8 sticky top-32">
                <div class="bg-white rounded-[2rem] p-8 shadow-deep border border-gray-50 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 opacity-5 rotate-12">
                       <span class="text-[10rem]">🧾</span>
                    </div>

                    <h3 class="text-2xl font-bold text-text-main font-playfair mb-6 relative z-10">Ringkasan Pesanan</h3>
                    
                    <div class="space-y-4 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar relative z-10 mb-6">
                        @foreach($cart as $item)
                        <div class="flex gap-4 items-center group">
                            <div class="w-16 h-16 bg-bg-card rounded-xl p-2 flex items-center justify-center border border-gray-100 group-hover:border-primary-pink/20 transition-colors">
                                <img src="{{ $item['img'] }}" class="max-w-full max-h-full object-contain">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-text-main text-sm line-clamp-1">{{ $item['name'] }}</h4>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-xs text-text-muted">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                    <span class="text-sm font-bold text-primary-pink">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-dashed border-gray-200 pt-6 space-y-3 relative z-10">
                        <div class="flex justify-between text-sm text-text-muted font-medium">
                            <span>Subtotal Produk</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-text-muted font-medium">
                            <span>Biaya Pengiriman</span>
                            <span>Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-text-main pt-2">
                            <span>Total Tagihan</span>
                            <span class="text-primary-pink font-playfair">Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" form="checkout-form" 
                            class="w-full mt-8 py-5 bg-primary-pink text-white font-bold rounded-2xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all flex items-center justify-center gap-3 relative z-10 uppercase tracking-widest text-sm">
                        Lanjut Pembayaran ➡️
                    </button>
                    
                    <div class="mt-6 text-center text-[10px] text-gray-400 font-bold uppercase tracking-widest relative z-10">
                        <p class="flex items-center justify-center gap-2">
                            <span>🛡️ 100% Aman</span> • <span>📦 Garansi Segar</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom scrollbar for order summary */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #f3f4f6;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #e5e7eb;
}
</style>
@endsection
