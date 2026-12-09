@extends('layouts.app')

@section('title', 'Histori Transaksi Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Histori Transaksi Produk</h3>
        <p class="text-muted mb-0">
            Riwayat pergerakan stok produk.
        </p>
    </div>

    <a href="{{ route('produk.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">

        <h5>{{ $product->name }}</h5>

        <p class="mb-1">
            Kode: <strong>{{ $product->code }}</strong>
        </p>

        <p class="mb-1">
            Satuan: {{ $product->unit }}
        </p>

        <p class="mb-1">
            Stok Saat Ini:
            <strong>{{ $product->stock }} {{ $product->unit }}</strong>
        </p>

        <p class="mb-0">
            Batas Minimum:
            <strong>{{ $product->minimum_stock }} {{ $product->unit }}</strong>
        </p>

    </div>
</div>

<div class="card">
    <div class="card-header">
        Daftar Histori Transaksi
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal Transaksi</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Dicatat Pada</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            {{ $transactions->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $transaction->transaction_date->format('d-m-Y') }}
                        </td>

                        <td>
                            @if($transaction->type === 'masuk')
                                <span class="badge bg-success">
                                    Masuk
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Keluar
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ number_format($transaction->quantity, 0, ',', '.') }}
                            {{ $product->unit }}
                        </td>

                        <td>
                            {{ $transaction->notes ?? '-' }}
                        </td>

                        <td>
                            {{ $transaction->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada histori transaksi untuk produk ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $transactions->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
