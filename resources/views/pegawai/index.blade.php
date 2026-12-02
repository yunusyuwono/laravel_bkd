@extends('app')

@section('title', 'Daftar Pegawai - BKD App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">
    {{ $role === 'operator' ? 'Daftar Operator' : 'Daftar Pegawai' }}
  </h2>
  <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <form method="GET" action="{{ route('pegawai.index') }}" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label small mb-1">Cari Nama / NIP / Email</label>
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Kata kunci...">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Filter Role</label>
        <select name="role" class="form-select">
          <option value="">Semua Role</option>
          <option value="admin" @selected($role === 'admin')>Admin</option>
          <option value="operator" @selected($role === 'operator')>Operator</option>
          <option value="user" @selected($role === 'user')>User</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark">Filter</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Email</th>
            <th>Role</th>
            <th>Jabatan</th>
            <th>Unit Kerja</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pegawai as $item)
            <tr>
              <td>{{ $pegawai->firstItem() + $loop->index }}</td>
              <td class="fw-semibold">{{ $item->name }}</td>
              <td>{{ $item->nip ?? '-' }}</td>
              <td>{{ $item->email }}</td>
              <td><span class="badge bg-secondary">{{ $item->role }}</span></td>
              <td>{{ $item->jabatan ?? '-' }}</td>
              <td>{{ $item->unit_kerja ?? '-' }}</td>
              <td>
                @if ($item->is_active)
                  <span class="badge bg-success">Aktif</span>
                @else
                  <span class="badge bg-danger">Nonaktif</span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                <a href="{{ route('pegawai.show', $item) }}" class="btn btn-sm btn-outline-info">Detail</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center text-muted py-4">Tidak ada data pegawai.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if ($pegawai->hasPages())
    <div class="card-footer bg-white">
      {{ $pegawai->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
