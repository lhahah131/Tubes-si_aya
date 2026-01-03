@extends('layouts.app')

@section('content')


<!-- Hero Section -->
<section id="home" class="mb-12 relative">
    <div class="relative overflow-hidden rounded-[3rem] bg-bg-card border border-primary-pink/5 p-12 md:p-16 lg:p-24 shadow-soft">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary-pink/5 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-primary-pink/10 rounded-full blur-[100px]"></div>
        
        <div class="relative z-10 grid lg:grid-cols-12 gap-16 items-center">
            <div class="lg:col-span-7 space-y-10">
                <div class="space-y-6">
                    <span class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-white text-primary-pink text-xs font-bold uppercase tracking-[0.2em] shadow-soft animate-fadeIn">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-pink opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-pink"></span>
                        </span>
                        Premium Selection
                    </span>
                    <h1 class="text-6xl md:text-7xl lg:text-8xl font-bold font-playfair text-text-main leading-[1.1] tracking-tight">
                        Segar Tiap Hari, <br>
                        <span class="text-primary-pink">Hati Jadi Happy.</span>
                    </h1>
                    <p class="text-xl text-text-muted leading-relaxed max-w-xl font-medium">
                        Bosan antre panjang? Pesan bahan masakan segar dan kebutuhan rumah tangga lainnya hanya dengan sekali klik. <span class="text-primary-pink">Gratis Ongkir</span> untuk hari ini! 🎁
                    </p>
                </div>
                
                <div class="flex flex-wrap gap-6 pt-4">
                    <button onclick="showSection('katalog')" class="px-10 py-5 bg-primary-pink text-white font-bold text-sm uppercase tracking-widest rounded-3xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-2 transition-all duration-500">
                        Mulai Belanja 🛍️
                    </button>
                    <button onclick="showSection('info')" class="px-10 py-5 bg-white border border-primary-pink/20 text-text-main font-bold text-sm uppercase tracking-widest rounded-3xl hover:shadow-soft hover:-translate-y-1 transition-all duration-300">
                        Tentang Kami
                    </button>
                </div>

                <div class="flex items-center gap-6 pt-6 opacity-80">
                    <div class="flex flex-col">
                        <span class="text-2xl font-bold text-text-main leading-none">10k+</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-text-muted">Happy Clients</span>
                    </div>
                    <div class="w-px h-10 bg-gray-200"></div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-bold text-text-main leading-none">5k+</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-text-muted">Fresh Products</span>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-5 relative group">
                <div class="absolute -top-10 -left-10 bg-white p-4 rounded-3xl shadow-deep z-20 animate-float border border-primary-pink/5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-xl">🥬</div>
                        <div>
                            <p class="text-[10px] font-bold text-text-muted">Sayuran Segar</p>
                            <p class="text-xs font-bold text-text-main">Setiap Pagi</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-10 -right-10 bg-white p-4 rounded-3xl shadow-deep z-20 animate-float border border-primary-pink/5" style="animation-delay: 1s;">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-pink-50 rounded-full flex items-center justify-center text-xl">🍊</div>
                        <div>
                            <p class="text-[10px] font-bold text-text-muted">Buah Organik</p>
                            <p class="text-xs font-bold text-text-main">Diskon 20%</p>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 scale-105 group-hover:scale-110 transition-transform duration-1000">
                    <div class="bg-primary-pink/10 absolute inset-0 rounded-[4rem] -rotate-3 blur-2xl opacity-50"></div>
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" 
                         alt="Supermarket Hero" 
                         class="rounded-[4rem] shadow-deep border-8 border-white relative z-10 w-full object-cover aspect-[4/5]">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Horizontal Trust Bar -->
