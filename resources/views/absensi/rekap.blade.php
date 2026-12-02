@extends('app')

@section('title', 'Rekap Absensi - BKD App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Rekapitulasi Absensi</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
    <a href="{{ route('absensi.index') }}" class="btn btn-outline-dark">Data Absensi</a>
  </div>
</div>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item">
    <a class="nav-link {{ $tab === 'rekap' ? 'active fw-semibold' : '' }}" href="{{ route('absensi.rekap', ['tab' => 'rekap']) }}">
      Rekap Semua (H / I / TK)
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link {{ $tab === 'hadir' ? 'active fw-semibold' : '' }}" href="{{ route('absensi.rekap', ['tab' => 'hadir']) }}">
      Rekap Kehadiran (H)
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link {{ $tab === 'tanpa-tidakhadir' ? 'active fw-semibold' : '' }}" href="{{ route('absensi.rekap', ['tab' => 'tanpa-tidakhadir']) }}">
      Pegawai Tanpa Ijin / TK
    </a>
  </li>
</ul>

@if ($tab === 'hadir')
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>ID User</th>
              <th>Nama Pegawai</th>
              <th class="text-center">Jumlah Hadir (H)</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($hadir as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->user_id }}</td>
                <td><a href="{{ route('pegawai.show', $row->user_id) }}" class="text-decoration-none fw-semibold">{{ $row->name }}</a></td>
                <td class="text-center"><span class="badge bg-success fs-6">{{ $row->jumlah_hadir }}</span></td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kehadiran.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@elseif ($tab === 'tanpa-tidakhadir')
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Role</th>
              <th>NIP</th>
              <th>Jabatan</th>
              <th>Unit Kerja</th>
              <th>Tgl Lahir</th>
              <th>Tgl Masuk</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($tanpaTidakHadir as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('pegawai.show', $row->id) }}" class="text-decoration-none fw-semibold">{{ $row->name }}</a></td>
                <td><span class="badge bg-secondary">{{ $row->role }}</span></td>
                <td>{{ $row->nip ?? '-' }}</td>
                <td>{{ $row->jabatan ?? '-' }}</td>
                <td>{{ $row->unit_kerja ?? '-' }}</td>
                <td>{{ $row->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td>
                <td>{{ $row->tanggal_masuk?->format('d-m-Y') ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-muted py-4">Semua pegawai memiliki catatan Ijin/TK.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@else
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Nama Pegawai</th>
              <th>NIP</th>
              <th>Role</th>
              <th>Jabatan</th>
              <th>Unit Kerja</th>
              <th class="text-center">Hadir (H)</th>
              <th class="text-center">Ijin (I)</th>
              <th class="text-center">Tanpa Ket. (TK)</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($rekap as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('pegawai.show', $row->id) }}" class="text-decoration-none fw-semibold">{{ $row->name }}</a></td>
                <td>{{ $row->nip ?? '-' }}</td>
                <td><span class="badge bg-secondary">{{ $row->role }}</span></td>
                <td>{{ $row->jabatan ?? '-' }}</td>
                <td>{{ $row->unit_kerja ?? '-' }}</td>
                <td class="text-center text-success fw-bold">{{ $row->jumlah_hadir }}</td>
                <td class="text-center text-warning fw-bold">{{ $row->jumlah_ijin }}</td>
                <td class="text-center text-danger fw-bold">{{ $row->jumlah_tidak_hadir }}</td>
              </tr>
            @empty
              <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data pegawai.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endif
@endsection
