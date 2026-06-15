@extends('layouts.master')

@section('title', 'Detail Kategori')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

    <h4 class="fw-bold mb-1">
        <i class="bi bi-eye text-primary me-2"></i>
        Detail Kategori
    </h4>

    <nav aria-label="breadcrumb">

        <ol class="breadcrumb mb-0 small">

            <li class="breadcrumb-item">
                <a href="{{ route('categories.index') }}">
                    Kategori
                </a>
            </li>

            <li class="breadcrumb-item active">
                {{ $category->name }}
            </li>

        </ol>

    </nav>

</div>

<div class="d-flex gap-2">

    <a
        href="{{ route('categories.edit', $category) }}"
        class="btn btn-warning"
    >
        <i class="bi bi-pencil me-1"></i>
        Edit
    </a>

    <a
        href="{{ route('categories.index') }}"
        class="btn btn-outline-secondary"
    >
        Kembali
    </a>

</div>

</div>

<div class="card border-0 shadow-sm">
<div class="card-header bg-white py-3">

    <h5 class="mb-0 fw-semibold">
        Informasi Kategori
    </h5>

</div>

<div class="card-body">

    <div class="mb-3">

        <label class="form-label text-muted">
            Nama Kategori
        </label>

        <div class="form-control bg-light">
            {{ $category->name }}
        </div>

    </div>

    <div class="mb-3">

        <label class="form-label text-muted">
            Slug
        </label>

        <div class="form-control bg-light">
            {{ $category->slug }}
        </div>

    </div>

    <div class="mb-3">

        <label class="form-label text-muted">
            Deskripsi
        </label>

        <div
            class="form-control bg-light"
            style="min-height:120px;"
        >
            {{ $category->description ?: '-' }}
        </div>

    </div>

    <div class="mb-3">

        <label class="form-label text-muted">
            Status
        </label>

        <div>

            @if($category->is_active)
                <span class="badge bg-success">
                    Aktif
                </span>
            @else
                <span class="badge bg-secondary">
                    Nonaktif
                </span>
            @endif

        </div>

    </div>

    <div class="small text-muted">

        Dibuat:
        {{ $category->created_at->format('d M Y H:i') }}

    </div>

</div>
</div>

@endsection
