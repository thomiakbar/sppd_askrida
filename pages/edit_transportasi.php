<?php 
$id_daftar_trans=$_REQUEST['id_daftar_trans'];

?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Edit Transportasi</h1>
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
            <h3 class="card-title">Edit Data Transportasi</h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_data_transportasi" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-12">
                  <!-- /.form-group -->

                  <input type="hidden" id="id_daftar_trans" name="id_daftar_trans" value="<?php echo $id_daftar_trans; ?>">
                  <div class="form-group">
                    <label>Jenis Transportasi</label>
                    <select name="id_transportasi" id="id_transportasi" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" required >
                      <option value="<?php echo cek_daftar_trans('id_transportasi',$id_daftar_trans); ?>" selected><?php echo cek_daftar_trans('jenis_trans',$id_daftar_trans); ?></option>
                      <?php
                      for ($d=0; $d < total_transportasi(); $d++) { 
                        ?>
                        <option value="<?php echo transportasi('id',$d);?>"><?php echo transportasi('deskripsi',$d);?></option>
                        <?php
                      }
                      ?>        
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                      <label>Kota Awal</label>
                      <select name="kota_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" onchange="kode_trans_awal_edit(this)" required>
                        <option value="<?php echo cek_daftar_trans('kota_awal',$id_daftar_trans);?>" id="kota_awal" selected><?php echo cek_daftar_trans('kota_awal_deskripsi',$id_daftar_trans); ?></option>
                        <?php
                        for ($e=0; $e < total_kota(); $e++){
                          ?>
                          <option value="<?php echo kota_trans('id_kota', $e); ?>"><?php echo kota_trans('deskripsi', $e);?></option>
                          <?php
                        }
                        ?>
                        
                      </select>
                    </div>
      
                    <hr>

                    <div class="form-group">

                      <div id="konteks_jenis_trans_awal_edit">

                      </div>

                      <select name="iata_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" id="trans_awal_cek_edit" required>
                      
                      </select>
                    </div>
                    <hr>
                  </div>


                    <div class="col-md-6">
                    <div class="form-group">
                      <label>Kota Tujuan</label>
                      <select name="kota_tujuan" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" onchange="kode_trans_tujuan_edit(this)" required>
                        <option value="<?php echo cek_daftar_trans('kota_tujuan',$id_daftar_trans); ?>" id="kota_tujuan" selected><?php echo cek_daftar_trans('kota_tujuan_deskripsi', $id_daftar_trans); ?></option>
                        <?php
                        for ($g=0; $g < total_kota(); $g++){
                          ?>
                          <option value="<?php echo kota_trans('id_kota', $g); ?>"><?php echo kota_trans('deskripsi', $g);?></option>
                          <?php
                        }
                        ?>
                      </select>
                    </div>
                    <hr>

                    <div class="form-group">
                      <div id="konteks_jenis_trans_tujuan_edit">

                      </div>
                      <select name="iata_tujuan" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" id="trans_tujuan_cek_edit" required>
                      
                      </select>
                    </div>
                    <hr>
                  </div>


                  <div class="col-md-12">
                    <div class="form-group" id="estimasi_harga">
                      <label>Estimasi Harga</label>
                      <input type="text" class="form-control" name="estimasi_harga" onkeyup="formatangka(this);" value="<?php echo cek_daftar_trans('estimasi_harga', $id_daftar_trans); ?>" required>
                    </div>
                  </div>




              </div>
            </div><!-- /.card-body -->

            <div class="card-footer">
              <a class="btn btn-default" href="data_transportasi">Batal</a>
              <button type="submit" class="btn btn-info" value="edit" name="submit">SIMPAN EDIT</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>
</section>


<script type="text/javascript">


  function formatangka(el) {

    el.value =  el.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
    mystring = el.value.replace(/\./g,'');
    document.getElementById('estimasi_harga').value = mystring;

  }


  function kode_trans_awal_edit(ok){
    var kota=ok.value;
    var keterangan="kode_trans_awal_edit";
    var trans=document.getElementById('id_transportasi').value;
    var id_daftar_trans=document.getElementById('id_daftar_trans').value;
    

    $.ajax({
      type: 'POST',
      url: "fungsi/cek_transportasi.php",
      data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans, 'id_daftar_trans':id_daftar_trans},
      headers : {'Content-Type' : undefined },
      success : function(data){

        const tes = JSON.parse(data);
        var kota=tes.kota;
        var trans_awal_edit=tes.trans_awal_edit;
        var level_trans_edit=tes.level_trans_edit;
        var ket_trans_awal_edit=tes.ket_trans_awal_edit;
        var tesbaris_edit=tes.tesbaris_edit;

        document.getElementById('konteks_jenis_trans_awal_edit').innerHTML = ket_trans_awal_edit;
        document.getElementById('trans_awal_cek_edit').innerHTML = tesbaris_edit;

      }
    });
  }


  function kode_trans_tujuan_edit(ok){
    var kota=ok.value;
    var keterangan="kode_trans_tujuan";
    var trans=document.getElementById('id_transportasi').value;
    var id_daftar_trans=document.getElementById('id_daftar_trans').value;
    

    $.ajax({
      type: 'POST',
      url: "fungsi/cek_transportasi.php",
      data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans, 'id_daftar_trans':id_daftar_trans},
      headers : {'Content-Type' : undefined },
      success : function(data){

        const tes = JSON.parse(data);
        var kota=tes.kota;
        var trans_tujuan=tes.trans_tujuan;
        var level_trans=tes.level_trans;
        var ket_trans_tujuan=tes.ket_trans_tujuan;
        var tesbaris=tes.tesbaris;

        document.getElementById('konteks_jenis_trans_tujuan_edit').innerHTML = ket_trans_tujuan;
        document.getElementById('trans_tujuan_cek_edit').innerHTML = tesbaris;

      }
    });
  }




</script>