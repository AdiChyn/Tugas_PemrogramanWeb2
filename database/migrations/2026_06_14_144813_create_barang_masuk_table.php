<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->date('tanggal');
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->unsignedBigInteger('supplier_id');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index untuk performa query
            $table->index('barang_id');
            $table->index('supplier_id');
            $table->index('tanggal');
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang_masuk');
    }
};