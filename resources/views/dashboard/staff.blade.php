

@extends('layouts.app')

@section('content')
<div class="min-vh-100 bg-light py-4">
    <div class="container">

        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary p-3 rounded-4 shadow-sm me-3">
                <i class="bi bi-person-workspace text-white fs-4"></i>
            </div>
            <div>
                <h2 class="fw-bold text-dark mb-0">Dashboard Staff</h2>
                <p class="text-muted mb-0">Pantau aktivitas peminjaman barang.</p>
            </div>
        </div>

        <!-- CARD STAT -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6>Total Peminjaman</h6>
                        <h2 class="fw-bold">{{ \App\Models\Lendingdetail::count() }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6>Sudah Dikembalikan</h6>
                        <h2 class="fw-bold">
                            {{ \App\Models\Lendingdetail::whereNotNull('returned_at')->count() }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h6>Belum Dikembalikan</h6>
                        <h2 class="fw-bold">
                            {{ \App\Models\Lendingdetail::whereNull('returned_at')->count() }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection


