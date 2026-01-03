@extends('layouts.app')

@section('content')
<div id="payment-info-page" class="max-w-4xl mx-auto">
    <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-white">
        <div class="px-8 py-10 border-b border-gray-100 bg-gradient-to-r from-dusty-rose/5 to-white flex flex-col items-center text-center">
            <div class="w-20 h-20 bg-pastel-pink-light rounded-3xl flex items-center justify-center text-4xl mb-6 shadow-sm">
                💳
            </div>
            <h2 class="text-4xl font-bold font-playfair text-text-main mb-4">Metode Pembayaran</h2>
            <div class="w-16 h-1.5 bg-dusty-rose/30 rounded-full mb-6"></div>
            <p class="text-lg text-text-muted leading-relaxed max-w-2xl">
                Kami menyediakan berbagai pilihan pembayaran untuk memudahkan transaksi belanja Anda.
            </p>
        </div>

        <div class="p-8 md:p-12 space-y-10">
            <div class="grid gap-6">
                <!-- COD -->
                <div class="flex items-center gap-8 p-8 bg-green-50/50 rounded-3xl border border-green-100 hover:bg-green-50 hover:shadow-lg transition-all group">
                    <div class="text-6xl group-hover:scale-110 transition-transform">💵</div>
                    <div class="flex-1">
                        <h4 class="font-bold text-green-800 text-xl mb-2">Cash on Delivery (COD)</h4>
                        <p class="text-green-700/80 leading-relaxed">
                            Bayar langsung secara tunai saat barang sampai di rumah Anda. Pastikan Anda menyiapkan uang pas untuk memudahkan kurir kami.
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <span class="px-4 py-2 bg-white text-green-600 rounded-full text-xs font-black uppercase tracking-widest border border-green-200">Terpopuler</span>
                    </div>
                </div>
                
                <!-- Transfer Bank -->
                <div class="flex items-center gap-8 p-8 bg-blue-50/50 rounded-3xl border border-blue-100 hover:bg-blue-50 hover:shadow-lg transition-all group">
                    <div class="text-6xl group-hover:scale-110 transition-transform">🏦</div>
                    <div class="flex-1">
                        <h4 class="font-bold text-blue-800 text-xl mb-2">Transfer Bank Terverifikasi</h4>
                        <p class="text-blue-700/80 leading-relaxed">
                            Kami menerima transfer dari berbagai bank ternama seperti BCA, Mandiri, BNI, dan BRI. Konfirmasi otomatis akan diproses setelah pembayaran.
                        </p>
                    </div>
                </div>

                <!-- E-Wallet -->
                <div class="flex items-center gap-8 p-8 bg-purple-50/50 rounded-3xl border border-purple-100 hover:bg-purple-50 hover:shadow-lg transition-all group">
                    <div class="text-6xl group-hover:scale-110 transition-transform">📱</div>
                    <div class="flex-1">
                        <h4 class="font-bold text-purple-800 text-xl mb-2">E-Wallet & QRIS</h4>
                        <p class="text-purple-700/80 leading-relaxed">
                            Bayar lebih praktis menggunakan GoPay, OVO, DANA, ShopeePay, atau scan kode QRIS kami yang tersedia di halaman checkout.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Important Info -->
            <div class="bg-amber-50 rounded-[2rem] p-8 md:p-10 border border-amber-100 shadow-inner relative overflow-hidden">
                <div class="absolute -top-10 -right-10 text-9xl opacity-10">💡</div>
                <div class="relative z-10">
                    <h4 class="text-xl font-bold text-amber-900 mb-4 flex items-center gap-2">
                        <span>💡</span> Tips Pembayaran Aman
                    </h4>
                    <ul class="space-y-3 text-amber-800/90 text-sm">
                        <li class="flex gap-3">
                            <span class="text-amber-500 font-bold">•</span>
                            <span>Mohon simpan bukti transfer Anda sampai pesanan dinyatakan berhasil atau sudah Anda terima.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-amber-500 font-bold">•</span>
                            <span>Proses verifikasi manual (Transfer Bank) biasanya memakan waktu maksimal 1x24 jam kerja.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-amber-500 font-bold">•</span>
                            <span>Jangan berikan bukti transfer kepada pihak manapun selain melalui sistem resmi atau CS Aybi Store.</span>
                        </li>
                    </ul>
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
