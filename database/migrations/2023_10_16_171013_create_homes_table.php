<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('homes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kos', 30);
            $table->string('slug', 30);
            $table->string('kabupaten_kota', 30);
            $table->text('alamat');
            $table->string('kategori');
            $table->string('sampul', 80)->nullable();
            $table->integer('harga');
            $table->integer('jumlah');
            $table->integer('tersedia');
            $table->integer('terisi');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homes');
    }
};
