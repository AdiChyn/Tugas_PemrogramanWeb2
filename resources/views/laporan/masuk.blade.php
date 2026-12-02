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
                            <h1 class="text-2xl font-bold text-gray-800">Laporan Barang Masuk</h1>
                            <p class="text-sm text-gray-500 mt-1">Data laporan barang masuk</p>
                        </div>
                        <div class="flex items-center gap-2 w-fit no-print">
                            <a href="/laporan/masuk/export/excel{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Excel
                            </a>
                            <a href="/laporan/masuk/export/pdf{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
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
                
                <!-- Filter Periode -->
                <div class="mb-4 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <form method="GET" action="/laporan/masuk" class="flex flex-wrap gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Awal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                                   class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                                   class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg" style="transition: none;">
                                Filter
                            </button>
                        </div>
                        @if(request('start_date') || request('end_date'))
                        <div>
                            <a href="/laporan/masuk" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg" style="transition: none;">
                                Reset
                            </a>
                        </div>
                        @endif
                    </form>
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
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($masuk as $index => $item)
                                <tr class="hover:bg-gray-50" style="transition: none;">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-700 font-mono">{{ $item->no_transaksi }}</code>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-medium text-gray-800">{{ $item->nama_barang }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center justify-center min-w-[50px] px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            + {{ $item->jumlah }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ $item->nama_supplier }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-500">{{ $item->keterangan ?: '-' }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                            </svg>
                                            <p class="text-gray-500">Belum ada data barang masuk</p>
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
                        <span>Total <strong>{{ $masuk->count() }}</strong> data</span>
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
    
    /* Sembunyikan tombol, filter, dan sidebar saat print */
    button, form, .no-print, .sidebar, .bg-gray-50 > div:first-child {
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