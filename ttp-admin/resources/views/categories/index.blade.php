@extends('layouts.master')

@section('title', 'Kategori')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="ttp-card p-4">
            <h6 class="fw-bold mb-3" style="color: #1a2a45;">Tambah Kategori Baru</h6>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori*</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Undercarriage" required>
                </div>
                <button type="submit" class="btn btn-ttp-primary w-100">
                    <i class="fas fa-plus me-2"></i>Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="ttp-card overflow-hidden">
            <div class="table-responsive">
                <table class="table ttp-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $cat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $cat->name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $cat->products_count }} produk</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light border rounded-3" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">
                                        <i class="fas fa-pen text-primary"></i>
                                    </button>
                                    <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ addslashes($cat->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-3">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach ($categories as $cat)
<div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('categories.update', $cat) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label small fw-semibold">Nama Kategori*</label>
                <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-ttp-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
