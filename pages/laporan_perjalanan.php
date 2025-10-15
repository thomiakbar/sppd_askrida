<?php

// header("Content-type: application/vnd-ms-excel");
// header("Content-Disposition: attachment; filename=Data Pegawai.xls");
?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Laporan Pengajuan Dinas</h1>
      </div>
      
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
                  <th >Lihat</th>


                  
                </tr>

              </thead>
              <tbody>
                <?php for ($z=0; $z < total_undangan_dinas() ; $z++) { 
                  // code...
                  $zz=$z+1;
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   
                   <td><?php echo undangan_dinas('nomor_undangan',$z); ?></td>
                   <td><?php echo undangan_dinas('jenis_perjalanan',$z); ?></td>
                   <td><?php echo undangan_dinas('lokasi_tujuan',$z); ?> - <?php echo undangan_dinas('detil_tujuan',$z); ?></td>
                   <td><?php echo undangan_dinas('agenda_dinas',$z); ?></td>
                   <td><?php echo undangan_dinas('unit_terundang',$z); ?></td>
                   <td><?php echo undangan_dinas('status',$z); ?></td>
                   <td><?php echo undangan_dinas('disetujui',$z); ?></td>


                   <td class="text-center py-0 align-middle">
                   <div class="btn-group btn-group">

                     <button onclick="lihat_dokumen(this)" value="<?php echo undangan_dinas('id_pengajuan',$z); ?>" class="btn btn-info"><i class="fas fa-file"></i></button>
                    </div>
                   </td>


                   <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <?php
                      $setuju_unit=undangan_dinas('setuju_unit',$z);
                      if ($flag_kepala_unit=="Y"&&$setuju_unit=="N") {
                        ?>
                       <button onclick="setujui_pengajuan(this)" value="<?php echo undangan_dinas('id_pengajuan',$z); ?>" class="btn btn-info" title="Setujui"><i class="fas fa-check"></i></button>

                      <?php } ?>
                      
                      <button onclick="lihat_pengajuan(this)" value="<?php echo undangan_dinas('id_pengajuan',$z); ?>" class="btn btn-success"><i class="fas fa-eye" title="Lihat"></i></button>
                      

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
                        <th rowspan="2">Setuju</th>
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
      <?php
      if ($flag_kepala_unit=="Y") {
        ?>
        <div id="tombol_setuju" class="modal-footer justify-content-between">
        </div>

      <?php 
    } 
    ?>



    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


<button type="button" class="btn btn-default" data-toggle="modal" id="popup_dokumen" data-target="#modal-dokumen" hidden></button>

<div class="modal fade" id="modal-dokumen">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Dokumen Perjalanan Dinas</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="card-body table-responsive p-0" >



        <section class="content">

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Dokumen Pengajuan Dinas</h3>
            </div>
            <div class="card-body">
              <div class="col-md-12">
                <div class="row" id="dokumen_pengajuan">




                </div>
              </div>
            </div>

          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">List Dokumen Dinas</h3>


            </div>
            <div class="card-body">
              <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped">
                  <thead class="text-center" >
                    <tr>
                      <th>Nama Pegawai</th>
                      <th>Tiket Keberangkatan</th>
                      <th>Tiket Kepulangan</th>
                      <th>Uang Saku </th>
                    </tr>
                    
                  </thead>

                  <tbody id="table_dokumen">

                  </tbody>
                  
                </table>
              </div>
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
  const box = document.getElementById('dengan_undangan');
  const nomor_undangan = document.getElementById('nomor_undangan');
  const uploadFile = document.getElementById('uploadFile');


  function setujui_pengajuan(ok){
    var id_pengajuan= ok.value;
    var proses=1;
    if (confirm("Apa anda yakin ingin menyetujui?")) {
      $.ajax({
        type: 'POST',
        url: "fungsi/setuju_pengajuan.php",
        data:{'id_pengajuan':id_pengajuan,'proses':proses},
        headers : { 'Content-Type': undefined },
        success: function(data) {
          location.reload(true);

        }
      });

    }else{


    }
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
       var id_pengajuan_setuju=tes.id_pengajuan_setuju;
       var tombol_setuju=tes.tombol_setuju;
    // alert(id_pengajuan_setuju);

       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nama_kota_edit').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;

       document.getElementById('pegawai_dinas_fix').innerHTML = tesbaris;
       document.getElementById('pegawai_dinas_total').innerHTML = barisharga;
       document.getElementById('tombol_setuju').innerHTML = tombol_setuju;
       document.getElementById('id_pengajuan_setuju').value = id_pengajuan_setuju;


     }
   });


  }


  function lihat_dokumen(ok){

    var id_pengajuan= ok.value;
    // alert(id_pegawai_dinas);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pengajuan.php",
      data:{'id_pengajuan':id_pengajuan},
      headers : { 'Content-Type': undefined },
      success: function(data) {
    // alert(id_pegawai_dinas);

       $('#popup_dokumen').click();
       const tes = JSON.parse(data);
       var dokumen_pengajuan=tes.dokumen_pengajuan;
       var barisdokumen=tes.barisdokumen;

    // alert(tombol_setuju);

       document.getElementById('dokumen_pengajuan').innerHTML = dokumen_pengajuan;
       document.getElementById('table_dokumen').innerHTML = barisdokumen;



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



  function formatangka(el) {

    el.value =  el.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
    mystring = el.value.replace(/\./g,'');
    document.getElementById('estimasi_harga').value = mystring;

  }


</script>