<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('kode_barang', 20)->primary();
            $table->string('nama_barang', 100);
            $table->unsignedInteger('stok')->default(0);
            $table->date('tanggal_update_stok')->nullable();
            $table->timestamps();
        });

        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama', 100);
            $table->string('alamat');
            $table->string('telepon', 20);
            $table->timestamps();
        });

        Schema::create('karyawan', function (Blueprint $table) {
            $table->string('nik', 20)->primary();
            $table->string('nama_karyawan', 100);
            $table->string('alamat');
            $table->string('telepon', 20);
            $table->enum('gender', ['L', 'P']);
            $table->timestamps();
        });

        Schema::create('konsumen', function (Blueprint $table) {
            $table->string('kode_konsumen', 20)->primary();
            $table->string('nama', 100);
            $table->string('alamat');
            $table->string('telepon', 20);
            $table->timestamps();
        });

        Schema::create('jenis_laundry', function (Blueprint $table) {
            $table->id('id_jenis_laundry');
            $table->string('nama_jenis_laundry', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['jenis_laundry', 'konsumen', 'karyawan', 'supplier', 'barang'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
