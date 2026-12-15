<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\TaModel;
use Illuminate\Support\Facades\DB;

class TaController extends Controller
{
    public function index()
    {
        // dd(session());
        $ta = [];
        if(session('level_user')=='mahasiswa'){
            $temp = DB::table('tb_ta')
            ->leftJoin('tb_user', 'tb_user.id_user', '=', 'tb_ta.id_user')
            ->orderBy('id_ta')
            ->get();
        }elseif(session('level_user')=='dosen'|| session('level_user')=='dosen_kbk'){

            $temp = DB::table('tb_ta')
            ->leftJoin('tb_user', 'tb_user.id_user', '=', 'tb_ta.id_user')
            ->where('kategori_ta',session('kategori_dosen_user'))
            ->orderBy('id_ta')
            ->get();
        }elseif(session('level_user')=='admin'){
            $temp = DB::table('tb_ta')
            ->leftJoin('tb_user', 'tb_user.id_user', '=', 'tb_ta.id_user')
            ->orderBy('id_ta')
            ->get();
        }
        $dosen_nilai = DB::table("dosen_tugas")->where("id_dosen", session("id_user"))->get();

        $nilai_id = [];
        foreach ($dosen_nilai as $n) {
            $nilai_id[] = $n->id_nilai;
        }

        for ($i = 0; $i < count($temp); $i++) {
            $index = (string)array_search($temp[$i]->id_ta, $nilai_id);
            if ($index == "") {
                $ta[] = $temp[$i];
            }
        }
        return view('backend/pages/ta/index', compact('ta'));
    }

    public function create()
    {
        return view(
            'backend/pages/ta/form',
            [
                'url' => 'ta.store'
            ]
        );
    }

    public function store(Request $request, TaModel $ta)
    {
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'judul_ta' => 'required',
            'kategori_ta' => 'required',
            'tema_ta' => 'required',
            'deskripsi_ta' => 'required',
            'latar_belakang_ta' => 'required',
            'tujuan_penelitian_ta' => 'required',
            'rumusan_masalah_ta' => 'required',
            'metodologi_ta' => 'required',
            'matakuliah_ta' => 'required',
            'penelitian_ta' => 'required',
            'ip1_ta' => 'required',
            'ip2_ta' => 'required',
            'ip3_ta' => 'required',
            'ip4_ta' => 'required',
            'ip5_ta' => 'required',
            'ip6_ta' => 'required',
            'ip7_ta' => 'required'

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('ta.create')
                ->withErrors($validator)
                ->withInput();
        } else {
            $ta->id_user = $request->input('id_user');
            $ta->judul_ta = $request->input('judul_ta');
            $ta->kategori_ta = $request->input('kategori_ta');
            $ta->tema_ta = $request->input('tema_ta');
            $ta->deskripsi_ta = $request->input('deskripsi_ta');
            $ta->latar_belakang_ta = $request->input('latar_belakang_ta');
            $ta->tujuan_penelitian_ta = $request->input('tujuan_penelitian_ta');
            $ta->rumusan_masalah_ta = $request->input('rumusan_masalah_ta');
            $ta->metodologi_ta = $request->input('metodologi_ta');
            $ta->matakuliah_ta = $request->input('matakuliah_ta');
            $ta->penelitian_ta = $request->input('penelitian_ta');

            $ta->ip1_ta = $request->input('ip1_ta');
            $ta->ip2_ta = $request->input('ip2_ta');
            $ta->ip3_ta = $request->input('ip3_ta');
            $ta->ip4_ta = $request->input('ip4_ta');
            $ta->ip5_ta = $request->input('ip5_ta');
            $ta->ip6_ta = $request->input('ip6_ta');
            $ta->ip7_ta = $request->input('ip7_ta');

            $ta1 = $request->input('ip1_ta');
            $ta2 = $request->input('ip2_ta');
            $ta3 = $request->input('ip3_ta');
            $ta4 = $request->input('ip4_ta');
            $ta5 = $request->input('ip5_ta');
            $ta6 = $request->input('ip6_ta');
            $ta7 = $request->input('ip7_ta');

            $iprata = ($ta1 + $ta2 + $ta3 + $ta4 + $ta5 + $ta6 + $ta7) / 7;
            $ta->ip_rata_ta = $iprata;
            $ta->save();

            // $id=$ta->id_ta;
            // DB::table('tb_kriteria_wp')->insert([
            //     'id_ta'=>$id]);

            return redirect()
                ->route('ta')
                ->with('message', 'Data Berhasil Disimpan');
        }
    }

    public function edit(TaModel $ta)
    {

        return view(
            'backend/pages/ta/form',
            compact('ta')
        );
    }

    public function update(Request $request, TaModel $ta)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'judul_ta' => 'required',
            'kategori_ta' => 'required',
            'tema_ta' => 'required',
            'deskripsi_ta' => 'required',
            'latar_belakang_ta' => 'required',
            'tujuan_penelitian_ta' => 'required',
            'rumusan_masalah_ta' => 'required',
            'metodologi_ta' => 'required',
            'matakuliah_ta' => 'required',
            'penelitian_ta' => 'required',
            'ip1_ta' => 'required',
            'ip2_ta' => 'required',
            'ip3_ta' => 'required',
            'ip4_ta' => 'required',
            'ip5_ta' => 'required',
            'ip6_ta' => 'required',
            'ip7_ta' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('ta.edit', $ta->id_ta)
                ->withErroes($validator)
                ->withInput();
        } else {
            $ta->id_user = $request->input('id_user');
            $ta->judul_ta = $request->input('judul_ta');
            $ta->kategori_ta = $request->input('kategori_ta');
            $ta->tema_ta = $request->input('tema_ta');
            $ta->deskripsi_ta = $request->input('deskripsi_ta');
            $ta->latar_belakang_ta = $request->input('latar_belakang_ta');
            $ta->tujuan_penelitian_ta = $request->input('tujuan_penelitian_ta');
            $ta->rumusan_masalah_ta = $request->input('rumusan_masalah_ta');
            $ta->metodologi_ta = $request->input('metodologi_ta');
            $ta->matakuliah_ta = $request->input('matakuliah_ta');
            $ta->penelitian_ta = $request->input('penelitian_ta');

            $ta->ip1_ta = $request->input('ip1_ta');
            $ta->ip2_ta = $request->input('ip2_ta');
            $ta->ip3_ta = $request->input('ip3_ta');
            $ta->ip4_ta = $request->input('ip4_ta');
            $ta->ip5_ta = $request->input('ip5_ta');
            $ta->ip6_ta = $request->input('ip6_ta');
            $ta->ip7_ta = $request->input('ip7_ta');

            $ta1 = $request->input('ip1_ta');
            $ta2 = $request->input('ip2_ta');
            $ta3 = $request->input('ip3_ta');
            $ta4 = $request->input('ip4_ta');
            $ta5 = $request->input('ip5_ta');
            $ta6 = $request->input('ip6_ta');
            $ta7 = $request->input('ip7_ta');

            $iprata = ($ta1 + $ta2 + $ta3 + $ta4 + $ta5 + $ta6 + $ta7) / 7;
            $ta->ip_rata_ta = $iprata;

            $ta->save();

            return redirect()
                ->route('ta')
                ->with('message', 'Data Berhasil Diedit');
        }
    }

    public function destroy(TaModel $ta)
    {
        $id = $ta->id_ta;
        DB::table('tb_kriteria_wp')->where('id_ta', $id)->delete();
        $ta->forceDelete();
        return redirect()
            ->route('ta')
            ->with('message', 'Data Berhasil Dihapus');
    }
}
