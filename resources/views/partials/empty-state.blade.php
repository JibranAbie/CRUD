<div class="empty">
    <x-icon name="inbox" :size="36" />
    @if (request()->hasAny(['q', 'id_supplier', 'dari', 'sampai', 'stok_status', 'gender']))
        <strong>Tidak ada data yang cocok</strong>
        Coba ubah kata kunci atau reset filter.
    @else
        <strong>Belum ada data</strong>
        {{ $hint ?? 'Data akan tampil di sini setelah ditambahkan.' }}
    @endif
</div>
