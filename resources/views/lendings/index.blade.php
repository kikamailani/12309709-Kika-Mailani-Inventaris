@extends('layouts.app')

@section('content')
    <div class="min-vh-100 bg-light py-4">
        <div class="container">

            {{-- HEADER --}}
            <div class="row align-items-center mb-4 g-3">
                <div class="col-md-6">
                    <h2 class="fw-bold text-dark mb-1">Lending Management</h2>
                    <p class="text-muted small mb-0">Kelola data peminjaman barang di sini.</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <a href="{{ route('lendings.create') }}" class="btn btn-primary px-4 shadow-sm rounded-pill fw-bold">
                        + Tambah Lending
                    </a>

                    <a href="{{ route('lendings.export') }}" class="btn btn-success px-4 shadow-sm rounded-pill fw-bold">
                        Export Excel
                    </a>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">Nama</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Kembali</th>
                                <th>Tanggal</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($lendings as $l)
                                @foreach ($l->details as $d)
                                    <tr>

                                        {{-- NAMA --}}
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold me-3"
                                                    style="width:40px;height:40px;">
                                                    {{ strtoupper(substr($l->borrower_name, 0, 1)) }}
                                                </div>
                                                <span class="fw-bold">{{ $l->borrower_name }}</span>
                                            </div>
                                        </td>

                                        {{-- ITEM --}}
                                        <td>
                                            <span class="fw-semibold">{{ $d->item->name }}</span>
                                        </td>

                                        {{-- QTY --}}
                                        <td>
                                            <span class="fw-bold">{{ $d->total }}</span>
                                        </td>

                                        {{-- RETURN --}}
                                        <td>
                                            @if (($d->returned_qty ?? 0) == $d->total)
                                                <span class="badge bg-success rounded-pill px-3 py-2">
                                                    {{ $d->returned_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                                    Belum
                                                </span>
                                            @endif
                                        </td>

                                        {{-- TANGGAL PINJAM --}}
                                        <td>
                                            <span class="text-muted small">
                                                {{ $l->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                            </span>
                                        </td>

                                        {{-- ACTION --}}
                                        <td>
                                            @if (($d->returned_qty ?? 0) < $d->total)
                                                <form id="return-form-{{ $d->id }}"
                                                    action="{{ route('lending.detail.return', $d->id) }}" method="POST">
                                                    @csrf

                                                    <button type="button" onclick="confirmReturn({{ $d->id }})"
                                                        class="btn btn-sm text-success">
                                                        Return
                                                    </button>
                                                </form>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        Belum ada data lending
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmReturn(id) {
            Swal.fire({
                title: 'Return barang?',
                text: "Barang akan ditandai sudah kembali",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Return!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('return-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
