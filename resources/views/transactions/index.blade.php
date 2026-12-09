@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')

<h3 class="mb-4">Transaksi Stok</h3>

<div class="card mb-4">
    <div class="card-header">
        Input Transaksi Baru
    </div>

    <div class="card-body">

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Produk</label>

                    <select name="product_id" class="form-select" required>
                        <option value="">Pilih Produk</option>

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                @selected(old('product_id') == $product->id)
                            >
                                {{ $product->code }} - {{ $product->name }}
                                (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>

                    @error('product_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Transaksi</label>

                    <select name="type" class="form-select" required>
                        <option value="">Pilih Jenis</option>

                        <option value="masuk" @selected(old('type') == 'masuk')>
                            Stok Masuk
                        </option>

                        <option value="keluar" @selected(old('type') == 'keluar')>
                            Stok Keluar
                        </option>
                    </select>

                    @error('type')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah</label>

                    <input
                        type="number"
                        name="quantity"
                        class="form-control"
                        min="1"
                        value="{{ old('quantity') }}"
                        required
                    >

                    @error('quantity')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Transaksi</label>

                    <input
                        type="date"
                        name="transaction_date"
                        class="form-control"
                        value="{{ old('transaction_date', now()->toDateString()) }}"
                        required
                    >

                    @error('transaction_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Keterangan</label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="2"
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Transaksi
            </button>

        </form>

    </div>
</div>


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
