<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->id('id_jenis_pakaian');
            $table->string('nama_pakaian', 100);
            $table->decimal('tarif', 12, 2);
            $table->unsignedBigInteger('id_jenis_laundry');
            $table->timestamps();

            $table->foreign('id_jenis_laundry')->references('id_jenis_laundry')->on('jenis_laundry')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('no_transaksi', 20)->primary();
            $table->date('tanggal')->index();
            $table->date('tanggal_ambil')->nullable();
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('jumlah_pembayaran', 14, 2)->default(0);
            $table->string('status', 20)->default('proses');
            $table->string('kode_konsumen', 20); // FK dipindah dari Konsumen ke Transaksi
            $table->string('nik', 20);           // FK dipindah dari Karyawan ke Transaksi
            $table->timestamps();

            $table->foreign('kode_konsumen')->references('kode_konsumen')->on('konsumen')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('nik')->references('nik')->on('karyawan')->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('rincian_transaksi', function (Blueprint $table) {
            $table->id('id_rincian');
            $table->string('no_transaksi', 20);
            $table->unsignedBigInteger('id_jenis_pakaian');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();

            $table->foreign('no_transaksi')->references('no_transaksi')->on('transaksi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jenis_pakaian')->references('id_jenis_pakaian')->on('tarif')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        foreach (['rincian_transaksi', 'transaksi', 'tarif'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
