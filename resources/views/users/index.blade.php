@extends('layouts.app')

@section('content')
    <div class="min-vh-100 bg-light py-5">
        <div class="container">

            <div class="row align-items-center mb-4 g-3">
                <div class="col-md-6">
                    <h2 class="fw-bold text-dark mb-1">User Management</h2>
                    <p class="text-muted small mb-0">Kelola data user di sini.</p>
                </div>

                <div class="col-md-6 text-md-end d-flex justify-content-md-end gap-2">
                    <a href="{{ route('users.export') }}" class="btn btn-success px-4 shadow-sm rounded-pill fw-bold">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                    </a>

                    <a href="{{ route('users.create') }}" class="btn btn-primary px-4 shadow-sm rounded-pill fw-bold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah User
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">Nama</th>
                                <th class="py-3 text-uppercase small fw-bold text-secondary">Email</th>
                                <th class="py-3 text-uppercase small fw-bold text-secondary">Role</th>
                                <th class="py-3 text-uppercase small fw-bold text-secondary">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                            
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold me-3"
                                                style="width:40px;height:40px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <span class="fw-bold text-dark">{{ $user->name }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="text-muted">{{ $user->email }}</span>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="btn-group bg-light rounded-3 p-1">


                                            <a href="{{ route('users.edit', $user->id) }}"
                                                class="btn btn-white border-0 btn-sm px-3 text-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>


                                            <button type="button" class="btn btn-white border-0 btn-sm px-3 text-danger"
                                                onclick="confirmDelete({{ $user->id }})">
                                                <i class="bi bi-trash3"></i>
                                            </button>

                                        </div>

                                        <form id="delete-form-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}"
                                            method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-people text-muted" style="font-size:3rem;"></i>
                                        <p class="text-muted mt-2">Belum ada data user</p>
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
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection