@extends('layouts.app')

@section('content')
<div class="min-vh-100 bg-light py-4">
    <div class="container">

        {{-- Back Button --}}
        <div class="mb-4">
            <a href="{{ route('items.index') }}" class="text-decoration-none text-muted fw-semibold">
                ← Kembali ke Item
            </a>
        </div>

        {{-- Header Card --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1">Detail Lending</h4>
                    <div class="text-muted">{{ $item->name }}</div>
                </div>

                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                    {{ $item->lendingDetails->count() }} Records
                </span>
            </div>
        </div>

        {{-- Desktop Table --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase small text-secondary">
                            <th class="ps-4 py-3">Item</th>
                            <th>Total</th>
                            <th>Nama</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Edited By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($item->lendingDetails as $l)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center"
                                             style="width:40px;height:40px;">
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold">{{ $item->name }}</span>
                                    </div>
                                </td>

                                <td class="fw-bold">{{ $l->total ?? '-' }}</td>

                                <td>{{ $l->lending?->borrower_name ?? '-' }}</td>

                                <td class="text-muted">{{ $l->lending?->keterangan ?? '-' }}</td>

                                <td>
                                    {{ $l->lending?->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($l->returned_at)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            Returned
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>

                                <td class="text-secondary">
                                    {{ $l->user?->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Belum ada data lending
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="d-md-none">
            @forelse($item->lendingDetails as $l)
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="fw-bold">{{ $item->name }}</div>

                            @if($l->returned_at)
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                                    Returned
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">
                                    Dipinjam
                                </span>
                            @endif
                        </div>

                        <div class="small text-muted">
                            <div><strong>Nama:</strong> {{ $l->lending?->borrower_name ?? '-' }}</div>
                            <div><strong>Total:</strong> {{ $l->total ?? '-' }}</div>
                            <div><strong>Keterangan:</strong> {{ $l->lending?->keterangan ?? '-' }}</div>
                            <div><strong>Tanggal:</strong> {{ $l->lending?->created_at?->format('d M Y') ?? '-' }}</div>
                            <div><strong>Edited by:</strong> {{ $l->user?->name ?? '-' }}</div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    Belum ada data lending
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
