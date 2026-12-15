@extends('backend/layout/app')
@section('content')
<br>
<div class="col-md-12">
    <!-- general form elements -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 align="middle" class="card-title">Form User</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form action="{{ isset($user) ? route('user.update', $user->id_user) : route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($user))
            @isset($user)
            @method('put')
            @endif
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="nama_user">Nama Lengkap</label>
                    <input type="text" class="form-control @error('nama_user') {{ 'is-invalid' }} @enderror" value="{{ old('nama_user') ?? $user->nama_user ?? ''}}" name="nama_user" placeholder="Type Here">
                    @error('nama_user')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="username_user">Username Lengkap</label>
                    <input type="text" class="form-control @error('username_user') {{ 'is-invalid' }} @enderror" value="{{ old('username_user') ?? $user->username_user ?? ''}}" name="username_user" placeholder="Type Here">
                    @error('username_user')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                @if(session()->get('level_user') == 'admin' || session()->get('id_user') == $user->id_user)
                <div class="form-group">
                    <label for="level_user">Level Pengguna</label>
                    <select name="level_user" id="level_user" class="form-control" aria-label="Default select example">
                        <option value="" disabled select selected>Pilihan</option>
                        <option value="dosen_kbk">Dosen KBK</option>
                        <option value="dosen">Dosen</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                @endif
                <div class="form-group">
                    <label for="nohp_user">No. HP</label>
                    <input type="text" class="form-control @error('nohp_user') {{ 'is-invalid' }} @enderror" value="{{ old('nohp_user') ?? $user->nohp_user ?? ''}}" name="nohp_user" placeholder="Type Here">
                    @error('nohp_user')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                @if(session()->get('level_user') == 'admin' || session()->get('id_user') == $user->id_user)
                <div class="form-group">
                    <label for="kelas_user">Kelas (Mahasiswa)</label>
                    <select name="kelas_user" id="kelas_user" class="form-control" aria-label="Default select example">
                        <option value="" disabled select selected>Pilihan</option>
                        <option value="TRPL 4A">TRPL 4A</option>
                        <option value="TRPL 4B">TRPL 4B</option>
                    </select>
                </div>
                @endif
                @if(session()->get('level_user') == 'admin' || session()->get('id_user') == $user->id_user)
                <div class="form-group">
                <label for="kategori_dosen_user">Kategori (Dosen KBK)</label>
                    <select name="kategori_dosen_user" id="kategori_dosen_user" class="form-control" aria-label="Default select example">
                        <option value="" disabled select selected>Pilihan</option>
                        <option value="Information System & Software Engineering">Information System & Software Engineering</option>
                        <option value="Programming">Programming</option>
                        <option value="Networking">Networking</option>
                        <option value="IT Support">IT Support</option>
                        <option value="Artificial Intellegence">Artificial Intellegence</option>
                    </select>
                </div>
                @endif
                @if(session()->get('level_user') == 'admin')
                <div class="form-group">
                    <label for="verified_user">Tipe User</label>
                    <select name="verified_user" id="verified_user" class="form-control" aria-label="Default select example">
                        <option value="" disabled select selected>Pilihan</option>
                        <option value="Verified">Verified</option>
                        <option value="Disverified">Disverified</option>
                    </select>
                </div>
                @endif
                <div class="form-group">
                    <label for="alamat_user">Alamat</label>
                    <input type="text" class="form-control @error('alamat_user') {{ 'is-invalid' }} @enderror" value="{{ old('alamat_user') ?? $user->alamat_user ?? ''}}" name="alamat_user" placeholder="Type Here">
                    @error('alamat_user')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                @if(session()->get('id_user') == $user->id_user || session()->get('level_user') == 'admin')
                <div class="form-group">
                    <label for="password_user">Password</label>
                    <input type="password" class="form-control @error('password_user') {{ 'is-invalid' }} @enderror" value="{{ old('password_user') ?? $user->password_user ?? ''}}" name="password_user" placeholder="Type Here">
                    @error('password_user')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                @endif
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    <!-- /.card -->
</div>
@endsection
