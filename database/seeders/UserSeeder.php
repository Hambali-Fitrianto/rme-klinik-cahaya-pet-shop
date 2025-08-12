<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'admin',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'rajal',
                'username' => 'rajal',
                'email' => 'rajal@gmail.com',
                'password' => Hash::make('rajal'),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'ranap',
                'username' => 'ranap',
                'email' => 'ranap@gmail.com',
                'password' => Hash::make('ranap'),
                'remember_token' => Str::random(10),
            ],
        ];
        foreach ($users as $user) {
            $tambah = User::create($user);
            if ($user['username'] == 'admin') {
                $tambah->assignRole('ADMIN');
            } elseif ($user['username'] == 'rajal') {
                $tambah->assignRole('RAJAL');
            } elseif ($user['username'] == 'ranap') {
                $tambah->assignRole('RANAP');
            }
        }
    }
}
