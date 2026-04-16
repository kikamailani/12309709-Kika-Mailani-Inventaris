@extends('layouts.app')

@section('content')
<div class="min-vh-100 bg-light py-4">
    <div class="container">
        <div class="row justify-content-center">

            <div class="mb-4">
                <a href="{{ route('staff.index') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DATA STAFF
                </a>
            </div>

            <div class="col-md-8 col-lg-6">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-arrow-clockwise text-warning fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Reset Password</h4>
                                <p class="text-muted small mb-0">Perbarui password user.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('staff.reset.manual',$user->id) }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary text-uppercase">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="bi bi-lock text-muted"></i>
                                    </span>
                                    <input type="text" name="password"
                                        class="form-control bg-light border-0 py-2 shadow-none @error('password') is-invalid @enderror"
                                        placeholder="Masukkan password baru">

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <a href="{{ route('staff.index') }}"
                                    class="btn btn-light w-100 rounded-pill py-2 fw-bold text-secondary border">
                                    Batal
                                </a>
                                <button type="submit"
                                    class="btn btn-warning w-100 rounded-pill py-2 fw-bold text-dark shadow-sm">
                                    Simpan <i class="bi bi-check-lg ms-1"></i>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-white rounded-4 shadow-sm border-0 d-flex align-items-center">
                    <i class="bi bi-info-circle text-primary me-3 fs-5"></i>
                    <span class="small text-muted">
                        Password akan langsung diperbarui setelah disimpan.
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection