@extends('layouts.home')

@section('content')

<div class="min-vh-100 d-flex flex-column" style="background: #f3f4f6;">

    <div class="container py-5">

        <!-- TOP BAR -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0" style="color:#111827;">
                    Inventory Management
                </h4>
                <small class="text-muted">Manage items easily</small>
            </div>

            <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-4">
                Login
            </a>
        </div>

        <!-- LOGO -->
        <div class="text-center mb-5">
            <img src="{{ asset('image/logo/logoinvetaris.png') }}"
                 style="max-width:120px;">
        </div>

        <!-- MENU -->
        <div class="row g-4 justify-content-center">

            <!-- ITEMS -->
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 menu-card">
                    <i class="bi bi-box-seam fs-3 text-primary"></i>
                    <h6 class="mt-3 mb-0">Items</h6>
                </div>
            </div>

            <!-- TECHNICIAN -->
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 menu-card">
                    <i class="bi bi-person-gear fs-3 text-success"></i>
                    <h6 class="mt-3 mb-0">Technician</h6>
                </div>
            </div>

            <!-- LENDING -->
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 menu-card">
                    <i class="bi bi-arrow-left-right fs-3 text-warning"></i>
                    <h6 class="mt-3 mb-0">Lending</h6>
                </div>
            </div>

            <!-- BORROW -->
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 menu-card">
                    <i class="bi bi-people fs-3 text-danger"></i>
                    <h6 class="mt-3 mb-0">Borrow</h6>
                </div>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="text-center py-3 mt-auto" style="background:#fff;">
        <small class="text-muted">
            © {{ date('Y') }} Inventory System
        </small>
    </footer>

</div>

<!-- HOVER EFFECT -->
<style>
.menu-card {
    transition: all 0.25s ease;
    cursor: pointer;
}

.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
</style>

@endsection
