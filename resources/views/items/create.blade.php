@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">

            <div class="mb-4">
                <a href="{{ route('items.index') }}" class="text-decoration-none text-muted fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Item
                </a>
            </div>

            <div class="col-md-8 col-lg-6">

                <div class="card shadow border-0 rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-box-seam text-primary fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Tambah Item</h4>
                                <p class="text-muted small mb-0 text-uppercase">Input Data Barang</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('items.store') }}" id="formItem">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Nama Barang</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-tag text-muted"></i>
                                    </span>
                                    <input type="text" name="name"
                                        class="form-control bg-light border-start-0 @error('name') is-invalid @enderror"
                                        placeholder="Masukkan nama barang" value="{{ old('name') }}">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Kategori</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-folder text-muted"></i>
                                    </span>
                                    <select name="category_id"
                                        class="form-control bg-light border-start-0 @error('category_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $c)
                                            <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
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
                                <label class="form-label small fw-bold text-uppercase">Stok</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-hash text-muted"></i>
                                    </span>
                                    <input type="number" name="stock"
                                        class="form-control bg-light border-start-0 @error('stock') is-invalid @enderror"
                                        placeholder="0" value="{{ old('stock') }}">

                                    @error('stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="border-top my-4"></div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="{{ route('items.index') }}"
                                        class="btn btn-outline-secondary w-100 rounded-pill">
                                        Batal
                                    </a>
                                </div>
                                <div class="col-6">
                                    <button type="button" onclick="submitForm()"
                                        class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                                        Simpan <i class="bi bi-check-lg ms-1"></i>
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">
                        <i class="bi bi-shield-check me-1"></i> Data tersimpan dengan aman
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        function submitForm() {
            let form = document.getElementById('formItem');

            Swal.fire({
                title: 'Simpan data?',
                text: "Pastikan data sudah benar",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Semua field wajib diisi!'
            });
        </script>
    @endif

@endsection