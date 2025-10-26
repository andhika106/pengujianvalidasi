<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Permission\Role as PermissionRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory()
            ->create([
                'name' => 'Indah',
                'username' => 'indah', // ✅ tambahkan username
                'email' => 'indah19si@mahasiswa.pcr.ac.id',
                'password' => bcrypt('password'), // ✅ tambahkan password
            ])
            ->assignRole(PermissionRole::SUPER_ADMIN);

        \App\Models\User::factory()
            ->create([
                'name' => 'Pemilik Toko',
                'username' => 'pemilik', // ✅
                'email' => 'pemilik@tokosyfa.com',
                'password' => bcrypt('password'), // ✅
            ])
            ->assignRole(PermissionRole::PEMILIK_TOKO);

        \App\Models\User::factory()
            ->create([
                'name' => 'Karyawan',
                'username' => 'karyawan', // ✅
                'email' => 'karyawan@tokosyfa.com',
                'password' => bcrypt('password'), // ✅
            ])
            ->assignRole(PermissionRole::KARYAWAN);
    }
}
