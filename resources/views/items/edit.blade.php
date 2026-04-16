@extends('layouts.app')

@section('content')
    <div class="min-vh-100 bg-light py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="mb-4">
                    <a href="{{ route('items.index') }}" class="text-decoration-none text-muted small fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DATA ITEM
                    </a>
                </div>

                <div class="col-md-8 col-lg-6">

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                                    <i class="bi bi-pencil-square text-warning fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">Edit Item</h4>
                                    <p class="text-muted small mb-0">Perbarui data barang dengan benar.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('items.update', $item->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Nama
                                        Barang</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-tag text-muted"></i>
                                        </span>
                                        <input type="text" name="name"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('name') is-invalid @enderror"
                                            value="{{ old('name', $item->name) }}">

                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-folder text-muted"></i>
                                        </span>
                                        <select name="category_id"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('category_id') is-invalid @enderror">
                                            @foreach($categories as $c)
                                                <option value="{{ $c->id }}" {{ $item->category_id == $c->id ? 'selected' : '' }}>
                                                    {{ $c->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Stock</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-hash text-muted"></i>
                                        </span>
                                        <input type="number" name="available"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('available') is-invalid @enderror"
                                            value="{{ old('available', $item->available) }}">

                                        @error('available')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">
                                        New Broken Item
                                        <span class="text-muted">
                                            (Currently: <span class="text-danger fw-bold">{{ $item->repair ?? 0 }}</span>)
                                        </span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-exclamation-triangle text-danger"></i>
                                        </span>
                                        <input type="number" name="new_broke"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('new_broke') is-invalid @enderror"
                                            placeholder="Masukkan jumlah rusak baru">

                                        @error('new_broke')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex gap-2 pt-2">
                                    <a href="{{ route('items.index') }}"
                                        class="btn btn-light w-100 rounded-pill py-2 fw-bold text-secondary border">
                                        Batal
                                    </a>
                                    <button type="submit"
                                        class="btn btn-warning w-100 rounded-pill py-2 fw-bold text-dark shadow-sm">
                                        Update Data <i class="bi bi-arrow-right-short ms-1"></i>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center">
                        <i class="bi bi-info-circle text-primary me-3 fs-5"></i>
                        <span class="small text-muted">
                            Perubahan data item akan langsung mempengaruhi stok dan kondisi barang.
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>
    
@endsection