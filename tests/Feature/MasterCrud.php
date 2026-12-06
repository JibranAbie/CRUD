<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Karyawan;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function signIn(): void
    {
        $this->actingAs(User::factory()->create());
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/barang')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_all_pages_open(): void
    {
        $this->signIn();

        foreach (['/', '/barang', '/barang/create', '/supplier', '/supplier/create', '/karyawan', '/karyawan/create',
            '/konsumen', '/konsumen/create', '/pembelian', '/pembelian/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_barang_crud_flow(): void
    {
        $this->signIn();

        $this->post('/barang', ['nama_barang' => 'Deterjen', 'stok' => 5])->assertRedirect('/barang');
        $this->assertDatabaseHas('barang', ['kode_barang' => 'BRG-0001', 'nama_barang' => 'Deterjen', 'stok' => 5]);

        $this->put('/barang/BRG-0001', ['nama_barang' => 'Deterjen Cair', 'stok' => 9])->assertRedirect('/barang');
        $this->assertDatabaseHas('barang', ['kode_barang' => 'BRG-0001', 'nama_barang' => 'Deterjen Cair', 'stok' => 9]);

        $this->get('/barang/BRG-0001')->assertOk()->assertSee('Deterjen Cair');

        $this->delete('/barang/BRG-0001')->assertRedirect('/barang');
        $this->assertDatabaseMissing('barang', ['kode_barang' => 'BRG-0001']);
    }

    public function test_validation_runs_on_the_server(): void
    {
        $this->signIn();

        $this->post('/barang', [])->assertSessionHasErrors(['nama_barang', 'stok']);
        $this->post('/barang', ['nama_barang' => 'X', 'stok' => -1])->assertSessionHasErrors('stok');
        $this->post('/karyawan', ['nik' => 'abc'])->assertSessionHasErrors(['nik', 'nama_karyawan', 'gender']);
    }

    public function test_search_filter_sort_and_export(): void
    {
        $this->signIn();
        Barang::create(['nama_barang' => 'Deterjen', 'stok' => 50]);
        Barang::create(['nama_barang' => 'Pewangi', 'stok' => 2]);

        $this->get('/barang?q=Pewangi')->assertSee('Pewangi')->assertDontSee('Deterjen');
        $this->get('/barang?stok_status=low')->assertSee('Pewangi')->assertDontSee('Deterjen');
        $this->get('/barang?sort=stok&dir=desc')->assertOk();
        $this->get('/barang?sort=password;drop')->assertOk(); // kolom di luar whitelist diabaikan

        $csv = $this->get('/barang/export?q=Pewangi');
        $csv->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringContainsString('Kode Barang', $content);
        $this->assertStringContainsString('Pewangi', $content);
        $this->assertStringNotContainsString('Deterjen', $content);
    }

    public function test_supplier_used_by_a_purchase_cannot_be_deleted(): void
    {
        $this->signIn();
        $supplier = Supplier::create(['nama' => 'CV A', 'alamat' => 'Jl. A', 'telepon' => '0811111']);
        $karyawan = Karyawan::create(['nik' => '1234567890', 'nama_karyawan' => 'Rina', 'alamat' => 'Jl. B', 'telepon' => '0822222', 'gender' => 'P']);
        Pembelian::create(['tanggal' => now()->toDateString(), 'id_supplier' => $supplier->id_supplier, 'nik' => $karyawan->nik]);

        $this->delete('/supplier/'.$supplier->id_supplier)->assertSessionHas('error');
        $this->assertDatabaseHas('supplier', ['id_supplier' => $supplier->id_supplier]);
        $this->delete('/karyawan/'.$karyawan->nik)->assertSessionHas('error');
    }
}
