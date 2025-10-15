<?php 
$id_transportasi=$_REQUEST['id_transportasi'];


?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Daftar Jenis Transportasi</h1>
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
            <h3 class="card-title">Pengisian Data Transportasi</h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_daftar_trans" enctype="multipart/form-data">
              <div class="row">
                <div class="col-8">
                  <!-- /.form-group -->
                  <div class="form-group">
                    <label>Jenis Transportasi</label>
                      <select name="jenis_transport" id="jenis_transport" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" disabled> 
                        <?php echo cek_jenis_trans("deskripsi",$id_transportasi);?>
                        <?php
                        for ($a=0; $a < total_jenis_trans(); $a++){
                          ?>
                          <option value="<?php echo jenis_trans('id_transportasi', $a);?>" id= "id_transportasi"><?php echo jenis_trans('deskripsi',$a);?></option>
                          <?php
                        }
                      ?>
                    </select>
                  </div>

                  
                  <div class="form-group">
                      <label>Kota</label>
                      <select name="kota" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" onchange="lihat_jenis_trans(this)" required>
                       
                        <option value="0" id="kota" selected>--Pilih Kota--</option>
                        <?php
                        for ($e=0; $e < total_kota(); $e++){
                          ?>
                          <option value="<?php echo kota_trans('id_kota', $e); ?>"><?php echo kota_trans('deskripsi', $e);?></option>
                          <?php
                        }
                        ?>
                      </select>
                    </div>
                  

                  <div class="form-group">
                    <div id="konteks_lokasi_trans">
                      
                    </div>
                    <input type="text" name="konteks_lokasi" id="konteks_lokasi" class="form-control" required>
                  </div>

                    <div class="form-group">
                      <div id="kode_lokasi_trans">
                      
                    </div>
                    <input type="text" name="kode_lokasi" id="kode_lokasi" class="form-control" required>
                      
                    </div>

                </div>
            </div><!-- /.card-body -->
       
          <div class="card-footer">
            <a class="btn btn-default" href="javascript:window.history.go(-1)">Kembali</a>
            <button type="submit" class="btn btn-info" value="simpan" name="submit">SIMPAN</button>
          </div>
            </form>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="card">
          <div class="card-header">
            <h3 class="card-title">Daftar Transportasi <hr><b><?php echo cek_trans('deskripsi',$id_transportasi);?></b></h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped ">
              <thead class="text-center">
                <tr>
                  <th >No.</th>  
                  <th >Kota</th>
                  <th >Keterangan</th>
                  <th >Kode</th>
                  <th >Aksi</th> 
                </tr>
               
              </thead>
              <tbody>
                <?php for ($i=0; $i < total_list_jenis_trans(); $i++) { 
                  $ii=$i+1;
                 ?>
                <tr>
                  <td><?php echo $ii; ?></td>
                  <td><?php echo list_jenis_trans('kota', $i); ?></td>
                  <td><?php echo list_jenis_trans('ket_lokasi', $i); ?></td>
                  <td><?php echo list_jenis_trans('kode', $i); ?></td>
                  <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <form method="post" action="edit_jenis_trans">
                        <input type="text" name="id_kode_trans" value="<?php echo list_jenis_trans('id_kode_trans',$i); ?>" hidden/>
                          <input type="text" name="id_transportasi" value="<?php echo $id_transportasi; ?>" hidden/>
                        <button class="btn btn-warning"><i class="fas fa-pen"></i></button>
                      </form>
                      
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
            <!-- /.card -->
          </div>
        </div>


      </div>

    </div>
  </div>


</section>



<script type="text/javascript">

  function lihat_jenis_trans(ok){
    var kota=ok.value;
    var keterangan="cek_jenis_trans";
    var trans=document.getElementById('id_transportasi').value;
    alert(kota);

    $.ajax({
      type: 'POST',
      url: "fungsi/cek_jenis_trans.php",
      data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans},
      headers : {'Content-Type' : undefined },
      success : function(data){

        const tes = JSON.parse(data);
        var kota=tes.kota;
        var ket_lokasi_trans=tes.ket_lokasi_trans;
        var urut_trans=tes.urut_trans;
        var ket_kode_lokasi=tes.ket_kode_lokasi;
        var input_konteks_lokasi=tes.input_konteks_lokasi;
        var input_konteks_kode=tes.input_konteks_kode;


      //  var tesbaris=tes.tesbaris;

        document.getElementById('konteks_lokasi_trans').innerHTML = ket_lokasi_trans;
        document.getElementById('konteks_lokasi').innerHTML = input_konteks_lokasi;
        document.getElementById('kode_lokasi_trans').innerHTML = ket_kode_lokasi;
        document.getElementById('kode_lokasi').innerHTML = input_konteks_kode;

      }
    });
  }


</script>