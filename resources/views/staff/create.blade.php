@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">

            <div class="mb-4">
                <a href="{{ route('staff.index') }}" class="text-decoration-none text-muted fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Staff
                </a>
            </div>

            <div class="col-md-8 col-lg-6">

                <div class="card shadow border-0 rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-person text-primary fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Tambah Staff</h4>
                                <p class="text-muted small mb-0 text-uppercase">Input Data Staff</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('staff.store') }}" id="formStaff">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Nama</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>
                                    <input type="text" name="name"
                                        class="form-control bg-light border-start-0 @error('name') is-invalid @enderror"
                                        placeholder="Masukkan nama staff" value="{{ old('name') }}">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email"
                                        class="form-control bg-light border-start-0 @error('email') is-invalid @enderror"
                                        placeholder="Masukkan email" value="{{ old('email') }}">

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Role</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person-badge text-muted"></i>
                                    </span>
                                    <select name="role"
                                        class="form-control bg-light border-start-0 @error('role') is-invalid @enderror">
                                        <option value="">-- Pilih Role --</option>
                                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>

                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="border-top my-4"></div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="{{ route('staff.index') }}"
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
            let form = document.getElementById('formStaff');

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