@extends('layouts.app')

@section('content')
<div class="py-5" style="background:#F6F8FC; min-height:100vh;">

    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h3 class="fw-semibold mb-1" style="color:#111827;">Item Management</h3>
                <small class="text-muted">Kelola barang & stok</small>
            </div>

            @if (Auth::user()->role == 'admin')
                <div class="d-flex gap-2">
                    <a href="{{ route('items.export') }}"
                       class="btn btn-success btn-sm px-3">
                        Export
                    </a>

                    <a href="{{ route('items.create') }}"
                       class="btn text-white btn-sm px-3"
                       style="background:#4F46E5;">
                        + Item
                    </a>
                </div>
            @endif

        </div>

        {{-- SEARCH --}}
        <div class="bg-white rounded-4 shadow-sm border-0 p-3 mb-4">

            <form method="GET">
                <div class="row g-2 align-items-center">

                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari item..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <button class="btn w-100 text-white"
                                style="background:#111827;">
                            Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-4 shadow-sm border-0 overflow-hidden">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead style="background:#F9FAFB;">
                        <tr>
                            <th class="ps-4">Item</th>
                            <th>Kategori</th>
                            <th>Total</th>

                            @if (Auth::user()->role == 'admin')
                                <th>Repair</th>
                                <th>Lending</th>
                                <th class="text-center">Action</th>
                            @else
                                <th>Available</th>
                                <th>Lending</th>
                            @endif

                        </tr>
                    </thead>

                    <tbody>

                        @forelse($items as $i)
                            <tr>

                                {{-- ITEM --}}
                                <td class="ps-4 fw-semibold">
                                    {{ $i->name }}
                                </td>

                                {{-- CATEGORY --}}
                                <td>
                                    <span class="px-3 py-1 rounded-pill"
                                          style="background:#EEF2FF;color:#4F46E5;font-size:12px;">
                                        {{ $i->category->name }}
                                    </span>
                                </td>

                                {{-- TOTAL --}}
                                <td class="fw-semibold">
                                    {{ $i->available ?? '-' }}
                                </td>

                                {{-- ADMIN / USER COLUMN --}}
                                @if (Auth::user()->role == 'admin')
                                    <td>{{ $i->repair }}</td>
                                @else
                                    <td>{{ $i->available }}</td>
                                @endif

                                {{-- LENDING --}}
                                <td>
                                    @if($i->lending_total > 0)
                                        <a href="{{ route('items.lendings', $i->id) }}"
                                           class="text-decoration-none"
                                           style="color:#4F46E5;font-weight:600;">
                                            {{ $i->lending_total }}
                                        </a>
                                    @else
                                        0
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                @if (Auth::user()->role == 'admin')
                                <td class="text-center">

                                    <a href="{{ route('items.edit', $i->id) }}"
                                       class="btn btn-sm text-warning">
                                        Edit
                                    </a>

                                    <button onclick="confirmDelete({{ $i->id }})"
                                            class="btn btn-sm text-danger">
                                        Hapus
                                    </button>

                                    <form id="delete-form-{{ $i->id }}"
                                          method="POST"
                                          action="{{ route('items.destroy', $i->id) }}"
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Tidak ada data item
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
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus item?',
        text: "Data tidak bisa dikembalikan",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

@endsection
