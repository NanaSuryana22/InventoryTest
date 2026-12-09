@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Data Produk</h3>
        <p class="text-muted">Daftar seluruh produk inventory.</p>
    </div>

    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        + Tambah Produk
    </a>
</div>

<form method="GET" action="{{ route('produk.index') }}" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="q"
            class="form-control"
            placeholder="Cari kode atau nama produk..."
            value="{{ request('q') }}"
        >

        <button class="btn btn-secondary" type="submit">
            Cari
        </button>

        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">
            Reset
        </a>
    </div>
</form>

<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                    <th>Status</th>
                    <th>Harga</th>
                    <th width="240">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $products->firstItem() + $loop->index }}</td>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->unit }}</td>
                        <td>{{ number_format($product->stock, 0, ',', '.') }}</td>
                        <td>{{ $product->minimum_stock }}</td>

                        <td>
                            @if($product->stock == 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($product->stock <= $product->minimum_stock)
                                <span class="badge bg-warning text-dark">Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                        <td>
                            <a
                                href="{{ route('produk.histori', $product) }}"
                                class="btn btn-sm btn-info text-white"
                            >
                                Histori
                            </a>

                            <a
                                href="{{ route('produk.edit', $product) }}"
                                class="btn btn-sm btn-warning"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('produk.destroy', $product) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Hapus produk ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Data produk tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $products->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
