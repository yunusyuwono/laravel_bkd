<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $search = $request->query('search');

        $pegawai = User::query()
            ->when($role, fn ($q) => $q->where('role', $role))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('pegawai.index', compact('pegawai', 'role', 'search'));
    }

    public function show(User $pegawai)
    {
        $absensi = $pegawai->absensi()->orderByDesc('tanggal')->paginate(10);
        $summary = [
            'hadir' => $pegawai->absensi()->where('status', Absensi::STATUS_HADIR)->count(),
            'ijin' => $pegawai->absensi()->where('status', Absensi::STATUS_IJIN)->count(),
            'tidak_hadir' => $pegawai->absensi()->where('status', Absensi::STATUS_TIDAK_HADIR)->count(),
        ];

        return view('pegawai.show', compact('pegawai', 'absensi', 'summary'));
    }
}
