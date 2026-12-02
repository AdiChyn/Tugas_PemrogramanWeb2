<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = DB::table('barang')->count();
        $totalMasuk = DB::table('barang_masuk')->sum('jumlah');
        $totalKeluar = DB::table('barang_keluar')->sum('jumlah');
        $totalSupplier = DB::table('supplier')->count();

        return view('dashboard', compact('totalBarang', 'totalMasuk', 'totalKeluar', 'totalSupplier'));
    }
}