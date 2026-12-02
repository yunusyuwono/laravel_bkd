<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('users_pegawai');

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->after('password');
            $table->string('nip', 30)->unique()->nullable()->after('role');
            $table->string('jabatan', 100)->nullable()->after('nip');
            $table->string('unit_kerja', 100)->nullable()->after('jabatan');
            $table->date('tanggal_lahir')->nullable()->after('unit_kerja');
            $table->date('tanggal_masuk')->nullable()->after('tanggal_lahir');
            $table->timestamp('last_login')->nullable()->after('tanggal_masuk');
            $table->boolean('is_active')->default(true)->after('last_login');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'nip',
                'jabatan',
                'unit_kerja',
                'tanggal_lahir',
                'tanggal_masuk',
                'last_login',
                'is_active',
            ]);
        });
    }
};
