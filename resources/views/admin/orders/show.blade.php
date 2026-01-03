@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('subtitle', 'ID: #' . $order['id'])

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-primary-pink transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Pesanan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Info & Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                 <div class="flex justify-between items-start mb-8">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-3 {{ $order['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : ($order['status'] == 'Pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600') }}">
                            {{ $order['status'] }}
                        </span>
                        <h2 class="text-2xl font-bold font-playfair text-text-main">Rincian Barang</h2>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-text-muted font-bold uppercase tracking-widest mb-1">Tanggal Pesanan</p>
                        <p class="text-sm font-bold text-text-main">{{ date('d F Y, H:i', strtotime($order['date'])) }}</p>
                    </div>
                </div>

                <div class="space-y-6">
                    @foreach($order['items'] as $item)
                        <div class="flex items-center gap-6 p-4 rounded-2xl border border-gray-50 hover:border-gray-100 transition-colors">
                            <div class="w-16 h-16 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 text-3xl">
                                📦
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-text-main text-lg">{{ $item['name'] }}</h4>
                                <p class="text-xs text-text-muted font-bold">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg text-text-main">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                 <div class="border-t border-gray-100 mt-8 pt-6 flex justify-between items-center">
                    <p class="font-bold text-text-main text-lg">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-primary-pink font-playfair">Rp {{ number_format($order['total'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <h3 class="font-bold font-playfair text-xl text-text-main mb-6 flex items-center gap-2">
                    <span>👤</span> Informasi Penerima
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <p class="text-xs text-text-muted font-bold uppercase tracking-widest mb-2">Nama Penerima</p>
                        <p class="font-bold text-text-main text-lg">{{ $order['delivery']['name'] ?? $order['name'] ?? 'Nama Tidak Tersedia' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-text-muted font-bold uppercase tracking-widest mb-2">Kontak</p>
                        <p class="font-bold text-text-main">{{ $order['delivery']['phone'] ?? $order['phone'] ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-text-muted font-bold uppercase tracking-widest mb-2">Alamat Pengiriman</p>
                        <p class="font-bold text-text-main leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                            {{ $order['delivery']['address'] ?? $order['address'] ?? 'Alamat tidak tersedia' }}
                        </p>
                    </div>
                    <div>
                         <p class="text-xs text-text-muted font-bold uppercase tracking-widest mb-2">Metode Pembayaran</p>
                         <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-lg border border-gray-100">
                             <span class="text-lg">💳</span>
                             <span class="font-bold text-sm uppercase">{{ $order['payment_method'] ?? 'COD' }}</span>
                         </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <h3 class="font-bold font-playfair text-xl text-text-main mb-6">Kelola Status Pesanan</h3>
                
                <form id="status-form" action="{{ route('admin.orders.confirm', $order['id']) }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-text-muted uppercase tracking-widest mb-3">Pilih Status Baru</label>
                        <select name="status" id="status-select" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-pink cursor-pointer font-bold text-text-main transition-all">
                            <option value="Pending" {{ $order['status'] == 'Pending' ? 'selected' : '' }}>Pending ⏳</option>
                            <option value="Dikonfirmasi" {{ $order['status'] == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi ✅</option>
                            <option value="Diproses" {{ $order['status'] == 'Diproses' ? 'selected' : '' }}>Diproses 📦</option>
                            <option value="Selesai" {{ $order['status'] == 'Selesai' ? 'selected' : '' }}>Selesai ✨</option>
                            <option value="Dibatalkan" {{ $order['status'] == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan ❌</option>
                        </select>
                    </div>

                    <button type="button" onclick="confirmStatusUpdate()" class="w-full py-4 bg-primary-pink hover:bg-primary-pink-dark text-white font-bold rounded-xl shadow-lg shadow-primary-pink/20 transition-all flex items-center justify-center gap-2 hover:-translate-y-1">
                        Update Status
                    </button>
                    <p class="text-xs text-center text-text-muted mt-4">
                        User akan menerima notifikasi status.
                    </p>
                </form>
            </div>
            
            <!-- Modal Konfirmasi Status -->
            <div id="status-modal" class="fixed inset-0 z-50 hidden">
                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity opacity-0 modal-overlay" onclick="closeModal('status-modal')"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-sm bg-white rounded-3xl shadow-2xl p-8 transform scale-95 opacity-0 transition-all duration-300 modal-content text-center">
                    <div class="w-16 h-16 bg-yellow-50 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce text-2xl">
                        ⚠️
                    </div>
                    <h3 class="text-xl font-bold font-playfair text-text-main mb-2">Konfirmasi Update</h3>
                    <p class="text-text-muted mb-8 text-sm leading-relaxed">
                        Anda akan mengubah status menjadi <span id="modal-status-text" class="font-bold text-primary-pink"></span>. <br>
                        User akan diberi notifikasi. Lanjutkan?
                    </p>
                    <div class="flex gap-3">
                        <button type="button" onclick="closeModal('status-modal')" class="flex-1 py-3 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition-colors">Batal</button>
                        <button type="button" onclick="submitStatusForm()" class="flex-1 py-3 bg-primary-pink text-white font-bold rounded-xl hover:bg-primary-pink-dark shadow-md hover:shadow-lg transition-all">Ya, Lanjutkan</button>
                    </div>
                </div>
            </div>

            <script>
                function confirmStatusUpdate() {
                    const select = document.getElementById('status-select');
                    const statusText = select.options[select.selectedIndex].text;
                    // remove icon from text for cleaner modal text if needed, purely optional
                    document.getElementById('modal-status-text').innerText = statusText;
                    
                    const modal = document.getElementById('status-modal');
                    modal.classList.remove('hidden');
                    // Reflow
                    void modal.offsetWidth;
                    modal.querySelector('.modal-overlay').classList.remove('opacity-0');
                    const content = modal.querySelector('.modal-content');
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }

                function submitStatusForm() {
                    document.getElementById('status-form').submit();
                }

                function closeModal(id) {
                     const modal = document.getElementById(id);
                     modal.querySelector('.modal-overlay').classList.add('opacity-0');
                     const content = modal.querySelector('.modal-content');
                     content.classList.remove('scale-100', 'opacity-100');
                     content.classList.add('scale-95', 'opacity-0');
                     setTimeout(() => {
                         modal.classList.add('hidden');
                     }, 300);
                }
            </script>

        </div>
    </div>
</div>
@endsection
