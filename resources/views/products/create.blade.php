@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<h3 class="mb-4">Tambah Produk</h3>

<div class="card">
    <div class="card-body">

        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            @include('products._form')

        </form>

    </div>
</div>

@endsection
