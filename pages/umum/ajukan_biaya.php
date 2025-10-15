<?php
?>
    <section class="content">
      <br>
      <div class="container-fluid">
            <div class="card card-default">
              <br>
              <h3 class="text-center">Pengajuan Biaya Dinas</h3>
              <!-- /.card-header -->
            <div class="card-body">
              <br>
            <form method="post">
            <div class="row">
              <div class="col-md-6">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Kode Perjalanan Dinas</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Nama Pegawai</label>
                  <select name="id_transportasi" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
                    <option value="0" selected>--select--</option>
                      <?php
                        for ($c=0; $c < total_pegawai(); $c++) { 
                      ?>
                      <option value="<?php echo pegawai('id',$c);?>"><?php echo pegawai('user_id',$c);?> - <?php echo pegawai('nama_karyawan',$c);?></option>
                        <?php
                        }
                        ?>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Tanggal Keberangkatan</label>
                    <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input" data-target="#reservationdatetime"/>
                        <div class="input-group-append" data-target="#reservationdatetime" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Tanggal Kepulangan</label>
                    <div class="input-group date" id="reservationdatetime" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input" data-target="#reservationdatetime"/>
                        <div class="input-group-append" data-target="#reservationdatetime" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Lama Dinas</label>
                    <input type="text" class="form-control" placeholder="ex: 3 Hari, 2 Malam">
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-md-8">
                <div class="form-group">
                  <label>Nama Akomodasi Pilihan</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>Hotel Ciputra Semarang</option>
                    <option>HARRIS Hotel Sentraland</option>
                    <option>Novotel Semarang</option>
                    <option>Harper Palembang by ASTON</option>
                    <option>Novotel Palembang Hotel</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Tipe Kamar</label>
                    <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>Deluxe TwinBed Room</option>
                    <option>Superior Room Twin Beds</option>
                    <option>Standard Twin Beds Room</option>
                  </select>
                </div>
                <!-- /.form-group -->
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Biaya Akomodasi</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 800.000">
                </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Uang Dinas</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 800.000">
                </div>
              </div>
              <!-- /.form-group -->
              </div>
            </div>
            <!-- /.col -->
          <!-- /.col -->
              <div class="col-md-6">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Bantrans</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 800.000">
                  </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Transportasi Keberangkatan</label>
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
                  <label>Biaya Transportasi Keberangkatan</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 800.000">
                  </div>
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
                  <label>Biaya Transportasi Kepulangan</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 800.000">
                  </div>
                </div>
                <!-- /.form-group -->
              </div>

              <div class="col-md-10">
                <div class="form-group">
                  <label for="exampleInputFile">A. Unggah Tagihan Transport Keberangkatan</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                    <div class="input-group-append">
                      <span class="input-group-text">Upload</span>
                    </div>
                  </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label for="exampleInputFile">B. Unggah Tagihan Transport Kepulangan</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                    <div class="input-group-append">
                      <span class="input-group-text">Upload</span>
                    </div>
                  </div>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label for="exampleInputFile">C. Unggah Tagihan Akomodasi</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                    <div class="input-group-append">
                      <span class="input-group-text">Upload</span>
                    </div>
                  </div>
                </div>
              </div>
              <br>
            </div>
              <br>
                <button type="submit" class="btn btn-success">Tambah Data</button>
              </div>
            
            <!-- /.row -->
            <br>
            <br>
            <br>

            <div class="row">
                <table id="example1" class="table table-bordered table-striped" style="border-radius:5px;">
                  <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                  <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">NIRP / Nama</th>
                    <th rowspan="2">Jabatan</th>
                    <th rowspan="2">Jadwal Dinas</th>
                    <th rowspan="2">Biaya Akomodasi</th>
                    <th rowspan="2">Uang Dinas</th>
                    <th rowspan="2">Uang Bantrans</th>
                    <th colspan="2">Biaya Transportasi</th>
                    <th colspan="3">Bukti Tagihan</th>
                    <th rowspan="2">Aksi</th>
                  </tr>
                  <tr>
                    <th>Keberangkatan</th>
                    <th>Kepulangan</th>
                      <th>A</th>
                      <th>B</th>
                      <th>C</th>
                  </tr>

                  </thead>

                  <tbody style="text-align:left; font-size: 1em;">
                  <tr>
                    <td>1</td>
                    <td>05XXXXXX / Dwityo Adi Nugroho</td>
                    <td>Kepala Seksi Manajemen Kompetensi & Kinerja</td>
                    <td>19-12-2023 s/d 22-12-2023</td>
                    <td>Rp 2.700.000,-</td>
                    <td>Rp 1.350.000,-</td>
                    <td>Rp 500.000,-</td>
                    <td>Rp 850.000,-</td>
                    <td>Rp 850.000,-</td>
                    <td class="text-center"><a href="tagihan_akomodasi.html" class="nav-link"><i class="fas fa-file" style="font-size:1.5em"></i></a></td>
                    <td class="text-center"><a href="tagihan_trans_berangkat.html" class="nav-link"><i class="fas fa-file" style="font-size:1.5em"></i></a></td>
                    <td class="text-center"><a href="tagihan_trans_kembali.html" class="nav-link"><i class="fas fa-file" style="font-size:1.5em"></i></a></td>
                    <td class="text-center">
                      <div>
                      <a class="btn bg-warning">
                        <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                      </a>
                      <a class="btn bg-danger">
                        <i class="fas fa-trash" style="font-size:1em;"></i>
                      </a>
                    </div>
                    </td>   
                  </tr>
                  </tbody>
                </table>

              </div>
            </form>
              </div><!-- Card-Body End -->

            <div class="card-footer">
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-paper-plane"></i>  KIRIM</button>
            </div>

              
            </div>
            
         
          </div>

    </section>