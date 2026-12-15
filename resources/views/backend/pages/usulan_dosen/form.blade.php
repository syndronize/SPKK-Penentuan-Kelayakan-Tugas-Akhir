@extends('backend/layout/app')
@section('content')
<br>
<div class="col-md-12">
    <!-- general form elements -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 align="middle" class="card-title">Form Pendaftaran Proposal Proyek Akhir</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form action="{{ isset($usulan_dosen) ? route('usulan_dosen.update', $usulan_dosen->id_usulan_dosen) : route('usulan_dosen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($usulan_dosen))
            @isset($usulan_dosen)
            @method('put')
            @endif
            @endif
            <input type="hidden" name="id_user" value="{{session('id_user')}}">
            <div class="card-body">
                <div class="form-group">
                    <label for="judul_usulan_dosen">Judul Proyek Akhir</label>
                    <input type="text" class="form-control @error('judul_usulan_dosen') {{ 'is-invalid' }} @enderror" value="{{ old('judul_usulan_dosen') ?? $usulan_dosen->judul_usulan_dosen ?? ''}}" name="judul_usulan_dosen" placeholder="Type Here">
                    @error('judul_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="kategori_usulan_dosen">Kategori Tugas Akhir</label>
                    <select name="kategori_usulan_dosen" id="kategori_usulan_dosen" class="form-control" aria-label="Default select example">x
                        <option value="" disabled select selected>Kategori Tugas Akhir</option>
                        <option value="Information System & Software Engineering">Information System & Software Engineering</option>
                        <option value="Programming" @if (old('kategori_usulan_dosen')=="Programming" ) {{'selected'}} @endif>Programming</option>
                        <option value="Networking">Networking</option>
                        <option value="IT Support">IT Support</option>
                        <option value="Artificial Intellegence">Artificial Intellegence</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tema_usulan_dosen">Tema Proyek Akhir</label>
                    <input type="text" class="form-control @error('tema_usulan_dosen') {{ 'is-invalid' }} @enderror" value="{{ old('tema_usulan_dosen') ?? $usulan_dosen->tema_usulan_dosen ?? ''}}" name="tema_usulan_dosen" placeholder="Type Here">
                    @error('tema_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="deskripsi_usulan_dosen" class=" form-control-label">Deskripsi Proyek</label>
                    <textarea id="konten" name="deskripsi_usulan_dosen" rows="10" cols="50" class="form-control @error('deskripsi_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('deskripsi_usulan_dosen') ?? $usulan_dosen->deskripsi_usulan_dosen ?? ''}}</textarea>

                    @error('deskripsi_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="latar_belakang_usulan_dosen" class=" form-control-label">Latar Belakang Masalah</label>
                    <textarea id="konten" name="latar_belakang_usulan_dosen" rows="10" cols="50" class="form-control @error('latar_belakang_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('latar_belakang_usulan_dosen') ?? $usulan_dosen->latar_belakang_usulan_dosen ?? ''}}</textarea>

                    @error('latar_belakang_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="tujuan_penelitian_usulan_dosen" class=" form-control-label">Tujuan Penelitian</label>
                    <textarea id="konten" name="tujuan_penelitian_usulan_dosen" rows="10" cols="50" class="form-control @error('tujuan_penelitian_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('tujuan_penelitian_usulan_dosen') ?? $usulan_dosen->tujuan_penelitian_usulan_dosen ?? ''}}</textarea>

                    @error('tujuan_penelitian_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="rumusan_masalah_usulan_dosen" class=" form-control-label">Rumusan Masalah</label>
                    <textarea id="konten" name="rumusan_masalah_usulan_dosen" rows="10" cols="50" class="form-control @error('rumusan_masalah_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('rumusan_masalah_usulan_dosen') ?? $usulan_dosen->rumusan_masalah_usulan_dosen ?? ''}}</textarea>

                    @error('rumusan_masalah_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="metodologi_usulan_dosen" class=" form-control-label">Metodologi yang Digunakan</label>
                    <textarea id="konten" name="metodologi_usulan_dosen" rows="10" cols="50" class="form-control @error('metodologi_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('metodologi_usulan_dosen') ?? $usulan_dosen->metodologi_usulan_dosen ?? ''}}</textarea>

                    @error('metodologi_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="matakuliah_usulan_dosen">Matakuliah yang Bersangkutan</label>
                    <input type="text" class="form-control @error('matakuliah_usulan_dosen') {{ 'is-invalid' }} @enderror" value="{{ old('matakuliah_usulan_dosen') ?? $usulan_dosen->matakuliah_usulan_dosen ?? ''}}" name="matakuliah_usulan_dosen" placeholder="Type Here">
                    @error('matakuliah_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="penelitian_usulan_dosen" class=" form-control-label">Penelitian Terkait</label>
                    <textarea id="konten" name="penelitian_usulan_dosen" rows="10" cols="50" class="form-control @error('penelitian_usulan_dosen') {{ 'is-invalid' }} @enderror">{{ old('penelitian_usulan_dosen') ?? $usulan_dosen->penelitian_usulan_dosen ?? ''}}</textarea>

                    @error('penelitian_usulan_dosen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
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
