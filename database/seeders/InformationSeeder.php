<?php

namespace Database\Seeders;

use App\Models\Info;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class InformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Info::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'title' => 'Daftar',
                'keterangan' => 'Silahkan daftar terlebih dahulu sebagai pencari kos',
            ],
            [
                'title' => 'Masuk',
                'keterangan' => 'Silahkan masuk menggunakan email dan password yang telah didaftarkan',
            ],
            [
                'title' => 'Lihat Kos',
                'keterangan' => 'Selanjutnya silahkan lihat data kos yang tersedia',
            ],
            [
                'title' => 'Pilih & Pesan Kos',
                'keterangan' => 'Silahkan pilih dan pesan kos sesuai kriteria',
            ],
        ];

        foreach ($data as $value) {
            Info::insert([
                'title' => $value['title'],
                'keterangan' => $value['keterangan'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
