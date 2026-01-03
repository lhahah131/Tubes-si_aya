@extends('layouts.app')

@section('content')
<div id="info-page" class="max-w-4xl mx-auto">
    <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-white">
        <div class="px-8 py-10 border-b border-gray-100 bg-gradient-to-r from-dusty-rose/5 to-white flex flex-col items-center text-center">
            <div class="w-20 h-20 bg-pastel-pink-light rounded-3xl flex items-center justify-center text-4xl mb-6 shadow-sm">
                ℹ️
            </div>
            <h2 class="text-4xl font-bold font-playfair text-text-main mb-4">Tentang Kami</h2>
            <div class="w-16 h-1.5 bg-dusty-rose/30 rounded-full mb-6"></div>
            <p class="text-lg text-text-muted leading-relaxed max-w-2xl">
                Supermarket online terpercaya pilihan keluarga dengan kualitas produk terbaik dan pengiriman secepat kilat.
            </p>
        </div>

        <div class="p-8 md:p-12 space-y-12">
            <!-- Stats/Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50/50 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all group border border-gray-100">
                    <div class="text-5xl mb-5 group-hover:scale-110 transition-transform">🏪</div>
                    <h4 class="font-bold text-text-main text-lg mb-2">Sejak 2020</h4>
                    <p class="text-sm text-text-muted">Melayani lebih dari 10.000 pelanggan setia di seluruh Indonesia.</p>
                </div>
                <div class="bg-gray-50/50 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all group border border-gray-100">
                    <div class="text-5xl mb-5 group-hover:scale-110 transition-transform">📦</div>
                    <h4 class="font-bold text-text-main text-lg mb-2">Lengkap</h4>
                    <p class="text-sm text-text-muted">Tersedia lebih dari 1.000 produk harian berkualitas tinggi.</p>
                </div>
                <div class="bg-gray-50/50 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all group border border-gray-100">
                    <div class="text-5xl mb-5 group-hover:scale-110 transition-transform">🚚</div>
                    <h4 class="font-bold text-text-main text-lg mb-2">Cepat</h4>
                    <p class="text-sm text-text-muted">Layanan pengiriman di hari yang sama untuk area tertentu.</p>
                </div>
            </div>

            <!-- Contact/Location -->
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-[2rem] p-8 md:p-10 border border-gray-100 shadow-inner">
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <h4 class="text-xl font-bold text-text-main flex items-center gap-3">
                            <span class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">📍</span> 
                            Lokasi Kami
                        </h4>
                        <div class="pl-13">
                            <p class="text-text-muted leading-relaxed">
                                Jl. Contoh No. 123, <br>
                                Kota Bandung, Jawa Barat, <br>
                                Indonesia - 40123
                            </p>
                            <button class="mt-4 text-dusty-rose-dark font-bold text-sm hover:underline flex items-center gap-2">
                                Lihat di Google Maps →
                            </button>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <h4 class="text-xl font-bold text-text-main flex items-center gap-3">
                            <span class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">📞</span> 
                            Hubungi Kami
                        </h4>
                        <div class="pl-13 space-y-4">
                            <div class="group cursor-pointer">
                                <span class="text-xs font-black uppercase tracking-widest text-gray-400 block mb-1">WhatsApp</span>
                                <span class="text-text-main font-bold group-hover:text-dusty-rose transition-colors">0812-3456-7890</span>
                            </div>
                            <div class="group cursor-pointer">
                                <span class="text-xs font-black uppercase tracking-widest text-gray-400 block mb-1">Email</span>
                                <span class="text-text-main font-bold group-hover:text-dusty-rose transition-colors">hello@aybisupermarket.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-50 px-8 py-6 text-center border-t border-gray-100">
            <a href="{{ url('/catalog') }}" class="inline-flex items-center gap-2 text-dusty-rose-dark font-bold hover:gap-4 transition-all">
                ← Kembali Belanja
            </a>
        </div>
    </div>
</div>
@endsection
