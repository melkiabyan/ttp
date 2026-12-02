@extends('layouts.master')

@section('title', 'Produk & Alat Berat')
@section('page_title', 'Manajemen Produk')

@section('content')
<div class="ttp-card p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('products.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 620px;">
            <input type="text" name="q" value="{{ $search }}" class="form-control rounded-3" placeholder="Cari nama atau deskripsi produk..." style="max-width: 260px;">
            <select name="category_id" class="form-select rounded-3" style="max-width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light border rounded-3"><i class="fas fa-search"></i></button>
            @if ($search !== '' || !empty($categoryId))
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-3">Reset</a>
            @endif
        </form>

        <button type="button" class="btn btn-ttp-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
            <i class="fas fa-plus me-2"></i>Tambah Produk
        </button>
    </div>
</div>

<div class="ttp-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ttp-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Stok</th>
                    <th>Tipe</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    @php
                        $thumb = isset($product->images[0]) ? asset('storage/' . $product->images[0]) : asset('assets/img/logo-fix.png');
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $thumb }}" alt="{{ $product->name }}" class="ttp-thumb">
                                <div>
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 260px;">{{ strip_tags($product->description) }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $product->category->name ?? '-' }}</span></td>
                        <td>
                            <div class="fw-bold">Rp {{ number_format($product->final_price, 0, ',', '.') }}</div>
                            @if ($product->discount)
                                <small class="text-muted text-decoration-line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($product->discount)
                                <span class="badge bg-danger">{{ $product->discount->percent }}% ({{ $product->discount->name }})</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->stock <= 5 ? ($product->stock == 0 ? 'bg-danger' : 'bg-warning text-dark') : 'bg-success-subtle text-success' }}">
                                {{ $product->stock }} unit
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $product->is_rentable ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                {{ $product->is_rentable ? 'Sewa / Beli' : 'Jual' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border rounded-3"
                                        data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}" title="Edit">
                                    <i class="fas fa-pen text-primary"></i>
                                </button>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-3" title="Hapus">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada produk yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())
        <div class="p-3 border-top">{{ $products->links() }}</div>
    @endif
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Nama Produk*</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kategori*</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Harga (Rp)*</label>
                        <input type="number" name="price" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Stok*</label>
                        <input type="number" name="stock" min="0" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Diskon</label>
                        <select name="discount_id" class="form-select">
                            <option value="">Tanpa Diskon</option>
                            @foreach ($discounts as $disc)
                                <option value="{{ $disc->id }}">{{ $disc->name }} ({{ $disc->percent }}%)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Jenis Layanan</label>
                        <select name="layanan_id" class="form-select">
                            @foreach ($layanans as $lay)
                                <option value="{{ $lay->id }}">{{ $lay->jenis_layanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_rentable" value="1" id="createRentable">
                            <label class="form-check-label small fw-semibold" for="createRentable">Unit bisa disewa (Rentable)</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Deskripsi*</label>
                        <textarea name="description" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Upload Gambar Produk (bisa lebih dari 1)</label>
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                        <small class="text-muted">Gambar akan otomatis tersimpan ke storage toko customer.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-ttp-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
@foreach ($products as $product)
<div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Edit: {{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small">Nama Produk*</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kategori*</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Harga (Rp)*</label>
                        <input type="number" name="price" value="{{ $product->price }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Stok*</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Diskon</label>
                        <select name="discount_id" class="form-select">
                            <option value="">Tanpa Diskon</option>
                            @foreach ($discounts as $disc)
                                <option value="{{ $disc->id }}" {{ $product->discount_id == $disc->id ? 'selected' : '' }}>{{ $disc->name }} ({{ $disc->percent }}%)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Jenis Layanan</label>
                        <select name="layanan_id" class="form-select">
                            @foreach ($layanans as $lay)
                                <option value="{{ $lay->id }}" {{ $product->layanan_id == $lay->id ? 'selected' : '' }}>{{ $lay->jenis_layanan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_rentable" value="1" id="editRentable{{ $product->id }}" {{ $product->is_rentable ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="editRentable{{ $product->id }}">Unit bisa disewa (Rentable)</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Deskripsi*</label>
                        <textarea name="description" rows="4" class="form-control" required>{{ $product->description }}</textarea>
                    </div>

                    @if (!empty($product->images))
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Gambar Saat Ini (centang untuk menghapus)</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($product->images as $img)
                                    <label class="border rounded-3 p-2 text-center bg-light" style="cursor: pointer;">
                                        <img src="{{ asset('storage/' . $img) }}" alt="" class="d-block mb-1 rounded" style="width: 72px; height: 72px; object-fit: cover;">
                                        <input type="checkbox" name="remove_images[]" value="{{ $img }}"> <span class="small text-danger">Hapus</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Tambah Gambar Baru</label>
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-ttp-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
