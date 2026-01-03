@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('subtitle', 'Daftar pesanan masuk dan status pengiriman')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <!-- Toolbar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between gap-4">
        <div class="relative flex-grow sm:max-w-md">
            <input type="text" placeholder="Cari ID Pesanan atau Nama Pelanggan..." class="pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-dusty-rose w-full transition-all">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <div class="flex gap-2">
            <select class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-dusty-rose cursor-pointer">
                <option>Semua Status</option>
                <option>Pending</option>
                <option>Proses</option>
                <option>Dikirim</option>
                <option>Selesai</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <th class="p-6 border-b border-gray-100">Produk</th>
                    <th class="p-6 border-b border-gray-100">Pelanggan</th>
                    <th class="p-6 border-b border-gray-100">Tanggal</th>
                    <th class="p-6 border-b border-gray-100">Total Barang</th>
                    <th class="p-6 border-b border-gray-100">Total Harga</th>
                    <th class="p-6 border-b border-gray-100 text-center">Status</th>
                    <th class="p-6 border-b border-gray-100 text-center">Kelola</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50/80 transition-colors group">
                    <td class="p-6 font-bold text-text-main">
                        <div class="flex flex-col gap-1">
                            @foreach($order['items'] as $item)
                                <div class="whitespace-nowrap">
                                    {{ $item['name'] }} 
                                    <span class="text-gray-400 font-normal text-xs">x{{ $item['qty'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="font-medium text-gray-800">{{ $order['name'] }}</div>
                        <div class="text-xs text-gray-400">Member</div>
                    </td>
                    <td class="p-6 text-gray-500">{{ $order['date'] }}</td>
                    <td class="p-6 text-gray-500">
                        @php
                            $totalQty = 0;
                            foreach($order['items'] as $item) {
                                $totalQty += $item['qty'];
                            }
                        @endphp
                        {{ $totalQty }} Barang
                    </td>
                    <td class="p-6 font-bold text-dusty-rose-dark">Rp {{ number_format($order['total']) }}</td>
                    <td class="p-6 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $order['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : ($order['status'] == 'Pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600') }}">{{ $order['status'] }}</span>
                    </td>
                    <td class="p-6 text-center flex justify-center gap-2">
                        <a href="{{ route('admin.orders.show', $order['id']) }}" class="relative z-10 pointer-events-auto text-blue-500 hover:text-blue-700 font-medium text-xs border border-blue-200 hover:border-blue-300 px-3 py-1.5 rounded-lg transition-all">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">
                        Belum ada pesanan masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- Order Detail Modal -->
<div id="order-detail-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity opacity-0 modal-overlay" onclick="closeModal('order-detail-modal')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-white rounded-3xl shadow-2xl p-8 transform scale-95 opacity-0 transition-all duration-300 modal-content">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold font-playfair text-text-main">Detail Pesanan</h3>
            <button onclick="closeModal('order-detail-modal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="space-y-6 overflow-y-auto max-h-[70vh] pr-2 custom-scrollbar" id="order-detail-content">
            <!-- Content will be injected here -->
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 text-right">
            <button onclick="closeModal('order-detail-modal')" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">Tutup</button>
        </div>
    </div>
</div>

<script>
    function showOrderDetail(order) {
        const modal = document.getElementById('order-detail-modal');
        const content = document.getElementById('order-detail-content');
        
        // Build items list
        let itemsHtml = '';
        order.items.forEach(item => {
            itemsHtml += `
                <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-50 rounded-lg flex items-center justify-center text-xl">📦</div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">${item.name}</p>
                            <p class="text-xs text-gray-500">${item.qty} x Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                        </div>
                    </div>
                    <p class="text-sm font-bold text-gray-800">Rp ${new Intl.NumberFormat('id-ID').format(item.price * item.qty)}</p>
                </div>
            `;
        });

        // Inject content
        content.innerHTML = `
            <div class="bg-gray-50 rounded-2xl p-5 mb-4">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Informasi Penerima</p>
                <div class="flex gap-3 mb-3">
                    <div class="flex-1">
                        <p class="text-xs text-gray-500 mb-0.5">Nama Penerima</p>
                        <p class="font-bold text-gray-800">${order.delivery.name}</p>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-500 mb-0.5">No. Telepon</p>
                        <p class="font-bold text-gray-800">${order.delivery.phone}</p>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Alamat Pengiriman</p>
                    <p class="font-bold text-gray-800 text-sm leading-relaxed">${order.delivery.address}</p>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Rincian Produk</p>
                <div class="space-y-1">
                    ${itemsHtml}
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-4">
                <p class="font-bold text-gray-600">Total Pembayaran</p>
                <p class="text-xl font-bold text-primary-pink font-playfair">Rp ${new Intl.NumberFormat('id-ID').format(order.total)}</p>
            </div>
             <div class="flex justify-between items-center pt-2">
                <p class="text-xs font-bold text-gray-400">Metode Pembayaran</p>
                <p class="text-sm font-bold text-gray-800 uppercase">${order.payment_method}</p>
            </div>
        `;

        // Open Modal
        openModal('order-detail-modal');
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector('.modal-overlay');
        const content = modal.querySelector('.modal-content');
        
        modal.classList.remove('hidden');
        // Trigger reflow
        void modal.offsetWidth; 
        
        overlay.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector('.modal-overlay');
        const content = modal.querySelector('.modal-content');
        
        overlay.classList.add('opacity-0');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection
