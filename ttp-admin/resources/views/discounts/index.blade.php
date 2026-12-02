@extends('layouts.master')

@section('title', 'Diskon & Promo')
@section('page_title', 'Manajemen Diskon')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="ttp-card p-4">
            <h6 class="fw-bold mb-3" style="color: #1a2a45;">Buat Promo Diskon</h6>
            <form action="{{ route('discounts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Promo*</label>
                    <input type="text" name="name" class="form-control" placeholder="Promo Akhir Tahun" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Persentase (%)*</label>
                    <input type="number" name="percent" min="1" max="99" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal Mulai*</label>
                    <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal Berakhir*</label>
                    <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>
                </div>
                <button type="submit" class="btn btn-ttp-primary w-100">Simpan Diskon</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="ttp-card overflow-hidden">
            <div class="table-responsive">
                <table class="table ttp-table">
                    <thead>
                        <tr>
                            <th>Promo</th>
                            <th>Potongan</th>
                            <th>Periode</th>
                            <th>Produk Terkait</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($discounts as $disc)
                            <tr>
                                <td class="fw-bold">{{ $disc->name }}</td>
                                <td><span class="badge bg-danger">{{ $disc->percent }}% OFF</span></td>
                                <td class="small">{{ $disc->start_date->format('d M Y') }} &ndash; {{ $disc->end_date->format('d M Y') }}</td>
                                <td>{{ $disc->products_count }} produk</td>
                                <td>
                                    @if ($disc->isActive())
                                        <span class="badge bg-success-subtle text-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light border rounded-3" data-bs-toggle="modal" data-bs-target="#editDisc{{ $disc->id }}">
                                        <i class="fas fa-pen text-primary"></i>
                                    </button>
                                    <form action="{{ route('discounts.destroy', $disc) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus diskon ini?');">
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
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data diskon.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach ($discounts as $disc)
<div class="modal fade" id="editDisc{{ $disc->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('discounts.update', $disc) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Diskon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label small fw-semibold">Nama Promo*</label>
                    <input type="text" name="name" value="{{ $disc->name }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Persentase (%)*</label>
                    <input type="number" name="percent" value="{{ $disc->percent }}" min="1" max="99" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Mulai*</label>
                    <input type="date" name="start_date" value="{{ $disc->start_date->format('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Berakhir*</label>
                    <input type="date" name="end_date" value="{{ $disc->end_date->format('Y-m-d') }}" class="form-control" required>
                </div>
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
