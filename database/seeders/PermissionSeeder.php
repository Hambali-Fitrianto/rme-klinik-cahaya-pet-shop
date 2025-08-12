<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // reset cahced roles and permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $permissions = [
            'Pengguna-list',
            'Pengguna-create',
            'Pengguna-edit',
            'Pengguna-delete',
            'Pengaturan-list',
            'Pengaturan-create',
            'Pengaturan-edit',
            'Pengaturan-delete',
            'Data-Rawat-Inap',
            'Data-Rawat-Jalan',
            'Data-Master',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission]);
        }
    }
}
