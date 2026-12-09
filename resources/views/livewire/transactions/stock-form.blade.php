<div class="card mb-4">
    <div class="card-header">
        <strong>Input Transaksi Stok</strong>
    </div>

    <div class="card-body">

        <form wire:submit="save">

            {{-- Pilih Produk --}}
            <div class="mb-3">
                <label class="form-label">Produk</label>

                <select
                    wire:model.live="productId"
                    class="form-select"
                    required
                >
                    <option value="">Pilih Produk</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->code }} -
                            {{ $product->name }}
                            (Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>

                @error('productId')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>


            {{-- Informasi Produk --}}
            @if($selectedProduct)

                <div class="alert alert-light border">

                    <div class="row">

                        <div class="col-md-6 mb-2">
                            <small class="text-muted">
                                Stok Saat Ini
                            </small>

                            <h5>
                                {{ number_format(
                                    $selectedProduct->stock,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                                {{ $selectedProduct->unit }}
                            </h5>
                        </div>

                        <div class="col-md-6 mb-2">
                            <small class="text-muted">
                                Batas Minimum Stok
                            </small>

                            <h5>
                                {{ number_format(
                                    $selectedProduct->minimum_stock,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                                {{ $selectedProduct->unit }}
                            </h5>
                        </div>

                    </div>

                    @if($selectedProduct->stock == 0)
                        <span class="badge bg-danger">
                            Stok Habis
                        </span>
                    @elseif($selectedProduct->stock <= $selectedProduct->minimum_stock)
                        <span class="badge bg-warning text-dark">
                            Stok Menipis
                        </span>
                    @else
                        <span class="badge bg-success">
                            Stok Aman
                        </span>
                    @endif

                </div>

            @endif


            {{-- Jenis Transaksi --}}
            <div class="mb-3">

                <label class="form-label">
                    Jenis Transaksi
                </label>

                <select
                    wire:model.live="type"
                    class="form-select"
                    required
                >
                    <option value="masuk">
                        Stok Masuk
                    </option>

                    <option value="keluar">
                        Stok Keluar
                    </option>
                </select>

                @error('type')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- Jumlah --}}
            <div class="mb-3">

                <label class="form-label">
                    Jumlah Transaksi
                </label>

                <input
                    type="number"
                    wire:model.live.debounce.300ms="quantity"
                    class="form-control"
                    min="1"
                    placeholder="Masukkan jumlah barang"
                    required
                >

                @error('quantity')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- Preview Stok Real-Time --}}
            @if($selectedProduct)

                @if(is_numeric($quantity) && (int) $quantity > 0)

                    @if($type === 'keluar' && !$stockSufficient)

                        <div class="alert alert-danger">

                            <strong>Stok tidak mencukupi!</strong>

                            <p class="mb-0 mt-1">
                                Stok tersedia:
                                {{ $selectedProduct->stock }}
                                {{ $selectedProduct->unit }}.
                            </p>

                            <p class="mb-0">
                                Jumlah yang diminta:
                                {{ $quantity }}
                                {{ $selectedProduct->unit }}.
                            </p>

                            <p class="mb-0">
                                Silakan kurangi jumlah pengeluaran.
                            </p>

                        </div>

                    @elseif($previewStock !== null)

                        <div class="alert alert-success">

                            <strong>Preview Perubahan Stok</strong>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <span>Stok Awal</span>

                                <strong>
                                    {{ $selectedProduct->stock }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>
                                    {{ $type === 'masuk' ? 'Stok Masuk' : 'Stok Keluar' }}
                                </span>

                                <strong>
                                    {{ $type === 'masuk' ? '+' : '-' }}
                                    {{ $quantity }}
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">

                                <strong>Perkiraan Stok Akhir</strong>

                                <h4 class="mb-0 text-success">
                                    {{ number_format(
                                        $previewStock,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                    {{ $selectedProduct->unit }}
                                </h4>

                            </div>

                            @if($previewStock <= $selectedProduct->minimum_stock)
                                <div class="alert alert-warning mt-3 mb-0">
                                    Perhatian: stok setelah transaksi
                                    mencapai atau berada di bawah
                                    batas minimum.
                                </div>
                            @endif

                        </div>

                    @endif

                @endif

            @endif


            {{-- Tanggal --}}
            <div class="mb-3">

                <label class="form-label">
                    Tanggal Transaksi
                </label>

                <input
                    type="date"
                    wire:model="transactionDate"
                    class="form-control"
                    required
                >

                @error('transactionDate')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- Keterangan --}}
            <div class="mb-3">

                <label class="form-label">
                    Keterangan
                </label>

                <textarea
                    wire:model="notes"
                    class="form-control"
                    rows="2"
                    placeholder="Masukkan keterangan transaksi"
                ></textarea>

                @error('notes')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- Tombol Simpan --}}
            <button
                type="submit"
                class="btn btn-primary"
                wire:loading.attr="disabled"
                wire:target="save"
            >

                <span wire:loading.remove wire:target="save">
                    Simpan Transaksi
                </span>

                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>

            </button>

        </form>

    </div>
</div>
