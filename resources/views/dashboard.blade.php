{{-- @extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="container">

        <h4 class="fw-bold mb-4">Dashboard</h4>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <small class="text-muted">Total Items</small>
                    <h4 class="fw-bold mb-0">{{ \App\Models\Item::count() }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <small class="text-muted">Total Lending</small>
                    <h4 class="fw-bold mb-0">{{ \App\Models\Lending::count() }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <small class="text-muted">Total Category</small>
                    <h4 class="fw-bold mb-0">{{ \App\Models\Category::count() }}</h4>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h6 class="fw-bold mb-3">Inventory Chart</h6>
            <div style="height:300px;">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('inventoryChart').getContext('2d');

    const createGradient = (color) => {
        const grad = ctx.createLinearGradient(0, 0, 0, 300);
        grad.addColorStop(0, color.replace('1)', '0.2)'));
        grad.addColorStop(1, color.replace('1)', '0)'));
        return grad;
    };

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [
                {
                    label: 'Items',
                    data: {!! json_encode($items) !!},
                    borderColor: '#0d6efd',
                    backgroundColor: createGradient('rgba(13,110,253,1)'),
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Lending',
                    data: {!! json_encode($lendings) !!},
                    borderColor: '#198754',
                    backgroundColor: createGradient('rgba(25,135,84,1)'),
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>

@endsection --}}


@extends('layouts.app')

@section('content')
<div class="py-5" style="background:#F6F8FC; min-height:100vh;">

    <div class="container">

        {{-- HEADER --}}
        <div class="mb-4">
            <h3 class="fw-semibold mb-1" style="color:#111827;">Dashboard</h3>
            <small class="text-muted">Overview data sistem inventory</small>
        </div>

        {{-- STAT CARDS --}}
        <div class="row g-3">

            {{-- ITEMS --}}
            <div class="col-md-4">
                <div class="bg-white border-0 rounded-4 p-4 shadow-sm stat-card">
                    <small class="text-uppercase" style="color:#64748B;">Total Items</small>
                    <h2 class="fw-bold mt-2 mb-0" style="color:#4F46E5;">
                        {{ \App\Models\Item::count() }}
                    </h2>
                </div>
            </div>

            {{-- LENDING --}}
            <div class="col-md-4">
                <div class="bg-white border-0 rounded-4 p-4 shadow-sm stat-card">
                    <small class="text-uppercase" style="color:#64748B;">Total Lending</small>
                    <h2 class="fw-bold mt-2 mb-0" style="color:#22C55E;">
                        {{ \App\Models\Lending::count() }}
                    </h2>
                </div>
            </div>

            {{-- CATEGORY --}}
            <div class="col-md-4">
                <div class="bg-white border-0 rounded-4 p-4 shadow-sm stat-card">
                    <small class="text-uppercase" style="color:#64748B;">Total Category</small>
                    <h2 class="fw-bold mt-2 mb-0" style="color:#F59E0B;">
                        {{ \App\Models\Category::count() }}
                    </h2>
                </div>
            </div>

        </div>

    </div>
</div>

{{-- STYLE HOVER SEDERHANA --}}
<style>
.stat-card{
    transition:0.2s ease;
}

.stat-card:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
</style>
@endsection
