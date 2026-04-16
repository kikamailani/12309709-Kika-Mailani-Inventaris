@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">

            <div class="mb-4">
                <a href="{{ route('lendings.index') }}" class="text-decoration-none text-muted fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Lending
                </a>
            </div>

            <div class="col-md-10">

                <div class="card shadow border-0 rounded-4 overflow-hidden">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-box-arrow-in-down text-primary fs-4"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">Tambah Lending</h4>
                                <p class="text-muted small mb-0 text-uppercase">Input Data Peminjaman</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('lendings.store') }}" id="formLending">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Nama Peminjam</label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>

                                    <input type="text" name="borrower_name"
                                        class="form-control bg-light border-start-0 @error('borrower_name') is-invalid @enderror"
                                        value="{{ old('borrower_name') }}" placeholder="Masukkan nama">
                                </div>

                                @error('borrower_name')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Keterangan</label>
                                <textarea name="keterangan" class="form-control bg-light" placeholder="Opsional"></textarea>
                            </div>

                            <div class="border-top my-4"></div>

                            <h6 class="fw-bold mb-3">Item Dipinjam</h6>

                            <div id="items-wrapper">

                                <div class="row g-2 mb-2 item-row">
                                    <div class="col-md-6">
                                        <select name="items[0][item_id]" class="form-control bg-light">
                                            @foreach($items as $i)
                                                <option value="{{ $i->id }}">{{ $i->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <input type="number" name="items[0][qty]"
                                            class="form-control bg-light @error('items.0.qty') is-invalid @enderror"
                                            placeholder="Qty" value="{{ old('items.0.qty') }}">

                                        @error('items.0.qty')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 remove-item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <button type="button" id="add-item" class="btn btn-outline-primary mb-4 rounded-pill">
                                + Tambah Item
                            </button>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="{{ route('lendings.index') }}"
                                        class="btn btn-outline-secondary w-100 rounded-pill">
                                        Batal
                                    </a>
                                </div>
                                <div class="col-6">
                                    <button type="button" onclick="submitForm()"
                                        class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                                        Simpan <i class="bi bi-check-lg ms-1"></i>
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}"
                });
            });
        </script>
    @endif

    <script>
        let index = 1;

        document.getElementById('add-item').addEventListener('click', function () {

            let html = `
                                <div class="row g-2 mb-2 item-row">
                                    <div class="col-md-6">
                                        <select name="items[${index}][item_id]" class="form-control bg-light">
                                            @foreach($items as $i)
                                                <option value="{{ $i->id }}">{{ $i->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <input type="number" name="items[${index}][qty]" class="form-control bg-light" placeholder="Qty">
                                        @error('items.0.qty')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 remove-item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                `;

            document.getElementById('items-wrapper').insertAdjacentHTML('beforeend', html);
            index++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('.remove-item')) {
                let rows = document.querySelectorAll('.item-row');

                if (rows.length > 1) {
                    e.target.closest('.item-row').remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Minimal 1 item',
                        text: 'Tidak bisa menghapus semua item'
                    });
                }
            }
        });

        function submitForm() {
            let form = document.getElementById('formLending');

            Swal.fire({
                title: 'Simpan data?',
                text: "Pastikan data sudah benar",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

@endsection
