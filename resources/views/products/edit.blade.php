@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="text-center mb-4 fw-bold">
                        Edit Produk
                    </h3>

                    <form action="{{ route('products.update', $product->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ $product->name }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   value="{{ $product->price }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control"
                                      required>{{ $product->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label><br>
                            <img src="{{ Storage::url($product->image) }}"
                                 class="img-thumbnail mb-2"
                                 style="max-height: 120px;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ganti Gambar</label>
                            <input type="file"
                                   name="image"
                                   class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                            <button class="btn btn-primary px-4">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
