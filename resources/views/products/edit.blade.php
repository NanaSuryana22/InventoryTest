@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<h3 class="mb-4">Edit Produk</h3>

<div class="card">
    <div class="card-body">

        <form action="{{ route('produk.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            @include('products._form')

        </form>

    </div>
</div>

@endsection
