@extends('layouts.app')

@section('content')
<div class="py-5" style="background:#F6F8FC; min-height:100vh;">

    <div class="container">

        {{-- BACK --}}
        <div class="mb-3">
            <a href="/categories" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="bg-white border-0 rounded-4 shadow-sm p-4">

                    {{-- TITLE --}}
                    <div class="mb-4 text-center">
                        <div class="mb-2">
                            <i class="bi bi-folder-plus fs-2" style="color:#4F46E5;"></i>
                        </div>
                        <h4 class="fw-semibold mb-0" style="color:#111827;">
                            Tambah Category
                        </h4>
                        <small class="text-muted">Input data baru</small>
                    </div>

                    {{-- FORM --}}
                    <form method="POST" action="/categories" id="formCategory">
                        @csrf

                        {{-- NAME --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Nama Category</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Masukkan nama kategori"
                                   value="{{ old('name') }}">
                        </div>

                        {{-- DIVISI --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Division PJ</label>
                            <select name="divisi" class="form-select">
                                <option value="">Pilih Division</option>
                                <option value="Sarpras">Sarpras</option>
                                <option value="Tata Usaha">Tata Usaha</option>
                                <option value="Tefa">Tefa</option>
                            </select>
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex gap-2 mt-4">
                            <a href="/categories" class="btn btn-light w-50">
                                Batal
                            </a>

                            <button type="button"
                                    onclick="submitForm()"
                                    class="btn w-50 text-white"
                                    style="background:#4F46E5;">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>

                <p class="text-center text-muted small mt-3">
                    Data akan disimpan ke sistem
                </p>

            </div>
        </div>

    </div>
</div>

<script>
function submitForm() {
    let form = document.getElementById('formCategory');

    Swal.fire({
        title: 'Simpan data?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>

@endsection
