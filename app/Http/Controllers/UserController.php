<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\UserModel;
use session;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->rules = [
            'username_user' => 'required|regex:/(^[A-Za-z0-9 ]+$)+/',
            'password_user' => 'required|regex:/(^[A-Za-z0-9 ]+$)+/'
        ];
    }

    public function indexExt()
    {
        if (session('id_user') != null) {
            // dd(session('level_user'));
            $count = DB::table('tb_user')->where('level_user', 'mahasiswa')->count();
            $countta = DB::table('tb_ta')->count();

            //SAW - BORDA
            // nama_Ta
            $nama_dosen = DB::table('tb_kriteria_wp')
                ->select('tb_kriteria_wp.id_user', 'tb_user.nama_user')
                ->join('tb_user', 'tb_kriteria_wp.id_user', 'tb_user.id_user')
                ->groupBy('tb_kriteria_wp.id_user')
                ->get();
            // dd($nama_dosen);

            // lakukan looping untuk cari rangking masing2 ta dari per dosen

            foreach ($nama_dosen as $no => $dosen) {
                $rangking1[] = DB::table('tb_kriteria_wp')
                    ->select('tb_user.nama_user', 'tb_ta.judul_ta', 'tb_kriteria_wp.nilai_final_kriteria_saw')
                    ->join('tb_user', 'tb_kriteria_wp.id_user', 'tb_user.id_user')
                    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
                    ->orderBy('tb_kriteria_wp.nilai_final_kriteria_saw', 'ASC')
                    ->where('tb_kriteria_wp.id_user', $dosen->id_user)
                    ->get();

                // dd($rangking1);

                $rangking = DB::table('tb_kriteria_wp')
                    ->select('tb_kriteria_wp.id_kriteria', 'tb_user.id_user', 'tb_user.nama_user', 'tb_ta.id_ta', 'tb_ta.judul_ta', 'tb_kriteria_wp.nilai_final_kriteria_saw')
                    ->join('tb_user', 'tb_kriteria_wp.id_user', 'tb_user.id_user')
                    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
                    ->orderBy('tb_kriteria_wp.nilai_final_kriteria_saw', 'ASC')
                    ->where('tb_kriteria_wp.id_user', $dosen->id_user)
                    ->get();
                    // dd($rangking);

                    for ($i = count($rangking) - 1; $i >= 0; $i--) {
                        $data = DB::table('tb_kriteria_wp')
                            ->where('tb_kriteria_wp.id_kriteria', $rangking[$i]->id_kriteria)
                            ->update([
                                'nilai_dosen_sementara_kriteria' => $rangking[$i]->nilai_final_kriteria_saw * ($i + 1),
                            ]);

                                }

                            }

            //WP - Borda
            foreach ($nama_dosen as $no => $dosen) {
                $rangking1wp[] = DB::table('tb_kriteria_wp')
                    ->select('tb_user.nama_user', 'tb_ta.judul_ta', 'tb_kriteria_wp.final_wp')
                    ->join('tb_user', 'tb_kriteria_wp.id_user', 'tb_user.id_user')
                    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
                    ->orderBy('tb_kriteria_wp.final_wp', 'ASC')
                    ->where('tb_kriteria_wp.id_user', $dosen->id_user)
                    ->get();
                // dd($rangking1wp);
                $rangkingwp = DB::table('tb_kriteria_wp')
                    ->select('tb_kriteria_wp.id_kriteria', 'tb_user.id_user', 'tb_user.nama_user', 'tb_ta.id_ta', 'tb_ta.judul_ta', 'tb_kriteria_wp.final_wp')
                    ->join('tb_user', 'tb_kriteria_wp.id_user', 'tb_user.id_user')
                    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
                    ->orderBy('tb_kriteria_wp.final_wp', 'ASC')
                    ->where('tb_kriteria_wp.id_user', $dosen->id_user)
                    ->get();
                // dd($rangkingwp,$rangking1wp);
                for ($i = count($rangkingwp) - 1; $i >= 0; $i--) {
                    $data = DB::table('tb_kriteria_wp')
                        ->where('tb_kriteria_wp.id_kriteria', $rangkingwp[$i]->id_kriteria)
                        ->update([
                            'nilai_dosen_sementara_kriteria_wp' => $rangkingwp[$i]->final_wp * ($i + 1),
                        ]);
                                // dd($datawp[]);
                        }
                    }

    $datata = DB::table('tb_kriteria_wp')
    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
    ->join('tb_user', 'tb_ta.id_user', 'tb_user.id_user')
    // ->select('tb_ta.id_ta','tb_user.username_user', 'tb_user.nama_user', 'tb_ta.judul_ta','nilai_final_kriteria_saw','final_wp')
    ->select('tb_ta.id_ta','tb_user.username_user', 'tb_user.nama_user', 'tb_ta.judul_ta', DB::raw('SUM(tb_kriteria_wp.nilai_dosen_sementara_kriteria) as nilai_dosen_sementara_kriteria'), DB::raw('SUM(tb_kriteria_wp.nilai_dosen_sementara_kriteria_wp) as nilai_dosen_sementara_kriteria_wp'))
    ->orderBy('tb_kriteria_wp.id_ta', 'ASC')
    ->groupBy('tb_kriteria_wp.id_ta')
    ->get();
            // dd($datata);


            return view('backend/home', compact('count', 'countta', 'datata',))->with('message', 'Selamat Datang');

            // return view('backend/home')->with('message','Selamat Datang');
        } else {
            return view('backend/auth/index');
        }
    }

    public function aksilogin(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules);
        if ($validator->fails()) {
            return back()->with('message', 'Silahkan Login Kembali');
        } else {
            $username_user = $request->username_user;
            $password_user = $request->password_user;

            $cek = DB::table('tb_user')->where('username_user', $username_user)->where('password_user', $password_user)->where('verified_user', '=', "Verified")->first();
            // dd($cek);
            if ($cek == TRUE) {
                $request->session()->put("id_user", $cek->id_user);
                $request->session()->put("nama_user", $cek->nama_user);
                $request->session()->put("level_user", $cek->level_user);
                $request->session()->put("verified_user", $cek->verified_user);
                $request->session()->put("kategori_dosen_user", $cek->kategori_dosen_user);
                return redirect()->route('home')->with('message', 'Selamat Datang');
            } else {
                return back()->with('message', 'Silahkan Login Kembali');
            }
        }
    }

    public function register()
    {
        return view('backend/auth/form');
    }

    public function aksiregister(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), $this->rules);
        // dd($request->all());
        if ($validator->fails()) {
            return back()->with('error', 'Silahkan Login Kembali');
        } else {
            $isilevel = "mahasiswa";
            $user = new UserModel();
            $user->nama_user = $request->input('nama_user');
            $user->username_user = $request->input('username_user');
            $user->level_user = $isilevel;
            $user->kelas_user = $request->input('kelas_user');
            $user->nohp_user = $request->input('nohp_user');
            $user->alamat_user = $request->input('alamat_user');
            $user->password_user = $request->input('password_user');
            $user->save();
            return redirect("/")->with('pesan', 'Data Berhasil Disimpan');
        }
    }

    public function logout(Request $request)
    {

        $request->session()->forget('id_user');
        $request->session()->forget('nama_user');
        $request->session()->flush();
        return redirect("/")->with('message', 'Sukses Logout.');
    }

    public function index()
    {
        $user = DB::table('tb_user')
            ->orderBy('id_user')
            ->get();
        return view('backend/pages/user/index', compact('user'));
    }

    public function create()
    {
        return view(
            'backend/pages/user/form',
            [
                'url' => 'user.store'
            ]
        );
    }

    public function store(Request $request, UserModel $user)
    {
        $validator = Validator::make($request->all(), [
            'nama_user' => 'required',
            'username_user' => 'required',
            'nohp_user' => 'required',
            'password_user' => 'required',
            'alamat_user' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('user.create')
                ->withErrors($validator)
                ->withInput();
        } else {
            $user->nama_user = $request->input('nama_user');
            $user->username_user = $request->input('username_user');
            $user->level_user = $request->input('level_user');
            $user->password_user = $request->input('password_user');
            $user->nohp_user = $request->input('nohp_user');
            $user->kelas_user = $request->input('kelas_user');
            $user->kategori_dosen_user = $request->input('kategori_dosen_user');
            $user->verified_user = $request->input('verified_user');
            $user->alamat_user = $request->input('alamat_user');
            $user->save();

            return redirect()
                ->route('user')
                ->with('message', 'Data Berhasil Disimpan');
        }
    }

    public function edit(UserModel $user)
    {
        return view(
            'backend/pages/user/form',
            [
            'url' => 'user.update',
            'user' => $user
            ]
        );
    }

    public function update(Request $request, UserModel $user)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'nama_user' => 'required',
            'username_user' => 'required',
            'nohp_user' => 'required',
            'password_user' => 'required',
            'alamat_user' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('user.edit')
                ->withErroes($validator,$user->id_user)
                ->withInput();
        } else {
            $user->nama_user = $request->input('nama_user');
            $user->username_user = $request->input('username_user');
            $user->level_user = $request->input('level_user');
            $user->password_user = $request->input('password_user');
            $user->nohp_user = $request->input('nohp_user');
            $user->kelas_user = $request->input('kelas_user');
            $user->kategori_dosen_user = $request->input('kategori_dosen_user');
            $user->verified_user = $request->input('verified_user');
            $user->alamat_user = $request->input('alamat_user');
            $user->save();
            return redirect()
                ->route('user')
                ->with('message', 'Data Berhasil Diedit');
        }
    }

    public function destroy(UserModel $user)
    {
        $user->forceDelete();
        return redirect()
            ->route('user')
            ->with('message', 'Data Berhasil Dihapus');
    }

    public function verified(Request $request, UserModel $user, $id)
    {
        if ('verified_user==Disverified') {
            $user = DB::table('tb_user')
                ->where('id_user', $id)
                ->update(['verified_user' => "Verified"]);
        } elseif ('verified_user==Verified') {
            $user = DB::table('tb_user')
                ->where('id_user', $id)
                ->update(['verified_user' => "Disverified"]);
        }

        return redirect()
            ->route('user')
            ->with('message', 'Data Berhasil Diedit');
        // }
    }

    public function checkout(Request $r){
        $data = $r->id_ta;
        $tampung = [];
        $arrayData = [];
        $rank_wp = 0;
        $rank_saw = 0;
        $rank_wpp = 0;
        $rank_saww = 0;

        foreach($data as $i=>$isi){
            $pecah = explode('-',$isi);
            if($pecah[1] == 'wp')
            {
                $rank_wp += 1;
            }else{
                $rank_saw +=1;
            }
            $taa = DB::table('tb_kriteria_wp')
                    ->join('tb_ta', 'tb_kriteria_wp.id_ta', 'tb_ta.id_ta')
                    ->join('tb_user', 'tb_ta.id_user', 'tb_user.id_user')
                    ->select('tb_ta.id_ta','tb_user.username_user', 'tb_user.nama_user', 'tb_ta.judul_ta','nilai_final_kriteria_saw','final_wp')
                    // ->select('tb_ta.id_ta','tb_user.username_user', 'tb_user.nama_user', 'tb_ta.judul_ta', DB::raw('SUM(tb_kriteria_wp.nilai_dosen_sementara_kriteria) as nilai_dosen_sementara_kriteria'), DB::raw('SUM(tb_kriteria_wp.nilai_dosen_sementara_kriteria_wp) as nilai_dosen_sementara_kriteria_wp'))
                    ->where('tb_ta.id_ta',$pecah[0])
                    ->orderBy('tb_kriteria_wp.id_ta', 'ASC')
                    // ->groupBy('tb_kriteria_wp.id_ta')
                    ->first();
            $tampung[] = array(
                'ta' => $taa,
                'kriteria' => $pecah[1],
                'rank_saw' => $rank_saw,
                'rank_wp' => $rank_wp,
            );

        }

        foreach($data as $i=>$isi){
            $pecah = explode('-',$isi);
            if($pecah[1] == 'wp')
            {
                $rank_wpp += 1;
            }else{
                $rank_saww +=1;
            }
        }
        $data['arrayData'] = array(
            'data' => $tampung,
            'jumlah_saww' => $rank_saww+1,
            'jumlah_wpp' => $rank_wpp+1
        );

        return view('backend/pages/modal',$data);


    }

    // public function disverified(Request $request, UserModel $user, $id)
    // {
    //     $user = DB::table('tb_user')
    //         ->where('id_user', $id)
    //         ->update(['verified_user' => "0"]);
    //     // dd($user);

    //     return redirect()
    //         ->route('user')
    //         ->with('message', 'Data Berhasil Diedit');
    //     // }
    // }
}
