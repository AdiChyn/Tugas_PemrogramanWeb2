@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    @include('components.sidebar')
    
    <div class="flex-1 overflow-auto">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                <!-- Header -->
                <div class="mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Data Barang</h1>
                            <p class="text-sm text-gray-500 mt-1">Kelola dan monitoring stok barang</p>
                        </div>
                        <a href="/barang/create" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 shadow-sm hover:shadow-md inline-flex items-center gap-2 w-fit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Barang
                        </a>
                    </div>
                </div>

                <!-- Pencarian -->
                <div class="mb-4">
                    <form method="GET" action="/barang" class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1 max-w-md">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode barang, nama, atau kategori..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 text-sm inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Cari
                            </button>
                            @if($search)
                            <a href="/barang" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg transition duration-150 text-sm inline-flex items-center">
                                Reset
                            </a>
                            @endif
                        </div>
                    </form>
                </div>
                
                <!-- Tabel -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">No</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Kode Barang</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Nama Barang</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Kategori</span>
                                    </th>
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Stok</span>
                                    </th>
                                    <th class="px-6 py-3 text-right">
                                        <span class="text-xs font-medium text-gray-500">Harga Beli</span>
                                    </th>
                                    <th class="px-6 py-3 text-right">
                                        <span class="text-xs font-medium text-gray-500">Harga Jual</span>
                                    </th>
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Satuan</span>
                                    </th>
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($barang as $index => $item)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <!-- No -->
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-400">{{ $index + 1 }}</span>
                                    </td>
                                    
                                    <!-- Kode Barang -->
                                    <td class="px-6 py-4">
                                        <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-700 font-mono">{{ $item->kode_barang }}</code>
                                    </td>
                                    
                                    <!-- Nama Barang -->
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-medium text-gray-800">{{ $item->nama_barang }}</span>
                                    </td>
                                    
                                    <!-- Kategori -->
                                    <td class="px-6 py-4">
                                        @php
                                            $kategoriColors = [
                                                'Elektronik' => 'bg-blue-100 text-blue-700',
                                                'Furniture' => 'bg-emerald-100 text-emerald-700',
                                                'Alat Tulis' => 'bg-amber-100 text-amber-700',
                                                'Makanan' => 'bg-rose-100 text-rose-700',
                                                'Minuman' => 'bg-indigo-100 text-indigo-700',
                                                'Lainnya' => 'bg-gray-100 text-gray-600'
                                            ];
                                            $color = $kategoriColors[$item->kategori] ?? 'bg-gray-100 text-gray-600';
                                        @endphp
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $color }}">
                                            {{ $item->kategori }}
                                        </span>
                                    </td>
                                    
                                    <!-- Stok -->
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $stokClass = $item->stok <= 5 ? 'bg-red-100 text-red-700' : ($item->stok <= 10 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700');
                                        @endphp
                                        <span class="inline-flex items-center justify-center min-w-[50px] px-2.5 py-1 rounded-full text-xs font-semibold {{ $stokClass }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    
                                    <!-- Harga Beli -->
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm text-gray-700">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                                    </td>
                                    
                                    <!-- Harga Jual -->
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm font-semibold text-green-600">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                    </td>
                                    
                                    <!-- Satuan -->
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-sm text-gray-500">{{ $item->satuan }}</span>
                                    </td>
                                    
                                    <!-- Aksi -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="/barang/{{ $item->id }}/edit" 
                                               class="p-1.5 text-blue-500 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors duration-200"
                                               title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <button onclick="confirmDelete({{ $item->id }})" 
                                                    class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                                    title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                            <form id="delete-form-{{ $item->id }}" action="/barang/{{ $item->id }}" method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <p class="text-gray-500">{{ $search ? 'Tidak ada barang yang cocok dengan pencarian "' . $search . '"' : 'Belum ada data barang' }}</p>
                                            @if(!$search)
                                            <a href="/barang/create" class="mt-3 text-blue-600 hover:text-blue-700 text-sm font-medium">
                                                + Tambah barang sekarang
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Info Footer -->
                @if($barang->isNotEmpty())
                <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Menampilkan <strong>{{ $barang->count() }}</strong> data</span>
                    </div>
                    <div>
                        <span>Total stok: <strong>{{ $barang->sum('stok') }}</strong> item</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?\n\nData yang dihapus tidak dapat dikembalikan!')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection