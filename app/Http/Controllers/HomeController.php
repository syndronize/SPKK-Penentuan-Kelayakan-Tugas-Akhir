<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\UserModel;
use App\Models\TaModel;
use DB;

class HomeController extends Controller
{
    public function count()
    {
        // cari jumlah ta
        $jumlah_ta = DB::table('tb_kriteria_wp')
                        ->groupBy('tb_kriteria_wp.id_ta')
                        ->get();

        // dd($jumlah_ta);


        $count = DB::table('tb_user')->where('level_user','mahasiswa')->count();
        $countta = DB::table('tb_ta')->count();

        return view('backend/home',compact('count','countta'));
    }
}
