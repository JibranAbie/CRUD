<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Karyawan;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembelianTest extends TestCase
{
    use RefreshDatabase;

    private Supplier $supplier;
    private Karyawan $karyawan;
    private Barang $barang;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(User::factory()->create());

        $this->supplier = Supplier::create(['nama' => 'CV A', 'alamat' => 'Jl. A', 'telepon' => '0811111']);
        $this->karyawan = Karyawan::create(['nik' => '1234567890', 'nama_karyawan' => 'Rina', 'alamat' => 'Jl. B', 'telepon' => '0822222', 'gender' => 'P']);
        $this->barang = Barang::create(['nama_barang' => 'Deterjen', 'stok' => 10]);
    }

    private function payload(array $items): array
    {
        return [
            'tanggal' => '2026-12-01',
            'id_supplier' => $this->supplier->id_supplier,
            'nik' => $this->karyawan->nik,
            'items' => $items,
        ];
    }

    private function line(int $qty, float $price = 10000): array
    {
        return ['kode_barang' => $this->barang->kode_barang, 'jumlah' => $qty, 'harga_satuan' => $price];
    }

    private function stok(): int
    {
        return $this->barang->fresh()->stok;
    }

    public function test_store_saves_header_details_total_and_increases_stock_once(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(5), $this->line(3, 20000)]))->assertRedirect();

        $pembelian = Pembelian::with('rincian')->firstOrFail();
        $this->assertSame('PB-0001', $pembelian->no_pembelian);
        $this->assertCount(2, $pembelian->rincian);
        $this->assertEquals(110000, $pembelian->total); // 5*10.000 + 3*20.000
        $this->assertSame(18, $this->stok());
    }

    public function test_update_applies_only_the_stock_difference(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(5)]));
        $this->assertSame(15, $this->stok());

        $this->put('/pembelian/PB-0001', $this->payload([$this->line(8)]))->assertRedirect();
        $this->assertSame(18, $this->stok());
        $this->assertEquals(80000, Pembelian::first()->total);

        $this->put('/pembelian/PB-0001', $this->payload([$this->line(8)]));
        $this->assertSame(18, $this->stok()); // simpan ulang tanpa perubahan: stok tidak bertambah lagi
        $this->assertDatabaseCount('rincian_pembelian', 1);
    }

    public function test_delete_returns_stock(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(5)]));

        $this->delete('/pembelian/PB-0001')->assertRedirect('/pembelian');

        $this->assertDatabaseCount('pembelian', 0);
        $this->assertDatabaseCount('rincian_pembelian', 0);
        $this->assertSame(10, $this->stok());
    }

    public function test_delete_is_rejected_when_stock_would_go_negative(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(5)]));
        $this->barang->fresh()->update(['stok' => 2]); // sebagian sudah terpakai

        $this->delete('/pembelian/PB-0001')->assertSessionHas('error');

        $this->assertDatabaseHas('pembelian', ['no_pembelian' => 'PB-0001']);
        $this->assertSame(2, $this->stok());
    }

    public function test_quantity_must_be_positive_and_references_must_exist(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(0)]))->assertSessionHasErrors('items.0.jumlah');
        $this->post('/pembelian', $this->payload([$this->line(-3)]))->assertSessionHasErrors('items.0.jumlah');
        $this->post('/pembelian', $this->payload([]))->assertSessionHasErrors('items');

        $bad = $this->payload([$this->line(1)]);
        $bad['id_supplier'] = 999;
        $this->post('/pembelian', $bad)->assertSessionHasErrors('id_supplier');

        $this->assertDatabaseCount('pembelian', 0);
        $this->assertSame(10, $this->stok());
    }

    public function test_history_page_filters_and_exports(): void
    {
        $this->post('/pembelian', $this->payload([$this->line(5)]));

        $this->get('/pembelian?id_supplier='.$this->supplier->id_supplier.'&dari=2026-12-01&sampai=2026-12-31')
            ->assertOk()->assertSee('PB-0001');
        $this->get('/pembelian?dari=2027-01-01')->assertOk()->assertDontSee('PB-0001');

        $this->assertStringContainsString('PB-0001', $this->get('/pembelian/export')->streamedContent());
    }
}
