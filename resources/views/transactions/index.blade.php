@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')

<h3 class="mb-4">Transaksi Stok</h3>

{{-- Form Livewire --}}
<livewire:transactions.stock-form />


<div class="card">
    <div class="card-header">
        Daftar Transaksi Stok
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode Produk</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $transaction->transaction_date->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $transaction->product->code }}
                        </td>

                        <td>
                            {{ $transaction->product->name }}
                        </td>

                        <td>
                            @if($transaction->type === 'masuk')
                                <span class="badge bg-success">Masuk</span>
                            @else
                                <span class="badge bg-danger">Keluar</span>
                            @endif
                        </td>

                        <td>{{ $transaction->quantity }}</td>

                        <td>{{ $transaction->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        {{ $transactions->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
