<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = DB::table('supplier')->orderBy('id', 'desc')->get();
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'kontak' => 'required',
            'alamat' => 'required'
        ]);

        DB::table('supplier')->insert([
            'nama_supplier' => $request->nama_supplier,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'created_at' => now()
        ]);

        return redirect('/supplier')->with('success', 'Supplier berhasil ditambahkan');
    }

    public function edit($id)
    {
        $supplier = DB::table('supplier')->where('id', $id)->first();
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required',
            'kontak' => 'required',
            'alamat' => 'required'
        ]);

        DB::table('supplier')->where('id', $id)->update([
            'nama_supplier' => $request->nama_supplier,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'updated_at' => now()
        ]);

        return redirect('/supplier')->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('supplier')->where('id', $id)->delete();
        return redirect('/supplier')->with('success', 'Supplier berhasil dihapus');
    }
}