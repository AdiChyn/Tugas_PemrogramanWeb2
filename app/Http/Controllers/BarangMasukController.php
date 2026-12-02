<?php

namespace App\Http\Controllers;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('barang_masuk')
            ->join('barang', 'barang_masuk.barang_id', '=', 'barang.id')
            ->join('supplier', 'barang_masuk.supplier_id', '=', 'supplier.id')
            ->select('barang_masuk.*', 'barang.nama_barang', 'supplier.nama_supplier');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('barang_masuk.no_transaksi', 'like', "%{$search}%")
                    ->orWhere('barang.nama_barang', 'like', "%{$search}%")
                    ->orWhere('supplier.nama_supplier', 'like', "%{$search}%")
                    ->orWhere('barang_masuk.keterangan', 'like', "%{$search}%");
            });
        }

        $masuk = $query->orderBy('barang_masuk.id', 'desc')->get();

        return view('barang_masuk.index', compact('masuk', 'search'));
    }

    public function exportExcel(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        return Excel::download(
            new ArrayExport($headings, $rows, 'Barang Masuk'),
            'barang-masuk-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        $pdf = Pdf::loadView('exports.pdf', [
            'title' => 'Laporan Barang Masuk',
            'headings' => $headings,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('barang-masuk-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildExportData(Request $request): array
    {
        $query = DB::table('barang_masuk')
            ->join('barang', 'barang_masuk.barang_id', '=', 'barang.id')
            ->join('supplier', 'barang_masuk.supplier_id', '=', 'supplier.id')
            ->select('barang_masuk.*', 'barang.nama_barang', 'supplier.nama_supplier');

        if ($request->filled('ids')) {
            $query->whereIn('barang_masuk.id', (array) $request->input('ids'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('barang_masuk.no_transaksi', 'like', "%{$search}%")
                    ->orWhere('barang.nama_barang', 'like', "%{$search}%")
                    ->orWhere('supplier.nama_supplier', 'like', "%{$search}%")
                    ->orWhere('barang_masuk.keterangan', 'like', "%{$search}%");
            });
        }

        $masuk = $query->orderBy('barang_masuk.id')->get();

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

    public function create()
    {
        $barang = DB::table('barang')->get();
        $supplier = DB::table('supplier')->get();
        return view('barang_masuk.create', compact('barang', 'supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'supplier_id' => 'required'
        ]);

        $no_transaksi = 'BM-' . date('Ymd') . '-' . rand(1000, 9999);

        DB::beginTransaction();
        try {
            DB::table('barang_masuk')->insert([
                'no_transaksi' => $no_transaksi,
                'tanggal' => $request->tanggal,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'supplier_id' => $request->supplier_id,
                'keterangan' => $request->keterangan,
                'created_at' => now()
            ]);

            DB::table('barang')->where('id', $request->barang_id)->increment('stok', $request->jumlah);

            DB::commit();
            return redirect('/barang-masuk')->with('success', 'Barang masuk berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menambahkan barang masuk');
        }
    }

    public function destroy($id)
    {
        $masuk = DB::table('barang_masuk')->where('id', $id)->first();
        
        DB::beginTransaction();
        try {
            DB::table('barang')->where('id', $masuk->barang_id)->decrement('stok', $masuk->jumlah);
            DB::table('barang_masuk')->where('id', $id)->delete();
            DB::commit();
            return redirect('/barang-masuk')->with('success', 'Barang masuk berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus barang masuk');
        }
    }
}