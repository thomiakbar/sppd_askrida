<?php 
$id_kota=$_REQUEST['id_kota'];


?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Daftar Akomodasi</h1>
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
            <h3 class="card-title">Pengisian Data Akomodasi</h3>
          </div>
          <div class="card-body">
            <form method="post" action="input_akomodasi" enctype="multipart/form-data">
              <div class="row">
                <div class="col-8">
                  <!-- /.form-group -->
                  <div class="form-group">
                    <label>Kota</label>
                      <input type="text" name="nama_kota" id="nama_kota" class="form-control" value="<?php echo cek_kota('deskripsi',$id_kota);?>" required disabled />
                      <input type="text" name="id_kota" id="id_kota" class="form-control" value="<?php echo $id_kota; ?>" hidden/>
                             
                  </div>

                  <div class="form-group">
                    <label>Nama Akomodasi</label>
                    <input type="text" name="nama_akomodasi" class="form-control" required>
                  </div>

                  <div class="form-group">
                      <label>Alamat Akomodasi</label>
                      <textarea rows="3" class="form-control" name="alamat"></textarea required>
                    </div>

                    <div class="form-group">
                      <label>Bintang Hotel</label>
                      <select class="form-control select2" name="bintang" style="width: 100%;" data-select2-id="2" tabindex="-1" required>
                        <option value="0" selected>--select--</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Link Akomodasi</label>
                      <textarea rows="2" class="form-control" name="link_akomodasi"></textarea required>
                    </div>

                    <div class="form-group">
                      <label>Tipe Kamar</label>
                      <input type="text" name="tipe_kamar" class="form-control" required/>
                    </div>

                    <div class="form-group">
                      <label>Harga Kamar</label>
                      <input type="text" id="format_rupiah" name="format_rupiah" onkeyup="formatrupiah(this)" class="form-control" required/>
                      <input type="text" id="format_harga" name="format_harga" class="form-control" hidden>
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
            <h3 class="card-title">Daftar Akomodasi <hr><b><?php echo cek_kota('deskripsi',$id_kota);?></b></h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped ">
              <thead class="text-center">
                <tr>
                  <th >No.</th>  
                  <th >Nama Akomodasi</th>
                  <th >Alamat</th>
                  <th >Bintang</th>
                  <th >Tipe Kamar</th>kode
                  <th >Harga Kamar</th>
                  <th >Aksi</th> 
                </tr>
               
              </thead>
              <tbody>
                <?php for ($z=0; $z < total_list_akomodasi() ; $z++) { 
                  // code...
                  $zz=$z+1;
                  ?>
                <tr>
                  <td><?php echo $zz; ?></td>
                   
                  <td><?php echo list_akomodasi('nama_akomodasi',$z); ?></td>
                  <td><?php echo list_akomodasi('alamat',$z); ?></td>
                  <td><?php echo list_akomodasi('bintang',$z); ?></td>
                  <td><?php echo list_akomodasi('tipe_kamar',$z); ?></td>
                  <td><?php echo list_akomodasi('harga_kamar',$z); ?></td>
                  <td class="text-center py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <form method="post" action="edit_akomodasi">
                        <input type="text" name="id_akomodasi" value="<?php echo list_akomodasi('id_akomodasi',$z); ?>" hidden/>
                          <input type="text" name="id_kota" value="<?php echo $id_kota; ?>" hidden/>
                        <button class="btn btn-warning"><i class="fas fa-pen"></i></button>
                      </form>
                      <button onclick="hotelLink(this)" class="btn btn-info" value="<?php echo list_akomodasi('link_akomodasi',$z)?>"><i class="fas fa-eye"></i></button>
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

  function formatrupiah(rp){
    rp.value =  rp.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
    mystring = rp.value.replace(/\./g,'');
    document.getElementById('format_harga').value = mystring;

  }


  
  function hotelLink(link){
    window.open(link.value);
  };
</script>