@extends('layouts.master')

@section('title', 'Tambah Kategori')

@section('content')

<div class="container">

@if ($errors->any()) <div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>⚠️ Gagal Menyimpan!</strong>

    <ul class="mb-0 mt-2">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>
</div>

@endif

@if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>✅ Berhasil!</strong>

    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>
</div>

@endif

<div class="d-flex justify-content-between align-items-center mb-4">

<h4 class="fw-bold">
    Tambah Kategori
</h4>

<a
    href="{{ route('categories.index') }}"
    class="btn btn-secondary"
>
    Kembali
</a>

</div>

<div class="card shadow-sm border-0">

<div class="card-body">

    <form
        action="{{ route('categories.store') }}"
        method="POST"
    >

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Nama Kategori
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
            >

            @error('name')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">
                Slug
            </label>

            <input
                type="text"
                id="slug"
                name="slug"
                class="form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug') }}"
            >

            @error('slug')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
            >{{ old('description') }}</textarea>

            @error('description')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="form-check mb-4">

            <input
                class="form-check-input"
                type="checkbox"
                name="is_active"
                value="1"
                id="is_active"
                checked
            >

            <label
                class="form-check-label"
                for="is_active"
            >
                Kategori Aktif
            </label>

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Simpan Kategori
        </button>

    </form>

</div>

</div>
</div>

@endsection

@push('scripts')

<script>

document
.getElementById('name')
.addEventListener('keyup', function () {

    let slug = this.value
        .toLowerCase()
        .replace(/ /g, '-')
        .replace(/[^\w-]+/g,'');

    document
        .getElementById('slug')
        .value = slug;
});

</script>

@endpush
