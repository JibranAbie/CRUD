<div class="line" data-line>
    <div class="field">
        <label>Barang <span class="req">*</span></label>
        <select name="items[{{ $index }}][kode_barang]" class="input @if ($errors->has("items.$index.kode_barang")) invalid @endif" required>
            <option value="">Pilih barang</option>
            @foreach ($barangs as $b)
                <option value="{{ $b->kode_barang }}" @selected((string) ($line['kode_barang'] ?? '') === (string) $b->kode_barang)>{{ $b->nama_barang }} (stok {{ $b->stok }})</option>
            @endforeach
        </select>
        @error("items.$index.kode_barang")<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label>Jumlah <span class="req">*</span></label>
        <input type="number" min="1" step="1" name="items[{{ $index }}][jumlah]" value="{{ $line['jumlah'] ?? 1 }}" data-qty
               class="input @if ($errors->has("items.$index.jumlah")) invalid @endif" placeholder="1" required>
        @error("items.$index.jumlah")<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label>Harga satuan (Rp) <span class="req">*</span></label>
        <input type="number" min="0" step="0.01" name="items[{{ $index }}][harga_satuan]" value="{{ $line['harga_satuan'] ?? '' }}" data-price
               class="input @if ($errors->has("items.$index.harga_satuan")) invalid @endif" placeholder="0" required>
        @error("items.$index.harga_satuan")<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label>Subtotal</label>
        <div class="subtotal" data-subtotal>Rp 0</div>
    </div>
    <button type="button" class="icon-btn danger" data-remove-line title="Hapus baris" aria-label="Hapus baris"><x-icon name="trash" :size="16" /></button>
</div>
