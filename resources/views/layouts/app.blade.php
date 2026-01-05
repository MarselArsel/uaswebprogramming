<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GreenShop🌿</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success px-4">
    <a class="navbar-brand fw-bold" href="/">GreenShop🌿</a>

    <div class="ms-auto d-flex gap-2">
        <a href="{{ url('/') }}" class="btn btn-outline-light me-2">Beranda</a>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-light me-2">
            Keranjang
            @if(session('cart'))
                <span class="badge bg-warning text-dark">
                    {{ count(session('cart')) }}
                </span>
            @endif
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-light">Lihat Produk</a>
    </div>
</nav>


<main class="py-4">
    @yield('content')
</main>


</body>
</html>
