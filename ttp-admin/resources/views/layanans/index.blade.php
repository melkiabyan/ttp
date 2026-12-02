@extends('layouts.master')

@section('title', 'Layanan & Kontraktor')
@section('page_title', 'Manajemen Layanan & Kontraktor')

@section('content')
<div class="row g-4">
    <!-- Kategori Layanan Utama -->
    <div class="col-lg-4">
        <div class="ttp-card p-4 mb-4">
            <h6 class="fw-bold mb-1" style="color: #1a2a45;">Kategori Layanan Utama</h6>
            <p class="small text-muted mb-3">Kategori yang masih dipakai produk, service, atau kontraktor tidak dapat dihapus.</p>

            <form action="{{ route('layanans.store') }}" method="POST" class="d-flex gap-2 mb-3">
                @csrf
                <input type="text" name="jenis_layanan" class="form-control form-control-sm" placeholder="Nama layanan baru..." required>
                <button type="submit" class="btn btn-sm btn-ttp-primary">Tambah</button>
            </form>

            <ul class="list-group list-group-flush">
                @forelse ($layanans as $lay)
                    @php
                        $usageTotal = $lay->products_count + $lay->services_count + $lay->kontraktors_count;
                    @endphp
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2 px-0">
                        <div>
                            <div class="fw-semibold small">{{ $lay->jenis_layanan }}</div>
                            <div class="text-muted" style="font-size: 11px;">
                                {{ $lay->products_count }} produk &bull; {{ $lay->services_count }} service &bull; {{ $lay->kontraktors_count }} kontraktor
                            </div>
                        </div>
                        <form action="{{ route('layanans.destroy', $lay) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori layanan {{ addslashes($lay->jenis_layanan) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border rounded-3"
                                    title="{{ $usageTotal > 0 ? 'Masih dipakai data terkait' : 'Hapus kategori layanan' }}">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted small">Belum ada kategori layanan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Daftar Service Alat Berat -->
    <div class="col-lg-4">
        <div class="ttp-card p-4 mb-4">
            <h6 class="fw-bold mb-1" style="color: #1a2a45;">Daftar Service Alat Berat</h6>
            <p class="small text-muted mb-3">Tampil di halaman <strong>Perbaikan &amp; Servis</strong> customer. Jika deskripsi dikosongkan, teks default akan digunakan.</p>

            <form action="{{ route('services.store') }}" method="POST" class="mb-3 pb-3 border-bottom">
                @csrf
                <input type="text" name="jenis_service" class="form-control form-control-sm mb-2" placeholder="Jenis service (mis. Overhaul Mesin)" required>
                <textarea name="description" rows="2" class="form-control form-control-sm mb-2" placeholder="Deskripsi layanan (opsional — kosongkan untuk teks default)..."></textarea>
                <div class="d-flex gap-2">
                    <select name="layanan_id" class="form-select form-select-sm">
                        @foreach ($layanans as $lay)
                            <option value="{{ $lay->id }}" {{ str_contains(strtolower($lay->jenis_layanan), 'service') ? 'selected' : '' }}>{{ $lay->jenis_layanan }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-ttp-primary">Tambah</button>
                </div>
            </form>

            @forelse ($services as $srv)
                <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                    <div class="min-w-0">
                        <div class="fw-semibold small">{{ $srv->jenis_service }}</div>
                        <div class="text-muted" style="font-size: 11px;">{{ $srv->layanan->jenis_layanan ?? '-' }}</div>
                        @if ($srv->description)
                            <div class="small text-secondary mt-1" style="font-size: 12px;">{{ Str::limit($srv->description, 90) }}</div>
                        @else
                            <div class="fst-italic text-muted mt-1" style="font-size: 11px;">Menggunakan deskripsi default</div>
                        @endif
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-light border rounded-3"
                                data-bs-toggle="modal" data-bs-target="#editService{{ $srv->id }}" title="Edit service">
                            <i class="fas fa-pen text-primary"></i>
                        </button>
                        <form action="{{ route('services.destroy', $srv) }}" method="POST"
                              onsubmit="return confirm('Hapus service {{ addslashes($srv->jenis_service) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border rounded-3" title="Hapus">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada item service.</p>
            @endforelse
        </div>
    </div>

    <!-- Daftar Jasa Kontraktor -->
    <div class="col-lg-4">
        <div class="ttp-card p-4 mb-4">
            <h6 class="fw-bold mb-1" style="color: #1a2a45;">Daftar Jasa Kontraktor</h6>
            <p class="small text-muted mb-3">Tampil di halaman <strong>Jasa Kontraktor</strong> customer. Jika deskripsi dikosongkan, teks default akan digunakan.</p>

            <form action="{{ route('kontraktors.store') }}" method="POST" class="mb-3 pb-3 border-bottom">
                @csrf
                <input type="text" name="jenis_kontraktor" class="form-control form-control-sm mb-2" placeholder="Bidang (mis. Land Clearing)" required>
                <textarea name="description" rows="2" class="form-control form-control-sm mb-2" placeholder="Deskripsi kontraktor (opsional — kosongkan untuk teks default)..."></textarea>
                <div class="d-flex gap-2">
                    <select name="layanan_id" class="form-select form-select-sm">
                        @foreach ($layanans as $lay)
                            <option value="{{ $lay->id }}" {{ str_contains(strtolower($lay->jenis_layanan), 'kontraktor') ? 'selected' : '' }}>{{ $lay->jenis_layanan }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-ttp-primary">Tambah</button>
                </div>
            </form>

            @forelse ($kontraktors as $kon)
                <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                    <div class="min-w-0">
                        <div class="fw-semibold small">{{ $kon->jenis_kontraktor }}</div>
                        <div class="text-muted" style="font-size: 11px;">{{ $kon->layanan->jenis_layanan ?? '-' }}</div>
                        @if ($kon->description)
                            <div class="small text-secondary mt-1" style="font-size: 12px;">{{ Str::limit($kon->description, 90) }}</div>
                        @else
                            <div class="fst-italic text-muted mt-1" style="font-size: 11px;">Menggunakan deskripsi default</div>
                        @endif
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-light border rounded-3"
                                data-bs-toggle="modal" data-bs-target="#editKontraktor{{ $kon->id }}" title="Edit kontraktor">
                            <i class="fas fa-pen text-primary"></i>
                        </button>
                        <form action="{{ route('kontraktors.destroy', $kon) }}" method="POST"
                              onsubmit="return confirm('Hapus kontraktor {{ addslashes($kon->jenis_kontraktor) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border rounded-3" title="Hapus">
                                <i class="fas fa-trash text-danger"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada item kontraktor.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Edit Service -->
@foreach ($services as $srv)
<div class="modal fade" id="editService{{ $srv->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('services.update', $srv) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Service Alat Berat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Service*</label>
                    <input type="text" name="jenis_service" value="{{ $srv->jenis_service }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Layanan*</label>
                    <select name="layanan_id" class="form-select">
                        @foreach ($layanans as $lay)
                            <option value="{{ $lay->id }}" {{ $srv->layanan_id == $lay->id ? 'selected' : '' }}>{{ $lay->jenis_layanan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Deskripsi Layanan (Opsional)</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Kosongkan untuk menggunakan deskripsi default di halaman customer...">{{ $srv->description }}</textarea>
                    <small class="text-muted">Default: <em>Pengerjaan sesuai standar pabrikan dengan pengecekan presisi, laporan hasil inspeksi, dan dukungan spare part original.</em></small>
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

<!-- Modal Edit Kontraktor -->
@foreach ($kontraktors as $kon)
<div class="modal fade" id="editKontraktor{{ $kon->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kontraktors.update', $kon) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Jasa Kontraktor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Bidang Kontraktor*</label>
                    <input type="text" name="jenis_kontraktor" value="{{ $kon->jenis_kontraktor }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Layanan*</label>
                    <select name="layanan_id" class="form-select">
                        @foreach ($layanans as $lay)
                            <option value="{{ $lay->id }}" {{ $kon->layanan_id == $lay->id ? 'selected' : '' }}>{{ $lay->jenis_layanan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Deskripsi Kontraktor (Opsional)</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Kosongkan untuk menggunakan deskripsi default di halaman customer...">{{ $kon->description }}</textarea>
                    <small class="text-muted">Default: <em>Pelaksanaan pekerjaan lapangan profesional dengan manajemen alat berat, produktivitas terpantau, dan standar keselamatan kerja tinggi.</em></small>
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
