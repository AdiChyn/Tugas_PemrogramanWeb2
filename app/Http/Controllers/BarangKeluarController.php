<?php

namespace App\Http\Controllers;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('barang_keluar')
            ->join('barang', 'barang_keluar.barang_id', '=', 'barang.id')
            ->select('barang_keluar.*', 'barang.nama_barang');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('barang_keluar.no_transaksi', 'like', "%{$search}%")
                    ->orWhere('barang.nama_barang', 'like', "%{$search}%")
                    ->orWhere('barang_keluar.customer', 'like', "%{$search}%")
                    ->orWhere('barang_keluar.keterangan', 'like', "%{$search}%");
            });
        }

        $keluar = $query->orderBy('barang_keluar.id', 'desc')->get();

        return view('barang_keluar.index', compact('keluar', 'search'));
    }

    public function exportExcel(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        return Excel::download(
            new ArrayExport($headings, $rows, 'Barang Keluar'),
            'barang-keluar-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        [$headings, $rows] = $this->buildExportData($request);

        $pdf = Pdf::loadView('exports.pdf', [
            'title' => 'Laporan Barang Keluar',
            'headings' => $headings,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('barang-keluar-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildExportData(Request $request): array
    {
        $query = DB::table('barang_keluar')
            ->join('barang', 'barang_keluar.barang_id', '=', 'barang.id')
            ->select('barang_keluar.*', 'barang.nama_barang');

        if ($request->filled('ids')) {
            $query->whereIn('barang_keluar.id', (array) $request->input('ids'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('barang_keluar.no_transaksi', 'like', "%{$search}%")
                    ->orWhere('barang.nama_barang', 'like', "%{$search}%")
                    ->orWhere('barang_keluar.customer', 'like', "%{$search}%")
                    ->orWhere('barang_keluar.keterangan', 'like', "%{$search}%");
            });
        }

        $keluar = $query->orderBy('barang_keluar.id')->get();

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

    public function create()
    {
        $barang = DB::table('barang')->where('stok', '>', 0)->get();
        return view('barang_keluar.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'customer' => 'required'
        ]);

        $barang = DB::table('barang')->where('id', $request->barang_id)->first();

        if ($barang->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        $no_transaksi = 'BK-' . date('Ymd') . '-' . rand(1000, 9999);

        DB::beginTransaction();
        try {
            DB::table('barang_keluar')->insert([
                'no_transaksi' => $no_transaksi,
                'tanggal' => $request->tanggal,
                'barang_id' => $request->barang_id,
                'jumlah' => $request->jumlah,
                'customer' => $request->customer,
                'keterangan' => $request->keterangan,
                'created_at' => now()
            ]);

            DB::table('barang')->where('id', $request->barang_id)->decrement('stok', $request->jumlah);

            DB::commit();
            return redirect('/barang-keluar')->with('success', 'Barang keluar berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menambahkan barang keluar');
        }
    }

    public function destroy($id)
    {
        $keluar = DB::table('barang_keluar')->where('id', $id)->first();
        
        DB::beginTransaction();
        try {
            DB::table('barang')->where('id', $keluar->barang_id)->increment('stok', $keluar->jumlah);
            DB::table('barang_keluar')->where('id', $id)->delete();
            DB::commit();
            return redirect('/barang-keluar')->with('success', 'Barang keluar berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus barang keluar');
        }
    }
}