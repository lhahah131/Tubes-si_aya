@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas toko hari ini')

@section('content')

<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1: Produk -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="flex items-center gap-4 relative z-10">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-400 flex items-center justify-center text-2xl">📦</div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase tracking-wide">Total Produk</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</div>
            </div>
        </div>
        <a href="{{ route('admin.products') }}" class="absolute inset-0 z-20"></a>
        <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-dusty-rose text-sm font-medium group-hover:text-dusty-rose-dark transition-colors">
            <span>Kelola Produk</span>
            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </div>
    </div>
    
    <!-- Card 2: Pesanan -->
    <a href="{{ route('admin.orders') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:-translate-y-1 transition-all duration-300 block cursor-pointer group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-400 flex items-center justify-center text-2xl">🛍️</div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase tracking-wide group-hover:text-blue-500 transition-colors">Total Pesanan</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalOrders }}</div>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-50 text-xs text-gray-400 flex justify-between items-center">
            <span><span class="text-green-500 font-bold">+0%</span> dari minggu lalu</span>
            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </a>

    <!-- Card 3: User -->
    <a href="{{ route('admin.users') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:-translate-y-1 transition-all duration-300 block cursor-pointer group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-400 flex items-center justify-center text-2xl">👥</div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase tracking-wide group-hover:text-purple-500 transition-colors">Total User</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalUsers }}</div>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-50 text-xs text-gray-400 flex justify-between items-center">
            <span><span class="text-green-500 font-bold">+0</span> user baru hari ini</span>
            <svg class="w-4 h-4 text-gray-300 group-hover:text-purple-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </div>
    </a>

    <!-- Card 4: Pendapatan -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-400 flex items-center justify-center text-2xl">💰</div>
            <div>
                <div class="text-gray-400 text-xs font-bold uppercase tracking-wide">Pendapatan</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalRevenue/1000000, 1) }}jt</div>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-50 text-xs text-gray-400">
            Update: Hari ini
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Chart Section (Dummy) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-soft border border-gray-50">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-text-main">Statistik Penjualan</h3>
            <select class="text-sm border-gray-200 rounded-lg text-gray-500 bg-gray-50 px-3 py-1 cursor-pointer outline-none">
                <option>Mingguan</option>
                <option>Bulanan</option>
                <option>Tahunan</option>
            </select>
        </div>
        <div class="h-64 flex items-end justify-between px-4 gap-2 pt-8">
            @php
                $maxTotal = 0;
                foreach($chartData as $data) {
                    if($data['total'] > $maxTotal) $maxTotal = $data['total'];
                }
                if ($maxTotal == 0) $maxTotal = 1; // Prevent division by zero
            @endphp

            @foreach($chartData as $date => $data)
            @php 
                $height = ($data['total'] / $maxTotal) * 100;
                $height = $height == 0 ? 2 : $height; // Min height for visibility
            @endphp
            <div class="w-full bg-pastel-pink rounded-t-lg hover:bg-dusty-rose transition-colors relative group" style="height: {{ $height }}%">
                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-black text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Rp {{ number_format($data['total']) }}</div>
            </div>
            @endforeach
        </div>
        <div class="flex justify-between mt-2 text-xs text-text-muted px-2">
            @foreach($chartData as $data)
             <span class="w-full text-center">{{ $data['day'] }}</span>
            @endforeach
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white p-6 rounded-2xl shadow-soft border border-gray-50">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-text-main">Pesanan Terbaru</h3>
            <a href="#" class="text-sm text-dusty-rose-dark font-medium hover:underline">Lihat Semua</a>
        </div>
        
        <div class="space-y-4">
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-lg shadow-sm border border-white">🛒</div>
                    <div>
                        <div class="font-bold text-text-main text-sm">{{ $order['name'] }}</div>
                        <div class="text-xs text-text-muted">{{ $order['id'] }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-text-price text-sm">Rp {{ number_format($order['total']) }}</div>
                    <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $order['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : ($order['status'] == 'Pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600') }}">{{ $order['status'] }}</span>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-gray-400 text-sm">
                Belum ada pesanan terbaru.
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
