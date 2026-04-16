@extends('layouts.app')

@section('content')
    <div class="min-vh-100 bg-light py-4">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-8 col-lg-6">

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                                    <i class="bi bi-pencil-square text-warning fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">Edit Staff</h4>
                                    <p class="text-muted small mb-0">Perbarui data staff dengan benar.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('staff.update.profile') }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Nama</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-person text-muted"></i>
                                        </span>
                                        <input type="text" name="name"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('name') is-invalid @enderror"
                                            value="{{ old('name', $staff->name) }}">

                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('email') is-invalid @enderror"
                                            value="{{ old('email', $staff->email) }}">

                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-secondary text-uppercase">
                                        Password Baru (Opsional)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="bi bi-lock text-muted"></i>
                                        </span>

                                        <input type="password" name="password" id="password"
                                            class="form-control bg-light border-0 py-2 shadow-none @error('password') is-invalid @enderror"
                                            placeholder="Kosongkan jika tidak diubah">

                                        <button type="button" class="btn btn-light border-0" onclick="togglePassword()">
                                            <i id="eyeIcon" class="fa-solid fa-eye"></i>
                                        </button>

                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex gap-2 pt-2">
                                    <a href="{{ url()->previous() }}"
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
                            Perubahan data staff akan langsung tersimpan di sistem.
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        function togglePassword() {
            let input = document.getElementById("password");
            let icon = document.getElementById("eyeIcon");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
@endsection