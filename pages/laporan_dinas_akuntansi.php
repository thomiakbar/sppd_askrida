
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Jurnal Kas Bank</h1>
        <?php echo $tipe_jenis;?>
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
            <h3 class="card-title">Form Jurnal</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">

           <div class="row" >

                <div class="col-2"> <label>Pilih Bank</label>
                </div>

                <div class="col-4">
                  <select name="id_bank" class="form-control">
                    <option>-- Pilih Bank --</option>
                    <?php for($kon=0;$kon<total_bank();$kon++){ 

                      echo "<option value='".list_bank('nomor_akun',$kon)."'>".list_bank('nomor_akun',$kon)." - ".list_bank('nama_bank',$kon)."</option>";

                    } ?>

                    
                  </select>
                </div>


                


              </div>

              <div class="row">
              <div class="col-2">
                <button type="submit" class="btn btn-default form-control">Download</button>
              </div>
              </div>




          </div>
      </div>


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
                  <th >Nomor Akun</th>

                  <th >Keterangan</th>
                  <th >Debit </th>
                  <th >Kredit</th>
                  <th >tanggal</th>

                  <th >Pilihan</th>


                  
                </tr>

              </thead>
              <tbody>
                <?php for ($z=0; $z < total_jurnal() ; $z++) { 
                  // code...
                  $zz=$z+1;
                  ?>
                  <tr>
                   <td><?php echo $zz; ?></td>
                   <td><?php echo data_jurnal('nomor_akun',$z); ?></td>
                   <td><?php echo data_jurnal('deskripsi',$z); ?></td>
                   <td><?php echo data_jurnal('debit',$z); ?></td>
                   <td><?php echo data_jurnal('credit',$z); ?></td>
                   <td><?php echo data_jurnal('tanggal',$z); ?></td>
                   
                  



                   <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                  

                        
                      <button onclick="lihat_pengajuan(this)" value="<?php echo data_jurnal('id_pengajuan',$z); ?>" class="btn btn-default"><i class="fas fa-eye"></i></button>
                      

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
            </div>
          </div>




          


        </div>

        </section>
      </div>
     
    </div>
  </div>
</div> 



<script type="text/javascript">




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
    // alert(tombol_setuju);
      
       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nama_kota_edit').innerHTML = lokasi_tujuan;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;

       document.getElementById('pegawai_dinas_fix').innerHTML = keubaris;
       document.getElementById('pegawai_dinas_total').innerHTML = keuharga;
       document.getElementById('tombol_selesai').innerHTML = tombol_selesai;
       document.getElementById('id_pengajuan_setuju').value = id_pengajuan_setuju;
      

     }
   });


  }

</script>