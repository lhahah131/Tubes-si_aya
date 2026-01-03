@extends('layouts.app')

@section('content')

<div class="mb-12 text-center animate-fadeIn">
    <h1 class="text-4xl font-bold font-playfair text-text-main mb-4">Pembayaran Aman 🔒</h1>
    <div class="flex items-center justify-center gap-4 text-xs font-bold uppercase tracking-widest text-text-muted">
        <span class="text-gray-400">1. Pengiriman</span>
        <span class="text-gray-300">——</span>
        <span class="text-primary-pink border-b-2 border-primary-pink pb-1">2. Pembayaran</span>
        <span class="text-gray-300">——</span>
        <span class="text-gray-400">3. Selesai</span>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-[20px] mb-6 flex items-center gap-2 shadow-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
@endif

<div class="flex flex-col lg:flex-row gap-8 max-w-5xl mx-auto">
    <div class="flex-1">
        @if(session('current_order'))
            <div class="bg-bg-card rounded-[2rem] p-8 shadow-soft border border-gray-50 relative overflow-hidden h-full">
                <div class="absolute -top-6 -right-6 opacity-5 rotate-12">
                    <span class="text-[8rem]">🧾</span>
                </div>
                
                <h3 class="text-2xl font-bold text-text-main font-playfair mb-6 flex items-center gap-3 relative z-10">
                    <span class="w-10 h-10 rounded-full bg-primary-pink/10 text-primary-pink flex items-center justify-center text-lg border border-primary-pink/20">i</span>
                     Detail Pesanan
                </h3>

                <div class="space-y-4 relative z-10">
                    <div class="flex justify-between items-center py-2 border-b border-primary-pink/5">
                        <span class="text-xs font-bold uppercase tracking-widest text-text-muted">No. Pesanan</span>
                        <span class="font-mono font-bold text-primary-pink">{{ session('current_order')['id'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-primary-pink/5">
                        <span class="text-xs font-bold uppercase tracking-widest text-text-muted">Nama</span>
                        <span class="font-medium text-text-main">{{ session('current_order')['name'] }}</span>
                    </div>
                    <div class="flex justify-between items-start py-2 border-b border-primary-pink/5">
                        <span class="text-xs font-bold uppercase tracking-widest text-text-muted">Alamat</span>
                        <span class="font-medium text-text-main text-right max-w-[200px] text-sm leading-relaxed">{{ session('current_order')['address'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b-2 border-dashed border-gray-200 mt-2">
                        <span class="text-xl font-bold text-text-main">Total Tagihan</span>
                        <span class="text-2xl font-bold text-primary-pink font-playfair">Rp {{ number_format(session('current_order')['total']) }}</span>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-red-50 border border-red-100 p-8 rounded-[24px] text-center">
                <div class="text-4xl mb-4">⚠️</div>
                <h3 class="font-bold text-text-main mb-2">Belum Ada Pesanan</h3>
                <p class="text-text-muted mb-6">Silahkan checkout produk terlebih dahulu untuk melakukan pembayaran.</p>
                <a href="/checkout" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-red-200 text-red-500 font-bold rounded-xl hover:bg-red-500 hover:text-white transition-all">
                    ← Kembali ke Checkout
                </a>
            </div>
        @endif
    </div>

    <div class="flex-1">
        <div class="bg-white/80 backdrop-blur rounded-[24px] p-8 shadow-soft border border-white h-full flex flex-col">
            <h3 class="text-xl font-bold text-text-main mb-6 flex items-center gap-2">
                <span>💳</span> Pilih Metode
            </h3>
            
            <form id="payment-form" method="POST" action="{{ route('payment.process') }}">
                @csrf
                <div class="grid grid-cols-1 gap-4 mb-8">


                    <!-- Transfer Option -->
                    <label class="relative group cursor-pointer block">
                        <input type="radio" name="payment_method" value="transfer" class="peer sr-only" onclick="toggleTransferDetails()">
                        <div class="p-6 rounded-2xl border-2 border-gray-100 bg-white hover:border-primary-pink/30 hover:shadow-soft peer-checked:bg-bg-card peer-checked:border-primary-pink peer-checked:shadow-md transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-primary-pink/5 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🏦</div>
                                <div>
                                    <div class="font-bold text-text-main text-lg group-hover:text-primary-pink transition-colors">Transfer Bank / QRIS</div>
                                    <div class="text-xs font-bold uppercase tracking-widest text-text-muted">BCA, Mandiri, E-Wallet</div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-1/2 right-6 -translate-y-1/2 w-6 h-6 rounded-full border-2 border-gray-200 peer-checked:border-primary-pink peer-checked:bg-primary-pink transition-all flex items-center justify-center">
                             <span class="w-2.5 h-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                        </div>
                    </label>

                    <!-- Transfer Details Section (Hidden by default) -->
                    <div id="transfer-details" class="hidden mt-2 p-6 bg-bg-card rounded-2xl border border-primary-pink/10 animate-fadeIn">
                        <p class="text-xs font-bold uppercase tracking-widest text-text-muted mb-3">Rekening Tujuan:</p>
                        <div class="space-y-3 mb-6">
                            <div class="px-4 py-3 bg-white rounded-xl border border-gray-100 flex justify-between items-center shadow-sm">
                                <span class="text-sm font-bold text-gray-600">BCA</span>
                                <span class="font-mono font-bold text-text-main tracking-wider">123-456-7890</span>
                            </div>
                             <div class="px-4 py-3 bg-white rounded-xl border border-gray-100 flex justify-between items-center shadow-sm">
                                <span class="text-sm font-bold text-gray-600">Mandiri</span>
                                <span class="font-mono font-bold text-text-main tracking-wider">000-111-222</span>
                            </div>
                        </div>

                        <p class="text-xs font-bold uppercase tracking-widest text-text-muted mb-3">Konfirmasi Pengirim:</p>
                        <div class="space-y-4">
                            <div>
                                <select name="bank_name" class="w-full px-5 py-3 text-sm font-medium bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-pink cursor-pointer transition-all">
                                    <option value="" disabled selected>-- Pilih Bank Anda --</option>
                                    <option value="BCA">BCA</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="Dana">Dana</option>
                                    <option value="OVO">OVO</option>
                                    <option value="Gopay">Gopay</option>
                                </select>
                            </div>
                            <div>
                                <input type="number" name="account_number" placeholder="Nomor Rekening / HP" class="w-full px-5 py-3 text-sm font-medium bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all">
                            </div>
                            <div>
                                <input type="text" name="account_holder" placeholder="Nama Pemilik Rekening" class="w-full px-5 py-3 text-sm font-medium bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all">
                            </div>
                        </div>
                    </div>

                    <label class="relative group cursor-pointer block">
                        <input type="radio" name="payment_method" value="cod" class="peer sr-only" onclick="toggleTransferDetails()">
                        <div class="p-6 rounded-2xl border-2 border-gray-100 bg-white hover:border-primary-pink/30 hover:shadow-soft peer-checked:bg-bg-card peer-checked:border-primary-pink peer-checked:shadow-md transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-primary-pink/5 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">📦</div>
                                <div>
                                    <div class="font-bold text-text-main text-lg group-hover:text-primary-pink transition-colors">COD (Bayar di Tempat)</div>
                                    <div class="text-xs font-bold uppercase tracking-widest text-text-muted">Bayar saat diterima</div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-1/2 right-6 -translate-y-1/2 w-6 h-6 rounded-full border-2 border-gray-200 peer-checked:border-primary-pink peer-checked:bg-primary-pink transition-all flex items-center justify-center">
                             <span class="w-2.5 h-2.5 rounded-full bg-white opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                        </div>
                    </label>
                </div>

                <button type="submit" class="w-full py-5 bg-primary-pink text-white font-bold rounded-2xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all duration-300 mt-auto flex items-center justify-center gap-2">
                    Konfirmasi Pembayaran ✅
                </button>
            </form>
            
            <div class="mt-8 p-4 bg-blue-50/50 rounded-xl border border-blue-100 text-sm text-blue-800">
                <strong class="block mb-1">Butuh Bantuan?</strong>
                Hubungi CS kami di <a href="#" class="underline hover:no-underline">support@aybi-supermarket.com</a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function toggleTransferDetails() {
        const transferRadio = document.querySelector('input[name="payment_method"][value="transfer"]');
        const detailsSection = document.getElementById('transfer-details');
        // Select both inputs and selects inside the details section
        const inputs = detailsSection.querySelectorAll('input, select');

        if (transferRadio.checked) {
            detailsSection.classList.remove('hidden');
            inputs.forEach(input => input.required = true);
        } else {
            detailsSection.classList.add('hidden');
            inputs.forEach(input => input.required = false);
        }
    }

    // Run on load to handle back button or validation errors
    document.addEventListener('DOMContentLoaded', toggleTransferDetails);
    
    // Attach listener to all radios just in case
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        // Listen to both click and change for robustness
        radio.addEventListener('change', toggleTransferDetails);
        radio.addEventListener('click', toggleTransferDetails);
    });
</script>
@endsection
