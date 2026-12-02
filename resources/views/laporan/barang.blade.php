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
                            <h1 class="text-2xl font-bold text-gray-800">Laporan Data Barang</h1>
                            <p class="text-sm text-gray-500 mt-1">Data lengkap semua barang inventaris</p>
                        </div>
                        <div class="flex items-center gap-2 w-fit no-print">
                            <a href="/laporan/barang/export/excel{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Excel
                            </a>
                            <a href="/laporan/barang/export/pdf{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg inline-flex items-center gap-2" style="transition: none;">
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
                
                <!-- Filter -->
                <div class="mb-4 bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <form method="GET" action="/laporan/barang" class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select name="kategori" class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoriList as $kategori)
                                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Stok</label>
                            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis (&le; 5)</option>
                                <option value="terbatas" {{ request('status') == 'terbatas' ? 'selected' : '' }}>Stok Terbatas (6-10)</option>
                                <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Stok Aman (&gt; 10)</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg" style="transition: none;">
                                Filter
                            </button>
                        </div>
                        @if(request('search') || request('kategori') || request('status'))
                        <div>
                            <a href="/laporan/barang" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg" style="transition: none;">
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
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($barang as $index => $item)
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
                                        @endphp
                                        <span class="inline-flex items-center justify-center min-w-[50px] px-2.5 py-1 rounded-full text-xs font-semibold {{ $stokClass }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="text-sm text-gray-700">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="text-sm font-semibold text-green-600">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="text-sm text-gray-500">{{ $item->satuan }}</span>
                                    </td>
                                </tr>
                                @endforeach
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
                        <span>Total <strong>{{ $barang->count() }}</strong> data barang</span>
                    </div>
                    <div>
                        <span>Total stok: <strong>{{ $barang->sum('stok') }}</strong> item</span>
                    </div>
                    <div>
                        <span>Total nilai: <strong>Rp {{ number_format($barang->sum(function($item) { return $item->harga_beli * $item->stok; }), 0, ',', '.') }}</strong></span>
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