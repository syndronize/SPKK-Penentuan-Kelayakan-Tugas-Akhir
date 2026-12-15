<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsulanModel extends Model
{
    public $timestamps =  false;
    protected $table = "tb_usulan_dosen";
    protected $primaryKey = "id_usulan_dosen";
    protected $fillable = [
        'id_user',
        'judul_usulan_dosen',
        'tema_usulan_dosen',
        'deskripsi_usulan_dosen',
        'latar_belakang_usulan_dosen',
        'tujuan_penelitian_usulan_dosen',
        'rumusan_masalah_usulan_dosen',
        'metodologi_usulan_dosen',
        'matakuliah_usulan_dosen',
        'penelitian_usulan_dosen',
        'kategori_usulan_dosen'
    ];
}
