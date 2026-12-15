<div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Hasil</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Judul</th>
                            <th>Poin SAW</th>
                            <th>Poin WP</th>
                            <th>Kriteria</th>
                        </tr>
                    </thead>
                    <tbody>



                        @foreach($arrayData['data'] as $i => $a)
                        <?php
                        if($a['kriteria'] == 'wp')
                        {
                            $perkalian_wp = $arrayData['jumlah_wpp']-$a['rank_wp'];
                            $perkalian_saw = 1;
                        }else{
                            $perkalian_saw = $arrayData['jumlah_saww']-$a['rank_saw'];
                            $perkalian_wp = 1;
                        }
                        ?>
                            <tr>
                                <td>{{$i+1}}</td>
                                <td>{{$a['ta']->username_user}}</td>
                                <td>{{$a['ta']->nama_user}}</td>
                                <td>{{$a['ta']->judul_ta}}</td>
                                <td>{{$a['ta']->nilai_dosen_sementara_kriteria * $perkalian_saw}}</td>
                                <td>{{$a['ta']->nilai_dosen_sementara_kriteria_wp * $perkalian_wp}}</td>
                                <td>{{$a['kriteria'];}}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
            <!-- /.card-body -->
        </div>
