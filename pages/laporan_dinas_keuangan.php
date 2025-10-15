
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Laporan Keuangan Perjalanan Dinas</h1>
        <?php echo $tipe_jenis;?>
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
            <h3><?php echo jumlah_pengajuan_keu(); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_keu" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
          <div class="inner">
            <p>Pengajuan Belum Diproses</p>
            <h3><?php echo setuju_pengajuan_keu("belum"); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_keubelum" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
          <div class="inner">
            <p>Pengajuan Sudah Diproses</p>
            <h3><?php echo setuju_pengajuan_keu("sudah"); ?></h3>

          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
          <a href="laporan_keusudah" class="small-box-footer">Lihat  <i class="fas fa-arrow-circle-right"></i></a>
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
                  <th >Dokumen</th>
                  <!-- <th >SPPD</th> -->

                  <th >Pilihan</th>


                  
                </tr>

              </thead>
              <tbody>
                <?php for ($z=0; $z < total_undangan_dinas_keu($tipe_jenis) ; $z++) { 
                  // code...
                  $zz=$z+1;
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'nomor_undangan',$z); ?></td>
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'jenis_perjalanan',$z); ?></td>
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'lokasi_tujuan',$z); ?> - <?php echo undangan_dinas_keu($tipe_jenis,'detil_tujuan',$z); ?></td>
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'agenda_dinas',$z); ?></td>
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'unit_terundang',$z); ?></td>
                   <td><?php echo undangan_dinas_keu($tipe_jenis,'status',$z); ?></td>

                   <td class="text-center py-0 align-middle"><a href="file-uploads/<?php echo undangan_dinas_keu($tipe_jenis,'dokumen',$z); ?>" class="btn btn-info" target="_blank"><i class="fas fa-file"></i></a></td>


                   <!-- <td class="text-center py-0 align-middle"><a href="fungsi/cetak_sppd.php" rel="noopener" target="_blank" class="btn btn-default"><i class="fas fa-print"></i> </a></td> -->


                   <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <!-- <button onclick="lihat_pengajuan(this)" value="<?php echo undangan_dinas_keu($tipe_jenis,'id_pengajuan',$z); ?>" class="btn btn-success"><i class="fas fa-eye"></i></button> -->

                        
                      <button onclick="lihat_pengajuan(this)" value="<?php echo undangan_dinas_keu($tipe_jenis,'id_pengajuan',$z);?>" class="btn btn-default"><i class="fas fa-eye"></i></button>
                      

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
          <h4 class="modal-title"> Data Keuangan Pengajuan Perjalanan</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="card-body table-responsive p-0" style="height: 600px;">



          <section class="content">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Keuangan Perjalanan Dinas</h3>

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
              
            <div class="card-header">
            <h3 class="card-title">Uang Saku</h3>
            </div>
            <div class="card-body">


            <div id="form_uangsaku">

            <form action="fungsi/realisasi.php" method="post">
            <input type="hidden" id="nomor_undangan_gokil1" name="nomor_undangan">
            <input type="hidden"  name="jenis" value="uangsaku">

              <div class="row" >

                <div class="col-2"> <label>Pilih Bank :</label>
                </div>

                <div class="col-4">
                  <select name="id_bank" class="form-control">
                    <option>-- Pilih Bank --</option>
                    <?php for($kon=0;$kon<total_bank();$kon++){ 

                      echo "<option value='".list_bank('nomor_akun',$kon)."'>".list_bank('nama_bank',$kon)."</option>";

                    } ?>

                    
                  </select>
                </div>

                <div class="col-2">
                <button type="submit" class="btn btn-default form-control">Realisasi</button>
              </div>

              </div>
              <br>


              </form>
            </div>

            <div class="col-2" id="jurnal_uangsaku"></div>


              <br>



              <div class="row" >
                <div class="col-2" id="slip_uangsaku" >
              <!-- <a href="pages/print_excel.php" class="btn btn-info">Slip Transportasi </a> -->
                </div>
              </div>
            </div>

              <hr>
              
              
              <div class="card-header">
            <h3 class="card-title">Akomodasi</h3>
            </div>
            <div class="card-body">



            <form action="fungsi/realisasi.php" method="post">
            <input type="hidden" id="nomor_undangan_gokil2" name="nomor_undangan">
            <input type="hidden"  name="jenis" value="akomodasi">


               <div class="row" >

                <div class="col-2"> <label>Pilih Bank :</label>
                </div>

                <div class="col-4">
                  <select name="id_bank" class="form-control">
                    <option>-- Pilih Bank --</option>
                    <?php for($kon=0;$kon<total_bank();$kon++){ 

                      echo "<option value='".list_bank('nomor_akun',$kon)."'>".list_bank('nomor_akun',$kon)." - ".list_bank('nama_bank',$kon)."</option>";

                    } ?>

                    
                  </select>
                </div>

                <div class="col-2">
                <button type="submit" class="btn btn-default form-control">Realisasi</button>
              </div>

              </div>

              </form>
            
              <br>
              <div class="row" >

              <div class="form-group" style="padding: 5px;">
              <a href="pages/print_excel.php" class="btn btn-info">Slip Akomodasi </a>
                </div>
              </div>

            </div>


            <hr>



            <div class="card-header">
            <h3 class="card-title">Transportasi</h3>
            </div>
            <div class="card-body">

            <div id="form_transportasi">


            <form action="fungsi/realisasi.php" method="post">
            <input type="hidden" id="nomor_undangan_gokil3" name="nomor_undangan">
            <input type="hidden"  name="jenis" value="transportasi">

            <div class="row" >

                <div class="col-2"> <label>Pilih Bank :</label>
                </div>

                <div class="col-4">
                  <select name="id_bank" class="form-control">
                    <option>-- Pilih Bank --</option>
                    <?php for($kon=0;$kon<total_bank();$kon++){ 

                      echo "<option value='".list_bank('nomor_akun',$kon)."'>".list_bank('nomor_akun',$kon)." - ".list_bank('nama_bank',$kon)."</option>";

                    } ?>

                    
                  </select>
                </div>


                <div class="col-2">
                <button type="submit" class="btn btn-default form-control">Realisasi</button>
              </div>


              </div>
              <br>


              
              </form>
            </div>

            <div class="col-2" id="jurnal_transportasi"></div>


              <br>
              <div class="row" >

               <div class="col-2" id="slip_transportasi" >
                </div>
            </div>
            </div>
            <hr>
            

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
                      <th >No.</th>
                      <th >Nama</th>
                      <th >Jabatan</th>
                      <th >Transportasi</th>
                      <th >Akomodasi</th>
                      <th >Uang Saku</th>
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




          


        </div>

        </section>
      </div>
        <?php
          // if ($flag_kepala_unit=="Y") {
            ?>
                  <div id="tombol_selesai" class="modal-footer justify-content-between">

          <?php 
        // } 
        ?>


        
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


