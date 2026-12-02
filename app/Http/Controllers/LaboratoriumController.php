<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'filter_aktif'  => 'Semua',
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc
        ]);
    }

    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $status_dicari = (strtolower($status) === 'maintenance') ? 'Sedang Maintenance' : $status;

        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status_dicari);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium (' . ucwords($status_dicari) . ')',
            'filter_aktif'  => $status_dicari,
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc
        ]);
    }
}