<div class="mb-24 px-8 py-10 bg-bg-card shadow-soft rounded-[3rem] border border-primary-pink/5 flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-gray-100 items-center justify-around gap-8 md:gap-0">
    <div class="flex items-center gap-5 px-10 group">
        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-3xl group-hover:bg-primary-pink transition-all duration-500 shadow-soft">🏆</div>
        <div>
            <h4 class="font-bold text-text-main">Sejak 2020</h4>
            <p class="text-sm text-text-muted">Berpengalaman & Terpercaya</p>
        </div>
    </div>
    <div class="flex items-center gap-5 px-10 group w-full md:w-auto pt-8 md:pt-0">
        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-3xl group-hover:bg-primary-pink transition-all duration-500 shadow-soft">🍱</div>
        <div>
            <h4 class="font-bold text-text-main">Produk Komplit</h4>
            <p class="text-sm text-text-muted">Semua Kebutuhan Tersedia</p>
        </div>
    </div>
    <div class="flex items-center gap-5 px-10 group w-full md:w-auto pt-8 md:pt-0">
        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-3xl group-hover:bg-primary-pink transition-all duration-500 shadow-soft">⚡</div>
        <div>
            <h4 class="font-bold text-text-main">Cepat & Aman</h4>
            <p class="text-sm text-text-muted">Pengiriman Instan di Hari Sama</p>
        </div>
    </div>
</div>

<!-- Featured Products Section -->


<!-- Main Content Header -->
<div class="mb-10 text-center" id="katalog">
    <span class="inline-block px-4 py-1.5 rounded-full bg-primary-pink/10 text-primary-pink text-[10px] font-bold uppercase tracking-[0.2em] mb-4">Discover Products</span>
    <h2 class="text-4xl md:text-5xl font-bold font-playfair text-text-main mb-3">Katalog Lengkap</h2>
    <div class="w-16 h-1.5 bg-primary-pink/20 rounded-full mx-auto mb-4"></div>
    <p class="text-text-muted text-lg font-medium">Temukan kebutuhan harianmu di sini dengan jaminan kualitas terbaik ✨</p>
</div>

<!-- Filter Section -->
<div class="mb-12 max-w-3xl mx-auto relative">
    <div class="flex flex-col md:flex-row gap-4">
        <div class="relative flex-grow">
            <input type="text" id="search-input"
                   class="w-full pl-6 pr-4 py-4 rounded-full bg-white border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink shadow-soft transition-all placeholder:text-gray-400" 
                   placeholder="🌸 Cari produk keinginanmu..."
                   oninput="debounceFetch()">
        </div>
        <div class="relative min-w-[200px]">
            <select id="category-select" onchange="fetchProducts()" 
                    class="w-full px-6 py-4 rounded-full bg-white border border-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-pink shadow-soft cursor-pointer appearance-none text-text-main font-medium">
                <option value="All">Semua Kategori</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Produk Mandi">Produk Mandi</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-text-muted">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>
    </div>
</div>

<!-- Loading Indicator -->
<div id="loading" class="hidden py-12 text-center">
    <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-dusty-rose border-t-transparent"></div>
    <p class="mt-2 text-text-muted text-sm">Memuat produk...</p>
</div>

<!-- Product Grid -->
<div id="product-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($products as $p)
        <div class="group relative bg-bg-card rounded-[24px] p-6 border border-primary-pink/5 shadow-soft hover:shadow-hover hover:-translate-y-2 transition-all duration-300 flex flex-col cursor-pointer"
             onclick="showProductDetail({{ $p['id'] }})">
            <div class="relative bg-white rounded-2xl p-4 mb-4 overflow-hidden h-48 flex items-center justify-center">
                <img src="{{ $p['img'] }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="{{ $p['name'] }}">
                <span class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full text-xs font-bold text-primary-pink shadow-soft">
                    {{ $p['category'] }}
                </span>
            </div>
            
            <h4 class="text-xl font-bold text-text-main mb-1 group-hover:text-primary-pink transition-colors">{{ $p['name'] }}</h4>
            <div class="text-2xl font-bold text-text-price mb-6">Rp {{ number_format($p['price'], 0, ',', '.') }}</div>

            <div class="grid grid-cols-2 gap-3 mt-4">
                <button onclick="event.stopPropagation(); addToCart({{ $p['id'] }})" class="w-full py-3 rounded-xl font-bold text-xs bg-white text-primary-pink border border-primary-pink/20 hover:bg-primary-pink hover:text-white transition-all duration-300 flex items-center justify-center gap-1">
                    <span>+</span> Keranjang
                </button>
                <button onclick="event.stopPropagation(); buyNow({{ $p['id'] }})" class="w-full py-3 rounded-xl font-bold text-xs bg-primary-pink text-white shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all">
                    Beli Langsung
                </button>
            </div>
        </div>
    @endforeach
