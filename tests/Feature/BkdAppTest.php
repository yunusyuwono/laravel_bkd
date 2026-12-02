<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BkdAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_bkdsql_queries_execute_cleanly(): void
    {
        $operator = User::factory()->create(['role' => 'operator', 'name' => 'Op Satu']);
        $userDisiplin = User::factory()->create(['role' => 'user', 'name' => 'Andi Disiplin']);
        $userIjin = User::factory()->create(['role' => 'user', 'name' => 'Budi Ijin']);

        Absensi::create(['user_id' => $operator->id, 'tanggal' => '2026-12-01', 'status' => 'H']);
        Absensi::create(['user_id' => $userDisiplin->id, 'tanggal' => '2026-12-01', 'status' => 'H']);
        Absensi::create(['user_id' => $userIjin->id, 'tanggal' => '2026-12-01', 'status' => 'I']);

        $operators = DB::select("SELECT * from users where role ='operator'");
        $this->assertCount(1, $operators);

        $hadir = DB::select("SELECT user_id, users.name as name, count(user_id) as jumlah_hadir from absensi join users on absensi.user_id = users.id where status = 'H' group by user_id, users.name");
        $this->assertCount(2, $hadir);

        $tanpaTidakHadir = DB::select("SELECT users.name, users.id, users.role, users.nip, users.jabatan, users.unit_kerja, users.tanggal_lahir, users.tanggal_masuk from users where id not in (select user_id from absensi where status = 'I' or status = 'TK') order by name asc");
        $this->assertCount(2, $tanpaTidakHadir);

        $rekap = DB::select("SELECT users.name, users.id, COUNT(CASE WHEN absensi.status = 'H' THEN 1 END) as jumlah_hadir, COUNT(CASE WHEN absensi.status = 'I' THEN 1 END) as jumlah_ijin, COUNT(CASE WHEN absensi.status = 'TK' THEN 1 END) as jumlah_tidak_hadir FROM users LEFT JOIN absensi ON users.id = absensi.user_id GROUP BY users.name, users.id");
        $this->assertCount(3, $rekap);
    }

    public function test_all_pages_render_successfully(): void
    {
        $user = User::factory()->create(['role' => 'operator']);
        Absensi::create(['user_id' => $user->id, 'tanggal' => '2026-12-01', 'status' => 'H']);

        $urls = [
            '/',
            '/pegawai',
            '/pegawai?role=operator',
            "/pegawai/{$user->id}",
            '/absensi',
            '/absensi/rekap',
            '/absensi/rekap?tab=hadir',
            '/absensi/rekap?tab=tanpa-tidakhadir',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}
