<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            PermissionSeeder::class,
        ]);

        // //pake ini
        $roleAdmin = Role::create(['name' => 'ADMIN']);
        $roleAdmin->givePermissionTo('Pengguna-list');
        $roleAdmin->givePermissionTo('Pengguna-create');
        $roleAdmin->givePermissionTo('Pengguna-edit');
        $roleAdmin->givePermissionTo('Pengguna-delete');

        $roleAdmin->givePermissionTo('Data-Rawat-Inap');
        $roleAdmin->givePermissionTo('Data-Rawat-Jalan');
        $roleAdmin->givePermissionTo('Data-Master');

        $roleAdmin->givePermissionTo('Pengaturan-list');
        $roleAdmin->givePermissionTo('Pengaturan-create');

        $roleRanap = Role::create(['name' => 'RANAP']);
        $roleRanap->givePermissionTo('Data-Rawat-Inap');
        $roleRanap->givePermissionTo('Data-Rawat-Jalan');
        $roleRanap->givePermissionTo('Data-Master');

        $roleRajal = Role::create(['name' => 'RAJAL']);
        $roleRajal->givePermissionTo('Data-Rawat-Inap');
        $roleRajal->givePermissionTo('Data-Rawat-Jalan');

        $user = User::create([
            'name' => 'admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin'),
            'remember_token' => Str::random(10),
            'role_id' => 1
        ]);
        $user->assignRole($roleAdmin);
        $user = User::create([
            'name' => 'rajal',
            'username' => 'rajal',
            'email' => 'rajal@mail.com',
            'password' => Hash::make('rajal'),
            'remember_token' => Str::random(10),
            'role_id' => 2
        ]);
        $user->assignRole($roleRajal);
        $user = User::create([
            'name' => 'ranap',
            'username' => 'ranap',
            'email' => 'ranap@mail.com',
            'password' => Hash::make('ranap'),
            'remember_token' => Str::random(10),
            'role_id' => 3
        ]);
        $user->assignRole($roleRanap);
        // //pake ini end
    }
}
