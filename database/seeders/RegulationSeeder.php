<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RegulationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Regulation::truncate();
        Schema::enableForeignKeyConstraints();

        // Menambahkan Multiple data
        $data = [
            [
                'user_id' => 2,
                'home_id' => 1,
                'peraturan' => 'Tamu menginap dikenakan biaya'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'peraturan' => 'Tipe ini bisa diisi maks. 2 orang/ kamar'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'peraturan' => 'Tidak untuk pasutri'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'peraturan' => 'Tidak boleh bawa anak'
            ],
            [
                'user_id' => 2,
                'home_id' => 1,
                'peraturan' => 'Khusus Mahasiswa / Pekerja'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'peraturan' => 'Tamu laki-laki tidak diperbolehkan masuk'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'peraturan' => 'Tidak diperbolehkan pulang malam'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'peraturan' => 'Apabila ingin pulang malam harus izin kepada pemilik kos'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'peraturan' => 'Khusus Mahasiswa / Pekerja'
            ],
            [
                'user_id' => 3,
                'home_id' => 2,
                'peraturan' => 'Tipe ini bisa diisi maks. 2 orang/ kamar'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'peraturan' => 'Tamu laki-laki tidak diperbolehkan masuk'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'peraturan' => 'Khusus Mahasiswa / Pekerja'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'peraturan' => 'Tipe ini bisa diisi maks. 2 orang/ kamar'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'peraturan' => 'Tidak diperbolehkan pulang malam'
            ],
            [
                'user_id' => 4,
                'home_id' => 3,
                'peraturan' => 'Tidak untuk pasutri'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'peraturan' => 'Tamu Wajib Lapor'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'peraturan' => 'Khusus Mahasiswa / Pekerja'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'peraturan' => 'Tipe ini bisa diisi maks. 2 orang/ kamar'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'peraturan' => 'Jam Malam Sekitar 21.00 WIB'
            ],
            [
                'user_id' => 5,
                'home_id' => 4,
                'peraturan' => 'Tidak untuk pasutri'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'peraturan' => 'Tamu laki-laki tidak diperbolehkan masuk'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'peraturan' => 'Khusus Mahasiswa / Pekerja'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'peraturan' => 'Tipe ini bisa diisi maks. 2 orang/ kamar'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'peraturan' => 'Tidak diperbolehkan pulang malam'
            ],
            [
                'user_id' => 6,
                'home_id' => 5,
                'peraturan' => 'Apabila ingin pulang malam harus izin kepada pemilik kos'
            ],
        ];

        foreach ($data as $value) {
            Regulation::insert([
                'user_id' => $value['user_id'],
                'home_id' => $value['home_id'],
                'peraturan' => $value['peraturan'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
