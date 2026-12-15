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
                <a href="{{route('kriteria.create', '0')}}" class="btn btn-success mb-2">Tambah Data</a>
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr align="center">
                            <th>No.</th>
                            <th>Dosen Penilai</th>
                            <th>Judul TA</th>
                            <th>Originalitas & Kemutakhiran</th>
                            <th>Sasaran & Kontibusi</th>
                            <th>Metodologi</th>
                            <th>Kemiripan TA</th>
                            <th>IPK</th>
                            <th>Penilaian WP</th>
                            <th>Penilaian SAW</th>
                            <th>Komentar Kriteria</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $no=>$kriteria )
                        <tr align="center">
                            <td>{{$no + 1}}</td>
                            <td>{{$kriteria->nama_user}}</td>
                            <td>{{$kriteria->judul_ta}}</td>
                            <td>{{$kriteria->originalitas_kriteria}}</td>
                            <td>{{$kriteria->sasaran_kriteria}}</td>
                            <td>{{$kriteria->metodologi_kriteria}}</td>
                            <td>{{$kriteria->kemiripan_kriteria}}</td>
                            <td>{{$kriteria->ip_rata_kriteria}}</td>
                            <td>{{$kriteria->final_wp}}</td>
                            <td>{{$kriteria->nilai_final_kriteria_saw}}</td>
                            <td>{!!$kriteria->komentar_kriteria!!}</td>
                            <td width="15%">
                                @if(session()->get('id_user') == $kriteria->id_user || session()->get('level_user') == 'admin')
                                <a href="{{ route('kriteria.edit', $kriteria->id_kriteria) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.row (main row) -->
    </div>
    <!-- /.container-fluid -->
</section>
@endsection
