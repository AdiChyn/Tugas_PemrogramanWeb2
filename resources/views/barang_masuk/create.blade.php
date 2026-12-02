@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    @include('components.sidebar')
    
    <div class="flex-1 overflow-auto">
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
                <!-- Header -->
                <div class="mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Tambah Barang Masuk</h1>
                            <p class="text-sm text-gray-500 mt-1">Catat penerimaan barang ke inventaris</p>
                        </div>
                        <a href="/barang-masuk" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 shadow-sm hover:shadow-md inline-flex items-center gap-2 w-fit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </div>
                
                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <form action="/barang-masuk" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <!-- Pilih Barang -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih Barang <span class="text-red-500">*</span>
                                </label>
                                <select name="barang_id" required 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barang as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->kode_barang }} - {{ $item->nama_barang }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Jumlah -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" name="jumlah" id="jumlah" required min="1" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="Masukkan jumlah">
                                </div>
                            </div>
                            
                            <!-- Pilih Supplier -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih Supplier <span class="text-red-500">*</span>
                                </label>
                                <select name="supplier_id" required 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($supplier as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_supplier }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Keterangan -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Keterangan
                                </label>
                                <textarea name="keterangan" rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                          placeholder="Catatan tambahan (opsional)"></textarea>
                            </div>
                        </div>
                        
                        <!-- Tombol Submit -->
                        <div class="mt-6 flex gap-3">
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition duration-150 shadow-sm hover:shadow-md">
                                Simpan
                            </button>
                            <a href="/barang-masuk" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition duration-150">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection