<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin BKD',
            'email' => 'admin@bkdtest.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'jabatan' => 'Administrator Sistem',
            'unit_kerja' => 'Sekretariat',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            User::factory()->create([
                'name' => "Operator {$i}",
                'email' => "operator{$i}@bkdtest.com",
                'password' => Hash::make('operator123'),
                'role' => 'operator',
                'jabatan' => 'Operator Kepegawaian',
                'is_active' => true,
            ]);
        }

        for ($i = 1; $i <= 20; $i++) {
            User::factory()->create([
                'email' => "user{$i}@bkdtest.com",
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
            ]);
        }
    }
}
