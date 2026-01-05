@extends('layouts.app')

@section('content')

<style>
main {
    padding-top: 0 !important;
}

.home-bg {
    position: relative;
    width: 100%;
    min-height: 40vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
    margin-top: -1.5rem;
    margin-bottom: -1.5rem;
}

.home-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: url('/images/naturehome1.jpeg');
    background-size: cover;
    background-position: center;
    opacity: 0.3;
    z-index: 0;
}

.home-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    padding: 2rem;
    max-width: 800px;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: bold;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    animation: fadeInUp 1s ease-out;
}

.hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    animation: fadeInUp 1.2s ease-out;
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
    animation: fadeInUp 1.4s ease-out;
}

.btn-custom:hover {
    background: #FDD835;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.features {
    padding: 4rem 0;
    background: #f8f9fa;
}

.feature-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    margin-bottom: 2rem;
}

.feature-card:hover {
    transform: translateY(-10px);
}

.feature-icon {
    font-size: 3rem;
    color: #4CAF50;
    margin-bottom: 1rem;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<div class="home-bg">
    <div class="home-content">
        <h1 class="hero-title">🌿 GreenShop</h1>
        <p class="hero-subtitle">Temukan Produk Ramah Lingkungan untuk Gaya Hidup Berkelanjutan</p>
        <a href="{{ route('products.index') }}" class="btn btn-custom">
            Jelajahi Produk Kami
        </a>
    </div>
</div>

<section class="features">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🌱</div>
                    <h4>Ramah Lingkungan</h4>
                    <p>Produk kami dipilih khusus untuk mendukung kelestarian alam dan mengurangi dampak lingkungan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">♻️</div>
                    <h4>Berkualitas Tinggi</h4>
                    <p>Kami memastikan setiap produk memenuhi standar kualitas tertinggi dengan bahan yang aman.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h4>Pengiriman Cepat</h4>
                    <p>Nikmati pengalaman belanja online yang mudah dengan pengiriman yang cepat, aman dan pastinya sesuai dengan yang anda inginkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
