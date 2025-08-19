<?php

namespace Database\Seeders;

use App\Models\Bathroom;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class BathroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Bathroom::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamarmandi' => 'Kamar Mandi Dalam'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamarmandi' => 'Kloset Jongkok'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamarmandi' => 'Gayung'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamarmandi' => 'Ember'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'fasilitas_kamarmandi' => 'Keran'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamarmandi' => 'Kamar Mandi Dalam'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamarmandi' => 'Kloset Jongkok'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamarmandi' => 'Gayung'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamarmandi' => 'Ember'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'fasilitas_kamarmandi' => 'Keran'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamarmandi' => 'Kamar Mandi Dalam'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamarmandi' => 'Kloset Jongkok'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamarmandi' => 'Gayung'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamarmandi' => 'Ember'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'fasilitas_kamarmandi' => 'Keran'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamarmandi' => 'Kamar Mandi Dalam'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamarmandi' => 'Kloset Jongkok'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamarmandi' => 'Gayung'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamarmandi' => 'Ember'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'fasilitas_kamarmandi' => 'Keran'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamarmandi' => 'Kamar Mandi Dalam'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamarmandi' => 'Kloset Jongkok'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamarmandi' => 'Gayung'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamarmandi' => 'Ember'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'fasilitas_kamarmandi' => 'Keran'
            ],
        ];

        foreach ($data as $value) {
            Bathroom::insert([
                'user_id' => $value['user_id'],
                'home_id' => $value['home_id'],
                'fasilitas_kamarmandi' => $value['fasilitas_kamarmandi'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
