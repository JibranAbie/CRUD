<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pengganti tabel "Login" pada ERD: memakai tabel users bawaan Laravel (password ter-hash).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->unique()->after('email');
            $table->string('role', 20)->default('admin')->after('password'); // pengganti Tipe_User
            $table->foreign('nik')->references('nik')->on('karyawan')->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['nik']);
            $table->dropUnique(['nik']);
            $table->dropColumn(['nik', 'role']);
        });
    }
};
