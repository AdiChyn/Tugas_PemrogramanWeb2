<?php

namespace App\Http\Controllers;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function barang(Request $request)
    {
        $barang = $this->barangQuery($request)->orderBy('nama_barang')->get();
        $kategoriList = $this->kategoriList();

        return view('laporan.barang', compact('barang', 'kategoriList'));
    }

    public function exportBarangExcel(Request $request)
    {
        [$headings, $rows] = $this->barangExportData($request);

        return $this->downloadExcel('Laporan Data Barang', 'laporan-barang', $headings, $rows);
    }

    public function exportBarangPdf(Request $request)
    {
        [$headings, $rows] = $this->barangExportData($request);

        return $this->downloadPdf('Laporan Data Barang', 'laporan-barang', $headings, $rows);
    }

    public function masuk(Request $request)
    {
        $masuk = $this->masukQuery($request)->orderBy('tanggal', 'desc')->get();

        return view('laporan.masuk', compact('masuk'));
    }

    public function exportMasukExcel(Request $request)
    {
        [$headings, $rows] = $this->masukExportData($request);

        return $this->downloadExcel('Laporan Barang Masuk', 'laporan-barang-masuk', $headings, $rows);
    }

    public function exportMasukPdf(Request $request)
    {
        [$headings, $rows] = $this->masukExportData($request);

        return $this->downloadPdf('Laporan Barang Masuk', 'laporan-barang-masuk', $headings, $rows);
    }

    public function keluar(Request $request)
    {
        $keluar = $this->keluarQuery($request)->orderBy('tanggal', 'desc')->get();

        return view('laporan.keluar', compact('keluar'));
    }

    public function exportKeluarExcel(Request $request)
    {
        [$headings, $rows] = $this->keluarExportData($request);

        return $this->downloadExcel('Laporan Barang Keluar', 'laporan-barang-keluar', $headings, $rows);
    }

    public function exportKeluarPdf(Request $request)
    {
        [$headings, $rows] = $this->keluarExportData($request);

        return $this->downloadPdf('Laporan Barang Keluar', 'laporan-barang-keluar', $headings, $rows);
    }

    public function stok()
    {
        $stok = DB::table('barang')->orderBy('nama_barang')->get();

        return view('laporan.stok', compact('stok'));
    }

    public function exportStokExcel()
    {
        [$headings, $rows] = $this->stokExportData();

        return $this->downloadExcel('Laporan Stok Barang', 'laporan-stok', $headings, $rows);
    }

    public function exportStokPdf()
    {
        [$headings, $rows] = $this->stokExportData();

        return $this->downloadPdf('Laporan Stok Barang', 'laporan-stok', $headings, $rows);
    }

    private function barangQuery(Request $request)
    {
        $query = DB::table('barang');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        if ($request->filled('status')) {
            match ($request->input('status')) {
                'menipis' => $query->where('stok', '<=', 5),
                'terbatas' => $query->whereBetween('stok', [6, 10]),
                'aman' => $query->where('stok', '>', 10),
                default => null,
            };
        }

        return $query;
    }

    private function masukQuery(Request $request)
    {
        $query = DB::table('barang_masuk')
            ->join('barang', 'barang_masuk.barang_id', '=', 'barang.id')
            ->join('supplier', 'barang_masuk.supplier_id', '=', 'supplier.id')
            ->select('barang_masuk.*', 'barang.nama_barang', 'supplier.nama_supplier');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        return $query;
    }

    private function keluarQuery(Request $request)
    {
        $query = DB::table('barang_keluar')
            ->join('barang', 'barang_keluar.barang_id', '=', 'barang.id')
            ->select('barang_keluar.*', 'barang.nama_barang');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        return $query;
    }

    private function kategoriList()
    {
        return DB::table('barang')->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
    }

    private function barangExportData(Request $request): array
    {
        $barang = $this->barangQuery($request)->orderBy('nama_barang')->get();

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

    private function masukExportData(Request $request): array
    {
        $masuk = $this->masukQuery($request)->orderBy('tanggal', 'desc')->get();

        $headings = ['No', 'No Transaksi', 'Tanggal', 'Nama Barang', 'Jumlah', 'Supplier', 'Keterangan'];
        $rows = [];

        foreach ($masuk as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->no_transaksi,
                \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y'),
                $item->nama_barang,
                $item->jumlah,
                $item->nama_supplier,
                $item->keterangan ?: '-',
            ];
        }

        return [$headings, $rows];
    }

    private function keluarExportData(Request $request): array
    {
        $keluar = $this->keluarQuery($request)->orderBy('tanggal', 'desc')->get();

        $headings = ['No', 'No Transaksi', 'Tanggal', 'Nama Barang', 'Jumlah', 'Customer', 'Keterangan'];
        $rows = [];

        foreach ($keluar as $index => $item) {
            $rows[] = [
                $index + 1,
                $item->no_transaksi,
                \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y'),
                $item->nama_barang,
                $item->jumlah,
                $item->customer,
                $item->keterangan ?: '-',
            ];
        }

        return [$headings, $rows];
    }

    private function stokExportData(): array
    {
        $stok = DB::table('barang')->orderBy('nama_barang')->get();

        $headings = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Stok', 'Satuan', 'Status'];
        $rows = [];

        foreach ($stok as $index => $item) {
            $status = $item->stok <= 5 ? 'Stok Menipis' : ($item->stok <= 10 ? 'Stok Terbatas' : 'Stok Aman');

            $rows[] = [
                $index + 1,
                $item->kode_barang,
                $item->nama_barang,
                $item->kategori,
                $item->stok,
                $item->satuan,
                $status,
            ];
        }

        return [$headings, $rows];
    }

    private function downloadExcel(string $title, string $filename, array $headings, array $rows)
    {
        return Excel::download(
            new ArrayExport($headings, $rows, $title),
            $filename . '-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    private function downloadPdf(string $title, string $filename, array $headings, array $rows)
    {
        $pdf = Pdf::loadView('exports.pdf', [
            'title' => $title,
            'headings' => $headings,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename . '-' . now()->format('Ymd-His') . '.pdf');
    }
}
