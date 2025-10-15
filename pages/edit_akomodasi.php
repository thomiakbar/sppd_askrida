<?php 
$id_akomodasi=$_REQUEST['id_akomodasi'];
$id_kota=$_REQUEST['id_kota'];

?>

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Edit Akomodasi</h1>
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
            <h3 class="card-title">Edit Data Akomodasi</h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_akomodasi" enctype="multipart/form-data">
              <div class="row">
                <div class="col-8">
                  <!-- /.form-group -->

                  <input type="hidden" name="id_akomodasi" value="<?php echo $id_akomodasi; ?>">
                   <div class="form-group">
                    <label>Kota</label>
                    <input type="text" name="nama_kota" id="nama_kota" class="form-control" value="<?php echo cek_akomodasi('deskripsi',$id_akomodasi);?>" required disabled />
                      <input type="text" name="id_kota" id="id_kota" class="form-control" value="<?php echo cek_akomodasi('id_kota',$id_akomodasi); ?>" hidden/>      
                  </div>

                  <div class="form-group">
                    <label>Nama Akomodasi</label>
                    <input type="text" name="nama_akomodasi" class="form-control" value="<?php echo cek_akomodasi('nama_akomodasi',$id_akomodasi); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Alamat Akomodasi</label>
                      <textarea rows="3" class="form-control" name="alamat"required><?php echo cek_akomodasi('alamat',$id_akomodasi); ?></textarea>
                  </div>

                  <div class="form-group">
                    <label>Bintang Hotel</label>
                    <select class="form-control select2" name="bintang" style="width: 100%;" data-select2-id="2" tabindex="-1" required>
                        <option value="<?php echo cek_akomodasi('bintang',$id_akomodasi); ?>" selected><?php echo cek_akomodasi('bintang',$id_akomodasi); ?></option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                    </select>
                  </div>

                    <div class="form-group">
                      <label>Link Akomodasi</label>
                      <textarea rows="2" class="form-control" name="link_akomodasi"><?php echo cek_akomodasi('link_akomodasi',$id_akomodasi);?></textarea required>
                    </div>

                    <div class="form-group">
                      <label>Tipe Kamar</label>
                      <input type="text" name="tipe_kamar" class="form-control" value="<?php echo cek_akomodasi('tipe_kamar',$id_akomodasi);?>" required/>
                    </div>

                    <div class="form-group">
                      <label>Harga Kamar</label>
                      <input type="text" id="format_rupiah" name="format_rupiah" onkeyup="formatrupiah(this)" class="form-control" value="<?php echo cek_akomodasi('harga_kamar',$id_akomodasi) ;?>" required/>
                      <input type="text" id="format_harga" name="format_harga" class="form-control" hidden/>
                    </div>
              

                </div>
            </div><!-- /.card-body -->
       
          <div class="card-footer">
            <a class="btn btn-default" href="daftar_akomodasi&id_kota=<?php echo $id_kota;?>"><?php echo $id_kota;?>Batal</a>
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

  function formatrupiah(rp){
    rp.value =  rp.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
    mystring = rp.value.replace(/\./g,'');
    document.getElementById('format_harga').value = mystring;

  }


  
  function hotelLink(link){
    window.open(link.value);
  };
</script>