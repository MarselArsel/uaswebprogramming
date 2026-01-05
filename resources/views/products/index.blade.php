@extends('layouts.app')

@section('content')

<style>
main {
    padding-top: 0 !important;
}

.products-bg {
    position: relative;
    width: 100%;
    min-height: 100vh;
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
    margin-top: -1.5rem;
    margin-bottom: -1.5rem;
}

.products-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: url('/images/natureproduk.jpeg');
    background-size: cover;
    background-position: center;
    opacity: 0.3;
    z-index: 0;
}

.products-content {
    position: relative;
    z-index: 2;
    padding: 2rem 0;
}

.page-header {
    text-align: center;
    color: white;
    margin-bottom: 3rem;
}

.page-title {
    font-size: 3rem;
    font-weight: bold;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 1rem;
}

.page-subtitle {
    font-size: 1.2rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.product-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.btn-add {
    text-align: center;
    margin-bottom: 2rem;
}

.btn-add .btn {
    background: #FFEB3B;
    color: #2E7D32;
    border: none;
    padding: 0.75rem 1.5rem;
    font-weight: bold;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-add .btn:hover {
    background: #FDD835;
    transform: translateY(-2px);
}

.btn-custom {
    background: #FFEB3B;
    color: #2E7D32;
    border: none;
    padding: 1rem 2rem;
    font-size: 1.2rem;
    font-weight: bold;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-custom:hover {
    background: #FDD835;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
</style>

<div class="products-bg">
    <div class="container products-content">

        <div class="page-header">
            <h1 class="page-title">🌿 Produk Kami</h1>
            <p class="page-subtitle">Temukan berbagai produk ramah lingkungan untuk gaya hidup berkelanjutan</p>
        </div>

        {{-- JIKA BELUM ADA PRODUK --}}
        @if ($products->count() == 0)

        <div class="d-flex justify-content-center align-items-center" style="min-height: 50vh;">
            <div class="text-center bg-white p-5 rounded shadow" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <a href="{{ route('products.create') }}"
                   class="btn btn-custom mb-3">
                    Tambah Produk Pertama
                </a>

                <p class="text-muted fs-5">
                    Belum ada produk yang ditambahkan.<br>
                    Silakan tambahkan produk ramah lingkungan pertama Anda.
                </p>
            </div>
        </div>

        @else

        {{-- TOMBOL TAMBAH PRODUK --}}
        <div class="btn-add">
            <a href="{{ route('products.create') }}"
               class="btn">
                Tambah Produk Baru
            </a>
        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="row">
            @foreach ($products as $product)
            <div class="col-md-4">
                <div class="card product-card mb-4 shadow-sm">
                    <img src="{{ Storage::url($product->image) }}"
                         class="card-img-top"
                         style="height: 400px; object-fit: cover;">

                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <p class="text-muted">{{ $product->description }}</p>
                        <p class="fw-bold">Rp {{ number_format($product->price) }}</p>

                        <a href="{{ route('products.edit', $product->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm">
                                + Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @endif

    </div>
</div>

@endsection
