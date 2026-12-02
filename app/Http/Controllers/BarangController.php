<?php

namespace App\Http\Controllers;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('barang');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $barang = $query->orderBy('id', 'desc')->get();

        return view('barang.index', compact('barang', 'search'));
    }

    public function exportExcel(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        return Excel::download(
            new ArrayExport($headings, $rows, 'Data Barang'),
            'data-barang-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        $pdf = Pdf::loadView('exports.pdf', [
            'title' => 'Laporan Data Barang',
            'headings' => $headings,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-barang-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildExportData(Request $request): array
    {
        $query = DB::table('barang');

        if ($request->filled('ids')) {
            $query->whereIn('id', (array) $request->input('ids'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $barang = $query->orderBy('id')->get();

        $headings = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok', 'Harga Beli', 'Harga Jual', 'Satuan'];
        $rows = [];

        foreach ($barang as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->kode_barang,
                $item->nama_barang,
                $item->kategori,
                $item->stok,
                'Rp ' . number_format($item->harga_beli, 0, ',', '.'),
                'Rp ' . number_format($item->harga_jual, 0, ',', '.'),
                $item->satuan,
            ];
        }

        return [$headings, $rows];
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'satuan' => 'required'
        ]);

        DB::table('barang')->insert([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'stok' => 0,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'satuan' => $request->satuan,
            'created_at' => now()
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = DB::table('barang')->where('id', $id)->first();
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'satuan' => 'required'
        ]);

        DB::table('barang')->where('id', $id)->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'satuan' => $request->satuan,
            'updated_at' => now()
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('barang')->where('id', $id)->delete();
        return redirect('/barang')->with('success', 'Barang berhasil dihapus');
    }
}