<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal');
        $status = $request->query('status');
        $userId = $request->query('user_id');

        $absensi = Absensi::query()
            ->with('user')
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc('tanggal')
            ->orderBy('user_id')
            ->paginate(20)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'nip']);

        return view('absensi.index', compact('absensi', 'users', 'tanggal', 'status', 'userId'));
    }

    public function rekap(Request $request)
    {
        $tab = $request->query('tab', 'rekap');

        $rekap = User::query()
            ->leftJoin('absensi', 'users.id', '=', 'absensi.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.nip',
                'users.role',
                'users.jabatan',
                'users.unit_kerja',
                DB::raw("COUNT(CASE WHEN absensi.status = 'H' THEN 1 END) as jumlah_hadir"),
                DB::raw("COUNT(CASE WHEN absensi.status = 'I' THEN 1 END) as jumlah_ijin"),
                DB::raw("COUNT(CASE WHEN absensi.status = 'TK' THEN 1 END) as jumlah_tidak_hadir")
            )
            ->groupBy('users.id', 'users.name', 'users.nip', 'users.role', 'users.jabatan', 'users.unit_kerja')
            ->orderBy('users.name', 'asc')
            ->get();

        $hadir = Absensi::query()
            ->join('users', 'absensi.user_id', '=', 'users.id')
            ->where('absensi.status', Absensi::STATUS_HADIR)
            ->select('absensi.user_id', 'users.name', DB::raw('COUNT(absensi.user_id) as jumlah_hadir'))
            ->groupBy('absensi.user_id', 'users.name')
            ->orderByDesc('jumlah_hadir')
            ->get();

        $tanpaTidakHadir = User::query()
            ->select('id', 'name', 'role', 'nip', 'jabatan', 'unit_kerja', 'tanggal_lahir', 'tanggal_masuk')
            ->whereNotIn('id', function ($query) {
                $query->select('user_id')
                    ->from('absensi')
                    ->where('status', Absensi::STATUS_IJIN)
                    ->orWhere('status', Absensi::STATUS_TIDAK_HADIR);
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('absensi.rekap', compact('tab', 'rekap', 'hadir', 'tanpaTidakHadir'));
    }
}
