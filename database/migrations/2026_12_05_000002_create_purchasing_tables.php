<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('no_pembelian', 20)->primary();
            $table->date('tanggal')->index();
            $table->decimal('total', 14, 2)->default(0);
            $table->unsignedBigInteger('id_supplier');
            $table->string('nik', 20); // petugas pencatat (FK dipindah dari Karyawan ke Pembelian)
            $table->timestamps();

            $table->foreign('id_supplier')->references('id_supplier')->on('supplier')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('nik')->references('nik')->on('karyawan')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('rincian_pembelian', function (Blueprint $table) {
            $table->id('no_rincian');
            $table->string('no_pembelian', 20);
            $table->string('kode_barang', 20); // ditambahkan: tidak ada pada ERD asli
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 14, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();

            $table->foreign('no_pembelian')->references('no_pembelian')->on('pembelian')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('kode_barang')->references('kode_barang')->on('barang')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemakaian_barang', function (Blueprint $table) {
            $table->string('kode_pengeluaran', 20)->primary();
            $table->date('tanggal');
            $table->unsignedInteger('jumlah');
            $table->string('kode_barang', 20);
            $table->string('nik', 20);
            $table->timestamps();

            $table->foreign('kode_barang')->references('kode_barang')->on('barang')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('nik')->references('nik')->on('karyawan')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        foreach (['pemakaian_barang', 'rincian_pembelian', 'pembelian'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
