<?php 
// $id_pengajuan=$_REQUEST['id_pengajuan'];

?>
<input type="text" id="id_pengajuan" name="id_pengajuan" value="<?php echo $id_pengajuan;?>" hidden>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Pengajuan Pegawai Dinas</h1>
      </div>
      <!-- <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">DataTables</li>
        </ol>
      </div> -->
    </div>
  </div><!-- /.container-fluid -->
</section>

<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Pengajuan Pegawai Dinas <hr><b><?php echo cek_undangan("nomor_undangan",$id_pengajuan);?></b></h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_pengajuan" enctype="multipart/form-data">


              <div class="row">
                <div class="col-md-6">







                  <!-- /.form-group -->



                  <div class="form-group">
                    <label>Jenis Perjalanan Dinas</label>
                    <select name="id_jenis_perj" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" disabled>
                      <?php echo cek_undangan("jenis_perjalanan",$id_pengajuan);?>

                    </select>
                  </div> 



                  <div class="form-group">
                    <label>Tujuan Perjalanan Dinas</label>
                    <select name="id_tujuan_perj_dinas" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" disabled>
                      <?php echo cek_undangan("tujuan_perjalanan",$id_pengajuan);?>
                      
                    </select>
                  </div> 



                  <div class="form-group">
                    <label>Kota Tujuan</label>
                    <select name="id_kota" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" disabled>
                      <?php echo cek_undangan("lokasi_tujuan",$id_pengajuan);?>

                    </select>
                  </div> 


                  <div class="form-group">
                    <label>Detil Tujuan</label>
                    <input type="text" name="detil_tujuan" class="form-control" value="<?php echo cek_undangan("detil_tujuan",$id_pengajuan); ?>"  disabled>
                  </div>


                  <div class="form-group">
                    <label>Agenda Dinas</label>
                    <textarea rows="3" class="form-control" name="agenda" disabled ><?php echo cek_undangan("agenda_dinas",$id_pengajuan); ?></textarea >
                  </div>

                </div>


                <div class="col-md-6">


                  <div class="form-group">
                    <label for="uploadFile"> Dokumen</label>


                    <div class="form-group">

                      <div class="btn-group btn-group-sm">
                        <a href="file-uploads/<?php echo cek_undangan('dokumen',$id_pengajuan); ?>" class="btn btn-info" target="_blank"><i class="fas fa-file"></i></a>
                      </div>
                    </div>



                    

                  </div>



                  <div class="form-group">
                    <label>Unit Kerja Terundang</label>
                    <div>
                      <?php echo cek_undangan('unit_terundang',$id_pengajuan); ?>
                    </div>
                    <br>
                    <div id="hasil_pilih"></div>
                  </div>



                </div>

                <br>
                
                <a class="btn btn-default" href="javascript:window.history.go(-1)">Kembali</a>
              </div>
            </form>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Daftar Pegawai Dinas</h3>
                <br>
                
              </div>

              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped">
                  <thead class="text-center">
                    <tr>
                      <th rowspan="2">No.</th>
                      <th rowspan="2">Nama</th>
                      <th style="width:10px" rowspan="2" >Jabatan</th>
                      <th colspan="2">Jadwal</th>
                      <th colspan="2">Transportasi</th>
                      <th rowspan="2">Akomodasi</th>
                      <!-- <th rowspan="2">Uang Saku</th> -->
                      <th rowspan="2">Pilihan</th>
                    
                    </tr>
                    <tr>
                      <th>Tanggal Keberangkatan</th>
                      <th>Tanggal Kepulangan</th>
                      <th>Trans. Keberangkatan</th>
                      <th>Trans. Kepulangan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php for ($z=0; $z < total_pegawai_dinas($id_pengajuan) ; $z++) { 
                      $zz=$z+1;
                      ?>
                      <tr>
                       <td rowspan="2"><?php echo $zz; ?></td>
                       <td rowspan="2"><?php echo pegawai_dinas('nama_karyawan',$z,$id_pengajuan); ?></td>
                       <td rowspan="2"><?php echo pegawai_dinas('jabatan',$z,$id_pengajuan); ?></td>

                       <td rowspan="2"><?php echo pegawai_dinas('tgl_dinas_awal',$z,$id_pengajuan); ?><hr><?php echo pegawai_dinas('pukul_dinas_awal',$z,$id_pengajuan); ?></td>
                       <td rowspan="2"><?php echo pegawai_dinas('tgl_dinas_akhir',$z,$id_pengajuan); ?><hr><?php echo pegawai_dinas('pukul_dinas_akhir',$z,$id_pengajuan); ?></td>
                       <td ><?php echo pegawai_dinas('transportasi_awal',$z,$id_pengajuan); ?><hr><?php echo pegawai_dinas('estimasi_trans_awal',$z,$id_pengajuan); ?></td>
                       <td ><?php echo pegawai_dinas('transportasi_akhir',$z,$id_pengajuan); ?><hr><?php echo pegawai_dinas('estimasi_trans_akhir',$z,$id_pengajuan); ?></td>
                       <td ><?php echo pegawai_dinas('akomodasi',$z,$id_pengajuan); ?><hr><?php echo pegawai_dinas('estimasi_akomodasi',$z,$id_pengajuan); ?></td>
                       <td></td>
                       



                     </tr>

                     <tr>

                      <td>
                        <b><a href="<?php echo pegawai_dinas('tiket_awal',$z,$id_pengajuan); ?>" target="_blank"><?php echo pegawai_dinas('detil_trans_awal',$z,$id_pengajuan); ?></a>
                          <hr>
                          <?php echo pegawai_dinas('harga_trans_awal',$z,$id_pengajuan); ?>

                        </td>
                        <td>
                          <b>
                            <a href="<?php echo pegawai_dinas('tiket_akhir',$z,$id_pengajuan); ?>" target="_blank"><?php echo pegawai_dinas('detil_trans_akhir',$z,$id_pengajuan); ?></a>
                            <hr>
                            <?php echo pegawai_dinas('harga_trans_akhir',$z,$id_pengajuan); ?>

                          </td>

                          <td><b>
                            <?php echo pegawai_dinas('fix_akomodasi',$z,$id_pengajuan); ?>
                            <hr>
                            <?php echo pegawai_dinas('harga_akomodasi',$z,$id_pengajuan); ?></td>
                            <!-- <td><b><?php echo pegawai_dinas('uang_saku',$z,$id_pengajuan); ?></td> -->

                              <td class="text-center py-0 align-middle">
                                <div class="btn-group btn-group-sm">

                                  <button onclick="tampil_pegawai(this)" value="<?php echo pegawai_dinas('id_pegawai_dinas',$z,$id_pengajuan); ?>" class="btn btn-default" title="Transportasi"><i class="fas fa-plane"></i></button>

                                  <button onclick="tampil_akomodasi(this)" value="<?php echo pegawai_dinas('id_pegawai_dinas',$z,$id_pengajuan); ?>" class="btn btn-default"><i class="fas fa-home" title="Akomodasi"></i></button>

                                  <button onclick="tampil_tiket(this)" value="<?php echo pegawai_dinas('id_pegawai_dinas',$z,$id_pengajuan); ?>" class="btn btn-default"><i class="fas fa-money-bill" title="Tiket"></i></button>
                                </div>
                              </td>

                            </tr>


                          <?php } ?>

                        </tbody>
                      </table>
                    </div>
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
                </div>
              </div>


            </div>

          </div>
        </div>


      </section>



      <button type="button" class="btn btn-default" data-toggle="modal" id="popup_edit" data-target="#pop_pegawai" hidden></button>

      <div class="modal fade" id="pop_pegawai">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pengajuan Perjalanan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="card-body table-responsive p-0" style="height: 600px;">



              <section class="content">

                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Pengajuan Perjalanan Dinas</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                      </button>

                    </div>
                  </div>
                  <div class="card-body">
                    <div class="col-md-6">
                      <dl class="row">
                        <dt class="col-sm-4">Nomor Undangan</dt>
                        <dd class="col-sm-8"  id="nomor_undangan_edit" ></dd>

                        <dt class="col-sm-4">Jenis Perjalanan Dinas</dt>
                        <dd class="col-sm-8" id="jenis_dinas_edit" ></dd>

                        <dt class="col-sm-4">Lokasi Tujuan</dt>
                        <dd class="col-sm-8" id="nama_kota_edit" ></dd>
                        <dt class="col-sm-4">Detil Tujuan</dt>
                        <dd class="col-sm-8" id="detil_tujuan_edit" ></dd>
                        <dt class="col-sm-4">Agenda Dinas</dt>
                        <dd class="col-sm-8" id="agenda_dinas_edit" ></dd>

                      </dl>
                    </div>
                  </div>

                </div>

                <form action="update_umum" method="post" enctype="multipart/form-data"  >
                  <input type="text" name="id_pegawai_dinas" id="id_pegawai_dinas_edit" hidden>
                  <input type="text" name="tipe_aksi" value="transportasi" hidden>

                  <div class="col-12">
                    <div class="card">

                      <!-- /.card-header -->
                      <div class="row">

                        <div class="col-md-6">
                          <div  class="form-group">
                            <label>Nama Pegawai</label>
                            <input type="text" class="form-control" id="nama_karyawan_edit"  disabled>
                          </div>
                        </div>
                        <div class="col-md-6">



                          <div  class="form-group">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" id="jabatan_edit"  disabled>
                          </div>

                        </div>
                      </div>
                      <div class="row">



                        <div class="col-md-6">
                          <div  class="form-group">
                            <p>Transportasi Keberangkatan</p>
                            <input type="text" class="form-control" id="ket_transportasi_awal_edit"  disabled>
                          </div>


                          <div  class="form-group">
                            <p>Nama Transportasi Keberangkatan</p>
                            <input type="text" class="form-control" name="detil_keberangkatan" id=""  >
                          </div>

                          <div  class="form-group">
                            <p>Harga Transportasi Keberangkatan</p>
                            <input type="text" onkeyup="formatangka(this)" class="form-control" name="harga_keberangkatan" id=""  >
                          </div>

                          

                        </div>


                        <div class="col-md-6">
                          <div  class="form-group">
                            <p>Transportasi Kepulangan</p>
                            <input type="text" class="form-control" id="transportasi_akhir_ket_edit"  disabled>
                          </div>


                          <div  class="form-group">
                            <p>Nama Transportasi Kepulangan</p>
                            <input type="text" class="form-control" name="detil_kepulangan" id=""  >
                          </div>

                          <div  class="form-group">
                            <p>Harga Transportasi Kepulangan</p>
                            <input type="text" onkeyup="formatangka(this)" class="form-control" name="harga_kepulangan" id=""  >
                          </div>



                        </div>


                      </div>
                      

                      <div class="modal-footer justify-content-between">

                        <button type="submit" name="submit" value="satu" class="btn btn-info">Simpan</button>
                        <button type="submit" name="submit" value="semua" class="btn btn-info">Simpan Untuk Semua</button>
                      </div>


                      <!-- /.card -->
                    </div>







                  </div>
                </form>

              </section>
            </div>
            <?php
            if ($flag_kepala_unit=="Y") {
              ?>
              <div id="tombol_setuju" class="modal-footer justify-content-between">

              <?php } ?>



            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>

      <button type="button" class="btn btn-default" data-toggle="modal" id="popup_akomodasi" data-target="#pop_akomodasi" hidden></button>

      <div class="modal fade" id="pop_akomodasi">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Akomodasi Dinas</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="card-body table-responsive p-0" style="height: 600px;">



              <section class="content">

                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                      </button>

                    </div>
                  </div>
                  <div class="card-body">
                    <div class="col-md-12">
                      <dl class="row">
                        <dt class="col-sm-6">Nomor Undangan</dt>
                        <dd class="col-sm-6"  id="ak_nomor_undangan_edit" ></dd>

                        <dt class="col-sm-6">Jenis Perjalanan Dinas</dt>
                        <dd class="col-sm-6" id="ak_jenis_dinas_edit" ></dd>
                        <dt class="col-sm-6">Lokasi Tujuan</dt>
                        <dd class="col-sm-6" id="ak_nama_kota_edit" ></dd>
                        <dt class="col-sm-6">Detil Tujuan</dt>
                        <dd class="col-sm-6" id="ak_detil_tujuan_edit" ></dd>
                        <dt class="col-sm-6">Agenda Dinas</dt>
                        <dd class="col-sm-6" id="ak_agenda_dinas_edit" ></dd>

                      </dl>
                    </div>
                  </div>

                </div>

                <form action="update_umum" method="post" enctype="multipart/form-data"  >
                  <input type="text" name="id_pegawai_dinas" id="ak_id_pegawai_dinas_edit" hidden>
                  <input type="text" name="tipe_aksi" value="akomodasi" hidden>

                  <!-- <input type="text" name="id_akomodasi" id="id_akomodasi" hidden > -->
                  <div class="col-12">
                    <div class="card">

                      <!-- /.card-header -->
                      
                      <div class="row">
                      </div>
                      <div class="card">
                        <div class="card-header">
                          <h3 class="card-title">Pengajuan</h3>
                        </div>
                        <div class="row">
                          <div class="card-body">
                            <div class="form-group">
                              <dl class="row">
                                <dt class="col-sm-6">Pengajuan Akomodasi</dt>
                                <dd class="col-sm-6"  id="akomodasi_edit" ></dd>

                                <dt class="col-sm-6">Estimasi Akomodasi</dt>
                                <dd class="col-sm-6"  id="estimasi_akomodasi_edit" ></dd>
                              </dl>
                              
                            </div>
                          </div>
                        </div>
                      </div>


                      <div class="card">
                        <div class="card-header">
                          <h3 class="card-title">Realisasi</h3>           
                        </div>
                        <div class="row">
                          <div class="card-body">

                            <div class="col-md-12">
                            <?php
                            if($pj_akomodasi== "2"){

                            ?>                            
                              <div class="form-group">
                                <label>Penanggung Jawab Akomodasi</label>
                                <!-- <?php echo $id_pengajuan;?> -->
                                <select name="id_pj_akomodasi" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" onchange="lihat_pj_akomodasi(this)" required>
                                  <option value="<?php echo jenis_pj_akomodasi('id')?>" id="id_pj_akomodasi"></option>
                                  
                                </select>
                              </div>

                              <div class="form-group">
                                <label>Pilih Akomodasi</label>
                                <!-- <?php echo $id_pengajuan;?> -->
                                <select name="id_akomodasi" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1">
                                  <option value="0" >--Pilih--</option>
                                  <?php 
                                  for ($a=0; $a < total_akomodasi($id_pengajuan) ; $a++) { 


                                    echo "<option value='".all_akomodasi("id_akomodasi",$id_pengajuan,$a)."'>".all_akomodasi("deskripsi_hotel",$id_pengajuan,$a)."</option>";

                                  }
                                  ?>
                                </select>
                              </div> 


                              <div  class="form-group">
                                <p>Harga Akomodasi</p>

                                <input type="text" onkeyup="formatangka(this)" class="form-control" id="harga_akomodasi" name="harga_akomodasi" id=""  >
                              </div>
                              <?php
                              }
                              else{
                                ?>


                              <div class="form-group">
                                <label>Penanggung Jawab Akomodasi</label>
                                <!-- <?php echo $id_pengajuan;?> -->
                                <select name="id_pj_akomodasi" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" onchange="lihat_pj_akomodasi(this)" required>
                                  <option value="<?php echo jenis_pj_akomodasi('id')?>" id="id_pj_akomodasi"></option>   
                                </select>
                              </div>

                              <div class="form-group">
                                <label>Pilih Akomodasi</label>
                                <!-- <?php echo $id_pengajuan;?> -->
                                <select name="id_akomodasi" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1">
                                  <option value="0" >--Pilih--</option>
                                  <?php 
                                  for ($a=0; $a < total_akomodasi($id_pengajuan) ; $a++) { 


                                    echo "<option value='".all_akomodasi("id_akomodasi",$id_pengajuan,$a)."'>".all_akomodasi("deskripsi_hotel",$id_pengajuan,$a)."</option>";

                                  }
                                  ?>
                                </select>
                              </div> 


                              <div  class="form-group">
                                <p>Harga Akomodasi</p>

                                <input type="text" onkeyup="formatangka(this)" class="form-control" id="harga_akomodasi" name="harga_akomodasi" id=""  >
                              </div>


                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="modal-footer justify-content-between">

                        <button type="submit" name="submit" value="satu" class="btn btn-info">Simpan</button>
                        <button type="submit" name="submit" value="semua" class="btn btn-info">Simpan Untuk Semua</button>
                      </div>


                      <!-- /.card -->
                    </div>







                  </div>
                </form>

              </section>
            </div>
            <?php
            if ($flag_kepala_unit=="Y") {
              ?>
              <div id="tombol_setuju" class="modal-footer justify-content-between">

              <?php } ?>



            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>


      <button type="button" class="btn btn-default" data-toggle="modal" id="popup_tiket" data-target="#pop_tiket" hidden></button>

      <div class="modal fade" id="pop_tiket">
        <div class="modal-dialog ">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tiket Transportasi</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="card-body table-responsive p-0" style="height: 600px;">



              <section class="content">

                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                      </button>

                    </div>
                  </div>
                  <div class="card-body">
                    <div class="col-md-12">
                      <dl class="row">
                        <dt class="col-sm-6">Nomor Undangan</dt>
                        <dd class="col-sm-6"  id="tik_nomor_undangan_edit" ></dd>

                        <dt class="col-sm-6">Jenis Perjalanan Dinas</dt>
                        <dd class="col-sm-6" id="tik_jenis_dinas_edit" ></dd>
                        <dt class="col-sm-6">Lokasi Tujuan</dt>
                        <dd class="col-sm-6" id="tik_nama_kota_edit" ></dd>
                        <dt class="col-sm-6">Detil Tujuan</dt>
                        <dd class="col-sm-6" id="tik_detil_tujuan_edit" ></dd>
                        <dt class="col-sm-6">Agenda Dinas</dt>
                        <dd class="col-sm-6" id="tik_agenda_dinas_edit" ></dd>

                      </dl>
                    </div>
                  </div>

                </div>

                <form action="update_umum" method="post" enctype="multipart/form-data"  >

                  <input type="text" name="id_pegawai_dinas" id="tik_id_pegawai_dinas_edit" hidden>
                  <input type="text" name="tipe_aksi" value="tiket" hidden>
                  <div class="col-12">
                    <div class="card">

                      <!-- /.card-header -->
                      
                      <div class="row">
                        <div class="col-md-12">
                          <div class="form-group">
                            <p>Tiket</p>
                            <div id="tiket_awal"></div>
                            <div id="tiket_akhir"></div>
                            
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="form-group">
                            <p>Upload Tiket Keberangkatan</p>

                            <div class="input-group">
                              <div class="custom-file">
                                <input type="file" class="custom-file-input" id="uploadFile" name="tiket_keberangkatan">
                                <label class="custom-file-label" for="uploadFile">pilih file</label>
                              </div>
                              <div class="input-group-append">
                                <span class="input-group-text">Upload</span>
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <p>Upload Tiket Kepulangan</p>

                            <div class="input-group">
                              <div class="custom-file">
                                <input type="file" class="custom-file-input" id="uploadFile" name="tiket_kepulangan">
                                <label class="custom-file-label" for="uploadFile">pilih file</label>
                              </div>
                              <div class="input-group-append">
                                <span class="input-group-text">Upload</span>
                              </div>
                            </div>
                          </div>
                        </div>




                      </div>
                      

                      <div class="modal-footer justify-content-between">

                        <button type="submit" name="submit" value="satu" class="btn btn-info">Simpan</button>
                        <button type="submit" name="submit" value="semua" class="btn btn-info">Simpan Untuk Semua</button>
                      </div>


                      <!-- /.card -->
                    </div>







                  </div>
                </form>

              </section>
            </div>
            <?php
            if ($flag_kepala_unit=="Y") {
              ?>
              <div id="tombol_setuju" class="modal-footer justify-content-between">

              <?php } ?>



            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>


      <script type="text/javascript">

       function hapus_pegawai(ok){
        var id_pegawai_dinas= ok.value;
        if (confirm("Apa anda yakin ingin menghapus?")) {
          $.ajax({
            type: 'POST',
            url: "fungsi/hapus_pegawai_dinas.php",
            data:{'id_pegawai_dinas':id_pegawai_dinas},
            headers : { 'Content-Type': undefined },
            success: function(data) {
              location.reload(true);

            }
          });

        }else{


        }


      }


      function formatangka(el) {

        el.value =  el.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
        mystring = el.value.replace(/\./g,'');
        document.getElementById('estimasi_harga').value = mystring;

      }


      function lihat_akomodasi(ok){

        var nirp= ok.value;
        var keterangan="hotel";
        var id_pengajuan=document.getElementById('id_pengajuan').value;
    // alert(id_pengajuan);
        $.ajax({
          type: 'POST',
          url: "fungsi/cek_akomodasi.php",
          data:{'nirp':nirp,'keterangan':keterangan,'id_pengajuan':id_pengajuan},
          headers : { 'Content-Type': undefined },
          success: function(data) {

           const tes = JSON.parse(data);
           var nirp=tes.nirp;
           var bintang=tes.bintang;
           var level=tes.level;
           var ket_bintang=tes.ket_bintang;
           var tesbaris=tes.tesbaris;
       // alert(ket_bintang);

           document.getElementById('konteks_akomodasi').innerHTML = ket_bintang;
           document.getElementById('akomodasi_cek').innerHTML = tesbaris;
           document.getElementById('informasi_akomodasi').style.display = "none";


         }
       });


      }

      function detil_akomodasi(ok){

        var id_akomodasi= ok.value;
        var keterangan="detil";
       // alert(id_akomodasi);

        $.ajax({
          type: 'POST',
          url: "fungsi/cek_akomodasi.php",
          data:{'id_akomodasi':id_akomodasi,'keterangan':keterangan},
          headers : { 'Content-Type': undefined },
          success: function(data) {

           const tes = JSON.parse(data);
           var informasi=tes.informasi;
           var estimasi_harga=tes.estimasi_harga;
       // alert(informasi);
           document.getElementById('informasi_akomodasi').style.display = "block";
           document.getElementById('informasi_akomodasi').innerHTML = informasi;
           document.getElementById('estimasi_akomodasi').value = estimasi_harga;


         }
       });


      }


      function tampil_pegawai(ok){

        var id_pegawai_dinas= ok.value;
        var id_pengajuan=document.getElementById('id_pengajuan').value;
       // alert(id_akomodasi);
       // alert(id_pegawai_dinas);


        $.ajax({
          type: 'POST',
          url: "fungsi/cek_pegawai_dinas.php",
          data:{'id_pegawai_dinas':id_pegawai_dinas, 'id_pengajuan':id_pengajuan},
          headers : { 'Content-Type': undefined },
          success: function(data) {
           $('#popup_edit').click();

           const tes = JSON.parse(data);
           var id_pegawai_dinas=tes.id_pegawai_dinas;
           var id_pengajuan=tes.id_pengajuan;
           var nomor_undangan=tes.nomor_undangan;
           var jenis_dinas=tes.jenis_dinas;
           var nama_kota=tes.nama_kota;
           var detil_tujuan=tes.detil_tujuan;
           var agenda_dinas=tes.agenda_dinas;
           var nama_karyawan=tes.nama_karyawan;
           var jabatan=tes.jabatan;
           var ket_transportasi_awal=tes.ket_transportasi_awal;
           var transportasi_akhir_ket=tes.transportasi_akhir_ket;
           
     // alert(transportasi_akhir_ket);

          document.getElementById('id_pegawai_dinas_edit').value = id_pegawai_dinas;
           document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
           document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
           document.getElementById('nama_kota_edit').innerHTML = nama_kota;
           document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
           document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;
           document.getElementById('nama_karyawan_edit').value = nama_karyawan;
           document.getElementById('jabatan_edit').value = jabatan;
           document.getElementById('ket_transportasi_awal_edit').value = ket_transportasi_awal;
           document.getElementById('transportasi_akhir_ket_edit').value = transportasi_akhir_ket;
           


         }
       });


      }

      function tampil_akomodasi(ok){

        var id_pegawai_dinas= ok.value;
        var id_pengajuan=document.getElementById('id_pengajuan').value;
       // alert(id_akomodasi);

        $.ajax({
          type: 'POST',
          url: "fungsi/cek_pegawai_dinas.php",
          data:{'id_pegawai_dinas':id_pegawai_dinas,'id_pengajuan':id_pengajuan},
          headers : { 'Content-Type': undefined },
          success: function(data) {
           $('#popup_akomodasi').click();

           const tes = JSON.parse(data);
           var id_pegawai_dinas=tes.id_pegawai_dinas;
           var id_pengajuan=tes.id_pengajuan;
           var nomor_undangan=tes.nomor_undangan;
           var nama_kota=tes.nama_kota;
           var detil_tujuan=tes.detil_tujuan;
           var jenis_dinas=tes.jenis_dinas;
           var agenda_dinas=tes.agenda_dinas;
           var detil_akomodasi=tes.detil_akomodasi;
           var akomodasi=tes.akomodasi;
           var estimasi_akomodasi=tes.estimasi_akomodasi;
           
     // alert(transportasi_akhir_ket);


           document.getElementById('ak_nomor_undangan_edit').innerHTML = nomor_undangan;
           document.getElementById('ak_jenis_dinas_edit').innerHTML = jenis_dinas;
           document.getElementById('ak_nama_kota_edit').innerHTML = nama_kota;
           document.getElementById('ak_detil_tujuan_edit').innerHTML = detil_tujuan;
           document.getElementById('ak_agenda_dinas_edit').innerHTML = agenda_dinas;
           document.getElementById('akomodasi_edit').innerHTML = detil_akomodasi;
           document.getElementById('estimasi_akomodasi_edit').innerHTML = estimasi_akomodasi;
           document.getElementById('ak_id_pegawai_dinas_edit').value = id_pegawai_dinas;
           document.getElementById('id_akomodasi').value = akomodasi;


         }
       });


      }


      function tampil_tiket(ok){

        var id_pegawai_dinas= ok.value;
        var id_pengajuan= document.getElementById('id_pengajuan').value;

       // alert(id_akomodasi);

        $.ajax({
          type: 'POST',
          url: "fungsi/cek_pegawai_dinas.php",
          data:{'id_pegawai_dinas':id_pegawai_dinas, 'id_pengajuan':id_pengajuan},
          headers : { 'Content-Type': undefined },
          success: function(data) {
           $('#popup_tiket').click();

           const tes = JSON.parse(data);
           var nomor_undangan=tes.nomor_undangan;
           var nama_kota=tes.nama_kota;
           var detil_tujuan=tes.detil_tujuan;
           var jenis_dinas=tes.jenis_dinas;
           var agenda_dinas=tes.agenda_dinas;
           var detil_akomodasi=tes.detil_akomodasi;
           var id_pegawai_dinas=tes.id_pegawai_dinas;
           var id_pengajuan=tes.id_pengajuan;
           var tiket_awal=tes.tiket_awal;
           var tiket_akhir=tes.tiket_akhir;
     // alert(tiket_awal);


           document.getElementById('tik_nomor_undangan_edit').innerHTML = nomor_undangan;
           document.getElementById('tik_jenis_dinas_edit').innerHTML = jenis_dinas;
           document.getElementById('tik_nama_kota_edit').innerHTML = nama_kota;
           document.getElementById('tiket_awal').innerHTML = tiket_awal;
           document.getElementById('tiket_akhir').innerHTML = tiket_akhir;
           document.getElementById('tik_detil_tujuan_edit').innerHTML = detil_tujuan;
           document.getElementById('tik_agenda_dinas_edit').innerHTML = agenda_dinas;
           document.getElementById('tik_id_pegawai_dinas_edit').value = id_pegawai_dinas;


         }
       });


      }


      function trans_awal(){

       document.getElementById('trans_awal').style.display = "block";
     }

     function trans_akhir(){

       document.getElementById('trans_akhir').style.display = "block";
     }

     function jam_awal(){

       document.getElementById('jam_awal').style.display = "block";
     }
     function jam_akhir(){

       document.getElementById('jam_akhir').style.display = "block";
     }

   </script>