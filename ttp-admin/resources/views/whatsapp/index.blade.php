@extends('layouts.master')

@section('title', 'Nomor WhatsApp')
@section('page_title', 'Pengaturan Nomor WhatsApp Customer')

@section('content')
@if ($activeContact)
<div class="ttp-card p-4 mb-4" style="border-left: 5px solid #25D366;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ttp-stat-icon" style="background: rgba(37, 211, 102, 0.14); color: #16a34a;">
                <i class="fab fa-whatsapp fs-4"></i>
            </span>
            <div>
                <div class="small text-muted fw-semibold">NOMOR WHATSAPP AKTIF DI WEBSITE CUSTOMER</div>
                <div class="fs-5 fw-bold" style="color: #1a2a45;">
                    {{ $activeContact->label }} &mdash; {{ $activeContact->display_phone ?? '+' . $activeContact->phone }}
                </div>
                <div class="small text-muted">
                    Seluruh tombol WhatsApp, form kontak, dan konfirmasi checkout customer otomatis mengarah ke nomor ini.
                </div>
            </div>
        </div>
        <a href="https://wa.me/{{ $activeContact->phone }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-3 px-3">
            <i class="fab fa-whatsapp me-1"></i> Tes Link WA
        </a>
    </div>
</div>
@endif

<div class="row g-4">
    <!-- Form Tambah Nomor -->
    <div class="col-lg-4">
        <div class="ttp-card p-4">
            <h6 class="fw-bold mb-1" style="color: #1a2a45;">Tambah Nomor WhatsApp</h6>
            <p class="small text-muted mb-3">Bisa input format <code>0812...</code> atau <code>62812...</code>, sistem akan merapikan otomatis.</p>

            <form action="{{ route('whatsapp.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Label / Nama Admin*</label>
                    <input type="text" name="label" class="form-control" placeholder="Contoh: Sales Spare Part / CS Rental" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor WhatsApp*</label>
                    <input type="text" name="phone" class="form-control" placeholder="Contoh: 08126034542" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Format Tampilan (Opsional)</label>
                    <input type="text" name="display_phone" class="form-control" placeholder="Contoh: +62 812 6034 542">
                    <small class="text-muted">Kosongkan agar diformat otomatis.</small>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="setActiveNow">
                    <label class="form-check-label small fw-semibold" for="setActiveNow">Langsung jadikan nomor aktif</label>
                </div>
                <button type="submit" class="btn btn-ttp-primary w-100">
                    <i class="fas fa-plus me-2"></i>Simpan Nomor
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Nomor -->
    <div class="col-lg-8">
        <div class="ttp-card overflow-hidden">
            <div class="table-responsive">
                <table class="table ttp-table">
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Nomor WA</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $wa)
                            <tr>
                                <td class="fw-bold">{{ $wa->label }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $wa->display_phone ?? '+' . $wa->phone }}</div>
                                    <code class="small text-muted">wa.me/{{ $wa->phone }}</code>
                                </td>
                                <td>
                                    @if ($wa->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border px-3 py-2">Cadangan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if (!$wa->is_active)
                                            <form action="{{ route('whatsapp.activate', $wa) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success rounded-3">
                                                    <i class="fas fa-check me-1"></i>Aktifkan
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-light border rounded-3"
                                                data-bs-toggle="modal" data-bs-target="#editWa{{ $wa->id }}" title="Edit">
                                            <i class="fas fa-pen text-primary"></i>
                                        </button>

                                        <form action="{{ route('whatsapp.destroy', $wa) }}" method="POST"
                                              onsubmit="return confirm('Hapus nomor {{ addslashes($wa->label) }}?');">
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
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada nomor WhatsApp tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach ($contacts as $wa)
<div class="modal fade" id="editWa{{ $wa->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('whatsapp.update', $wa) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Nomor WhatsApp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Label / Nama Admin*</label>
                    <input type="text" name="label" value="{{ $wa->label }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor WhatsApp*</label>
                    <input type="text" name="phone" value="{{ $wa->phone }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Format Tampilan</label>
                    <input type="text" name="display_phone" value="{{ $wa->display_phone }}" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-ttp-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