<button type="button" class="btn btn-default" data-toggle="modal" id="popup_selesai" data-target="#modal-selesai" hidden></button>

<div class="modal fade" id="modal-selesai">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"> Pilih item yang akan direalisasi</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <form method="post" action="fungsi/realisasi_jurnal.php">
        <div class="card-body table-responsive p-0" >
          <section class="content">

            <div class="card">
              <div class="card-body">
              <input type="text" name="id_pengajuan" id="id_pengajuan_selesai" hidden>
              <div class="input-group mb-3">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                    <input type="radio" name="jenis" value="1" aria-label="Checkbox for following text input">
                  </div>
                </div>
                <input type="disabled" class="form-control" aria-label="Text input with checkbox" value=" Dinas dan Transport">
              </div>  

              <div class="input-group mb-3">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                    <input type="radio" name="jenis" value="2" aria-label="Checkbox for following text input">
                  </div>
                </div>
                <input type="disabled" class="form-control" aria-label="Text input with checkbox" value=" Akomodasi">
              </div>

              <div class="input-group mb-3">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                    <input type="radio" name="jenis" value="3" aria-label="Checkbox for following text input">
                  </div>
                </div>
                <input type="disabled" class="form-control" aria-label="Text input with checkbox" value=" Semua">
              </div>
            
            </div>

            </div>

        </section>
      </div>
      
      <button type="submit"   class="btn btn-info">Realisasi</button>
        </form>

        
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

<script type="text/javascript">


  function selesai_pengajuan(ok){
    var id_pengajuan=ok.value;
    // alert(id_pengajuan);
    $('#popup_selesai').click();
    document.getElementById('id_pengajuan_selesai').value = id_pengajuan;

  }

  function lihat_pengajuan(ok){

    var id_pengajuan= ok.value;
    // alert(id_pengajuan);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pengajuan_umum.php",
      data:{'id_pengajuan':id_pengajuan},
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
       var keubaris=tes.keubaris;
       var keuharga=tes.keuharga;
       var id_pengajuan_setuju=tes.id_pengajuan_setuju;
       var tombol_setuju=tes.tombol_setuju;
       var tombol_selesai=tes.tombol_selesai;
       var slip_transportasi=tes.slip_transportasi;
       var slip_uangsaku=tes.slip_uangsaku;
       var form_uangsaku=tes.form_uangsaku;
       var form_transportasi=tes.form_transportasi;
       var jurnal_uangsaku=tes.jurnal_uangsaku;
       var jurnal_transportasi=tes.jurnal_transportasi;
    // alert(tombol_setuju);
      
       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nomor_undangan_gokil1').value = nomor_undangan;
       document.getElementById('nomor_undangan_gokil2').value = nomor_undangan;
       document.getElementById('nomor_undangan_gokil3').value = nomor_undangan;
       document.getElementById('nama_kota_edit').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;

       document.getElementById('pegawai_dinas_fix').innerHTML = keubaris;
       document.getElementById('pegawai_dinas_total').innerHTML = keuharga;
       document.getElementById('tombol_selesai').innerHTML = tombol_selesai;
       document.getElementById('id_pengajuan_setuju').value = id_pengajuan_setuju;
      
       document.getElementById('slip_transportasi').innerHTML = slip_transportasi;
       document.getElementById('slip_uangsaku').innerHTML = slip_uangsaku;

       if(form_uangsaku!=""){
        document.getElementById('form_uangsaku').style.display="none";
       document.getElementById('jurnal_uangsaku').innerHTML = jurnal_uangsaku;

       }

       if(form_transportasi!=""){
        document.getElementById('form_transportasi').style.display="none";
       document.getElementById('jurnal_transportasi').innerHTML = jurnal_transportasi;

       }

     }
   });


  }

</script>