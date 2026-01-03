@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('subtitle', 'Manajemen daftar produk, stok, dan kategori')

@section('content')

<div class="bg-white rounded-2xl shadow-soft border border-gray-50 overflow-hidden">
    <!-- Toolbar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between gap-4 bg-white">
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <div class="relative flex-grow sm:flex-grow-0">
                <input type="text" placeholder="Cari produk..." class="pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-pink w-full sm:w-64 transition-all">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <select class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-pink cursor-pointer transition-all">
                <option value="">Semua Kategori</option>
                @php
                    $allCategories = collect($products)->pluck('category')->unique()->merge(['Makanan', 'Minuman', 'Produk Mandi'])->unique();
                @endphp
                @foreach($allCategories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <button onclick="openModal('product-modal')" class="px-6 py-2.5 bg-primary-pink hover:bg-primary-pink-dark text-white rounded-xl font-medium text-sm transition-all flex items-center justify-center gap-2 shadow-lg shadow-primary-pink/20 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Produk
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <th class="p-6 border-b border-gray-100">Gambar</th>
                    <th class="p-6 border-b border-gray-100 min-w-[200px]">Nama Produk</th>
                    <th class="p-6 border-b border-gray-100">Kategori</th>
                    <th class="p-6 border-b border-gray-100">Harga</th>
                    <th class="p-6 border-b border-gray-100 text-center">Stok</th>
                    <th class="p-6 border-b border-gray-100 text-center">Status</th>
                    <th class="p-6 border-b border-gray-100 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @foreach($products as $p)
                <tr class="hover:bg-gray-50/80 transition-colors group">
                    <td class="p-6">
                        <div class="w-14 h-14 rounded-xl border border-gray-100 overflow-hidden bg-white shadow-sm">
                            <img src="{{ $p['img'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="font-bold text-text-main text-base">{{ $p['name'] }}</div>
                        <div class="text-xs text-text-muted mt-0.5">ID: #PRD-{{ str_pad($p['id'], 4, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td class="p-6">
                        <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold border border-gray-200">{{ $p['category'] }}</span>
                    </td>
                    <td class="p-6 font-bold text-primary-pink-dark">Rp {{ number_format($p['price']) }}</td>
                    <td class="p-6 text-center">
                        <span class="font-bold {{ $p['stock'] < 10 ? 'text-red-500' : 'text-green-600' }}">{{ $p['stock'] }}</span>
                    </td>
                    <td class="p-6 text-center">
                        @if($p['status'] == 'active')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-bold border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-bold border border-gray-200">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="p-6 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="editProduct({{ json_encode($p) }})" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors tooltip-trigger" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button onclick="confirmDelete({{ $p['id'] }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination (Static for Demo) -->
    <div class="p-6 border-t border-gray-100 flex items-center justify-between bg-gray-50/30">
        <span class="text-sm text-gray-500">Menampilkan {{ count($products) }} produk</span>
    </div>
</div>

<!-- Modal Tambah/Edit Produk -->
<div id="product-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity opacity-0 modal-overlay" onclick="closeModal('product-modal')"></div>
    
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-white rounded-3xl shadow-2xl p-0 overflow-hidden transform scale-95 opacity-0 transition-all duration-300 modal-content">
        <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-xl font-bold font-playfair text-text-main" id="modal-title">Tambah Produk Baru</h3>
            <button onclick="closeModal('product-modal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="product-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8 max-h-[80vh] overflow-y-auto custom-scrollbar">
            @csrf
            
            <!-- Hidden Method Field for Edit -->
            <div id="method-field"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-text-main mb-2">Nama Produk</label>
                    <input type="text" name="name" id="input-name" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-dusty-rose transition-all placeholder:text-gray-400">
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-text-main mb-2">Harga (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-500 font-bold">Rp</span>
                        <input type="number" name="price" id="input-price" required class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-dusty-rose transition-all placeholder:text-gray-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-text-main mb-2">Stok Awal</label>
                    <input type="number" name="stock" id="input-stock" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-dusty-rose transition-all placeholder:text-gray-400">
                </div>

                <div>
                    <label class="block text-sm font-bold text-text-main mb-2">Kategori</label>
                    <input type="text" name="category" id="input-category" list="category-options" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary-pink transition-all placeholder:text-gray-400" placeholder="Ketik atau pilih kategori...">
                    <datalist id="category-options">
                        <option value="Makanan">
                        <option value="Minuman">
                        <option value="Produk Mandi">
                        @foreach(collect($products)->pluck('category')->unique() as $cat)
                            @if(!in_array($cat, ['Makanan', 'Minuman', 'Produk Mandi']))
                                <option value="{{ $cat }}">
                            @endif
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-sm font-bold text-text-main mb-2">Status Produk</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer p-3 border border-gray-200 rounded-xl bg-gray-50 has-[:checked]:bg-green-50 has-[:checked]:border-green-200 has-[:checked]:text-green-700 transition-all flex-1">
                            <input type="radio" name="status" value="active" checked class="w-4 h-4 text-green-600 focus:ring-green-500 border-gray-300">
                            <span class="font-medium text-sm">Aktif</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer p-3 border border-gray-200 rounded-xl bg-gray-50 has-[:checked]:bg-gray-100 has-[:checked]:border-gray-300 has-[:checked]:text-gray-700 transition-all flex-1">
                            <input type="radio" name="status" value="inactive" class="w-4 h-4 text-gray-600 focus:ring-gray-500 border-gray-300">
                            <span class="font-medium text-sm">Nonaktif</span>
                        </label>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-text-main mb-2">Upload Gambar Produk</label>
                   <input type="file" name="img" id="input-img" accept="image/*" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary-pink transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-pink file:text-white hover:file:bg-primary-pink-dark cursor-pointer">
                   <p class="text-xs text-gray-400 mt-2">Format: JPG, JPEG, PNG. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah gambar.</p>
                </div>
            </div>

            <div class="flex gap-4 pt-2">
                <button type="button" onclick="closeModal('product-modal')" class="flex-1 py-3.5 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 hover:text-gray-800 transition-colors">Batal</button>
                <button type="submit" class="flex-1 py-3.5 bg-gradient-to-r from-primary-pink to-primary-pink-dark text-white font-bold rounded-xl hover:shadow-lg hover:-translate-y-0.5 transition-all">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity opacity-0 modal-overlay" onclick="closeModal('delete-modal')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 transform scale-95 opacity-0 transition-all duration-300 modal-content text-center">
        
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
        </div>

        <h3 class="text-xl font-bold font-playfair text-text-main mb-2">Hapus Produk Ini?</h3>
        <p class="text-text-muted mb-8 text-sm leading-relaxed">
            Apakah Anda yakin ingin menghapus produk ini? <br>
            Tindakan ini <span class="text-red-500 font-bold">tidak dapat dibatalkan</span>.
        </p>

        <form id="delete-form" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('delete-modal')" class="flex-1 py-3 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 py-3 bg-red-500 text-white font-bold rounded-xl hover:bg-red-600 shadow-md hover:shadow-lg transition-all">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector('.modal-overlay');
        const content = modal.querySelector('.modal-content');
        
        // Reset form if opening Add Product (check if modalId matches and caller wasn't edit)
        if (modalId === 'product-modal' && !document.getElementById('method-field').innerHTML) {
             document.getElementById('product-form').reset();
             document.getElementById('modal-title').innerText = 'Tambah Produk Baru';
        }

        modal.classList.remove('hidden');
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
            // Clean up edit state if closing product modal
            if(modalId === 'product-modal') {
                document.getElementById('method-field').innerHTML = '';
                document.getElementById('product-form').action = "{{ route('admin.products.store') }}";
                document.getElementById('modal-title').innerText = 'Tambah Produk Baru';
                document.getElementById('product-form').reset();
            }
        }, 300);
    }

    function confirmDelete(id) {
        const form = document.getElementById('delete-form');
        form.action = `/admin/products/${id}`;
        openModal('delete-modal');
    }

    function editProduct(product) {
        // Populate Form
        document.getElementById('input-name').value = product.name;
        document.getElementById('input-price').value = product.price;
        document.getElementById('input-stock').value = product.stock;
        document.getElementById('input-category').value = product.category;
        // document.getElementById('input-img').value = product.img; // Cannot set value of file input
        
        // Change Form Action to Update
        const form = document.getElementById('product-form');
        form.action = `/admin/products/${product.id}`;
        
        // Add Hidden PUT Method
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        // Change Title
        document.getElementById('modal-title').innerText = 'Edit Produk';

        openModal('product-modal');
    }
</script>

@endsection
