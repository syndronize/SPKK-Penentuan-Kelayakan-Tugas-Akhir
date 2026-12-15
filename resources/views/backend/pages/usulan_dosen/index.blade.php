@extends('backend/layout/app')
@section('content')
<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <!-- /.row -->
        <!-- Main row -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Proyek Akhir</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <a href="{{route('usulan_dosen.create')}}" class="btn btn-success mb-2">Tambah Data</a>
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>Judul </th>
                            <th>Tema </th>
                            <th>Kategori</th>
                            <th>Deskripsi </th>
                            <th>Latar Belakang </th>
                            <th>Tujuan Penelitian </th>
                            <th>Rumusan Masalah </th>
                            <th>Metodologi </th>
                            <th>Matakuliah Bersangkutan</th>
                            <th>Penelitian Terkait</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usulan_dosen as $no=>$usulan_dosen )
                        <tr>
                            <td>{{$no + 1}}</td>
                            <td>{{$usulan_dosen->nama_user}}</td>
                            <td>{{$usulan_dosen->judul_usulan_dosen}}</td>
                            <td>{{$usulan_dosen->tema_usulan_dosen}}</td>
                            <td>{{$usulan_dosen->kategori_usulan_dosen}}</td>
                            <td>{!!$usulan_dosen->deskripsi_usulan_dosen!!}</td>
                            <td>{!!$usulan_dosen->latar_belakang_usulan_dosen!!}</td>
                            <td>{!!$usulan_dosen->tujuan_penelitian_usulan_dosen!!}</td>
                            <td>{!!$usulan_dosen->rumusan_masalah_usulan_dosen!!}</td>
                            <td>{!!$usulan_dosen->metodologi_usulan_dosen!!}</td>
                            <td>{{$usulan_dosen->matakuliah_usulan_dosen}}</td>
                            <td>{!!$usulan_dosen->penelitian_usulan_dosen!!}</td>
                            <td>
                                @if(session()->get('level_user') == 'dosen_kbk' || session()->get('level_user') == 'admin' )
                                <a href="{{route('kriteria.create',$usulan_dosen->id_usulan_dosen)}}" class="btn btn-primary btn-sm"><i class="fas fa-clipboard-check"></i></a>
                                @endif
                                <a href="{{ route('usulan_dosen.edit', $usulan_dosen->id_usulan_dosen) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="{{ route('usulan_dosen.delete', $usulan_dosen->id_usulan_dosen) }}" class="btn btn-danger btn-sm" onclick="mHapus('{{ route('usulan_dosen.delete', $usulan_dosen->id_usulan_dosen) }}')"><i class="fa fa-trash">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <th>No.</th>
                        <th>Nama Mahasiswa</th>
                        <th>Judul </th>
                        <th>Tema </th>
                        <th>Kategori</th>
                        <th>Deskripsi </th>
                        <th>Latar Belakang </th>
                        <th>Tujuan Penelitian </th>
                        <th>Rumusan Masalah </th>
                        <th>Metodologi </th>
                        <th>Matakuliah Bersangkutan</th>
                        <th>Penelitian Terkait</th>
                        <th>Aksi</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.row (main row) -->
    </div>
    <!-- /.container-fluid -->
</section>
@endsection
