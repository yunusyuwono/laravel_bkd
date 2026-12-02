<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPegawai = User::count();
        $totalOperator = User::where('role', 'operator')->count();
        $totalHadir = Absensi::where('status', Absensi::STATUS_HADIR)->count();
        $totalIjin = Absensi::where('status', Absensi::STATUS_IJIN)->count();
        $totalTidakHadir = Absensi::where('status', Absensi::STATUS_TIDAK_HADIR)->count();

        $rekapTerbaru = User::query()
            ->leftJoin('absensi', 'users.id', '=', 'absensi.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.role',
                'users.jabatan',
                DB::raw("COUNT(CASE WHEN absensi.status = 'H' THEN 1 END) as jumlah_hadir"),
                DB::raw("COUNT(CASE WHEN absensi.status = 'I' THEN 1 END) as jumlah_ijin"),
                DB::raw("COUNT(CASE WHEN absensi.status = 'TK' THEN 1 END) as jumlah_tidak_hadir")
            )
            ->groupBy('users.id', 'users.name', 'users.role', 'users.jabatan')
            ->orderByDesc('jumlah_hadir')
            ->limit(10)
            ->get();

        $pegawaiDisiplin = User::query()
            ->whereNotIn('id', function ($query) {
                $query->select('user_id')
                    ->from('absensi')
                    ->whereIn('status', [Absensi::STATUS_IJIN, Absensi::STATUS_TIDAK_HADIR]);
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalPegawai',
            'totalOperator',
            'totalHadir',
            'totalIjin',
            'totalTidakHadir',
            'rekapTerbaru',
            'pegawaiDisiplin'
        ));
    }
}
