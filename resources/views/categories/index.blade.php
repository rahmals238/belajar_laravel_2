@extends('layouts.master')

@section('title', 'Daftar Kategori')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-tags text-primary me-2"></i>
            Daftar Kategori
        </h4>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="breadcrumb-item active">
                Kategori
            </li>
        </ol>
    </nav>
</div>

<a href="{{ route('categories.create') }}"
   class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i>
    Tambah Kategori
</a>

</div>

@if(session('success')) <div class="alert alert-success alert-dismissible fade show">
{{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>
</div>

@endif

@if(session('error')) <div class="alert alert-danger alert-dismissible fade show">
{{ session('error') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>
</div>

@endif

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="py-3">Nama Kategori</th>
                    <th class="py-3">Slug</th>
                    <th class="py-3 text-center">Status</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td class="px-4 py-3">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td class="py-3 fw-semibold">
                            {{ $category->name }}
                        </td>

                        <td class="py-3 text-muted">
                            {{ $category->slug }}
                        </td>

                        <td class="py-3 text-center">

                            @if($category->is_active)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Nonaktif
                                </span>
                            @endif

                        </td>

                        <td class="py-3 text-center">

                        <div class="d-flex justify-content-center gap-2">

                            <a
                                href="{{ route('categories.show', $category) }}"
                                class="btn btn-sm btn-outline-info"
                                title="Detail"
                            >
                                <i class="bi bi-eye"></i>
                            </a>

                            <a
                                href="{{ route('categories.edit', $category) }}"
                                class="btn btn-sm btn-outline-warning"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <button
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $category->id }}"
                                title="Hapus"
                            >
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>

                            @include('categories.modal-delete')

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="5"
                            class="text-center py-5 text-muted"
                        >
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>

                            Tidak ada kategori ditemukan
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@if($categories->hasPages())
    <div
        class="card-footer bg-white d-flex justify-content-between align-items-center"
    >

        <div class="small text-muted">
            Menampilkan
            {{ $categories->firstItem() }}
            -
            {{ $categories->lastItem() }}
            dari
            {{ $categories->total() }}
            kategori
        </div>

        {{ $categories->links('pagination::bootstrap-5') }}

    </div>
@endif

</div>

@endsection

@push('scripts')

<script>
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        bootstrap.Alert.getOrCreateInstance(el).close();
    });
}, 4000);
</script>

@endpush
