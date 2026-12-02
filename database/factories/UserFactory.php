<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $jabatanList = ['Analis Kepegawaian', 'Pranata Komputer', 'Pengelola Data', 'Arsiparis', 'Staf Administrasi'];
        $unitKerjaList = ['Bidang Mutasi', 'Bidang Pengadaan', 'Bidang Pengembangan', 'Sekretariat', 'Bidang Pembinaan'];

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user',
            'nip' => fake()->unique()->numerify('19##########00##'),
            'jabatan' => fake()->randomElement($jabatanList),
            'unit_kerja' => fake()->randomElement($unitKerjaList),
            'tanggal_lahir' => fake()->dateTimeBetween('-55 years', '-22 years')->format('Y-m-d'),
            'tanggal_masuk' => fake()->dateTimeBetween('-20 years', '-1 year')->format('Y-m-d'),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
