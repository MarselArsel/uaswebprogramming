@extends('layouts.app')

@section('content')

<style>
main {
    padding-top: 0 !important;
}

.cart-bg {
    position: relative;
    width: 100%;
    min-height: 100vh;
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
    margin-top: -1.5rem;
    margin-bottom: -1.5rem;
}

.cart-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: url('/images/naturecart.jpeg');
    background-size: cover;
    background-position: center;
    opacity: 0.3;
    z-index: 0;
}

.cart-content {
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

.cart-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.cart-card:hover {
    transform: translateY(-5px);
}

.btn-custom {
    background: #FFEB3B;
    color: #2E7D32;
    border: none;
    padding: 0.75rem 1.5rem;
    font-weight: bold;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-custom:hover {
    background: #FDD835;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
</style>

<div class="cart-bg">
    <div class="container cart-content">

        <div class="page-header">
            <h1 class="page-title">🛒 Keranjang Belanja</h1>
            <p class="page-subtitle">Kelola produk yang ingin Anda beli</p>
        </div>

        @if(empty($cart))
            <div class="d-flex justify-content-center align-items-center" style="min-height: 50vh;">
                <div class="alert alert-light text-center" style="border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); background: white; color: #333;">
                    <h4>🛒 Keranjang Kosong</h4>
                    <p>Keranjang belanja Anda masih kosong. Mulai berbelanja produk ramah lingkungan!</p>
                    <a href="{{ route('products.index') }}" class="btn btn-custom">Lihat Produk</a>
                </div>
            </div>
        @else
            <div class="row">
                @foreach($cart as $id => $item)
                <div class="col-md-4">
                    <div class="card cart-card mb-4">
                        <img src="{{ Storage::url($item['image']) }}"
                             class="card-img-top"
                             style="height:300px;object-fit:cover">

                        <div class="card-body">
                            <h5>{{ $item['name'] }}</h5>
                            <p>Jumlah : {{ $item['qty'] }}</p>
                            <p class="fw-bold">Rp {{ number_format($item['price']) }}</p>
                            <div class="d-flex gap-2 mt-2">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ url('/') }}"class="btn btn-warning btn-sm">
                                Checkout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>
</div>

@endsection
