@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    @include('components.sidebar')

    <div class="flex-1 overflow-auto">
        <div class="py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between border-b border-gray-200 pb-6">
                    <div>
                        <h1 class="font-display text-3xl font-semibold tracking-tight text-gray-900">Dashboard</h1>
                        <p class="mt-1.5 text-sm text-gray-500">Ringkasan stok dan aktivitas gudang hari ini.</p>
                    </div>
                    <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>

                @php
                    $stats = [
                        ['label' => 'Total Barang', 'value' => $totalBarang, 'hint' => 'jenis item', 'tone' => 'bg-blue-50 text-blue-700', 'd' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['label' => 'Barang Masuk', 'value' => $totalMasuk, 'hint' => 'transaksi', 'tone' => 'bg-green-50 text-green-700', 'd' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
                        ['label' => 'Barang Keluar', 'value' => $totalKeluar, 'hint' => 'transaksi', 'tone' => 'bg-red-50 text-red-700', 'd' => 'M19 14l-7 7m0 0l-7-7m7 7V3'],
                        ['label' => 'Supplier', 'value' => $totalSupplier, 'hint' => 'mitra', 'tone' => 'bg-yellow-50 text-yellow-700', 'd' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($stats as $stat)
                        <div class="bg-white border border-gray-200 rounded-xl p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg {{ $stat['tone'] }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['d'] }}" />
                                    </svg>
                                </span>
                                <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                            </div>
                            <p class="font-display text-4xl font-semibold tracking-tight text-gray-900 mt-4 num">{{ $stat['value'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $stat['hint'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    <div class="flex items-baseline justify-between mb-4">
                        <h2 class="font-display text-xl font-semibold tracking-tight text-gray-900">Akses cepat</h2>
                        <span class="text-sm text-gray-400">Pilih menu</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <a href="/barang-masuk/create" class="group flex items-center justify-between gap-4 bg-white border border-gray-200 rounded-xl px-5 py-4 hover:border-blue-300 hover:bg-blue-50/40 transition-colors duration-150">
                            <div>
                                <p class="font-semibold text-gray-900">Catat barang masuk</p>
                                <p class="text-sm text-gray-500 mt-0.5">Terima barang dari supplier</p>
                            </div>
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-500 group-hover:bg-white group-hover:text-blue-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </span>
                        </a>
                        <a href="/barang-keluar/create" class="group flex items-center justify-between gap-4 bg-white border border-gray-200 rounded-xl px-5 py-4 hover:border-red-300 hover:bg-red-50/40 transition-colors duration-150">
                            <div>
                                <p class="font-semibold text-gray-900">Catat barang keluar</p>
                                <p class="text-sm text-gray-500 mt-0.5">Keluarkan barang ke customer</p>
                            </div>
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-500 group-hover:bg-white group-hover:text-red-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </span>
                        </a>
                        <a href="/laporan" class="group flex items-center justify-between gap-4 bg-white border border-gray-200 rounded-xl px-5 py-4 hover:border-yellow-300 hover:bg-yellow-50/40 transition-colors duration-150">
                            <div>
                                <p class="font-semibold text-gray-900">Buka laporan</p>
                                <p class="text-sm text-gray-500 mt-0.5">Cetak, Excel, atau PDF</p>
                            </div>
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-500 group-hover:bg-white group-hover:text-yellow-700 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
