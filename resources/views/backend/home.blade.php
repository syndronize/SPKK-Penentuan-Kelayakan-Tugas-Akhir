@extends('backend/layout/app')
@section('content')
<title>Beranda</title>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Hai, {{Session()->get('nama_user')}}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-6 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{($count)}}</h3>
                        <p>Jumlah Mahasiswa Mendaftar</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-6 col-6">
                <!-- small box -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{($countta)}}</h3>

                        <p>Jumlah Mengumpulkan Proyek Akhir</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>
            </div>
            <!-- ./col -->

        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Perangkingan Proyek Akhir</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
            <!-- <button onclick="checkout()" id="submit-checkout" class="btn btn-success mb-2">Submit Checkout</button> -->
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Judul</th>
                            <th>Poin SAW - Borda</th>
                            <th>Poin WP - Borda</th>
                            <!-- <th>Checkout SAW</th>
                            <th>Checkout WP</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datata as $no => $ta)
                        <tr>
                            <td>{{ $no+1 }}</td>
                            <td>{{ $ta->username_user }}</td>
                            <td>{{ $ta->nama_user }}</td>
                            <td>{{ $ta->judul_ta }}</td>
                            <td>{{ $ta->nilai_dosen_sementara_kriteria }}</td>
                            <td>{{ $ta->nilai_dosen_sementara_kriteria_wp }}</td>
                            <!-- <td style="text-align:center;"><input type="checkbox" name="checkout[]" id="checkout" value="<?= $ta->id_ta.'-saw' ?>"></td>
                            <td style="text-align:center;"><input type="checkbox" name="checkout[]" id="checkout" value="<?=$ta->id_ta.'-wp'?>"></td> -->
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

    <!-- The Modal -->
<div class="modal" id="dataSemua">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Modal Heading</h4>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div id="isidata"></div>
      </div>

    </div>
  </div>
</div>

    @push('script')
    <script>
        function checkout(){
            var id_ta = $('input[name="checkout[]"]:checked').map(function(){
                return $(this).val();
            }).get();
            $.ajax({
                url:'/api/checkout',
                type:'POST',
                dataType:'HTML',
                data:{
                    'id_ta' : id_ta
                },
                success:function(res){
                    $('#isidata').html(res)
                    $('#dataSemua').modal('show')
                }
            })

        }
    </script>
    @endpush
</section>
@endsection
