<?php

namespace Database\Seeders;

use App\Models\Bedroom;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class BedroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Bedroom::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamartidur' => 'Kasur'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamartidur' => 'Lemari'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamartidur' => 'Jendela'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamartidur' => 'AC'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamartidur' => 'Bantal'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamartidur' => 'Kasur'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamartidur' => 'Lemari'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamartidur' => 'Jendela'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamartidur' => 'Kipas Angin'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamartidur' => 'Bantal'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamartidur' => 'Kasur',
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamartidur' => 'Stop Kontak',
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamartidur' => 'Jendela',
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamartidur' => 'AC',
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamartidur' => 'Bantal',
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamartidur' => 'Kasur'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamartidur' => 'Lemari'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamartidur' => 'Jendela'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamartidur' => 'Kipas Angin'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamartidur' => 'Bantal'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamartidur' => 'Kasur'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamartidur' => 'Stop Kontak'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamartidur' => 'Jendela'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamartidur' => 'Kipas Angin'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamartidur' => 'Bantal'
            ],
        ];

        foreach ($data as $value) {
            Bedroom::insert([
                'user_id' => $value['user_id'],
                'home_id' => $value['home_id'],
                'fasilitas_kamartidur' => $value['fasilitas_kamartidur'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
