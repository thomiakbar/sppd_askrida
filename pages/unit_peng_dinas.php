<?php
?>
<!-- Content Wrapper. Contains page content -->
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Pengajuan Dinas</h1>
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


<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Form Pengajuan Dinas</h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_pengajuan" enctype="multipart/form-data">


              <div class="row">
                <div class="col-md-6">







                  <!-- /.form-group -->



                  <div class="form-group">
                    <label>Jenis Perjalanan Dinas</label>
                    <select name="id_jenis_perj" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" required>
                      <option value="0" selected>--select--</option>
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
                    <select  name="id_tujuan_perj_dinas" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" onchange="tujuan_perj_dinas(this)" required>
                      <option value="0" selected>--select--</option>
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
                    <select name="id_kota" id="kota_tujuan_dinas" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
                      
                    </select>
                  </div> 


                  


                  <div class="form-group">
                    <label>Detil Tujuan</label>
                    <input type="text" name="detil_tujuan" class="form-control"  required>
                  </div>


                  <div class="form-group">
                    <label>Agenda Dinas</label>
                    <textarea rows="3" class="form-control" name="agenda"  ></textarea required>
                  </div>

                </div>


                <div class="col-md-6">

                  <!-- <div class="form-group">
                    <label>Tanggal Dinas</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">
                          <i class="far fa-calendar-alt"></i>
                        </span>
                      </div>
                      <input type="text" class="form-control float-right" id="reservation" name="tgl_dinas" required>
                    </div>
                  </div> -->


                  <!-- Form-Group end -->

                  <div class="form-group">
                    <label for="uploadFile">Unggah Dokumen</label>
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

                  <div class="form-group">
                    <label>PIC Cabang</label>
                    <select  name="pic_cabang" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" required>
                      <option value="0" selected>--select--</option>
                      <?php
                      for ($c=0; $c < total_kota(); $c++) { 
                        ?>
                        <option value="<?php echo kota_tujuan('id',$c);?>"><?php echo kota_tujuan('cabang',$c);?></option>
                        <?php
                      }
                      ?>
                    </select>
                  </div> 


                  <div class="form-group">
                    <label>Unit Kerja Terundang</label>
                    <div>
                      <button type="button" class="btn btn-default" data-toggle="modal" style="width: 100%;" data-target="#modal-default">
                        Pilih Unit Kerja
                      </button>
                    </div>
                    <br>
                    <div id="hasil_pilih"></div>
                  </div>



                </div>

                <br>
                <button type="submit" name="submit" value="simpan" class="btn btn-info">SIMPAN</button>
              </div>
            </form>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">List Pengajuan Dinas</h3>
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
                  <th >Pilihan</th>


                  
                </tr>
               
              </thead>
              <tbody>
                <?php for ($z=0; $z < total_undangan_dinas() ; $z++) { 
                  // code...
                  $zz=$z+1;
                  $cek_setuju=undangan_dinas('cek_setuju',$z);
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   
                   <td><?php echo undangan_dinas('nomor_undangan',$z); ?></td>
                   <td><?php echo undangan_dinas('jenis_perjalanan',$z); ?></td>
                   <td><?php echo undangan_dinas('lokasi_tujuan',$z); ?> - <?php echo undangan_dinas('detil_tujuan',$z); ?></td>
                   <td><?php echo undangan_dinas('agenda_dinas',$z); ?></td>
                   <td><?php echo undangan_dinas('unit_terundang',$z); ?></td>
                   <td><?php echo undangan_dinas('status',$z); ?></td>
                   <td class="text-center py-0 align-middle"><a href="file-uploads/<?php echo undangan_dinas('dokumen',$z); ?>" class="btn btn-info" target="_blank"><i class="fas fa-file"></i></a></td>


                   
                   <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <button onclick="lihat_pengajuan(this)" value="<?php echo undangan_dinas('id_pengajuan',$z); ?>" class="btn btn-success" title="Lihat"><i class="fas fa-eye"></i></button>
                        
                      <?php 
                      if ($cek_setuju==="Y") { ?>
                      <a  href="edit_pengajuan<?php echo undangan_dinas('id_pengajuan',$z);?>" class="btn btn-info" title="Pegawai"><i class="fas fa-user"></i></a>
                      <br>
                      <button onclick="hapus_pengajuan(this)" value="<?php echo undangan_dinas('id_pengajuan',$z); ?>" class="btn btn-danger"><?php echo undangan_dinas('tombol_hapus',$z); ?></button>
                      <?php }
                      else{ } ?>


                      

                      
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

<div class="modal fade" id="modal-default">
  <div class="modal-dialog modal-lg" >
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Unit Kerja</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="card-body table-responsive p-0" style="height: 500px;">
        <table id="example3" class="table table-bordered table-striped">

          <thead>
            <tr>
              <th width="10%"></th>
              <th>Unit Kerja</th>
            </tr>
          </thead>
          <tbody>
           <?php
           for ($d=0; $d < total_unit_kerja() ;$d++) { 
            $self= unit_kerja('self',$d);
            if ($self==1) {
              ?>
              <tr>
              <td ><input onchange="pilihpegawai(this)" type="checkbox" id="<?php echo unit_kerja('id',$d);?>" value="<?php echo unit_kerja('id',$d);?>" checked disabled ></td>
              <td ><?php echo unit_kerja('deskripsi',$d);?></td>

            </tr>
              <?php
            }else{
              ?>
              <tr>
              <td ><input onchange="pilihpegawai(this)" type="checkbox" id="<?php echo unit_kerja('id',$d);?>" value="<?php echo unit_kerja('id',$d);?>"></td>
              <td ><?php echo unit_kerja('deskripsi',$d);?></td>

            </tr>
              <?php
            }
            
          }
          ?>

        </tbody>
      </table>
    </div>

    <div class="modal-footer justify-content-between">
      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    </div>
  </div>
  <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>


<button type="button" class="btn btn-default" data-toggle="modal" id="popup_edit" data-target="#modal-default2" hidden></button>

<form method="post" action="input_pegawai_dinas" >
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
        </div>

        </section>
      </div>

      <!-- <div class="modal-footer justify-content-between">

        <button type="submit" class="btn btn-info">Save changes</button>
      </div> -->
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
</form>



<script type="text/javascript">
  const box = document.getElementById('dengan_undangan');
  const nomor_undangan = document.getElementById('nomor_undangan');
  const uploadFile = document.getElementById('uploadFile');


  function handleRadioClick() {
    if (document.getElementById('undangan_ya').checked) {
      nomor_undangan.readOnly = false;
      nomor_undangan.required = true;
      uploadFile.required = true;


    } else {
      nomor_undangan.readOnly = true;
      nomor_undangan.required = false;

      uploadFile.required = false;
    }
  }

  const radioButtons = document.querySelectorAll('input[name="undangan_cek"]');
  radioButtons.forEach(radio => {
    radio.addEventListener('click', handleRadioClick);
  });



  const arraypegawai = [];

  function pilihpegawai(ok) {



    var pegawaipilih="";
    var x = ok.value;
    let checkbox = document.getElementById(x);



    $.ajax({
      type: 'POST',
      url: "fungsi/cek_unit.php",
      data:{'id_unit':x},
      headers : { 'Content-Type': undefined },
      success: function(data) {

        const tes = JSON.parse(data);

        var deskripsi=tes.deskripsi;

        var listx= "<input type='text' name='pilihanku[]' class='form-control' value='"+ok.value+"' hidden><input type='text' class='form-control' value='"+deskripsi+"' readOnly> <br>";
        if ( checkbox.checked ) {
          arraypegawai.push(listx);

        } else {
          console.log(arraypegawai);
          const index = arraypegawai.indexOf(listx);
          if (index > -1) { 
            arraypegawai.splice(index, 1); 
            console.log(arraypegawai);
          }

        }

        document.getElementById("hasil_pilih").innerHTML = arraypegawai.join("");




      }
    });


  }


  function lihat_pengajuan(ok){

    var id_pengajuan= ok.value;
    // alert(id_pegawai_dinas);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pengajuan.php",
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
       var tesbaris=tes.tesbaris;
       var barisharga=tes.barisharga;
       
    // alert(tesbaris);
      
       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nama_kota_edit').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;

       document.getElementById('pegawai_dinas_fix').innerHTML = tesbaris;
       document.getElementById('pegawai_dinas_total').innerHTML = barisharga;
      

     }
   });


  }

  function lihat_pegawai(ok){

    var id_pengajuan= ok.value;
    // alert(id_pengajuan);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pengajuan.php",
      data:{'id_pengajuan':id_pengajuan},
      headers : { 'Content-Type': undefined },
      success: function(data) {
    // alert(id_pegawai_dinas);

       const tes = JSON.parse(data);
       var nomor_undangan=tes.nomor_undangan;
       var lokasi_tujuan=tes.lokasi_tujuan;
       var detil_tujuan=tes.detil_tujuan;
       var jenis_dinas=tes.jenis_dinas;
       var agenda_dinas=tes.agenda_dinas;

    // alert(nomor_undangan);

       document.getElementById('nomor_undangan').value = nomor_undangan;
       document.getElementById('detil_tujuan').value = detil_tujuan;
       document.getElementById('agenda_dinas').innerHTML = agenda_dinas;
      

     }
   });


  }


  function tujuan_perj_dinas(ok){

    var id_tujuan= ok.value;
    // alert(id_tujuan);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_tujuan_dinas.php",
      data:{'id_tujuan':id_tujuan},
      headers : { 'Content-Type': undefined },
      success: function(data) {
    // alert(id_pegawai_dinas);

       const tes = JSON.parse(data);
       var tesbaris=tes.tesbaris;
      

    // alert(tesbaris);

       document.getElementById('kota_tujuan_dinas').innerHTML = tesbaris;
      

     }
   });


  }


  function hapus_pengajuan(ok){
    var id_pengajuan= ok.value;
    if (confirm("Apakah anda yakin ?")) {
      $.ajax({
        type: 'POST',
        url: "fungsi/hapus_pengajuan.php",
        data:{'id_pengajuan':id_pengajuan},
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


</script>