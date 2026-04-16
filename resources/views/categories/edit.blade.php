@extends('layouts.app')

@section('content')
<div class="min-vh-100 bg-light py-4">

    <div class="container">

        <div class="mb-4">
            <a href="/categories" class="text-decoration-none text-muted small fw-bold">
                <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DAFTAR
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-pencil-square text-warning fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Edit Category</h4>
                                <p class="text-muted small mb-0">Perbarui informasi kategori secara akurat.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="/categories/{{ $category->id }}">
                            @csrf
                            @method('PUT')

                            {{-- NAME --}}
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary text-uppercase">
                                    Nama Category
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control bg-light border-0 py-2 shadow-none @error('name') is-invalid @enderror"
                                       value="{{ old('name', $category->name) }}"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- DIVISI --}}
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary text-uppercase">
                                    Divisi
                                </label>

                                <input type="text"
                                       name="divisi"
                                       class="form-control bg-light border-0 py-2 shadow-none @error('divisi') is-invalid @enderror"
                                       value="{{ old('divisi', $category->divisi) }}"
                                       required>

                                @error('divisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <div class="d-flex gap-2 pt-2">

                                <a href="/categories"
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
                    <span class="small text-muted text-start">
                        Perubahan data akan langsung tercermin pada sistem.
                    </span>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
