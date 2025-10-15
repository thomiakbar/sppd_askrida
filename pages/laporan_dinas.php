
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Laporan Perjalanan Dinas</h1>
        <!-- <?php echo $tipe_jenis;?> -->
      </div>
      
    </div>
  </div><!-- /.container-fluid -->
</section>


<section class="content">
  <div class="container-fluid">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
          <div class="inner">
            <p>Total Pengajuan</p>
            <h3><?php echo jumlah_pengajuan_sdm(); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_dinas" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
          <div class="inner">
            <p>Pengajuan Belum Disetujui</p>
            <h3><?php echo setuju_pengajuan_sdm("belum"); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_dinasbelum" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
          <div class="inner">
            <p>Pengajuan Sudah Disetujui</p>
            <h3><?php echo setuju_pengajuan_sdm("sudah"); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_dinassudah" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">


        <div class="card">
          <div class="card-header">
            <h3 class="card-title">List Perjalanan Dinas</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped ">
              <thead class="text-center">
                <tr>
                  <th >No.</th>
                  <th >No. Undangan</th>

                  <th >Jenis Perjalanan</th>
                  <th >Kota Tujuan</th>
                  <th >Agenda Dinas</th>
                  <th >Unit Dinas</th>
                  <th >Status</th>
                  <th >Disetujui</th>
                  <th >Dokumen</th>
                  <th >Pilihan</th>


                  
                </tr>

              </thead>
              <tbody>
                <?php for ($z=0; $z < total_undangan_dinas($tipe_jenis) ; $z++) { 
                  // code...
                  $zz=$z+1;
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   
                   <td><?php echo undangan_dinas($tipe_jenis,'nomor_undangan',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'jenis_perjalanan',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'lokasi_tujuan',$z); ?> - <?php echo undangan_dinas($tipe_jenis,'detil_tujuan',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'agenda_dinas',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'unit_terundang',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'status',$z); ?></td>
                   <td><?php echo undangan_dinas($tipe_jenis,'disetujui',$z); ?></td>
                   <td class="text-center py-0 align-middle"><a href="file-uploads/<?php echo undangan_dinas($tipe_jenis,'dokumen',$z); ?>" class="btn btn-info" target="_blank"><i class="fas fa-file"></i></a></td>
                   <td class="text-right py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <button onclick="lihat_pengajuan(this)" value="<?php echo undangan_dinas($tipe_jenis,'id_unit_terundang',$z); ?>" class="btn btn-<?php echo undangan_dinas($tipe_jenis,'mata',$z); ?>"><i class="fas fa-eye"></i></button>
                      
                      <?php echo undangan_dinas($tipe_jenis,'tombol_slip',$z); ?>

                    </div>
                  </td>

                </tr>

                <?php
              }
              ?>
            </tbody>

          </table>
        </div>
        <!-- /.card-body -->
      </div>


    </div>

  </div>
</div>


</section>
<!-- /.content -->



<button type="button" class="btn btn-default" data-toggle="modal" id="popup_edit" data-target="#modal-default2" hidden></button>

