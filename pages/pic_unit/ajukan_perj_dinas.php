<?php
?>  

  <section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Laporan Pengajuan Dinas</h1>
        <!-- <h1><?php echo $unit_kerja_sppd;?></h1> -->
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
       
      <div class="card">
          <div class="card-header">
            <h3 class="card-title">List Pengajuan Dinas</h3>
            <?php echo $_SESSION['flag_kepala_unit']; ?>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped ">
              <thead class="text-center">
                <tr>
                  <th >No.</th>
                  <th >No.Undangan</th>
                  <th >Dokumen</th>
                  <th >Jenis Perjalanan Dinas</th>
                  <th >Lokasi Tujuan</th>
                  <th >Detil Tujuan</th>
                  <th >Agenda</th>
                  <th></th>
                  
                </tr>
              </thead>
              <tbody>
                <?php for ($z=0; $z < total_pengajuan_perjalanan() ; $z++) { 
                  $zz=$z+1;
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   <td><?php echo pengajuan_perjalanan('nomor_undangan',$z); ?></td>
                   <td><a href="<?php echo pengajuan_perjalanan('dokumen',$z); ?>">Link</a></td>
                   <td><?php echo pengajuan_perjalanan('jenis_perjalanan',$z); ?></td>
                   <td><?php echo pengajuan_perjalanan('lokasi_tujuan',$z); ?></td>
                   <td><?php echo pengajuan_perjalanan('detil_tujuan',$z); ?></td>
                   <td><?php echo pengajuan_perjalanan('agenda_dinas',$z); ?></td>
                   <td class="text-right py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <button onclick="lihat_pegawai(this)" value="<?php echo pengajuan_perjalanan('id_pengajuan',$z); ?>" class="btn btn-info"><i class="fas fa-eye"></i></button>
                      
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
      
    </section>
<button type="button" class="btn btn-default" data-toggle="modal" id="popup_lihat" data-target="#modal-default2" hidden></button>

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
                    <dd class="col-sm-8"  id="nomor_undangan" ></dd>
                    <dt class="col-sm-4">Lokasi Tujuan</dt>
                    <dd class="col-sm-8" id="lokasi_tujuan" ></dd>
                    <dt class="col-sm-4">Detil Lokasi Tujuan</dt>
                    <dd class="col-sm-8" id="detil_tujuan" ></dd>
                    <dt class="col-sm-4">Jenis Perjalanan Dinas</dt>
                    <dd class="col-sm-8" id="jenis_dinas" ></dd>
                    <dt class="col-sm-4">Agenda Dinas</dt>
                    <dd class="col-sm-8" id="agenda_dinas" ></dd>

                  </dl>
                </div>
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
                  <th rowspan="2">No.</th>
                  <th rowspan="2">Pegawai</th>
                  <th rowspan="2">Jabatan</th>
                  <th rowspan="2">Akomodasi</th>
                  <th  colspan="2">Transportasi</th>
                  <th colspan="2">Jadwal</th>
                  


                  
                </tr>
                <tr>
                  <th>Transportasi Berangkat</th>
                  <th>Transportasi Pulang</th>
                  <th>Tanggal Berangkat</th>
                  <th>Tanggal Pulang</th>
                </tr>
              </thead>
              <tbody id="tesbaris">
                
            </tbody>

          </table>
        </div>
        
        <!-- /.card-body -->
      </div>
            

          </section>
        </div>

        <div class="modal-footer justify-content-between">

          <button type="submit" class="btn btn-info">Setujui</button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
</form>


<script type="text/javascript">
  
  function lihat_pegawai(ok){

    var id_pengajuan=ok.value;
  
      $.ajax({
      type: 'POST',
      url: "fungsi/cek_perjalanan_dinas.php",
      data:{'id_pengajuan':id_pengajuan},
      async: false,
      success: function(data) {

       $('#popup_lihat').click();
       const tes = JSON.parse(data);
       var nomor_undangan=tes.nomor_undangan;
       var lokasi_tujuan=tes.lokasi_tujuan;
       var detil_tujuan=tes.detil_tujuan;
       var jenis_dinas=tes.jenis_dinas;
       var agenda_dinas=tes.agenda_dinas;
       var tesbaris=tes.tesbaris;
    

       document.getElementById('nomor_undangan').innerHTML = nomor_undangan;
       document.getElementById('lokasi_tujuan').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas').innerHTML = agenda_dinas;
       document.getElementById('tesbaris').innerHTML = tesbaris;



     }
     })

  }

</script>