<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\JenisLaundry;
use App\Models\Karyawan;
use App\Models\Konsumen;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Models\Tarif;
use App\Models\User;
use App\Services\PembelianService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Data contoh. Aman dijalankan ulang (tidak menghapus data, tidak menggandakan). */
class LaundrySeeder extends Seeder
{
    public function run(PembelianService $pembelian): void
    {
        User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            ['name' => 'Admin Laundry', 'password' => Hash::make('password')], // GANTI sebelum produksi
        );

        $rina = Karyawan::firstOrCreate(['nik' => '3514010101900001'], [
            'nama_karyawan' => 'Rina Wulandari', 'alamat' => 'Jl. Raya Bangil No. 12, Pasuruan', 'telepon' => '081234560001', 'gender' => 'P',
        ]);
        Karyawan::firstOrCreate(['nik' => '3514010101900002'], [
            'nama_karyawan' => 'Budi Santoso', 'alamat' => 'Jl. Diponegoro No. 5, Pasuruan', 'telepon' => '081234560002', 'gender' => 'L',
        ]);

        if (Supplier::count() === 0) {
            $suppliers = collect([
                ['CV Sumber Kimia', 'Jl. Rungkut Industri 8, Surabaya', '031555010'],
                ['UD Mitra Deterjen', 'Jl. Gatot Subroto 21, Sidoarjo', '031555020'],
                ['PT Bersih Sejahtera', 'Jl. Ahmad Yani 77, Malang', '034155030'],
            ])->map(fn ($s) => Supplier::create(['nama' => $s[0], 'alamat' => $s[1], 'telepon' => $s[2]]));
        } else {
            $suppliers = Supplier::orderBy('id_supplier')->get();
        }

        if (Barang::count() === 0) {
            $barang = collect([
                ['Deterjen Cair 5L', 4], ['Pelembut Pakaian 5L', 12], ['Pewangi Laundry 1L', 3],
                ['Plastik Kemasan (pak)', 30], ['Hanger Plastik (lusin)', 20], ['Pemutih 5L', 0],
            ])->map(fn ($b) => Barang::create(['nama_barang' => $b[0], 'stok' => $b[1]]));

            if (Pembelian::count() === 0 && $suppliers->isNotEmpty()) {
                foreach ([4, 3, 2, 1, 0] as $i => $monthsAgo) {
                    $pembelian->create([
                        'tanggal' => now()->subMonths($monthsAgo)->startOfMonth()->addDays(9 + $i)->toDateString(),
                        'id_supplier' => $suppliers[$i % $suppliers->count()]->id_supplier,
                        'nik' => $rina->nik,
                        'items' => [
                            ['kode_barang' => $barang[$i % 6]->kode_barang, 'jumlah' => 10 + $i * 4, 'harga_satuan' => 85000 + $i * 5000],
                            ['kode_barang' => $barang[($i + 2) % 6]->kode_barang, 'jumlah' => 6 + $i * 2, 'harga_satuan' => 42000],
                        ],
                    ]);
                }
            }
        }

        if (Konsumen::count() === 0) {
            foreach ([['Siti Aminah', 'Jl. Melati 3, Bangil'], ['Agus Prasetyo', 'Jl. Kenanga 14, Pasuruan'], ['Dewi Lestari', 'Jl. Mawar 9, Bangil']] as $i => $k) {
                Konsumen::create(['nama' => $k[0], 'alamat' => $k[1], 'telepon' => '0857000000'.($i + 1)]);
            }
        }

        if (JenisLaundry::count() === 0) {
            $kiloan = JenisLaundry::create(['nama_jenis_laundry' => 'Kiloan']);
            $satuan = JenisLaundry::create(['nama_jenis_laundry' => 'Satuan']);
            Tarif::create(['nama_pakaian' => 'Cuci + Setrika (per kg)', 'tarif' => 7000, 'id_jenis_laundry' => $kiloan->id_jenis_laundry]);
            Tarif::create(['nama_pakaian' => 'Jas', 'tarif' => 35000, 'id_jenis_laundry' => $satuan->id_jenis_laundry]);
        }
    }
}
