@extends('layouts.app')

@section('content')
<div class="py-5" style="background:#F6F8FC; min-height:100vh;">

    <div class="container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

            <div>
                <h3 class="fw-semibold mb-1" style="color:#111827;">Category Management</h3>
                <small class="text-muted">Kelola kategori divisi</small>
            </div>

            <a href="/categories/create"
               class="btn text-white px-4"
               style="background:#4F46E5; border-radius:10px;">
                + Tambah
            </a>

        </div>

        {{-- SEARCH --}}
        <div class="bg-white border-0 rounded-4 shadow-sm p-3 mb-4">

            <form method="GET">

                <div class="row g-2 align-items-center">

                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari kategori..."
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

        {{-- TABLE CARD --}}
        <div class="bg-white border-0 rounded-4 shadow-sm overflow-hidden">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead style="background:#F9FAFB;">
                        <tr>
                            <th class="ps-4 py-3">Kategori</th>
                            <th>Divisi</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $c)
                            <tr>

                                {{-- NAME --}}
                                <td class="ps-4 py-3 fw-semibold">
                                    {{ $c->name }}
                                </td>

                                {{-- DIVISI --}}
                                <td>
                                    <span class="px-3 py-1 rounded-pill"
                                          style="background:#EEF2FF;color:#4F46E5;font-size:12px;">
                                        {{ $c->divisi }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="text-center pe-3">

                                    <a href="/categories/{{ $c->id }}/edit"
                                       class="btn btn-sm text-warning">
                                        Edit
                                    </a>

                                    <button onclick="confirmDelete({{ $c->id }})"
                                            class="btn btn-sm text-danger">
                                        Hapus
                                    </button>

                                    <form id="delete-form-{{ $c->id }}"
                                          method="POST"
                                          action="/categories/{{ $c->id }}"
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    Tidak ada data kategori
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus data?',
        text: "Data akan dihapus permanen",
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
