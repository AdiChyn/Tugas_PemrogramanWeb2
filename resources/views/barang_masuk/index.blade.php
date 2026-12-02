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
                            <h1 class="text-2xl font-bold text-gray-800">Barang Masuk</h1>
                            <p class="text-sm text-gray-500 mt-1">Riwayat penerimaan barang</p>
                        </div>
                        <a href="/barang-masuk/create" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 shadow-sm hover:shadow-md inline-flex items-center gap-2 w-fit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Barang Masuk
                        </a>
                    </div>
                </div>

                <!-- Pencarian -->
                <div class="mb-4">
                    <form method="GET" action="/barang-masuk" class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1 max-w-md">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari no transaksi, nama barang, supplier, atau keterangan..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 text-sm inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Cari
                            </button>
                            @if($search)
                            <a href="/barang-masuk" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg transition duration-150 text-sm inline-flex items-center">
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
                                        <span class="text-xs font-medium text-gray-500">No Transaksi</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Tanggal</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Nama Barang</span>
                                    </th>
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Jumlah</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Supplier</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Keterangan</span>
                                    </th>
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($masuk as $index => $item)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <!-- No -->
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-400">{{ $index + 1 }}</span>
                                    </td>
                                    
                                    <!-- No Transaksi -->
                                    <td class="px-6 py-4">
                                        <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-700 font-mono">{{ $item->no_transaksi }}</code>
                                    </td>
                                    
                                    <!-- Tanggal -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</span>
                                        </div>
                                    </td>
                                    
                                    <!-- Nama Barang -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-medium text-gray-800">{{ $item->nama_barang }}</span>
                                        </div>
                                    </td>
                                    
                                    <!-- Jumlah -->
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[50px] px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            + {{ $item->jumlah }}
                                        </span>
                                    </td>
                                    
                                    <!-- Supplier -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ $item->nama_supplier }}</span>
                                        </div>
                                    </td>
                                    
                                    <!-- Keterangan -->
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-500">{{ $item->keterangan ?: '-' }}</span>
                                    </td>
                                    
                                    <!-- Aksi -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center">
                                            <button onclick="confirmDelete({{ $item->id }})" 
                                                    class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors duration-200"
                                                    title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                            <form id="delete-form-{{ $item->id }}" action="/barang-masuk/{{ $item->id }}" method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                            </svg>
                                            <p class="text-gray-500">{{ $search ? 'Tidak ada barang masuk yang cocok dengan pencarian "' . $search . '"' : 'Belum ada data barang masuk' }}</p>
                                            @if(!$search)
                                            <a href="/barang-masuk/create" class="mt-3 text-blue-600 hover:text-blue-700 text-sm font-medium">
                                                + Tambah barang masuk sekarang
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
                @if($masuk->isNotEmpty())
                <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Menampilkan <strong>{{ $masuk->count() }}</strong> data</span>
                    </div>
                    <div>
                        <span>Total masuk: <strong>{{ $masuk->sum('jumlah') }}</strong> item</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?\n\nStok akan dikembalikan secara otomatis!')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection