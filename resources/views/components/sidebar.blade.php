@php
    $navItems = [
        ['href' => '/dashboard', 'match' => 'dashboard', 'label' => 'Dashboard', 'd' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['href' => '/barang', 'match' => ['barang', 'barang/*'], 'label' => 'Data Barang', 'd' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['href' => '/barang-masuk', 'match' => 'barang-masuk*', 'label' => 'Barang Masuk', 'd' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
        ['href' => '/barang-keluar', 'match' => 'barang-keluar*', 'label' => 'Barang Keluar', 'd' => 'M19 14l-7 7m0 0l-7-7m7 7V3'],
        ['href' => '/supplier', 'match' => 'supplier*', 'label' => 'Supplier', 'd' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['href' => '/laporan', 'match' => 'laporan*', 'label' => 'Laporan', 'd' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];
@endphp

<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-white border-r border-gray-200">
        <div class="h-16 flex items-center gap-3 px-5 border-b border-gray-100">
            <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center font-display font-semibold text-white text-sm shadow-sm">IS</div>
            <div class="leading-tight min-w-0">
                <div class="font-display font-semibold text-[15px] tracking-tight text-gray-900 truncate">Inventory System</div>
                <div class="text-xs text-gray-500">Sistem inventaris</div>
            </div>
        </div>

        <div class="flex flex-col flex-1 overflow-y-auto">
            <nav class="flex-1 px-3 py-5 space-y-1">
                @foreach($navItems as $item)
                    @php $active = Request::is(...(array) $item['match']); @endphp
                    <a href="{{ $item['href'] }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors duration-150 {{ $active ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}"
                       @if($active) aria-current="page" @endif>
                        <svg class="h-[18px] w-[18px] flex-shrink-0 {{ $active ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-500' }}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['d'] }}" />
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="border-t border-gray-100 p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0 text-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ session('nama_lengkap') }}</p>
                    <a href="/logout" class="text-xs text-gray-500 hover:text-red-600 transition-colors">Keluar</a>
                </div>
            </div>
        </div>
    </div>
</div>
