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
                            <h1 class="text-2xl font-bold text-gray-800">Tambah Barang Keluar</h1>
                            <p class="text-sm text-gray-500 mt-1">Catat pengeluaran barang dari inventaris</p>
                        </div>
                        <a href="/barang-keluar" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 shadow-sm hover:shadow-md inline-flex items-center gap-2 w-fit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </div>
                
                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <form action="/barang-keluar" method="POST">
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
                                    <option value="{{ $item->id }}" data-stok="{{ $item->stok }}">
                                        {{ $item->kode_barang }} - {{ $item->nama_barang }} (Stok: {{ $item->stok }} {{ $item->satuan }})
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
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <span class="text-gray-400 text-sm" id="satuanLabel"></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Customer -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Customer <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="customer" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Nama customer / pembeli">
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
                        
                        <!-- Info Stok Alert -->
                        <div id="stokAlert" class="mt-4 p-3 rounded-lg hidden">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <span id="stokAlertMessage" class="text-sm"></span>
                            </div>
                        </div>
                        
                        <!-- Tombol Submit -->
                        <div class="mt-6 flex gap-3">
                            <button type="submit" id="submitBtn" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition duration-150 shadow-sm hover:shadow-md">
                                Simpan
                            </button>
                            <a href="/barang-keluar" 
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

<script>
    // Ambil elemen select barang dan input jumlah
    const selectBarang = document.querySelector('select[name="barang_id"]');
    const jumlahInput = document.getElementById('jumlah');
    const stokAlert = document.getElementById('stokAlert');
    const stokAlertMessage = document.getElementById('stokAlertMessage');
    const satuanLabel = document.getElementById('satuanLabel');
    const submitBtn = document.getElementById('submitBtn');
    
    // Data stok per barang
    const stokData = {};
    @foreach($barang as $item)
        stokData[{{ $item->id }}] = {
            stok: {{ $item->stok }},
            satuan: '{{ $item->satuan }}',
            nama: '{{ $item->nama_barang }}'
        };
    @endforeach
    
    // Function untuk cek stok
    function cekStok() {
        const barangId = selectBarang.value;
        const jumlah = parseInt(jumlahInput.value) || 0;
        
        if (!barangId) {
            stokAlert.classList.add('hidden');
            submitBtn.disabled = false;
            satuanLabel.textContent = '';
            return;
        }
        
        const barang = stokData[barangId];
        if (barang) {
            satuanLabel.textContent = barang.satuan;
            
            if (jumlah > barang.stok) {
                stokAlert.classList.remove('hidden');
                stokAlert.classList.add('bg-red-50', 'border', 'border-red-200');
                stokAlertMessage.innerHTML = `Stok tidak mencukupi! Stok tersedia: ${barang.stok} ${barang.satuan}`;
                stokAlertMessage.className = 'text-sm text-red-700';
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else if (jumlah > 0 && jumlah === barang.stok) {
                stokAlert.classList.remove('hidden');
                stokAlert.classList.add('bg-yellow-50', 'border', 'border-yellow-200');
                stokAlertMessage.innerHTML = `Peringatan! Stok akan habis setelah transaksi ini. Sisa stok: ${barang.stok - jumlah} ${barang.satuan}`;
                stokAlertMessage.className = 'text-sm text-yellow-700';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else if (jumlah > 0) {
                stokAlert.classList.remove('hidden');
                stokAlert.classList.add('bg-green-50', 'border', 'border-green-200');
                stokAlertMessage.innerHTML = `Stok mencukupi. Sisa stok setelah transaksi: ${barang.stok - jumlah} ${barang.satuan}`;
                stokAlertMessage.className = 'text-sm text-green-700';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                stokAlert.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }
    
    // Event listeners
    selectBarang.addEventListener('change', cekStok);
    jumlahInput.addEventListener('input', cekStok);
</script>
@endsection