@extends('backend/layout/app')
@section('content')
<br>
<br>
<title>Data Mahasiswa</title>
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <!-- /.row -->
        <!-- Main row -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Mahasiswa Mendaftar</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Bidang</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Tipe User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user as $no=>$user )
                        <tr>
                            @if(session()->get('level_user') == 'admin' || session()->get('id_user') == $user->id_user )
                            <td>{{$no + 1}}</td>
                            <td>{{$user->nama_user}}</td>
                            <td>{{$user->username_user}}</td>
                            <td>{{$user->kelas_user}}</td>
                            <td>{{$user->kategori_dosen_user}}</td>
                            <td><a href="http://wa.me/{{$user->nohp_user}}" class="fas fa-phone" target="#">
                                    {{$user->nohp_user}}</td>
                            <td>{{$user->alamat_user}}</td>
                            <td>{{$user->verified_user}}</td>
                            <td>
                                <a href="{{ route('user.edit', $user->id_user) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                @endif
                                @if(session()->get('level_user') == 'admin' )
                                <button type="button" class="btn btn-danger btn-sm" onclick="mHapus('{{ route('user.delete', $user->id_user) }}')" data-target="#bebas">Hapus<i class="fa fa-trash"></i></button>
                                <!-- <button type="button" onclick="mVerified('{{ url('user/verified', $user->id_user) }}')" class="btn btn-success btn-sm"><i class="fas fa-check-circle"></i>verified</button> -->
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Kelas</th>
                            <th>Bidang</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Tipe User</th>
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

<div id="ModalHapus" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Hapus Data?</p>
            </div>
            <form action="" method="POST" id="formDelete">
                @csrf
                @method('delete')
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function mHapus(url) {
        $('#ModalHapus').modal('show')
        $('#formDelete').attr('action', url);
    }
</script>

<div id="ModalVerified" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Verifikasi Data ?</p>
            </div>
            <form action="" method="POST" id="formVerified">
                @csrf
                @method('put')
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" onclick="tutup()">Close</button>
                    <button type="submit" class="btn btn-success">Verified</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function mVerified(url) {
        $('#ModalVerified').modal('show')
        $('#formVerified').attr('action', url);
    }

    function tutup() {
        $('#ModalVerified').modal('hide')
    }
</script>
@endsection
