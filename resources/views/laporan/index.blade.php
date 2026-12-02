@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    @include('components.sidebar')
    
    <div class="flex-1 overflow-auto">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Laporan</h1>
                    <p class="text-sm text-gray-500 mt-1">Cetak berbagai laporan inventaris</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="/laporan/barang" class="bg-white hover:bg-gray-50 rounded-lg border border-gray-200 p-6" style="transition: none;">
                        <div class="flex items-center justify-center h-16 w-16 bg-blue-600 rounded-full mx-auto">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 text-center text-lg font-medium text-gray-800">Laporan Data Barang</h3>
                        <p class="mt-2 text-center text-sm text-gray-500">Cetak laporan data barang inventaris</p>
                    </a>
                    
                    <a href="/laporan/masuk" class="bg-white hover:bg-gray-50 rounded-lg border border-gray-200 p-6" style="transition: none;">
                        <div class="flex items-center justify-center h-16 w-16 bg-green-600 rounded-full mx-auto">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 text-center text-lg font-medium text-gray-800">Laporan Barang Masuk</h3>
                        <p class="mt-2 text-center text-sm text-gray-500">Cetak laporan barang masuk per periode</p>
                    </a>
                    
                    <a href="/laporan/keluar" class="bg-white hover:bg-gray-50 rounded-lg border border-gray-200 p-6" style="transition: none;">
                        <div class="flex items-center justify-center h-16 w-16 bg-red-600 rounded-full mx-auto">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 text-center text-lg font-medium text-gray-800">Laporan Barang Keluar</h3>
                        <p class="mt-2 text-center text-sm text-gray-500">Cetak laporan barang keluar per periode</p>
                    </a>
                    
                    <a href="/laporan/stok" class="bg-white hover:bg-gray-50 rounded-lg border border-gray-200 p-6" style="transition: none;">
                        <div class="flex items-center justify-center h-16 w-16 bg-yellow-600 rounded-full mx-auto">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 text-center text-lg font-medium text-gray-800">Laporan Stok Barang</h3>
                        <p class="mt-2 text-center text-sm text-gray-500">Cetak laporan stok barang terkini</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection