<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inventory Management')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    @livewireStyles
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('produk.index') }}">
            Inventory Management
        </a>

        <div class="d-flex gap-3">
            <a class="text-white text-decoration-none"
               href="{{ route('produk.index') }}">
                Produk
            </a>

            <a class="text-white text-decoration-none"
               href="{{ route('transaksi.index') }}">
                Transaksi
            </a>

            <a class="text-white text-decoration-none"
                href="{{ route('reports.low-stock') }}">
                    Stok Menipis
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>
@livewireScripts
</body>
</html>
