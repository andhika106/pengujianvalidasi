<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Permission\Permission as PermissionConst;

class PermissionSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat semua permission.
     *
     * @return void
     */
    public function run(): void
    {
        // Hapus cache permission lama agar update langsung aktif
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            PermissionConst::LIHAT_DASHBOARD,

            PermissionConst::KELOLA_DATA_BARANG,

            PermissionConst::KELOLA_DATA_SUPPLIER,
            PermissionConst::BUAT_DATA_SUPPLIER,
            PermissionConst::LIHAT_DATA_SUPPLIER,
            PermissionConst::UBAH_DATA_SUPPLIER,
            PermissionConst::HAPUS_DATA_SUPPLIER,

            PermissionConst::KELOLA_DATA_TRANSAKSI_PEMBELIAN,
            PermissionConst::KELOLA_DATA_TRANSAKSI_PENJUALAN,

            PermissionConst::LIHAT_LAPORAN_TRANSAKSI,
        ];

        // Buat permission jika belum ada
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Reset cache permission setelah selesai
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
