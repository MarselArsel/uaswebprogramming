@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="text-center mb-4 fw-bold">
                        Tambah Produk
                    </h3>

                    <form action="{{ route('products.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Masukkan nama produk"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   placeholder="Masukkan harga"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control"
                                      placeholder="Deskripsi produk"
                                      required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Gambar Produk</label>
                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button class="btn btn-success px-4">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
