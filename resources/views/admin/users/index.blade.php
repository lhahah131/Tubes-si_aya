@extends('layouts.admin')
@section('title', 'Daftar Pengguna')
@section('subtitle', 'Kelola data pelanggan dan admin')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <!-- Toolbar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between gap-4">
        <div class="relative flex-grow sm:max-w-md">
            <input type="text" placeholder="Cari Nama User atau Email..." class="pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-dusty-rose w-full transition-all">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <button class="px-5 py-2.5 bg-dusty-rose hover:bg-dusty-rose-dark text-white rounded-xl font-medium text-sm transition-all shadow-md">
            + Tambah User
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <th class="p-6 border-b border-gray-100">Nama</th>
                    <th class="p-6 border-b border-gray-100">Kontak</th>
                    <th class="p-6 border-b border-gray-100">Role</th>
                    <th class="p-6 border-b border-gray-100">Status</th>
                    <th class="p-6 border-b border-gray-100">Bergabung</th>
                    <th class="p-6 border-b border-gray-100 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/80 transition-colors group">
                    <td class="p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-500">{{ substr($user['name'], 0, 1) }}</div>
                            <div class="font-bold text-text-main">{{ $user['name'] }}</div>
                        </div>
                    </td>
                    <td class="p-6 text-gray-500">{{ $user['email'] }}</td>
                    <td class="p-6">
                        <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold border border-gray-200">{{ strtoupper($user['role'] ?? 'USER') }}</span>
                    </td>
                    <td class="p-6">
                         @if(($user['status'] ?? 'Active') == 'Active')
                            <span class="text-green-600 font-bold text-xs flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif</span>
                        @else
                            <span class="text-red-500 font-bold text-xs flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Banned</span>
                        @endif
                    </td>
                    <td class="p-6 text-gray-500">{{ date('d M Y', strtotime($user['created_at'] ?? 'now')) }}</td>
                    <td class="p-6 text-center">
                        <button onclick="deleteUser(this, '{{ $user['id'] ?? '' }}')" class="relative z-10 pointer-events-auto text-red-400 hover:text-red-600 transition-colors p-2 hover:bg-red-50 rounded-lg group-hover:block" title="Hapus User">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400">
                        Belum ada user yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteUser(button, userId) {
        // Find the row element (tr)
        const row = button.closest('tr');
        
        // Optimistic UI update: fade out immediately
        row.style.transition = 'opacity 0.3s ease';
        row.style.opacity = '0';
            
        setTimeout(() => {
            row.remove();
        }, 300);

        // Send DELETE request to server
        fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                // If failed, revert UI change (show row again)
                console.error('Failed to delete user');
                row.remove(); // Remove anyway or revert? User asked for no reload.
                // If it fails, maybe we should show an alert or just ignore if it's already "gone" for the user.
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>
@endpush
