@extends('layouts.master')

@section('title', 'Manajemen Akun Admin')
@section('page_title', 'Manajemen Akun Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Total Akun Admin</div>
                    <div class="ttp-stat-value">{{ $totalAccounts }}</div>
                    <div class="small text-muted mt-1">Akun khusus pengelola sistem</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-navy"><i class="fas fa-users-gear"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Akun Aktif</div>
                    <div class="ttp-stat-value">{{ $activeCount }}</div>
                    <div class="small text-muted mt-1">Dapat login ke panel admin</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-green"><i class="fas fa-user-check"></i></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="ttp-card ttp-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ttp-stat-label">Akun Nonaktif</div>
                    <div class="ttp-stat-value">{{ $inactiveCount }}</div>
                    <div class="small text-muted mt-1">Akses login diblokir sementara</div>
                </div>
                <span class="ttp-stat-icon ttp-icon-yellow"><i class="fas fa-user-slash"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="ttp-card overflow-hidden">
    <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0" style="color: #1a2a45;">Daftar Akun Admin</h6>
            <small class="text-muted">Kelola akun admin, ubah password, atau aktif/nonaktifkan akses login.</small>
        </div>
        <button type="button" class="btn btn-ttp-primary" data-bs-toggle="modal" data-bs-target="#createAccountModal">
            <i class="fas fa-user-plus me-2"></i>Tambah Akun Admin
        </button>
    </div>

    <div class="table-responsive">
        <table class="table ttp-table">
            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Email Login</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $acc)
                    @php $isMe = $acc->id === auth()->id(); @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                      style="width: 36px; height: 36px; background-color: {{ $acc->is_active ? '#0d8ecf' : '#94a3b8' }}; font-size: 13px;">
                                    {{ strtoupper(substr($acc->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="fw-bold">
                                        {{ $acc->name }}
                                        @if ($isMe)
                                            <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 10px;">Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-muted" style="font-size: 11.5px;">ID #{{ $acc->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-medium">{{ $acc->email }}</td>
                        <td>
                            <span class="badge {{ $acc->role === 'Super Admin' ? 'bg-dark text-warning' : 'bg-light text-dark border' }}">
                                {{ $acc->role ?? 'Admin' }}
                            </span>
                        </td>
                        <td>
                            @if ($acc->is_active)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    <i class="fas fa-circle me-1" style="font-size: 7px;"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border px-3 py-2">
                                    <i class="fas fa-circle me-1" style="font-size: 7px;"></i> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $acc->created_at?->format('d M Y') ?? '-' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                @if (!$isMe)
                                    <form action="{{ route('accounts.toggle', $acc) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm {{ $acc->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-3"
                                                title="{{ $acc->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}">
                                            <i class="fas {{ $acc->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn btn-sm btn-light border rounded-3"
                                        data-bs-toggle="modal" data-bs-target="#editAccountModal{{ $acc->id }}" title="Edit akun">
                                    <i class="fas fa-pen text-primary"></i>
                                </button>

                                @if (!$isMe)
                                    <form action="{{ route('accounts.destroy', $acc) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun admin {{ addslashes($acc->name) }} ({{ $acc->email }})?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-3" title="Hapus akun">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada akun admin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Akun Admin -->
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('accounts.store') }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Akun Admin Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap*</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Login*</label>
                    <input type="email" name="email" class="form-control" placeholder="admin2@tritunggalperdana.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Role*</label>
                    <select name="role" class="form-select">
                        @foreach ($roles as $r)
                            <option value="{{ $r }}" {{ $r === 'Admin' ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password* (min. 6 karakter)</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password*</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="6" required>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="createAccActive" checked>
                    <label class="form-check-label small fw-semibold" for="createAccActive">Akun langsung aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-ttp-primary">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Akun Admin -->
@foreach ($accounts as $acc)
@php $isMe = $acc->id === auth()->id(); @endphp
<div class="modal fade" id="editAccountModal{{ $acc->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('accounts.update', $acc) }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Akun: {{ $acc->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap*</label>
                    <input type="text" name="name" value="{{ $acc->name }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Login*</label>
                    <input type="email" name="email" value="{{ $acc->email }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Role*</label>
                    <select name="role" class="form-select">
                        @foreach ($roles as $r)
                            <option value="{{ $r }}" {{ ($acc->role ?? 'Admin') === $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak ingin mengganti password">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="6">
                </div>
                @if (!$isMe)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editAccActive{{ $acc->id }}" {{ $acc->is_active ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editAccActive{{ $acc->id }}">Akun Aktif</label>
                    </div>
                @else
                    <input type="hidden" name="is_active" value="1">
                    <small class="text-muted">Status akun Anda yang sedang login selalu aktif.</small>
                @endif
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
