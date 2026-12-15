<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\UsulanModel;
use Illuminate\Support\Facades\DB;

class UsulanController extends Controller
{
    public function index()
    {
        $usulan_dosen = [];
        $temp = DB::table('tb_usulan_dosen')
            ->leftJoin('tb_user', 'tb_user.id_user', '=', 'tb_usulan_dosen.id_user')
            ->orderBy('id_usulan_dosen')
            ->get();
        $dosen_nilai = DB::table("dosen_tugas")->where("id_dosen", session("id_user"))->get();

        $nilai_id = [];
        foreach ($dosen_nilai as $n) {
            $nilai_id[] = $n->id_nilai;
        }

        for ($i = 0; $i < count($temp); $i++) {
            $index = (string)array_search($temp[$i]->id_usulan_dosen, $nilai_id);
            if ($index == "") {
                $usulan_dosen[] = $temp[$i];
            }
        }
        return view('backend/pages/usulan_dosen/index', compact('usulan_dosen'));
    }

    public function create()
    {
        return view(
            'backend/pages/usulan_dosen/form',
            [
                'url' => 'usulan_dosen.store'
            ]
        );
    }

    public function store(Request $request, UsulanModel $usulan_dosen)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'judul_usulan_dosen' => 'required',
            'kategori_usulan_dosen' => 'required',
            'tema_usulan_dosen' => 'required',
            'deskripsi_usulan_dosen' => 'required',
            'latar_belakang_usulan_dosen' => 'required',
            'tujuan_penelitian_usulan_dosen' => 'required',
            'rumusan_masalah_usulan_dosen' => 'required',
            'metodologi_usulan_dosen' => 'required',
            'matakuliah_usulan_dosen' => 'required',
            'penelitian_usulan_dosen' => 'required'

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('usulan_dosen.create')
                ->withErrors($validator)
                ->withInput();
        } else {
            $usulan_dosen->id_user = $request->input('id_user');
            $usulan_dosen->judul_usulan_dosen = $request->input('judul_usulan_dosen');
            $usulan_dosen->kategori_usulan_dosen = $request->input('kategori_usulan_dosen');
            $usulan_dosen->tema_usulan_dosen = $request->input('tema_usulan_dosen');
            $usulan_dosen->deskripsi_usulan_dosen = $request->input('deskripsi_usulan_dosen');
            $usulan_dosen->latar_belakang_usulan_dosen = $request->input('latar_belakang_usulan_dosen');
            $usulan_dosen->tujuan_penelitian_usulan_dosen = $request->input('tujuan_penelitian_usulan_dosen');
            $usulan_dosen->rumusan_masalah_usulan_dosen = $request->input('rumusan_masalah_usulan_dosen');
            $usulan_dosen->metodologi_usulan_dosen = $request->input('metodologi_usulan_dosen');
            $usulan_dosen->matakuliah_usulan_dosen = $request->input('matakuliah_usulan_dosen');
            $usulan_dosen->penelitian_usulan_dosen = $request->input('penelitian_usulan_dosen');
            $usulan_dosen->save();

            // $id=$usulan_dosen->id_usulan_dosen;
            // DB::table('tb_kriteria_wp')->insert([
            //     'id_usulan_dosen'=>$id]);

            return redirect()
                ->route('usulan_dosen')
                ->with('message', 'Data Berhasil Disimpan');
        }
    }

    public function edit(UsulanModel $usulan_dosen)
    {

        return view(
            'backend/pages/usulan_dosen/form',
            compact('usulan_dosen')
        );
    }

    public function update(Request $request, UsulanModel $usulan_dosen)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'judul_usulan_dosen' => 'required',
            'kategori_usulan_dosen' => 'required',
            'tema_usulan_dosen' => 'required',
            'deskripsi_usulan_dosen' => 'required',
            'latar_belakang_usulan_dosen' => 'required',
            'tujuan_penelitian_usulan_dosen' => 'required',
            'rumusan_masalah_usulan_dosen' => 'required',
            'metodologi_usulan_dosen' => 'required',
            'matakuliah_usulan_dosen' => 'required',
            'penelitian_usulan_dosen' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('usulan_dosen.edit', $usulan_dosen->id_usulan_dosen)
                ->withErroes($validator)
                ->withInput();
        } else {
            $usulan_dosen->id_user = $request->input('id_user');
            $usulan_dosen->judul_usulan_dosen = $request->input('judul_usulan_dosen');
            $usulan_dosen->kategori_usulan_dosen = $request->input('kategori_usulan_dosen');
            $usulan_dosen->tema_usulan_dosen = $request->input('tema_usulan_dosen');
            $usulan_dosen->deskripsi_usulan_dosen = $request->input('deskripsi_usulan_dosen');
            $usulan_dosen->latar_belakang_usulan_dosen = $request->input('latar_belakang_usulan_dosen');
            $usulan_dosen->tujuan_penelitian_usulan_dosen = $request->input('tujuan_penelitian_usulan_dosen');
            $usulan_dosen->rumusan_masalah_usulan_dosen = $request->input('rumusan_masalah_usulan_dosen');
            $usulan_dosen->metodologi_usulan_dosen = $request->input('metodologi_usulan_dosen');
            $usulan_dosen->matakuliah_usulan_dosen = $request->input('matakuliah_usulan_dosen');
            $usulan_dosen->penelitian_usulan_dosen = $request->input('penelitian_usulan_dosen');
            $usulan_dosen->save();

            return redirect()
                ->route('usulan_dosen')
                ->with('message', 'Data Berhasil Diedit');
        }
    }

    public function destroy(UsulanModel $usulan_dosen)
    {
        $id = $usulan_dosen->id_usulan_dosen;
        DB::table('tb_kriteria_wp')->where('id_usulan_dosen', $id)->delete();
        $usulan_dosen->forceDelete();
        return redirect()
            ->route('usulan_dosen')
            ->with('message', 'Data Berhasil Dihapus');
    }
}
