<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\KriteriaModel;
use App\Models\TaModel;
use App\Models\UserModel;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {

        $kriteria = DB::table('tb_kriteria_wp')
            ->leftJoin('tb_user', 'tb_user.id_user', '=', 'tb_kriteria_wp.id_user')
            ->leftJoin('tb_ta', 'tb_ta.id_ta', '=', 'tb_kriteria_wp.id_ta')
            ->leftJoin('tb_usulan_dosen', 'tb_usulan_dosen.id_usulan_dosen', '=', 'tb_kriteria_wp.id_usulan_dosen')
            ->select('tb_kriteria_wp.*', 'tb_user.nama_user', 'tb_ta.judul_ta', 'tb_usulan_dosen.judul_usulan_dosen')
            ->orderBy('id_kriteria')
            ->get();

        foreach ($kriteria as $no => $row) {
            //SAW
            // Pembobotan
            $c1 = 0.25;
            $c2 = 0.45;
            $c3 = 0.15;
            $c4 = 0.05;
            $c5 = 0.1;

            // // Penilaian
            // cek dulu apakah id_ta sama dengan nilai max dari id_ta

            $maxc1 = DB::table('tb_kriteria_wp')
                // ->where('id_ta', $row->id_ta)
                ->where('id_user', $row->id_user)
                ->max('originalitas_kriteria');

            // var_dump($row->id_ta, $maxc1);

            $maxc2 = DB::table('tb_kriteria_wp')
                ->where('id_user', $row->id_user)
                ->max('sasaran_kriteria');

            $maxc3 = DB::table('tb_kriteria_wp')
                ->where('id_user', $row->id_user)
                ->max('metodologi_kriteria');

            $minc4 = DB::table('tb_kriteria_wp')
                ->where('id_user', $row->id_user)
                ->min('kemiripan_kriteria');

            $maxc5 = DB::table('tb_kriteria_wp')
                ->where('id_user', $row->id_user)
                ->max('ip_rata_kriteria');
                // dd($maxc1, $row->id_user);

            $nilaic1_saw = ($row->originalitas_kriteria != null ? $row->originalitas_kriteria / $maxc1 : 0);
            $nilaic2_saw = ($row->sasaran_kriteria != null ? $row->sasaran_kriteria / $maxc2 : 0);
            $nilaic3_saw = ($row->metodologi_kriteria != null ? $row->metodologi_kriteria / $maxc3 : 0);
            $nilaic4_saw = ($row->kemiripan_kriteria != null ? $minc4 / $row->kemiripan_kriteria : 0);
            $nilaic5_saw = ($row->ip_rata_kriteria != null ? $row->ip_rata_kriteria / $maxc5 : 0);
            // $nilai=([$nilaic1,$nilaic2,$nilaic3,$nilaic4,$nilaic5]);
            // dd($nilai);

            $nilaiakhir_saw = ($nilaic1_saw * $c1) + ($nilaic2_saw * $c2) + ($nilaic3_saw * $c3) + ($nilaic4_saw * $c4) + ($nilaic5_saw * $c5);
            // dd($nilaiakhir_saw);

            // WP
            $bobotc1 = $c1 / ($c1 + $c2 + $c3 + $c4 + $c5);
            $bobotc2 = $c2 / ($c1 + $c2 + $c3 + $c4 + $c5);
            $bobotc3 = $c3 / ($c1 + $c2 + $c3 + $c4 + $c5);
            $bobotc4 = - ($c4) / ($c1 + $c2 + $c3 + $c4 + $c5);
            $bobotc5 = $c5 / ($c1 + $c2 + $c3 + $c4 + $c5);
            // dd($bobotc1,$bobotc2,$bobotc3,$bobotc4,$bobotc5);

            //Cn ^ Nn
            $s1 = ($row->originalitas_kriteria != null ? pow($row->originalitas_kriteria, $bobotc1) : 0);
            $s2 = ($row->sasaran_kriteria != null ? pow($row->sasaran_kriteria, $bobotc2) : 0);
            $s3 = ($row->metodologi_kriteria != null ? pow($row->metodologi_kriteria, $bobotc3) : 0);
            $s4 = ($row->kemiripan_kriteria != null ? pow($row->kemiripan_kriteria, $bobotc4) : 0);
            $s5 = ($row->ip_rata_kriteria != null ? pow($row->ip_rata_kriteria, $bobotc5) : 0);
            // dd($s1);

            //Sn
            $nilaiakhir_wp = ($s1 * $s2 * $s3 * $s4 * $s5);

            // dd($nilaiakhir_wp);
            $syarat1_wp = DB::table('tb_kriteria_wp')
            ->where('id_kriteria',$row->id_kriteria)
            ->select('nilai_final_kriteria_wp')->first();
            // dd($syarat1_wp);

            $syarat2_wp = DB::table('tb_kriteria_wp')
            ->where('id_kriteria',$row->id_kriteria)
            ->select('pre_final_wp')->first();

            $sum_wp = DB::table('tb_kriteria_wp')
            ->where('id_user',$row->id_user)
            ->sum('nilai_final_kriteria_wp');
            

            $final_wp = $syarat1_wp->nilai_final_kriteria_wp/$syarat2_wp->pre_final_wp;

            $save = DB::table('tb_kriteria_wp')->where('id_kriteria', $row->id_kriteria)
            ->update([
                'nilai_final_kriteria_wp' => $nilaiakhir_wp,
                'nilai_final_kriteria_saw' => $nilaiakhir_saw,
                'pre_final_wp' => $sum_wp,
                'final_wp' => $final_wp


            ]);

        }
        return view('backend/pages/kriteria/index', compact('kriteria'));
    }

    public function create($id)
    {
        // dd($id);
        $ta = DB::table('tb_ta')
            ->where('id_ta', '=', $id)
            ->first();
        $ip_rata = DB::table('tb_ta')
            ->where('id_ta', $id)
            ->first();
        // dd($ip_rata);
        return view(
            'backend/pages/kriteria/form',
            [
                'url' => 'kriteria.store',
                'ta' => $ta,
                'id_ta' => $id,
                'ip_rata_ta' => $ip_rata
            ]
        );
    }

    public function store(Request $request, KriteriaModel $kriteria)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'id_ta' => 'required',
            'originalitas_kriteria' => 'required|numeric|min:0|max:100',
            'sasaran_kriteria' => 'required|numeric|min:0|max:100',
            'metodologi_kriteria' => 'required|numeric|min:0|max:100',
            'kemiripan_kriteria' => 'required|numeric|min:0|max:100',
            'ip_rata_kriteria' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('kriteria.create', $request->id_ta)
                ->withErrors($validator)
                ->withInput();
        } else {

            DB::table("dosen_tugas")->insert([
                "id_dosen" => $request->id_user,
                "id_nilai" => $request->id_ta,
            ]);

            $kriteria->id_user = $request->input('id_user');
            $kriteria->id_ta = $request->input('id_ta');
            $kriteria->originalitas_kriteria = $request->input('originalitas_kriteria');
            $kriteria->sasaran_kriteria = $request->input('sasaran_kriteria');
            $kriteria->metodologi_kriteria = $request->input('metodologi_kriteria');
            $kriteria->kemiripan_kriteria = $request->input('kemiripan_kriteria');
            $kriteria->ip_rata_kriteria = $request->input('ip_rata_kriteria');
            $kriteria->komentar_kriteria = $request->input('komentar_kriteria');
            $kriteria->save();

            return redirect()
                ->route('kriteria')
                ->with('message', 'Data Berhasil Disimpan');
        }
    }

    public function edit(KriteriaModel $kriteria)
    {
        // dd($kriteria);
        $ta = DB::table('tb_ta')
            ->where('id_ta', '=', $kriteria->id_ta)
            ->first();
        return view(
            'backend/pages/kriteria/form',
            compact('kriteria', 'ta')
        );
    }

    public function update(Request $request, KriteriaModel $kriteria)
    {
        $validator = Validator::make($request->all(), [
            'id_user' => 'required',
            'id_ta' => 'required',
            'originalitas_kriteria' => 'required|numeric|min:0|max:100',
            'sasaran_kriteria' => 'required|numeric|min:0|max:100',
            'metodologi_kriteria' => 'required|numeric|min:0|max:100',
            'kemiripan_kriteria' => 'required|numeric|min:0|max:100',
            'ip_rata_kriteria' => 'required',
            // 'nilai_final_kriteria'=>'required'
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('kriteria.edit')
                ->withErroes($validator)
                ->withInput();
        } else {
            $kriteria->id_user = $request->input('id_user');
            $kriteria->id_ta = $request->input('id_ta');
            $kriteria->originalitas_kriteria = $request->input('originalitas_kriteria');
            $kriteria->sasaran_kriteria = $request->input('sasaran_kriteria');
            $kriteria->metodologi_kriteria = $request->input('metodologi_kriteria');
            $kriteria->kemiripan_kriteria = $request->input('kemiripan_kriteria');
            $kriteria->ip_rata_kriteria = $request->input('ip_rata_kriteria');
            $kriteria->komentar_kriteria = $request->input('komentar_kriteria');
            // $kriteria->nilai_final_kriteria = $request->input('nilai_final_kriteria');
            $kriteria->save();

            return redirect()
                ->route('kriteria')
                ->with('message', 'Data Berhasil Diedit');
        }
    }

    public function destroy(KriteriaModel $kriteria)
    {
        $kriteria->forceDelete();
        return redirect()
            ->route('kriteria')
            ->with('message', 'Data Berhasil Dihapus');
    }
}
