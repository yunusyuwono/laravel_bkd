@extends('app')

@section('title', 'Data Absensi - BKD App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Data Absensi</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
    <a href="{{ route('absensi.rekap') }}" class="btn btn-outline-dark">Lihat Rekap</a>
  </div>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <form method="GET" action="{{ route('absensi.index') }}" class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="H" @selected($status === 'H')>Hadir (H)</option>
          <option value="I" @selected($status === 'I')>Ijin (I)</option>
          <option value="TK" @selected($status === 'TK')>Tanpa Keterangan (TK)</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Pegawai</label>
        <select name="user_id" class="form-select">
          <option value="">Semua Pegawai</option>
          @foreach ($users as $u)
            <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>{{ $u->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark">Filter</button>
        <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">Reset</a>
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
            <th>Tanggal</th>
            <th>Nama Pegawai</th>
            <th>NIP</th>
            <th>Status</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($absensi as $item)
            <tr>
              <td>{{ $absensi->firstItem() + $loop->index }}</td>
              <td>{{ $item->tanggal->format('d-m-Y') }}</td>
              <td>
                <a href="{{ route('pegawai.show', $item->user_id) }}" class="text-decoration-none fw-semibold">
                  {{ $item->user->name ?? '-' }}
                </a>
              </td>
              <td>{{ $item->user->nip ?? '-' }}</td>
              <td>
                @php
                  $badge = match($item->status) {
                    'H' => 'success',
                    'I' => 'warning',
                    default => 'danger',
                  };
                @endphp
                <span class="badge bg-{{ $badge }}">{{ $item->status }} - {{ \App\Models\Absensi::STATUS_LABELS[$item->status] ?? $item->status }}</span>
              </td>
              <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Tidak ada data absensi.</td>
            </tr>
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
@endsection
