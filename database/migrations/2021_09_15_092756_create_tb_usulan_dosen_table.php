<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTbUsulanDosenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_usulan_dosen', function (Blueprint $table) {
            $table->id('id_usulan_dosen');
            $table->integer('id_ta')->nullable();
            $table->integer('id_user');
            $table->string('judul_usulan_dosen')->nullable();
            $table->text('tema_usulan_dosen')->nullable();
            $table->text('deskripsi_usulan_dosen')->nullable();
            $table->text('latar_belakang_usulan_dosen')->nullable();
            $table->text('tujuan_penelitian_usulan_dosen')->nullable();
            $table->text('rumusan_masalah_usulan_dosen')->nullable();
            $table->text('metodologi_usulan_dosen')->nullable();
            $table->text('matakuliah_usulan_dosen')->nullable();
            $table->text('penelitian_usulan_dosen')->nullable();
            $table->enum('kategori_usulan_dosen', ['Artificial Intellegence', 'Networking', 'IT Support', 'Programming', 'Information System & Software Engineering'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_usulan_dosen');
    }
}