</div>

<!-- Testimonials Section -->


<!-- Info Section -->
<section id="info" class="">
    <div class="bg-bg-card shadow-soft border border-primary-pink/5 rounded-[3rem] p-12 md:p-16 relative overflow-hidden">
        <div class="grid md:grid-cols-2 gap-16 items-center border-b border-primary-pink/10 pb-16 mb-16">
            <div class="space-y-6">
                <h3 class="text-4xl font-bold font-playfair text-text-main">Kenapa Memilih Kami?</h3>
                <p class="text-text-muted text-lg leading-relaxed font-medium">
                    Lebih dari sekadar belanja, kami ingin menjadi partner rumah tangga terbaik Anda di Kota Bandung.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center font-bold">✓</div>
                        <p class="font-bold text-text-main">Kontrol Kualitas 3 Lapis sebelum Pengiriman</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center font-bold">✓</div>
                        <p class="font-bold text-text-main">Harga Transparan & Bersaing dengan Pasar</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center font-bold">✓</div>
                        <p class="font-bold text-text-main">Dukungan CS 24/7 melalui WhatsApp</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-[2.5rem] p-10 border border-primary-pink/5 shadow-soft">
                <h4 class="font-bold text-text-main text-xl mb-6 flex items-center gap-3">
                    <span class="p-2 bg-bg-card rounded-xl shadow-soft">📍</span> Lokasi & Kontak
                </h4>
                <div class="space-y-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-text-muted mb-1">Gudang Utama</p>
                        <p class="text-text-main font-bold">Jl. Contoh No. 123, Kota Bandung, Jawa Barat</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="https://wa.me/6281234567890" target="_blank" class="p-4 bg-bg-card rounded-2xl border border-primary-pink/5 hover:border-primary-pink transition-all flex items-center gap-3 group">
                            <span class="text-xl group-hover:scale-110 transition-transform">📱</span>
                            <span class="text-xs font-bold text-text-main">WhatsApp</span>
                        </a>
                        <a href="mailto:hello@aybisupermarket.com" class="p-4 bg-bg-card rounded-2xl border border-primary-pink/5 hover:border-primary-pink transition-all flex items-center gap-3 group">
                            <span class="text-xl group-hover:scale-110 transition-transform">✉️</span>
                            <span class="text-xs font-bold text-text-main">Email</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <p class="text-text-muted font-bold italic opacity-60">"Melayani dengan hati, mengantar dengan kejujuran."</p>
        </div>
    </div>
</section>

<!-- Modals & Overlays (Placed at bottom for correct stacking) -->

<!-- Toast Notification -->
<div id="toast" class="fixed top-24 right-6 z-[10001] bg-white border-l-4 border-primary-pink shadow-deep rounded-2xl p-5 flex items-center gap-4 min-w-[320px]" style="transform: translateX(120%); opacity: 0; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); pointer-events: none;">
    <div class="bg-primary-pink/10 p-2.5 rounded-full text-primary-pink shrink-0">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    </div>
    <div class="flex-1">
        <h4 class="font-bold text-text-main text-sm mb-0.5">Notifikasi</h4>
        <p class="text-xs text-text-muted font-medium leading-relaxed" id="toast-message">Produk ditambahkan ke keranjang</p>
    </div>
</div>

