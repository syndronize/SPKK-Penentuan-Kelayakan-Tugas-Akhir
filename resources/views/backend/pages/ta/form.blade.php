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
        <form action="{{ isset($ta) ? route('ta.update', $ta->id_ta) : route('ta.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($ta))
            @isset($ta)
            @method('put')
            @endif
            @endif
            <input type="hidden" name="id_user" value="{{session('id_user')}}">
            <div class="card-body">
                <div class="form-group">
                    <label for="judul_ta">Judul Proyek Akhir</label>
                    <input type="text" class="form-control @error('judul_ta') {{ 'is-invalid' }} @enderror" value="{{ old('judul_ta') ?? $ta->judul_ta ?? ''}}" name="judul_ta" placeholder="Type Here">
                    @error('judul_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="kategori_ta">Kategori Tugas Akhir</label>
                    <select name="kategori_ta" id="kategori_ta" class="form-control" aria-label="Default select example">x
                        <option value="" disabled select selected>Kategori Tugas Akhir</option>
                        <option value="Information System & Software Engineering">Information System & Software Engineering</option>
                        <option value="Programming" @if (old('kategori_ta')=="Programming" ) {{'selected'}} @endif>Programming</option>
                        <option value="Networking">Networking</option>
                        <option value="IT Support">IT Support</option>
                        <option value="Artificial Intellegence">Artificial Intellegence</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tema_ta">Tema Proyek Akhir</label>
                    <input type="text" class="form-control @error('tema_ta') {{ 'is-invalid' }} @enderror" value="{{ old('tema_ta') ?? $ta->tema_ta ?? ''}}" name="tema_ta" placeholder="Type Here">
                    @error('tema_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="deskripsi_ta" class=" form-control-label">Deskripsi Proyek</label>
                    <textarea id="konten" name="deskripsi_ta" rows="10" cols="50" class="form-control @error('deskripsi_ta') {{ 'is-invalid' }} @enderror">{{ old('deskripsi_ta') ?? $ta->deskripsi_ta ?? ''}}</textarea>

                    @error('deskripsi_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="latar_belakang_ta" class=" form-control-label">Latar Belakang Masalah</label>
                    <textarea id="konten" name="latar_belakang_ta" rows="10" cols="50" class="form-control @error('latar_belakang_ta') {{ 'is-invalid' }} @enderror">{{ old('latar_belakang_ta') ?? $ta->latar_belakang_ta ?? ''}}</textarea>

                    @error('latar_belakang_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="tujuan_penelitian_ta" class=" form-control-label">Tujuan Penelitian</label>
                    <textarea id="konten" name="tujuan_penelitian_ta" rows="10" cols="50" class="form-control @error('tujuan_penelitian_ta') {{ 'is-invalid' }} @enderror">{{ old('tujuan_penelitian_ta') ?? $ta->tujuan_penelitian_ta ?? ''}}</textarea>

                    @error('tujuan_penelitian_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="rumusan_masalah_ta" class=" form-control-label">Rumusan Masalah</label>
                    <textarea id="konten" name="rumusan_masalah_ta" rows="10" cols="50" class="form-control @error('rumusan_masalah_ta') {{ 'is-invalid' }} @enderror">{{ old('rumusan_masalah_ta') ?? $ta->rumusan_masalah_ta ?? ''}}</textarea>

                    @error('rumusan_masalah_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="metodologi_ta" class=" form-control-label">Metodologi yang Digunakan</label>
                    <textarea id="konten" name="metodologi_ta" rows="10" cols="50" class="form-control @error('metodologi_ta') {{ 'is-invalid' }} @enderror">{{ old('metodologi_ta') ?? $ta->metodologi_ta ?? ''}}</textarea>

                    @error('metodologi_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="matakuliah_ta">Matakuliah yang Bersangkutan</label>
                    <input type="text" class="form-control @error('matakuliah_ta') {{ 'is-invalid' }} @enderror" value="{{ old('matakuliah_ta') ?? $ta->matakuliah_ta ?? ''}}" name="matakuliah_ta" placeholder="Type Here">
                    @error('matakuliah_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="penelitian_ta" class=" form-control-label">Penelitian Terkait</label>
                    <textarea id="konten" name="penelitian_ta" rows="10" cols="50" class="form-control @error('penelitian_ta') {{ 'is-invalid' }} @enderror">{{ old('penelitian_ta') ?? $ta->penelitian_ta ?? ''}}</textarea>

                    @error('penelitian_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip1_ta">IP Semester 1 </label>
                    <input type="text" class="form-control @error('ip1_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip1_ta') ?? $ta->ip1_ta ?? ''}}" name="ip1_ta" placeholder="Type Here">
                    @error('ip1_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip2_ta">IP Semester 2 </label>
                    <input type="text" class="form-control @error('ip2_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip2_ta') ?? $ta->ip2_ta ?? ''}}" name="ip2_ta" placeholder="Type Here">
                    @error('ip2_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip3_ta">IP Semester 3 </label>
                    <input type="text" class="form-control @error('ip3_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip3_ta') ?? $ta->ip3_ta ?? ''}}" name="ip3_ta" placeholder="Type Here">
                    @error('ip3_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip4_ta">IP Semester 4 </label>
                    <input type="text" class="form-control @error('ip4_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip4_ta') ?? $ta->ip4_ta ?? ''}}" name="ip4_ta" placeholder="Type Here">
                    @error('ip4_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip5_ta">IP Semester 5 </label>
                    <input type="text" class="form-control @error('ip5_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip5_ta') ?? $ta->ip5_ta ?? ''}}" name="ip5_ta" placeholder="Type Here">
                    @error('ip5_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip6_ta">IP Semester 6 </label>
                    <input type="text" class="form-control @error('ip6_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip6_ta') ?? $ta->ip6_ta ?? ''}}" name="ip6_ta" placeholder="Type Here">
                    @error('ip6_ta')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="ip7_ta">IP Semester 7 </label>
                    <input type="text" class="form-control @error('ip7_ta') {{ 'is-invalid' }} @enderror" value="{{ old('ip7_ta') ?? $ta->ip7_ta ?? ''}}" name="ip7_ta" placeholder="Type Here">
                    @error('ip7_ta')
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
