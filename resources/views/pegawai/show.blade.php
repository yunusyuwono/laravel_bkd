@extends('app')

@section('title', 'Detail Pegawai - BKD App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Detail Pegawai</h2>
  <a href="{{ route('pegawai.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">{{ $pegawai->name }}</h5>
        <table class="table table-sm mb-0">
          <tr><th class="text-muted">NIP</th><td>{{ $pegawai->nip ?? '-' }}</td></tr>
          <tr><th class="text-muted">Email</th><td>{{ $pegawai->email }}</td></tr>
          <tr><th class="text-muted">Role</th><td><span class="badge bg-secondary">{{ $pegawai->role }}</span></td></tr>
          <tr><th class="text-muted">Jabatan</th><td>{{ $pegawai->jabatan ?? '-' }}</td></tr>
          <tr><th class="text-muted">Unit Kerja</th><td>{{ $pegawai->unit_kerja ?? '-' }}</td></tr>
          <tr><th class="text-muted">Tanggal Lahir</th><td>{{ $pegawai->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td></tr>
          <tr><th class="text-muted">Tanggal Masuk</th><td>{{ $pegawai->tanggal_masuk?->format('d-m-Y') ?? '-' }}</td></tr>
          <tr>
            <th class="text-muted">Status</th>
            <td>
              <span class="badge bg-{{ $pegawai->is_active ? 'success' : 'danger' }}">
                {{ $pegawai->is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
          </tr>
        </table>
      </div>
    </div>

    <div class="card border-0 shadow-sm mt-3">
      <div class="card-body">
        <h6 class="text-muted mb-3">Ringkasan Absensi</h6>
        <div class="row text-center">
          <div class="col-4">
            <div class="fs-4 fw-bold text-success">{{ $summary['hadir'] }}</div>
            <div class="small text-muted">Hadir (H)</div>
          </div>
          <div class="col-4">
            <div class="fs-4 fw-bold text-warning">{{ $summary['ijin'] }}</div>
            <div class="small text-muted">Ijin (I)</div>
          </div>
          <div class="col-4">
            <div class="fs-4 fw-bold text-danger">{{ $summary['tidak_hadir'] }}</div>
            <div class="small text-muted">TK</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Riwayat Absensi</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($absensi as $a)
                <tr>
                  <td>{{ $a->tanggal->format('d-m-Y') }}</td>
                  <td>
                    @php
                      $badge = match($a->status) {
                        'H' => 'success',
                        'I' => 'warning',
                        default => 'danger',
                      };
                    @endphp
                    <span class="badge bg-{{ $badge }}">{{ $a->status }}</span>
                  </td>
                  <td>{{ $a->keterangan ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat absensi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if ($absensi->hasPages())
        <div class="card-footer bg-white">
          {{ $absensi->links('pagination::bootstrap-5') }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