<!-- Product Detail Modal -->
<div id="product-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[9999] flex items-center justify-center p-4" 
     onclick="if(event.target === this) closeModal('product-modal')" style="display: none;">
    <div class="bg-white rounded-[2rem] max-w-4xl w-full max-h-[90vh] overflow-y-auto transform scale-95 transition-all duration-300 shadow-deep">
        <div class="sticky top-0 bg-white border-b border-gray-100 px-8 py-5 flex justify-between items-center z-20">
            <h3 class="text-2xl font-bold text-text-main font-playfair">🛒 Detail Produk</h3>
            <button onclick="closeModal('product-modal')" class="p-2 hover:bg-gray-50 rounded-full text-gray-400 hover:text-red-500 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div id="modal-content" class="p-8">
            <!-- Dynamic content akan di-inject di sini -->
        </div>
    </div>
</div>

<!-- Cart Sidebar Backdrop -->
<div id="cart-backdrop" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[9998]" style="display: none;" onclick="closeCartSidebar()"></div>

<!-- Cart Sidebar -->
<div id="cart-sidebar" class="fixed inset-y-0 right-0 w-full md:w-[480px] bg-white shadow-deep z-[10002]" style="transform: translateX(100%); transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
    <div class="h-full flex flex-col">
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0 z-10">
            <h3 class="text-2xl font-bold text-text-main font-playfair flex items-center gap-3">
                <span class="text-3xl">🛒</span> Keranjang
            </h3>
            <button onclick="closeCartSidebar()" class="p-2 hover:bg-gray-50 rounded-full text-gray-400 hover:text-red-500 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
       
        <div id="cart-items" class="flex-1 overflow-y-auto p-8 space-y-5 bg-bg-card">
            <!-- Cart items akan di-inject di sini -->
        </div>
        
        <div class="border-t border-gray-100 p-8 space-y-5 bg-white shadow-soft">
            <div class="flex flex-col gap-2 mb-2 text-sm text-text-muted font-medium">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim</span>
                    <span>Rp 15.000</span>
                </div>
            </div>
            <div class="flex justify-between text-2xl font-bold">
                <span class="text-text-main uppercase text-xs tracking-[0.2em] pt-2">Total Bayar</span>
                <span id="cart-total" class="text-primary-pink font-playfair">Rp 0</span>
            </div>
            <a href="{{ url('/checkout') }}" class="w-full py-4.5 bg-primary-pink text-white font-bold rounded-2xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                Checkout Sekarang <span class="text-xl">✨</span>
            </a>
        </div>
    </div>
</div>



<!-- Review Modal -->
<div id="review-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[9999] flex items-center justify-center p-4" 
     onclick="if(event.target === this) closeModal('review-modal')" style="display: none;">
    <div class="bg-white rounded-[2rem] max-w-lg w-full shadow-deep overflow-hidden">
        <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center bg-white">
            <h3 class="text-2xl font-bold text-text-main font-playfair">✍️ Tulis Ulasan</h3>
            <button onclick="closeModal('review-modal')" class="p-2 hover:bg-gray-50 rounded-full text-gray-400 hover:text-red-500 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-8">
            <form id="review-form" class="space-y-6">
                <div class="space-y-3">
                    <label class="block text-sm font-bold text-text-main">Rating Kamu</label>
                    <div class="flex gap-4">
                        @for($i=1; $i<=5; $i++)
                        <label class="cursor-pointer group">
                            <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                            <span class="text-3xl grayscale peer-checked:grayscale-0 group-hover:grayscale-0 transition-all">⭐</span>
                        </label>
                        @endfor
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-text-main">Komentar</label>
                    <textarea name="comment" rows="4" required 
                              class="w-full px-5 py-4 rounded-2xl bg-bg-card border border-primary-pink/5 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-pink transition-all font-medium"
                              placeholder="Ceritakan pengalaman belanjamu di sini..."></textarea>
                </div>
                <button type="submit" class="w-full py-4.5 bg-primary-pink text-white font-bold rounded-2xl shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all">
                    Kirim Ulasan 🚀
                </button>
            </form>
        </div>
    </div>
</div>





@endsection

