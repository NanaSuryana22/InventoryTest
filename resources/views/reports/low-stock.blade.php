@extends('layouts.app')

@section('title', 'Laporan Stok Menipis')

@section('content')

<div class="mb-4">
    <h3>Laporan Stok Menipis</h3>

    <p class="text-muted">
        Daftar produk yang stoknya mencapai atau di bawah batas minimum.
    </p>
</div>

<div class="row mb-4">

    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body">
                <p class="text-muted mb-1">
                    Total Produk Stok Menipis
                </p>

                <h2 class="text-warning">
                    {{ $totalLowStock }}
                </h2>

                <small class="text-muted">
                    Termasuk produk yang stoknya habis.
                </small>
            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <strong>Daftar Persediaan</strong>

        <span class="badge bg-warning text-dark">
            Stok Menipis
        </span>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th>Stok Saat Ini</th>
                    <th>Batas Minimum</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)
                    <tr>
                        <td>
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $product->code }}</td>

                        <td>{{ $product->name }}</td>

                        <td>{{ $product->unit }}</td>

                        <td>
                            <strong>{{ $product->stock }}</strong>
                        </td>

                        <td>{{ $product->minimum_stock }}</td>

                        <td>
                            @if($product->stock == 0)
                                <span class="badge bg-danger">
                                    Habis
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Menipis
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Tidak ada produk dengan stok menipis.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $products->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
