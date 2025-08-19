<?php

namespace Database\Seeders;

use App\Models\Home;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class HomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Home::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'user_id' => 2,
                'nama_kos' => 'Kos H Eko',
                'slug' => 'kos-h-eko',
                'kabupaten_kota' => 'Ciracas, Jakarta Timur',
                'alamat' => 'Jl. Tanah Merdeka Jl. Karya Jaya No.147, RT.12/RW.5, Susukan, Kec. Ciracas, Kota Jakarta Timur',
                'kategori' => 'Campuran',
                'harga' => 700000,
                'jumlah' => 31,
                'tersedia' => 31,
                'terisi' => 0,
            ],
            [
                'user_id' => 3,
                'nama_kos' => 'Kos Ibu Anis',
                'slug' => 'kos-ibu-anis',
                'kabupaten_kota' => 'Ciracas, Jakarta Timur',
                'alamat' => 'Jln madrasah no 39 RT 10 RW 05 Kp susukan Kel susukan Kec Ciracas Jakarta timur 13750',
                'kategori' => 'Perempuan',
                'harga' => 500000,
                'jumlah' => 9,
                'tersedia' => 9,
                'terisi' => 0,
            ],
            [
                'user_id' => 4,
                'nama_kos' => 'Kos Panorama',
                'slug' => 'kos-panorama',
                'kabupaten_kota' => 'Ciracas, Jakarta Timur',
                'alamat' => 'Jl. Tanah Merdeka No.29, RT.1/RW.5, Rambutan, jakarta',
                'kategori' => 'Perempuan',
                'harga' => 1300000,
                'jumlah' => 17,
                'tersedia' => 17,
                'terisi' => 0,
            ],
            [
                'user_id' => 5,
                'nama_kos' => 'Kos Pak H Sonny',
                'slug' => 'kos-h-sonny',
                'kabupaten_kota' => 'Ciracas, Jakarta Timur',
                'alamat' => 'Jl. H. Zen Sarmili No.51, RT.9/RW.2, Rambutan, Kec. Ciracas, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13830',
                'kategori' => 'Laki-Laki',
                'harga' => 1200000,
                'jumlah' => 10,
                'tersedia' => 10,
                'terisi' => 0,
            ],
            [
                'user_id' => 6,
                'nama_kos' => 'Kos Kaka',
                'slug' => 'kos-kaka',
                'kabupaten_kota' => 'Ciracas, Jakarta Timur',
                'alamat' => 'Jalan gebras no 70 RT 11,RW 05 KP SUSUKAN KEL susukan Kec Ciracas Jakarta timur',
                'kategori' => 'Perempuan',
                'harga' => 500000,
                'jumlah' => 9,
                'tersedia' => 9,
                'terisi' => 0,
            ],
        ];

        foreach ($data as $value) {
            Home::insert([
                'user_id' => $value['user_id'],
                'nama_kos' => $value['nama_kos'],
                'slug' => $value['slug'],
                'kabupaten_kota' => $value['kabupaten_kota'],
                'alamat' => $value['alamat'],
                'kategori' => $value['kategori'],
                'harga' => $value['harga'],
                'jumlah' => $value['jumlah'],
                'tersedia' => $value['tersedia'],
                'terisi' => $value['terisi'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