@section('scripts')
<script>
    let debounceTimer;
    let allProducts = @json($products); // Cache initial products
    
    // Initialize - load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadCartCount();
    });
    
    // Debounce search
    function debounceFetch() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchProducts(), 300);
    }

    // Fetch products
    async function fetchProducts() {
        const search = document.getElementById('search-input').value;
        const category = document.getElementById('category-select').value;
        const container = document.getElementById('product-container');
        const loading = document.getElementById('loading');

        loading.classList.remove('hidden');
        container.style.opacity = '0.5';

        try {
            const response = await fetch(`/api/products?search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`);
            const products = await response.json();
            
            renderProducts(products);
        } catch (error) {
            console.error('Error fetching products:', error);
            showToast('Gagal memuat produk', true);
        } finally {
            loading.classList.add('hidden');
            container.style.opacity = '1';
        }
    }

    // Render products
    function renderProducts(products) {
        const container = document.getElementById('product-container');
        container.innerHTML = '';

        if (products.length === 0) {
            container.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-text-muted font-medium">Ops! Produk yang kamu cari tidak ditemukan.</p>
                </div>
            `;
            return;
        }

        products.forEach(p => {
            const html = `
                <div class="group relative bg-bg-card rounded-[24px] p-6 border border-primary-pink/5 shadow-soft hover:shadow-hover hover:-translate-y-2 transition-all duration-300 flex flex-col cursor-pointer animate-fadeIn"
                     onclick="showProductDetail(${p.id})">
                    <div class="relative bg-white rounded-2xl p-4 mb-4 overflow-hidden h-48 flex items-center justify-center">
                        <img src="${p.img}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500" alt="${p.name}">
                        <span class="absolute top-3 left-3 bg-white px-3 py-1 rounded-full text-xs font-bold text-primary-pink shadow-soft">
                            ${p.category}
                        </span>
                    </div>
                    
                    <h4 class="text-xl font-bold text-text-main mb-1 group-hover:text-primary-pink transition-colors">${p.name}</h4>
                    <div class="text-2xl font-bold text-text-price mb-6">Rp ${new Intl.NumberFormat('id-ID').format(p.price)}</div>

                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <button onclick="event.stopPropagation(); addToCart(${p.id})" class="w-full py-3 rounded-xl font-bold text-xs bg-white text-primary-pink border border-primary-pink/20 hover:bg-primary-pink hover:text-white transition-all duration-300 flex items-center justify-center gap-1">
                            <span>+</span> Keranjang
                        </button>
                        <button onclick="event.stopPropagation(); addToCart(${p.id}, 1)" class="w-full py-3 rounded-xl font-bold text-xs bg-primary-pink text-white shadow-hover hover:bg-primary-pink-dark hover:-translate-y-1 transition-all">
                            + Keranjang
                        </button>
                    </div>
                </div>
            `;
            container.innerHTML += html;
        });
    }

    // Show product detail modal
    function showProductDetail(id) {
        const product = allProducts.find(p => p.id == id);
        if (!product) return;

        const modalContent = document.getElementById('modal-content');
        modalContent.innerHTML = `
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="bg-bg-card rounded-[2.5rem] p-10 flex items-center justify-center min-h-[400px] border border-primary-pink/5 shadow-[inset_0_2px_10px_rgba(0,0,0,0.02)] relative overflow-hidden group">
                    <div class="absolute inset-0 bg-primary-pink/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <img src="${product.img}" class="max-w-full max-h-[380px] object-contain relative z-10 hover:scale-110 transition-transform duration-700 ease-out" alt="${product.name}">
                </div>
                <div class="flex flex-col justify-center space-y-8 py-4">
                    <div>
                        <span class="inline-flex items-center px-4 py-1.5 bg-primary-pink/5 text-primary-pink text-[10px] font-bold uppercase tracking-[0.2em] rounded-full mb-6 border border-primary-pink/10">
                            ✨ ${product.category}
                        </span>
                        <h1 class="text-4xl lg:text-5xl font-bold text-text-main font-playfair leading-tight mb-4">${product.name}</h1>
                        <div class="w-16 h-1.5 bg-primary-pink/20 rounded-full"></div>
                    </div>
                    
                    <div class="bg-white rounded-3xl p-6 border border-primary-pink/5 shadow-soft">
                        <div class="text-[10px] font-bold uppercase tracking-widest text-text-muted mb-2">Harga Spesial</div>
                        <div class="text-4xl lg:text-5xl font-bold text-primary-pink font-playfair flex items-baseline gap-1">
                            <span class="text-base font-medium">Rp</span>
                            <span>${new Intl.NumberFormat('id-ID').format(product.price)}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-bg-card border border-primary-pink/5 rounded-2xl p-5 hover:bg-white hover:border-primary-pink/30 hover:shadow-soft transition-all group/stat">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-text-muted mb-2 group-hover/stat:text-primary-pink transition-colors">Tersedia</span>
                            <span class="text-xl font-bold text-text-main">${product.stock || '100+'} <span class="text-xs font-normal">Unit</span></span>
                        </div>
                        <div class="bg-bg-card border border-primary-pink/5 rounded-2xl p-5 hover:bg-white hover:border-primary-pink/30 hover:shadow-soft transition-all group/stat">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-text-muted mb-2 group-hover/stat:text-primary-pink transition-colors">Pengiriman</span>
                            <span class="text-xl font-bold text-text-main">Cepat 🚀</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 pt-4">
                         <!-- Quantity Selector -->
                        <div class="flex items-center gap-4 bg-gray-50 rounded-2xl p-2 w-fit border border-gray-100">
                            <button onclick="updateModalQty(-1)" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-lg font-bold hover:bg-primary-pink hover:text-white hover:border-primary-pink transition-colors text-text-muted">-</button>
                            <span id="modal-qty" class="text-xl font-bold text-text-main w-8 text-center font-playfair">1</span>
                            <button onclick="updateModalQty(1)" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-lg font-bold hover:bg-primary-pink hover:text-white hover:border-primary-pink transition-colors text-text-muted">+</button>
                        </div>
                        
                        <div class="flex gap-4">
                            <button onclick="const qty = parseInt(document.getElementById('modal-qty').innerText); addToCart(${product.id}, qty)" class="flex-[1] py-5 rounded-2xl font-bold text-sm uppercase tracking-widest bg-white text-primary-pink border border-primary-pink/20 hover:bg-primary-pink hover:text-white hover:shadow-hover hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                🛒 Masuk Keranjang
                            </button>
                            <button onclick="buyNow(${product.id})" class="flex-[2] py-5 rounded-2xl font-bold text-sm uppercase tracking-widest bg-primary-pink text-white shadow-hover hover:bg-primary-pink-dark hover:-translate-y-2 transition-all duration-500 flex items-center justify-center gap-3">
                                Beli Sekarang <span class="text-xl">✨</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        openModal('product-modal');
    }

    // Update quantity in modal
    function updateModalQty(change) {
        const qtyEl = document.getElementById('modal-qty');
        let currentQty = parseInt(qtyEl.innerText);
        let newQty = currentQty + change;
        if (newQty < 1) newQty = 1;
        qtyEl.innerText = newQty;
    }

    // Add to cart
    async function addToCart(id, qty = 1) {
        try {
            const response = await fetch(`/api/cart/add/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: qty })
            });
            const data = await response.json();

            if (data.success) {
                updateCartBadge(data.cart_count);
                // Use product name if available for a more personalized confirmation
                const msg = data.product_name ? `"${data.product_name}" (${qty}x) masuk keranjang! 🛒` : data.message;
                showToast(msg);
                
                // Optional: Briefly shake the cart badge to draw attention
                const badge = document.getElementById('cart-badge');
                if(badge) {
                    badge.classList.remove('animate-bounce');
                    void badge.offsetWidth; // trigger reflow
                    badge.classList.add('animate-bounce');
                }
            } else {
                showToast(data.message || 'Gagal menambahkan produk', true);
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            showToast('Terjadi kesalahan koneksi', true);
        }
    }

    // Remove from cart
    async function removeFromCart(productId) {
        try {
            const response = await fetch(`/cart/remove/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await response.json();
            if (data.success) {
                // Refresh cart UI
                await openCartSidebar(); 
                showToast('Produk dihapus dari keranjang');
            }
        } catch (error) {
            console.error('Error removing from cart:', error);
            showToast('Gagal menghapus produk', true);
        }
    }

    // Buy now
    async function buyNow(id) {
        await addToCart(id);
        setTimeout(() => {
            openCartSidebar();
        }, 300);
    }

    // Load cart count
    async function loadCartCount() {
        try {
            const response = await fetch('/api/cart');
            const data = await response.json();
            updateCartBadge(data.count);
        } catch (error) {
            console.error('Error loading cart:', error);
        }
    }

    // Update cart badge
    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        const cartLink = badge?.parentElement;
        
        if (count > 0) {
            if (badge) {
                badge.innerText = count;
            } else if (cartLink) {
                // Create badge if it doesn't exist
                const newBadge = document.createElement('span');
                newBadge.id = 'cart-badge';
                newBadge.className = 'absolute -top-1 -right-1 bg-primary-pink text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-soft animate-bounce';
                newBadge.innerText = count;
                cartLink.appendChild(newBadge);
            }
        } else if (badge) {
            badge.remove();
        }
    }

    // Open cart sidebar with cart icon click override


    // Open cart sidebar
    async function openCartSidebar() {
        try {
            const response = await fetch('/api/cart');
            const data = await response.json();
            
            const cartItemsContainer = document.getElementById('cart-items');
            const cartTotalEl = document.getElementById('cart-total');
            
            renderCartUI(data);
            
            document.getElementById('cart-backdrop').style.display = 'block';
            setTimeout(() => {
                document.getElementById('cart-backdrop').style.opacity = '1';
                document.getElementById('cart-sidebar').style.transform = 'translateX(0)';
            }, 10);
        } catch (error) {
            console.error('Error loading cart:', error);
            showToast('Gagal memuat keranjang', true);
        }
    }

    // Dedicated function to render cart UI from data
    function renderCartUI(data) {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalEl = document.getElementById('cart-total');
        
        if (!data.cart || Object.keys(data.cart).length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center py-20 px-8">
                    <div class="text-7xl mb-6 grayscale opacity-20">🛒</div>
                    <h4 class="text-xl font-bold text-text-main mb-2">Keranjang Kosong</h4>
                    <p class="text-text-muted font-medium">Sepertinya kamu belum memilih produk apapun untuk dibeli.</p>
                    <a href="{{ url('/') }}" onclick="closeCartSidebar()" class="mt-8 inline-block px-8 py-3 bg-white text-primary-pink border border-primary-pink/20 font-bold rounded-xl hover:bg-primary-pink hover:text-white transition-all shadow-soft">
                        Mulai Belanja 🛍️
                    </a>
                </div>
            `;
            document.getElementById('cart-subtotal').textContent = 'Rp 0';
            cartTotalEl.textContent = 'Rp 0';
        } else {
            let html = '';
            for (const [id, item] of Object.entries(data.cart)) {
                html += `
                    <div class="group flex gap-5 bg-white rounded-[1.5rem] p-4 border border-primary-pink/5 shadow-soft hover:shadow-hover hover:border-primary-pink/20 transition-all duration-300">
                        <div class="w-20 h-20 bg-bg-card rounded-2xl p-2 flex items-center justify-center shrink-0 overflow-hidden border border-primary-pink/5">
                            <img src="${item.img}" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="flex-1 flex flex-col justify-between py-0.5">
                            <div>
                                <h4 class="font-bold text-text-main leading-tight mb-1 line-clamp-1 group-hover:text-primary-pink transition-colors">${item.name}</h4>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-text-muted">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</span>
                                    <span class="text-[10px] text-gray-200">/</span>
                                    <span class="text-xs font-bold text-primary-pink">${item.qty} Pcs</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <p class="font-bold text-lg text-text-main font-playfair tracking-tight">Rp ${new Intl.NumberFormat('id-ID').format(item.price * item.qty)}</p>
                                <button onclick="removeFromCart(${id})" class="w-8 h-8 flex items-center justify-center rounded-full bg-red-50 text-red-400 hover:bg-red-500 hover:text-white transition-all transform hover:rotate-90">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }
            cartItemsContainer.innerHTML = html;
            document.getElementById('cart-subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.total);
            cartTotalEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.total + 15000);
        }
    }

    // Close cart sidebar
    function closeCartSidebar() {
        const sidebar = document.getElementById('cart-sidebar');
        const backdrop = document.getElementById('cart-backdrop');
        
        sidebar.style.transform = 'translateX(100%)';
        setTimeout(() => {
            backdrop.style.opacity = '0';
            setTimeout(() => {
                backdrop.style.display = 'none';
            }, 300);
        }, 100);
    }





    // Review form submission
    document.getElementById('review-form')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        
        try {
            const response = await fetch('/api/reviews', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                closeModal('review-modal');
                showToast(result.message);
                
                // Real-time update (prepend to UI)
                const container = document.getElementById('reviews-container');
                const noReviews = container.querySelector('.col-span-full');
                if (noReviews) noReviews.remove();
                
                let stars = '';
                for(let i=0; i<result.review.rating; i++) stars += ' ⭐ ';

                const html = `
                    <div class="bg-bg-card rounded-[2.5rem] p-10 border border-primary-pink/5 shadow-soft hover:shadow-hover transition-all group animate-fadeIn">
                        <div class="flex text-yellow-500 mb-6 group-hover:scale-110 transition-transform">${stars}</div>
                        <p class="text-text-muted italic leading-relaxed mb-10 text-lg font-medium">"${result.review.comment}"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-xl shadow-soft border border-primary-pink/5">
                                ${result.review.avatar}
                            </div>
                            <div>
                                <h5 class="font-bold text-text-main">${result.review.name}</h5>
                                <p class="text-xs text-text-muted font-bold tracking-tight">${result.review.date}</p>
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('afterbegin', html);
                this.reset();
            } else {
                showToast(result.message || 'Gagal mengirim ulasan', true);
            }
        } catch (error) {
            console.error('Error submitting review:', error);
            showToast('Terjadi kesalahan koneksi', true);
        }
    });

    // Section navigation (scroll to section)
    function showSection(section) {
        if (section === 'home') {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else if (section === 'katalog') {
            const katalogSection = document.getElementById('katalog');
            if (katalogSection) {
                katalogSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } else if (section === 'info') {
            const infoSection = document.getElementById('info');
            if (infoSection) {
                infoSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    // Modal utilities
    function closeAllModals() {
        ['product-modal', 'review-modal'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal) modal.style.display = 'none';
        });
        closeCartSidebar();
    }

    function openModal(modalId) {
        closeAllModals(); // Ensure only one modal is active
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.style.display = 'flex';
        setTimeout(() => {
            const innerDiv = modal.querySelector('div:first-child');
            if (innerDiv) {
                innerDiv.style.transform = 'scale(1)';
            }
        }, 10);
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        const innerDiv = modal.querySelector('div:first-child');
        if (innerDiv) {
            innerDiv.style.transform = 'scale(0.95)';
        }
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    // Toast notification
    function showToast(message, isError = false) {
        const toast = document.getElementById('toast');
        const msgEl = document.getElementById('toast-message');
        
        msgEl.innerText = message;
        const iconDiv = toast.querySelector('div');
        if (isError) {
            iconDiv.classList.remove('bg-green-100', 'text-green-600');
            iconDiv.classList.add('bg-red-100', 'text-red-600');
        } else {
            iconDiv.classList.add('bg-green-100', 'text-green-600');
            iconDiv.classList.remove('bg-red-100', 'text-red-600');
            // Reset icon content for success
            iconDiv.innerHTML = '✅';
        }

        // Show toast
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
        toast.style.pointerEvents = 'auto';
        
        setTimeout(() => {
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            toast.style.pointerEvents = 'none';
        }, 3000);
    }
</script>

@endsection

