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
                            <h1 class="text-2xl font-bold text-gray-800">Laporan Stok Barang</h1>
                            <p class="text-sm text-gray-500 mt-1">Status stok barang inventaris</p>
                        </div>
                        <div class="flex items-center gap-2 w-fit no-print">
                            <a href="/laporan/stok/export/excel{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Excel
                            </a>
                            <a href="/laporan/stok/export/pdf{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                PDF
                            </a>
                            <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 px-5 rounded-lg inline-flex items-center gap-2 w-fit" style="transition: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                                Cetak Laporan
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik Stok -->
                <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Item</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $stok->count() }}</p>
                            </div>
                            <div class="bg-blue-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Stok</p>
                                <p class="text-2xl font-bold text-gray-800">{{ $stok->sum('stok') }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Stok Menipis</p>
                                <p class="text-2xl font-bold text-red-600">{{ $stok->where('stok', '<=', 5)->count() }}</p>
                            </div>
                            <div class="bg-red-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Stok Aman</p>
                                <p class="text-2xl font-bold text-green-600">{{ $stok->where('stok', '>', 10)->count() }}</p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tabel -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full" id="laporanTable">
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
                                    <th class="px-6 py-3 text-center">
                                        <span class="text-xs font-medium text-gray-500">Satuan</span>
                                    </th>
                                    <th class="px-6 py-3 text-left">
                                        <span class="text-xs font-medium text-gray-500">Status</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($stok as $index => $item)
                                <tr class="hover:bg-gray-50" style="transition: none;">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-700 font-mono">{{ $item->kode_barang }}</code>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-800">{{ $item->nama_barang }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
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
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @php
                                            $stokClass = $item->stok <= 5 ? 'bg-red-100 text-red-700' : ($item->stok <= 10 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700');
                                            $stokDot = $item->stok <= 5 ? 'bg-red-500' : ($item->stok <= 10 ? 'bg-yellow-500' : 'bg-green-600');
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 justify-center min-w-[50px] px-2.5 py-1 rounded-full text-xs font-semibold num {{ $stokClass }}">
                                            <span class="inline-block w-1.5 h-1.5 rounded-full {{ $stokDot }}"></span>
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="text-sm text-gray-500">{{ $item->satuan }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->stok <= 5)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span> Stok Menipis
                                            </span>
                                        @elseif($item->stok <= 10)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Stok Terbatas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-green-600"></span> Stok Aman
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                            </svg>
                                            <p class="text-gray-500">Belum ada data stok barang</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Info Footer -->
                @if($stok->isNotEmpty())
                <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Total <strong>{{ $stok->count() }}</strong> item</span>
                    </div>
                    <div>
                        <span>Total stok: <strong>{{ $stok->sum('stok') }}</strong> item</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    /* Sembunyikan semua elemen selain tabel */
    body * {
        visibility: hidden;
    }
    
    /* Tampilkan hanya tabel */
    #laporanTable, #laporanTable * {
        visibility: visible;
    }
    
    /* Posisikan tabel di tengah */
    #laporanTable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white !important;
    }
    
    /* Ubah warna background menjadi putih */
    .bg-white, .bg-gray-50, .bg-gray-100 {
        background: white !important;
    }
    
    /* Ubah warna teks menjadi hitam */
    .text-gray-800, .text-gray-700, .text-gray-500, .text-gray-400, .text-gray-300 {
        color: black !important;
    }
    
    /* Sembunyikan tombol dan sidebar saat print */
    button, .no-print, .sidebar, .bg-gray-50 > div:first-child {
        display: none !important;
    }
    
    /* Hilangkan border dan shadow saat print */
    .rounded-xl, .shadow-sm, .border {
        border: none !important;
        box-shadow: none !important;
    }
    
    /* Atur margin tabel */
    table {
        margin: 0 auto;
        border-collapse: collapse;
        width: 100%;
    }
    
    th, td {
        border: 1px solid #ddd !important;
        padding: 8px !important;
    }
    
    th {
        background-color: #f5f5f5 !important;
    }
}
</style>

<script>
// Hilangkan semua animasi
document.querySelectorAll('a, button, .hover\\:bg-gray-50').forEach(el => {
    el.style.transition = 'none';
});
</script>
@endsection