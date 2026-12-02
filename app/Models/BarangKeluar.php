<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';
    protected $fillable = ['no_transaksi', 'tanggal', 'barang_id', 'jumlah', 'customer', 'keterangan'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}