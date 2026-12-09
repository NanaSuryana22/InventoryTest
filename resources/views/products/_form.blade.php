<div class="mb-3">
    <label class="form-label">Kode Produk</label>

    <input
        type="text"
        name="code"
        class="form-control"
        value="{{ old('code', $product->code ?? '') }}"
        required
    >

    @error('code')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Produk</label>

    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $product->name ?? '') }}"
        required
    >

    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Satuan</label>

    <input
        type="text"
        name="unit"
        class="form-control"
        placeholder="Contoh: pcs, box, rim"
        value="{{ old('unit', $product->unit ?? 'pcs') }}"
        required
    >

    @error('unit')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga Satuan</label>

    <input
        type="number"
        name="price"
        class="form-control"
        min="0"
        step="0.01"
        value="{{ old('price', $product->price ?? 0) }}"
        required
    >

    @error('price')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Stok Saat Ini</label>

    @if(isset($product))
        <input
            type="number"
            class="form-control"
            value="{{ $product->stock }}"
            readonly
        >

        <small class="text-muted">
            Stok diubah melalui transaksi masuk atau keluar.
        </small>
    @else
        <input
            type="number"
            name="stock"
            class="form-control"
            min="0"
            value="{{ old('stock', 0) }}"
            required
        >

        @error('stock')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Batas Minimum Stok</label>

    <input
        type="number"
        name="minimum_stock"
        class="form-control"
        min="0"
        value="{{ old('minimum_stock', $product->minimum_stock ?? 10) }}"
        required
    >

    <small class="text-muted">
        Produk akan masuk laporan stok menipis ketika
        stok saat ini mencapai atau kurang dari nilai ini.
    </small>

    @error('minimum_stock')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('produk.index') }}" class="btn btn-secondary">
    Kembali
</a>
