@extends('layouts.app')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">
    {{-- Brand panel --}}
    <div class="relative hidden lg:flex flex-col justify-between bg-blue-50 text-gray-900 p-12 overflow-hidden">
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center font-display font-semibold text-white shadow-sm">IS</div>
            <span class="font-display font-semibold text-lg tracking-tight">Inventory System</span>
        </div>

        <div class="relative z-10 max-w-md">
            <h1 class="font-display text-4xl xl:text-5xl font-semibold leading-[1.1] tracking-tight text-gray-900">
                Catat setiap barang masuk dan keluar.
            </h1>
            <p class="mt-5 text-gray-600 leading-relaxed">
                Stok, supplier, dan laporan tersimpan rapi dalam satu tempat.
            </p>
        </div>

        <p class="relative z-10 text-sm text-gray-500">
            &copy; {{ date('Y') }} Inventory System
        </p>

        <div class="pointer-events-none absolute inset-0 opacity-[0.5]"
             style="background-image: repeating-linear-gradient(to bottom, transparent 0, transparent 31px, #DCE9E1 31px, #DCE9E1 32px);"></div>
    </div>

    {{-- Form panel --}}
    <div class="flex items-center justify-center p-6 sm:p-12 bg-white">
        <div class="w-full max-w-sm">
            <div class="lg:hidden mb-8 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center font-display font-semibold text-white shadow-sm">IS</div>
                <span class="font-display font-semibold text-lg tracking-tight text-gray-900">Inventory System</span>
            </div>

            <h2 class="font-display text-2xl font-semibold tracking-tight text-gray-900">Masuk ke akun</h2>
            <p class="mt-1 text-sm text-gray-500">Gunakan username dan password Anda.</p>

            @if(session('error'))
                <div role="alert" class="mt-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input id="username" name="username" type="text" required autocomplete="username" spellcheck="false"
                           class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                           placeholder="contoh: admin">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                           placeholder="Masukkan password">
                </div>

                <div class="flex items-center">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                    Masuk
                </button>
            </form>

            <div class="mt-8 border-t border-gray-100 pt-5">
                <p class="text-sm font-medium text-gray-700 mb-2">Akun demo</p>
                <p class="text-sm text-gray-500"><span class="font-mono">admin</span> &middot; <span class="font-mono">admin123</span></p>
                <p class="text-sm text-gray-500"><span class="font-mono">staff</span> &middot; <span class="font-mono">staff123</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
