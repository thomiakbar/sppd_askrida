<?php
?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Permintaan Dinas</h1>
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
            <h3 class="card-title">List Permintaan Dinas</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example2" class="table table-bordered  ">
              <thead class="text-center">
                <tr>
                  <th >Tanggal</th>
                  <th >Pesan</th>
                 
                  <th >Pilih</th>
                  


                  
                </tr>
               
              </thead>
              <tbody>
                <?php for ($z=0; $z < jumlah_notifikasi($unit_kerja_sppd) ; $z++) { 
                  // code...
                  $zz=$z+1;
                  $id_notifikasi=isi_notif('id_notifikasi',$z);
                  ?>
                  <tr style="<?php echo isi_notif('terbaca',$z);?>">
                   <td class="text-center py-0 align-middle"><?php echo isi_notif('tanggal',$z); ?></td>
                   <td ><?php echo isi_notif('pesan',$z); ?></td>
                
                   <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <button  onclick="notifikasi_baca(this)" value="<?php echo $id_notifikasi;?>" class="btn btn-info">Lihat</button>
                     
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


<script type="text/javascript">
  
  function notifikasi_baca(ok){

    var id_notifikasi= ok.value;
    // alert(id_notifikasi);
    $.ajax({
      type: 'POST',
      url: "fungsi/baca_notif.php",
      data:{'id_notifikasi':id_notifikasi},
      headers : { 'Content-Type': undefined },
      success: function(data) {
       const tes = JSON.parse(data);
       var id_pengajuan=tes.id_pengajuan;
      // alert(id_pengajuan);
      window.location.href='edit_pengajuan'+id_pengajuan;

     }
   });



  }

</script>