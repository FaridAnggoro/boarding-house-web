<?php

namespace Database\Seeders;

use App\Models\News;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class NewspaperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        News::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'tanggal' => Carbon::now(),
                'judul' => 'Panduan dan Strategi Sukses Peluang Bisnis Kos-Kosan - Kos-kosan',
                'slug' => 'panduan-dan-strategi-sukses-peluang-bisnis-kos-kosan-kos-kosan',
                'deskripsi' => 'Panduan dan Strategi Sukses Peluang Bisnis Kos-Kosan - Kos-kosan (atau disingkat kos) adalah bentuk akomodasi yang menyediakan kamar atau unit kecil untuk disewakan kepada individu atau penyewa dalam jangka waktu tertentu. Biasanya, kos-kosan banyak ditemui di daerah perkotaan, terutama di dekat kampus universitas atau pusat keramaian kota.'
            ],
            [
                'tanggal' => Carbon::now(),
                'judul' => 'Tips Menjaga Kesehatan Agar Terhindar Dari Penyakit Untuk Anak Kos',
                'slug' => 'tips-menjaga-kesehatan-agar-terhindar-dari-penyakit-untuk-anak-kos',
                'deskripsi' => 'Kesehatan adalah salah satu aset paling berharga yang dimiliki oleh setiap individu. Tanpa kesehatan yang baik, semua hal lain dalam hidup menjadi lebih sulit dicapai. Inilah mengapa menjaga kesehatan merupakan prioritas utama yang tidak boleh diabaikan.'
            ],
        ];

        foreach ($data as $value) {
            News::insert([
                'tanggal' => $value['tanggal'],
                'judul' => $value['judul'],
                'slug' => $value['slug'],
                'deskripsi' => $value['deskripsi'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
