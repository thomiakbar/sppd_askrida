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


              <div class="row">
                <div class="col-md-6">

                  <!-- /.form-group -->



                  <div class="form-group">
                    <label>Jenis Perjalanan Dinas</label>
                    <select name="id_jenis_perj" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" disabled>
                      <?php echo cek_undangan("jenis_perjalanan",$id_pengajuan);?>
                      <?php
                      for ($a=0; $a < total_jenis_perj_dinas(); $a++) { 
                        ?>
                        <option value="<?php echo jenis_perj_dinas('id',$a);?>"><?php echo jenis_perj_dinas('deskripsi',$a);?></option>
                        <?php
                      }
                      ?>        
                    </select>
                  </div> 



                  <div class="form-group">
                    <label>Tujuan Perjalanan Dinas</label>
                    <select name="id_tujuan_perj_dinas" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" disabled>
                      <?php echo cek_undangan("tujuan_perjalanan",$id_pengajuan);?>
                      <?php
                      for ($b=0; $b < total_tujuan_perj_dinas(); $b++) { 
                        ?>
                        <option value="<?php echo tujuan_perj_dinas('id',$b);?>"><?php echo tujuan_perj_dinas('deskripsi',$b);?></option>
                        <?php
                      }
                      ?>
                    </select>
                  </div> 



                  <div class="form-group">
                    <label>Kota Tujuan</label>
                    <select name="id_kota" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" disabled>
                      <?php echo cek_undangan("lokasi_tujuan",$id_pengajuan);?>
                      <?php
                      for ($c=0; $c < total_kota(); $c++) { 
                        ?>
                        <option value="<?php echo kota_tujuan('id',$c);?>"><?php echo kota_tujuan('deskripsi',$c);?></option>
                        <?php
                      }
                      ?>
                    </select>
                  </div> 


                  <div class="form-group">
                    <label>Detil Tujuan</label>
                    <input type="text" name="detil_tujuan" class="form-control" value="<?php echo cek_undangan("detil_tujuan",$id_pengajuan); ?>"  disabled>
                  </div>


                  <div class="form-group">
                    <label>Agenda Dinas</label>
                    <textarea rows="3" class="form-control" name="agenda"  disabled><?php echo cek_undangan("agenda_dinas",$id_pengajuan); ?></textarea disabled>
                  </div>

                </div>


                <div class="col-md-6">


                  <div class="form-group">
                    <label for="uploadFile">Dokumen</label>


                    <div class="form-group">

                      <div class="btn-group btn-group-sm">
                        <a href="file-uploads/<?php echo cek_undangan('dokumen',$id_pengajuan); ?>" class="btn btn-info" target="_blank">Lihat Dokumen</a>
                      </div>
                    </div>



                    <!-- <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="uploadFile" name="file">
                        <label class="custom-file-label" for="uploadFile">pilih file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div> -->

                  </div>



                  <div class="form-group">
                    <label>Unit Kerja Terundang</label>
                    <div>
                      <?php echo cek_undangan('unit_terundang',$id_pengajuan); ?>
                    </div>
                    <!-- <div>
                      <button type="button" class="btn btn-default" data-toggle="modal" style="width: 100%;" data-target="#modal-default">
                        Pilih Unit Kerja
                      </button>
                    </div>
                    <br>
                    <div id="hasil_pilih"></div> -->
                  </div>
                  <?php
                   $tolak_sdm=cek_undangan('tolak_sdm',$id_pengajuan);
                  $file_disposisi=cek_undangan('file_disposisi',$id_pengajuan);
                  if ($tolak_sdm!="") {
                    ?>

                    <form method="post" action="upload_disposisi" enctype="multipart/form-data">
                      <input type="text" id="id_pengajuan" name="id_pengajuan" value="<?php echo $id_pengajuan;?>" hidden>
                     <div class="form-group">
                    <label>Pengajuan Ditolak Divisi SDM</label>
                    <div>
                      <textarea rows="3" class="form-control" disabled><?php echo cek_undangan('keterangan_sdm',$id_pengajuan); ?></textarea>
                    </div>
                    
                  </div>

                  <div class="form-group">
                    <label>Silahkan Lampirkan Disposisi</label>
                    <div>
                      <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="uploadFile" name="file">
                        <label class="custom-file-label" for="uploadFile">pilih file</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                    </div>
                    
                  </div>

                   <div class="form-group">
                    <label><?php echo $file_disposisi; ?></label>
                    
                    </div>

                      <button class="btn btn-default" type="submit">Simpan</button>

                  </form>

                    <?php
                  }
                  ?>



                </div>

                <br>
                <!-- <button type="submit" name="submit" value="edit" class="btn btn-info">Edit</button> -->
                <a class="btn btn-default" href="javascript:window.history.go(-1)">Kembali</a>
              </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Daftar Pegawai Dinas</h3>
                <br>
                
              </div>
              <button data-toggle="modal" data-target="#modal-default2" class="btn btn-success">+ Masukan Pegawai Dinas</button>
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
                      <th rowspan="2">Batal</th>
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
                  $unit_id_pegawai=pegawai_dinas('unit_id_pegawai',$z,$id_pengajuan);
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   <td><?php echo pegawai_dinas('nama_karyawan',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('jabatan',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('tgl_dinas_awal',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('tgl_dinas_akhir',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('transportasi_awal',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('transportasi_akhir',$z,$id_pengajuan); ?></td>
                   <td><?php echo pegawai_dinas('akomodasi',$z,$id_pengajuan); ?></td>

                   <?php
                   if ($unit_id_pegawai===$unit_kerja_sppd) {
                    ?>
                    <td><button onclick="hapus_pegawai(this)" value="<?php echo pegawai_dinas('id_pegawai_dinas',$z,$id_pengajuan); ?>" class="btn btn-danger"><i class="fas fa-times" title="Batalkan"></i></button>
                    </td>
                     
                   <?php } else{} ?>
                    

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
<form method="post" action="input_pegawai_dinas" >
  <div class="modal fade" id="modal-default2">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Pegawai</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="card-body table-responsive p-0" style="height: 450px;">



          <section class="content">


            <div class="card">
              <input type="text" name="id_pegawai_dinas" id="id_pegawai_dinas_edit" class="form-control" hidden>
              <div class="card-body">
                <div class="row">
                  <input type="text" name="id_pengajuan" value="<?php echo $id_pengajuan;?>" hidden>



                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Pegawai</label>
                      <select name="pegawai" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1"  onchange="lihat_akomodasi(this)" required>
                        <option value="0" id="pegawai"></option>
                        <?php
                        for ($w=0; $w < user_total_pegawai(); $w++) { 
                          ?>
                          <option value="<?php echo user_pegawai('user_id',$w);?>"  ><?php //echo user_pegawai('user_id',$w);?> - <?php echo user_pegawai('nama_karyawan',$w);?></option>
                          <?php
                        }
                        ?>
                      </select>
                    </div>

                    


                  </div>



                  <div class="col-md-6">


                     

                   <!--  <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Akomodasi *(link penginapan)</label>
                          <input type="text" name="akomodasi" id="akomodasi_edit" class="form-control" required>
                        </div>
                      </div>
                      <div class="col-md-6">


                        <div class="form-group">
                          <label>Detil Akomodasi</label>
                          <input type="text" name="detil_akomodasi" id="detil_akomodasi_edit" class="form-control" required>
                        </div>
                      </div>
                    </div> -->




                    <div class="form-group">
                      <label>Transportasi Keberangkatan</label>
                      <select name="transportasi_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" onchange="trans_awal(this)" required>
                        <option value="0" id="transportasi_awal" ></option>
                        <?php
                        for ($x=0; $x < total_transportasi(); $x++) { 
                          ?>
                          <option value="<?php echo transportasi('id',$x);?>"><?php echo transportasi('deskripsi',$x);?></option>
                          <?php
                        }
                        ?>
                      </select>
                    </div>

                    <div style="display: none;" id="trans_awal" class="form-group">
                      <p>Estimasi Harga Berangkat</p>
                        <div class="col-md-6">
                         <input type="text" class="form-control" name="estimasi_trans_awal" onkeyup="formatangka(this);" required>
                        </div>
                    </div>

                      <hr>

                    <div class="form-group">
                      <label>Transportasi Kepulangan</label>
                      <select name="transportasi_akhir" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" onchange="trans_akhir(this)" >
                        <option value="0" id="transportasi_akhir"></option>
                        <?php
                        for ($y=0; $y < total_transportasi(); $y++) { 
                          ?>
                          <option value="<?php echo transportasi('id',$y);?>"><?php echo transportasi('deskripsi',$y);?></option>
                          <?php
                        }
                        ?>
                      </select>
                    </div> 
                      <div style="display: none;" id="trans_akhir" class="form-group">
                      <p>Estimasi Harga Pulang</p>
                        <div class="col-md-6">
                         <input type="text" class="form-control" name="estimasi_trans_akhir" onkeyup="formatangka(this);" >
                        </div>
                    </div>

                    <hr>

                    

                      <div class="form-group" >
                    <label>Akomodasi</label>

                      <div id="konteks_akomodasi">

                        </div>

                       <select name="akomodasi" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" id="akomodasi_cek" onchange="detil_akomodasi(this)" >

                       </select>
                       <br>

                       <div id="informasi_akomodasi">

                        </div>
                          <input type="text" id="estimasi_akomodasi" name="estimasi_akomodasi" hidden>

                    </div>



                  </div>


                  <div class="col-md-6">

                   <!-- <div class="form-group">
                    <label>Estimasi Harga Akomodasi</label>
                    <input type="text" class="form-control" id="estimasi_harga_akomodasi" name="estimasi_harga_akomodasi" onkeyup="formatangka(this);" required>
                    <input type="text" class="form-control" id="estimasi_harga" name="estimasi_harga" hidden >
                  </div> -->

                  

                  <div class="form-group">
                    <label>Jadwal Keberangkatan</label>
                    <input  type="date" class="form-control" name="tgl_dinas_awal" id="tgl_dinas_awal" onchange="jam_awal()" required>
                  </div> 

                  <div style="display: none;" id="jam_awal" class="form-group">
                      <p>Waktu Keberangkatan</p>
                        <div class="col-md-6">
                         <input type="time" class="form-control" name="pukul_dinas_awal" required>
                        </div>
                    </div>

                    <hr>

                  <div class="form-group">
                    <label>Jadwal Kepulangan</label>
                    <input  type="date" class="form-control"  name="tgl_dinas_akhir" id="tgl_dinas_akhir" onchange="jam_akhir()" >
                  </div> 

                  <div style="display: none;" id="jam_akhir" class="form-group">
                      <p>Waktu Kepulangan</p>
                        <div class="col-md-6">
                         <input type="time" class="form-control" name="pukul_dinas_akhir" >
                        </div>
                    </div>

                    <hr>

                  <div class="form-group">
                      <label>Keterangan</label>
                      <textarea rows="3" class="form-control" name="keterangan" id="keterangan"></textarea required>
                    </div>


                </div>



              </div>
            </div>
          </div>

        </section>
      </div>

      <div class="modal-footer justify-content-between">

        <button type="submit" name="submit" value="simpan" class="btn btn-success">Simpan</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
</form>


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