@extends('layouts.app')

@section('content')
<main class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold font-playfair text-text-main mb-2">Riwayat Pesanan</h1>
            <p class="text-text-muted">Pantau status pesanan anda disini.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">
            Kembali Belanja
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-md" role="alert">
            <p class="font-bold">Informasi</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="space-y-6">
        @forelse($orders as $order)
            <div class="bg-white rounded-[2rem] p-6 md:p-8 shadow-soft border border-gray-100/50 hover:shadow-hover transition-all">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 border-b border-gray-50 pb-6">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <span class="font-bold text-lg text-text-main">#{{ substr($order['id'], -8) }}</span>
                            <!-- Status Badge -->
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                {{ $order['status'] == 'Pending' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                {{ $order['status'] == 'Dikonfirmasi' ? 'bg-blue-100 text-blue-600' : '' }}
                                {{ $order['status'] == 'Diproses' ? 'bg-indigo-100 text-indigo-600' : '' }}
                                {{ $order['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : '' }}
                                {{ $order['status'] == 'Dibatalkan' ? 'bg-red-100 text-red-600' : '' }}
                            ">
                                {{ $order['status'] }}
                            </span>
                        </div>
                        <p class="text-xs text-text-muted font-bold">{{ date('d F Y, H:i', strtotime($order['created_at'])) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-text-muted mb-1 font-bold">Total Belanja</p>
                        <p class="text-xl font-bold font-playfair text-primary-pink">Rp {{ number_format($order['total'], 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="space-y-4 mb-6">
                    @foreach($order['items'] as $item)
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-bg-card rounded-lg flex items-center justify-center text-xl shrink-0">
                            📦
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-text-main text-sm">{{ $item['name'] }}</h4>
                            <p class="text-xs text-text-muted">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Progress Bar Visual -->
                <div class="relative pt-6">
                    @php
                        $progress = 0;
                        if ($order['status'] == 'Pending') $progress = 10;
                        elseif ($order['status'] == 'Dikonfirmasi') $progress = 35;
                        elseif ($order['status'] == 'Diproses') $progress = 65;
                        elseif ($order['status'] == 'Selesai') $progress = 100;
                        elseif ($order['status'] == 'Dibatalkan') $progress = 0;
                    @endphp
                    
                    @if($order['status'] != 'Dibatalkan')
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
                        <div class="h-full bg-gradient-to-r from-pastel-pink to-primary-pink transition-all duration-1000" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold text-text-muted uppercase tracking-wider">
                        <span class="{{ $progress >= 10 ? 'text-primary-pink' : '' }}">Pesanan Dibuat</span>
                        <span class="{{ $progress >= 35 ? 'text-primary-pink' : '' }}">Dikonfirmasi</span>
                        <span class="{{ $progress >= 65 ? 'text-primary-pink' : '' }}">Diproses</span>
                        <span class="{{ $progress >= 100 ? 'text-primary-pink' : '' }}">Selesai</span>
                    </div>
                    @else
                    <div class="p-3 bg-red-50 text-red-600 rounded-xl text-sm font-bold text-center border border-red-100">
                        Pesanan Dibatalkan
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-white rounded-[3rem] border border-dashed border-gray-200">
                <div class="text-6xl mb-6 grayscale opacity-50">🛍️</div>
                <h3 class="text-xl font-bold text-text-main mb-2">Belum Ada Pesanan</h3>
                <p class="text-text-muted mb-8">Yuk mulai belanja produk favoritmu!</p>
                <a href="{{ route('catalog.index') }}" class="px-8 py-3 bg-primary-pink text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all">
                    Mulai Belanja
                </a>
            </div>
        @endforelse
    </div>
</main>
@endsection
