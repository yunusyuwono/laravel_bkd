@extends('app')

@section('title', 'Dashboard - BKD App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0">Dashboard Kepegawaian &amp; Absensi</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('absensi.index') }}" class="btn btn-outline-dark btn-sm">Data Absensi</a>
    <a href="{{ route('absensi.rekap') }}" class="btn btn-dark btn-sm">Rekap Absensi</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Pegawai</div>
        <div class="fs-3 fw-bold">{{ $totalPegawai }}</div>
        <a href="{{ route('pegawai.index') }}" class="small text-decoration-none">Lihat semua &rarr;</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Operator</div>
        <div class="fs-3 fw-bold text-primary">{{ $totalOperator }}</div>
        <a href="{{ route('pegawai.index', ['role' => 'operator']) }}" class="small text-decoration-none">Lihat operator &rarr;</a>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Hadir (H)</div>
        <div class="fs-3 fw-bold text-success">{{ $totalHadir }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Ijin (I)</div>
        <div class="fs-3 fw-bold text-warning">{{ $totalIjin }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Tanpa Ket. (TK)</div>
        <div class="fs-3 fw-bold text-danger">{{ $totalTidakHadir }}</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rekap Absensi Teratas</h5>
        <a href="{{ route('absensi.rekap') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua Rekap</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama</th>
                <th>Role</th>
                <th class="text-center">H</th>
                <th class="text-center">I</th>
                <th class="text-center">TK</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($rekapTerbaru as $row)
                <tr>
                  <td><a href="{{ route('pegawai.show', $row->id) }}" class="text-decoration-none">{{ $row->name }}</a></td>
                  <td><span class="badge bg-secondary">{{ $row->role }}</span></td>
                  <td class="text-center text-success fw-semibold">{{ $row->jumlah_hadir }}</td>
                  <td class="text-center text-warning fw-semibold">{{ $row->jumlah_ijin }}</td>
                  <td class="text-center text-danger fw-semibold">{{ $row->jumlah_tidak_hadir }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pegawai Tanpa Ijin / TK</h5>
        <a href="{{ route('absensi.rekap', ['tab' => 'tanpa-tidakhadir']) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Nama</th>
                <th>NIP</th>
                <th>Unit Kerja</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pegawaiDisiplin as $p)
                <tr>
                  <td><a href="{{ route('pegawai.show', $p->id) }}" class="text-decoration-none">{{ $p->name }}</a></td>
                  <td class="small">{{ $p->nip ?? '-' }}</td>
                  <td class="small">{{ $p->unit_kerja ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