<div class="modal fade" id="modal-default2">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Pengajuan Undangan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="card-body table-responsive p-0" style="height: 600px;">



        <section class="content">

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Pengajuan Undangan Dinas</h3>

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

          <section class="content">
            <div class="container-fluid">
              <!-- Small boxes (Stat box) -->
              <div class="row">

                <div class="col-lg-3 col-6">
                  <!-- small box -->
                  <div class="small-box bg-warning">
                    <div class="inner">
                      <p>Sisa Anggaran</p>
                      <h3  id="rkap_total"></h3>

                    </div>
                    <div class="icon">
                      <i class="ion ion-stats-bars"></i>
                    </div>

                  </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                  <!-- small box -->
                  <div class="small-box bg-success">
                    <div class="inner">
                      <p>Pengajuan Anggaran</p>
                      <h3 id="sppd_total" ></h3>

                    </div>
                    <div class="icon">
                      <i class="ion ion-stats-bars"></i>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </section>


          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Daftar Pegawai Dinas</h3>

                  <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">

                    </div>
                  </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                  <table class="table table-hover table-striped">
                    <thead class="text-center">
                      <tr>
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Nama</th>
                        <th rowspan="2">Jabatan</th>
                        <th colspan="2">Jadwal</th>
                        <th colspan="2">Transportasi</th>
                        <th rowspan="2">Akomodasi</th>
                        <th rowspan="2">Uang Saku</th>
                        <th rowspan="2">Setuju Unit</th>
                      </tr>
                      <tr>
                        <th>Tanggal Keberangkatan</th>
                        <th>Tanggal Kepulangan</th>
                        <th>Trans. Keberangkatan</th>
                        <th>Trans. Kepulangan</th>
                      </tr>
                    </thead>
                    <tbody id="pegawai_dinas_fix">


                    </tbody>
                    <tfoot id="pegawai_dinas_total" >

                    </tfoot>
                  </table>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>

              <div class="col-6">
            <form action="fungsi/setuju_pengajuan.php" method="post">
              <input type="text" name="proses" value="2" hidden>
              <input type="text" name="unit_kerja_sppd" id="unit_kerja_sppd" hidden>
              <input type="text" name="id_pengajuan" id="id_pengajuan_setuju" hidden>

              <?php
      if ($flag_kepala_unit=="Y") {
        ?>
                <div class="card-body">
                  <div class="form-group">
                    <label>Keterangan</label>
                    <div id="keterangan_sdm">
                    
                    </div>
                  </div>
                  <div class="form-group">

                    <!-- <label>Disposisi</label> -->

                <div class="form-group" id="disposisi"></div>
                </div>
                  <div class="row">
                  <div class="form-group" id="tombol_setuju_sdm">
                    
                  </div>

                  <div class="form-group" id="tombol_tolak_sdm">
                    
                  </div>
                  </div>


                </div>

        <?php } ?>

            </form>
              </div>



          </div>

        </section>
      </div>
      
        
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>



<script type="text/javascript">




  function lihat_pengajuan(ok){

    var id_unit_terundang= ok.value;
    // alert(id_pegawai_dinas);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pengajuan_unit.php",
      data:{'id_unit_terundang':id_unit_terundang},
      headers : { 'Content-Type': undefined },
      success: function(data) {
    // alert(id_pegawai_dinas);

       $('#popup_edit').click();
       const tes = JSON.parse(data);
       var nomor_undangan=tes.nomor_undangan;
       var lokasi_tujuan=tes.lokasi_tujuan;
       var detil_tujuan=tes.detil_tujuan;
       var jenis_dinas=tes.jenis_dinas;
       var agenda_dinas=tes.agenda_dinas;
       var tesbaris=tes.tesbaris;
       var barisharga=tes.barisharga;
       var id_pengajuan_setuju=tes.id_pengajuan_setuju;
       var tombol_setuju=tes.tombol_setuju;
       var tombol_setuju_sdm=tes.tombol_setuju_sdm;
       var tombol_tolak_sdm=tes.tombol_tolak_sdm;
       var keterangan_sdm=tes.keterangan_sdm;
       var sppd_total=tes.total_anggaran;
       var rkap_total=tes.total_rkap;
       var unit_kerja_sppd=tes.unit_kerja_sppd;
       var disposisi=tes.disposisi;
    // alert(rkap_total);
    // alert(tombol_setuju);

       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nama_kota_edit').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;

       document.getElementById('pegawai_dinas_fix').innerHTML = tesbaris;
       document.getElementById('pegawai_dinas_total').innerHTML = barisharga;
       // document.getElementById('tombol_setuju').innerHTML = tombol_setuju;

       document.getElementById('id_pengajuan_setuju').value = id_pengajuan_setuju;
       document.getElementById('unit_kerja_sppd').value = unit_kerja_sppd;

       document.getElementById('sppd_total').innerHTML = sppd_total;
       document.getElementById('rkap_total').innerHTML = rkap_total;

       document.getElementById('tombol_tolak_sdm').innerHTML = tombol_tolak_sdm;
       document.getElementById('tombol_setuju_sdm').innerHTML = tombol_setuju_sdm;
       document.getElementById('keterangan_sdm').innerHTML = keterangan_sdm;
       document.getElementById('disposisi').innerHTML = disposisi;
     }
   });


  }

</script>