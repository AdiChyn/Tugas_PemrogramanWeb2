@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    @include('components.sidebar')
    
    <div class="flex-1 overflow-auto">
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-semibold text-gray-800">Edit Barang</h1>
                    <a href="/barang" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                        Kembali
                    </a>
                </div>
                
                <div class="mt-8 bg-white rounded-lg shadow-md border border-gray-200 p-6">
                    <form action="/barang/{{ $barang->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Barang</label>
                                <input type="text" name="kode_barang" value="{{ $barang->kode_barang }}" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang</label>
                                <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                                <select name="kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="Elektronik" {{ $barang->kategori == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                                    <option value="Furniture" {{ $barang->kategori == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                                    <option value="Alat Tulis" {{ $barang->kategori == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                                    <option value="Makanan" {{ $barang->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ $barang->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="Lainnya" {{ $barang->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                                <select name="satuan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="Pcs" {{ $barang->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                    <option value="Unit" {{ $barang->satuan == 'Unit' ? 'selected' : '' }}>Unit</option>
                                    <option value="Kg" {{ $barang->satuan == 'Kg' ? 'selected' : '' }}>Kg</option>
                                    <option value="Liter" {{ $barang->satuan == 'Liter' ? 'selected' : '' }}>Liter</option>
                                    <option value="Dus" {{ $barang->satuan == 'Dus' ? 'selected' : '' }}>Dus</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga Beli</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                                    <input type="number" name="harga_beli" value="{{ $barang->harga_beli }}" required 
                                           class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-gray-500">Rp</span>
                                    <input type="number" name="harga_jual" value="{{ $barang->harga_jual }}" required 
                                           class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex gap-3">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-150">
                                Update
                            </button>
                            <a href="/barang" class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded-lg transition duration-150">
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