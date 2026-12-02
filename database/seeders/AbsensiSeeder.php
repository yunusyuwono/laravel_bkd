<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::orderBy('id')->get();
        $dates = collect(range(0, 9))->map(fn (int $daysAgo) => Carbon::today()->subDays($daysAgo)->toDateString());

        foreach ($users as $index => $user) {
            foreach ($dates as $dayIndex => $tanggal) {
                if ($index < 5) {
                    $status = Absensi::STATUS_HADIR;
                } else {
                    $mod = ($index + $dayIndex) % 10;
                    $status = match (true) {
                        $mod === 0 => Absensi::STATUS_TIDAK_HADIR,
                        $mod === 1 => Absensi::STATUS_IJIN,
                        default => Absensi::STATUS_HADIR,
                    };
                }

                Absensi::create([
                    'user_id' => $user->id,
                    'tanggal' => $tanggal,
                    'status' => $status,
                    'keterangan' => match ($status) {
                        Absensi::STATUS_IJIN => 'Ijin keperluan keluarga',
                        Absensi::STATUS_TIDAK_HADIR => 'Tanpa keterangan',
                        default => null,
                    },
                ]);
            }
        }
    }
}
