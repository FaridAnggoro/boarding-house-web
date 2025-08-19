<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data

        $data = [
            [
                'role_id' => 1,
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 2,
                'nama' => 'Kusmiati',
                'email' => 'kusmiati@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 2,
                'nama' => 'Anis',
                'email' => 'anis@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 2,
                'nama' => 'Panorama',
                'email' => 'panorama@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 2,
                'nama' => 'Ardis',
                'email' => 'ardis@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 2,
                'nama' => 'Endang',
                'email' => 'endang@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Farid Anggoro',
                'email' => 'farid@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Stradivari',
                'email' => 'stradivari@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Irsyad',
                'email' => 'irsyad@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Imam',
                'email' => 'imam@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Fauzan',
                'email' => 'bijan@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Aris',
                'email' => 'Aris@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'Eko',
                'email' => 'eko@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'anhari',
                'email' => 'anhari@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'adit',
                'email' => 'adit@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'gustian',
                'email' => 'gustian@gmail.com',
                'password' => Hash::make('rahasia')
            ],
            [
                'role_id' => 3,
                'nama' => 'risky arya',
                'email' => 'riskyarya@gmail.com',
                'password' => Hash::make('rahasia')
            ],
        ];

        foreach ($data as $value) {
            User::insert([
                'role_id' => $value['role_id'],
                'nama' => $value['nama'],
                'email' => $value['email'],
                'password' => $value['password'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
