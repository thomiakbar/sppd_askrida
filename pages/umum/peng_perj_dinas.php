<?php 
?>

    <!-- Main content -->
    <section class="content">
      <br>
     
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <br>
              <h3 class="text-center">Pengajuan Perjalanan Dinas</h3>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped" style="border-radius:5px;">
                  <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                  <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Kode Perjalanan Dinas</th>
                    <th rowspan="2">Tanggal Pengajuan Dinas</th>
                    <th rowspan="2">Lokasi</th>
                    <th rowspan="2">Tanggal Dinas</th>
                    <th rowspan="2">Tanggal Respon SDM</th>
                    <th rowspan="2">Akomodasi</th>
                    <th colspan="2">Transportasi</th>
                    <th rowspan="2">Detil</th>
                    <th rowspan="2">Status</th>
                    <th rowspan="2">Keterangan</th>
                    <th rowspan="2">Atur Akomodasi & Transportasi</th>
                    <th rowspan="2">SPPD</th>
                  </tr>
                  <tr>
                    <th>Keberangkatan</th>
                    <th>Kepulangan</th>
                  </tr>
                  </thead>
                  <tbody style="text-align: left; font-size: 0.8em;">
                  
                 
                  </tbody>
                  
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->


      <div class="modal fade device-width" id="modal" tabindex="-1">
        <div class="modal-dialog modal-xl" role="document">
          <div class="modal-content">
             
            <div class="modal-header">
              <h5 class="modal-title" >Atur Akomodasi & Transportasi</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-12">
                  <div class="card" style="background-color:#F5F5F5">
                    <div class="card-body">
                      
                    </div>     
                    </div>  <!-- Card-Body End -->   
                  </div>  <!-- Card End -->   
                </div>  <!-- Col End -->
              </div>  <!-- Row End -->

            <div class="card">
              <div class="card-body">
                <p>Realisasi Permintaan Akomodasi dan Transportasi :</p>
                  
            <form method="post">
            <div class="row">
              <div class="col-md-6">
              <div class="col-md-8">
                <div class="form-group">
                  <label>Nama Pegawai</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Transportasi Keberangkatan</label>
                  <select name="id_transportsi" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
                        <option value="0" selected>--select--</option>
                        <?php
                          for ($c=0; $c < total_transportasi(); $c++) { 
                        ?>
                        <option value="<?php echo transportasi('id',$c);?>"><?php echo transportasi('deskripsi',$c);?></option>
                        <?php
                        }
                        ?>
                      </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Jadwal Keberangkatan</label>
                    <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input" data-target="#reservationdatetime"/>
                        <div class="input-group-append" data-target="#reservationdatetime" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Akomodasi / Hotel Pilihan</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>HARRIS Hotel Sentraland</option>
                    <option>Hotel Ciputra Semarang</option>
                    <option>The Wujil Resort & Conventions</option>
                  </select>
                </div>
                <!-- /.form-group -->
              </div>
            </div>
            <!-- /.col -->
          <!-- /.col -->
              <div class="col-md-6">
              <div class="col-md-8">
                <div class="form-group">
                  <label>Tipe Kamar Pilihan</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>Deluxe Twin</option>
                    <option>Grand Deluxe Twin</option>
                    <option>Executive</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Transportasi Kepulangan</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>Pesawat Udara</option>
                    <option>Kereta Api</option>
                    <option>Bus Travel</option>
                    <option>Lainnya</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Jadwal Kepulangan</label>
                    <div class="input-group date" id="reservationdatetime2" data-target-input="nearest2">
                        <input type="text" class="form-control datetimepicker-input" data-target="#reservationdatetime2"/>
                        <div class="input-group-append" data-target="#reservationdatetime2" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <!-- /.form-group -->
              </div>

              <br>
              </div>
              <br>
                <button type="submit" class="btn btn-success">Tambah Data</button>
              </div>

              <br>
            <div class="row">
                      <table id="example1" class="table table-bordered table-striped" style="font-size:0.8em">
                        <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                          <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">NIRP / Nama</th>
                            <th rowspan="2">Jabatan</th>
                            <th rowspan="2">Akomodasi / Hotel</th>
                            <th rowspan="2">Tipe Kamar</th>
                            <th colspan="2">Transportasi</th>
                            <th colspan="2">Jadwal</th>
                            <th rowspan="2">Aksi</th>
                          </tr>
                          <tr>
                            <th>Keberangkatan</th>
                            <th>Kepulangan</th>

                            <th>Keberangkatan</th>
                            <th>Kepulangan</th>
                          </tr>
                        </thead>

                        <tbody style="text-align: left; font-size:0.8em; background-color: white;">
                          <tr>
                            <td>1</td>
                            <td>05XXXXXXX / Dwityo Adi Nugroho</td>
                            <td>Kepala Seksi Manajemen Kompetensi & Kinerja</td>
                            <td>HARRIS Hotel Sentraland</td>
                            <td>Deluxe Twin</td>
                            <td>Pesawat Udara</td>
                            <td>Pesawat Udara</td>
                            <td>19 Desember 2023
                            10:00 WIB</td>
                            <td>22 Desember 2023
                            08:30 WIB</td>
                            <td class="text-center" style="font-size:0.7em;">
                              <div>
                              <a class="btn bg-warning">
                                <i class="fas fa-edit" style="font-size:0.7em; color: white;"></i>
                              </a>
                              <a class="btn bg-danger">
                                <i class="fas fa-trash" style="font-size:0.7em;"></i>
                              </a>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td>99XXXXXXX / Ramadhani Uswansyaf</td>
                            <td>Pelaksana Pengembangan Pegawai</td>
                            <td>HARRIS Hotel Sentraland</td>
                            <td>Deluxe Twin</td>
                            <td>Pesawat Udara</td>
                            <td>Pesawat Udara</td>
                            <td>19 Desember 2023
                            10:00 WIB</td>
                            <td>22 Desember 2023
                            08:30 WIB</td>
                            <td class="text-center" style="font-size:0.7em;">
                              <div>
                              <a class="btn bg-warning">
                                <i class="fas fa-edit" style="font-size:0.7em; color: white;"></i>
                              </a>
                              <a class="btn bg-danger">
                                <i class="fas fa-trash" style="font-size:0.7em;"></i>
                              </a>
                              </div>
                            </td>
                          </tr>
                          
                        </tbody>
                        
                      </table>
                    </div>
            <!-- /.row -->
            <br>
            
            </form>
            </div><!-- Card-Body End -->                     
            </div>

            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal" style="font-size:0.8em">TUTUP</button>
              <button type="submit" class="btn btn-primary" style="font-size:0.8em">KIRIM</button>
            </div>

            
          </div>
          <!-- /.modal-body -->
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div><!-- Modal -->


    </section>
    <!-- /.content -->
