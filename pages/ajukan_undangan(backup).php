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

                  <div class="form-group clearfix">
                    <div class="row">

                      <div class="col-md-6">
                        <div class="icheck-info d-inline">
                          <input type="radio" id="undangan_ya" name="undangan_cek" value="Y" checked="">
                          <label for="undangan_ya">
                            Dengan undangan
                          </label>
                        </div>
                      </div>
                      <div class="col-md-6">

                        <div class="icheck-info d-inline">
                          <input type="radio" value="N" id="undangan_tidak" name="undangan_cek">
                          <label for="undangan_tidak">
                            Tanpa Undangan
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <hr>

                  <div id="dengan_undangan">

                    <div class="form-group">
                      <label>Nomor Undangan</label>
                      <input type="text" id="nomor_undangan" name="nomor_undangan" class="form-control"  style="text-transform:uppercase" required>
                    </div>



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
                    </div><!-- /.form-group -->

                    <hr>
                  </div>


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
                    <select name="id_tujuan_perj_dinas" class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" required>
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
                    <select name="id_kota" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
                      <option value="0" selected>--select--</option>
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
                    <input type="text" name="detil_tujuan" class="form-control" required>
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


                  <div class="form-group">
                    <label>Agenda Dinas</label>
                    <textarea rows="3" class="form-control" name="agenda"></textarea required>
                  </div> <!-- Form-Group end -->


                  <div class="form-group">
                    <label>Pegawai Terundang</label>
                    <div>
                      <button type="button" class="btn btn-default" data-toggle="modal" style="width: 100%;" data-target="#modal-default">
                        Pilih Pegawai
                      </button>
                    </div>
                    <br>
                    <div id="hasil_pilih"></div>
                  </div>



                </div>

                <br>
                <button type="submit" class="btn btn-info">SIMPAN</button>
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
                  <th rowspan="2">No.Undangan</th>
                  <th rowspan="2">Pegawai</th>
                  <th rowspan="2">Jabatan</th>
                  <th rowspan="2">Lokasi Tujuan</th>
                  <!-- <th rowspan="2">Agenda Dinas</th> -->
                  <th rowspan="2">Akomodasi</th>
                  <th  colspan="2">Transportasi</th>
                  <th colspan="2">Jadwal</th>
                  <th rowspan="2">Aksi</th>


                  
                </tr>
                <tr>
                  <th>Transportasi Berangkat</th>
                  <th>Transportasi Pulang</th>
                  <th>Tanggal Berangkat</th>
                  <th>Tanggal Pulang</th>
                </tr>
              </thead>
              <tbody>
                <?php for ($z=0; $z < total_pengajuan_dinas() ; $z++) { 
                  // code...
                  ?>
                  <tr>
                   <td><?php echo pengajuan_dinas('nomor_undangan',$z); ?></td>
                   <td><?php echo pengajuan_dinas('nama_karyawan',$z); ?></td>
                   <td><?php echo pengajuan_dinas('jabatan',$z); ?></td>
                   <td><?php echo pengajuan_dinas('lokasi_tujuan',$z); ?></td>
                   <td><?php echo pengajuan_dinas('akomodasi',$z); ?></td>
                   <td><?php echo pengajuan_dinas('transportasi_awal',$z); ?></td>
                   <td><?php echo pengajuan_dinas('transportasi_akhir',$z); ?></td>
                   <td><?php echo pengajuan_dinas('tgl_dinas_awal',$z); ?></td>
                   <td><?php echo pengajuan_dinas('tgl_dinas_akhir',$z); ?></td>
                   <td class="text-right py-0 align-middle">
                    <div class="btn-group btn-group-sm">
                      <button onclick="edit_pegawai(this)" value="<?php echo pengajuan_dinas('id_pegawai_dinas',$z); ?>" class="btn btn-info"><i class="fas fa-pen"></i></button>
                      <button onclick="hapus_pegawai(this)" value="<?php echo pengajuan_dinas('id_pegawai_dinas',$z); ?>" class="btn btn-danger"><i class="fas fa-trash"></i></button>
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
        <h4 class="modal-title">Pegawai</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="card-body table-responsive p-0" style="height: 500px;">
        <table id="example3" class="table table-bordered table-striped">

          <thead>
            <tr>
              <th width="10%"></th>
              <th>NIRP</th>
              <th>Nama</th>
            </tr>
          </thead>
          <tbody>
           <?php
           for ($d=0; $d < user_total_pegawai() ;$d++) { 
            ?>
            <tr>
              <td ><input onchange="pilihpegawai(this)" type="checkbox" id="<?php echo user_pegawai('user_id',$d);?>" value="<?php echo user_pegawai('user_id',$d);?>"></td>
              <td ><?php echo user_pegawai('user_id',$d);?></td>
              <td ><?php echo user_pegawai('nama_karyawan',$d);?></td>

            </tr>
            <?php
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
                    <dd class="col-sm-8"  id="nomor_undangan_edit" ></dd>
                    <dt class="col-sm-4">Pegawai</dt>
                    <dd class="col-sm-8" id="nama_karyawan_edit" ></dd>
                    <dt class="col-sm-4">Jabatan</dt>
                    <dd class="col-sm-8" id="jabatan_edit" ></dd>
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
            <div class="card">
              <input type="text" name="id_pegawai_dinas" id="id_pegawai_dinas_edit" class="form-control" hidden>
              <div class="card-body">
                <div class="row">



                  <div class="col-md-6">
                    <div class="row">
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
                    </div>
                    <div class="form-group">
                      <label>Transportasi Keberangkatan</label>
                      <select name="transportasi_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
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


                    <div class="form-group">
                      <label>Transportasi Kepulangan</label>
                      <select name="transportasi_akhir" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" required>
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

                    <div class="form-group">
                      <label>Keterangan</label>
                      <textarea rows="3" class="form-control" name="keterangan" id="keterangan"></textarea required>
                    </div>
                  </div>


                  <div class="col-md-6">

                   <div class="form-group">
                    <label>Estimasi Harga Akomodasi</label>
                    <input type="text" class="form-control" id="estimasi_harga_akomodasi" name="estimasi_harga_akomodasi" onkeyup="formatangka(this);" required>
                    <input type="text" class="form-control" id="estimasi_harga" name="estimasi_harga" hidden >
                  </div>

                  

                  <div class="form-group">
                    <label>Jadwal Keberangkatan</label>
                    <input  type="date" class="form-control" name="tgl_dinas_awal" id="tgl_dinas_awal"  required>
                  </div> 


                  <div class="form-group">
                    <label>Jadwal Kepulangan</label>
                    <input  type="date" class="form-control"  name="tgl_dinas_akhir" id="tgl_dinas_akhir" required>
                  </div> 




                </div>



              </div>
            </div>
          </div>

        </section>
      </div>

      <div class="modal-footer justify-content-between">

        <button type="submit" class="btn btn-info">Save changes</button>
      </div>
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
      url: "fungsi/cek_rakyat.php",
      data:{'id_rakyat':x},
      headers : { 'Content-Type': undefined },
      success: function(data) {

        const tes = JSON.parse(data);

        var namakaryawan=tes.namakaryawan;
        var unit_deskripsi=tes.unit_deskripsi;
        var nama_rakyat=namakaryawan;

        var listx= "<input type='text' name='pilihanku[]' class='form-control' value='"+ok.value+"' hidden><input type='text' class='form-control' value='"+nama_rakyat+" - "+unit_deskripsi+"' readOnly> <br>";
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


  function edit_pegawai(ok){

    var id_pegawai_dinas= ok.value;
    // alert(id_pegawai_dinas);
    $.ajax({
      type: 'POST',
      url: "fungsi/cek_pegawai_dinas.php",
      data:{'id_pegawai_dinas':id_pegawai_dinas},
      headers : { 'Content-Type': undefined },
      success: function(data) {
    // alert(id_pegawai_dinas);

       $('#popup_edit').click();
       const tes = JSON.parse(data);
       var nomor_undangan=tes.nomor_undangan;
       var nama_karyawan=tes.nama_karyawan;
       var jabatan=tes.jabatan;
       var jenis_dinas=tes.jenis_dinas;
       var nama_kota=tes.nama_kota;
       var detil_tujuan=tes.detil_tujuan;
       var agenda_dinas=tes.agenda_dinas;
       var id_pegawai_dinas=tes.id_pegawai_dinas;
       var akomodasi=tes.akomodasi;
       var detil_akomodasi=tes.detil_akomodasi;
       var estimasi_harga=tes.estimasi_harga;
       var estimasi_harga_nilai=tes.estimasi_harga_nilai;
       var transportasi_awal=tes.transportasi_awal;
       var ket_transportasi_awal=tes.ket_transportasi_awal;
       var transportasi_akhir=tes.transportasi_akhir;
       var ket_transportasi_akhir=tes.ket_transportasi_akhir;
       var tgl_dinas_awal=tes.tgl_dinas_awal;
       var tgl_dinas_akhir=tes.tgl_dinas_akhir;
       var keterangan=tes.keterangan;
       document.getElementById('nomor_undangan_edit').innerHTML = nomor_undangan;
       document.getElementById('nama_karyawan_edit').innerHTML = nama_karyawan;
       document.getElementById('jabatan_edit').innerHTML = jabatan;
       document.getElementById('jenis_dinas_edit').innerHTML = jenis_dinas;
       document.getElementById('nama_kota_edit').innerHTML = nama_kota;
       document.getElementById('detil_tujuan_edit').innerHTML = detil_tujuan;
       document.getElementById('agenda_dinas_edit').innerHTML = agenda_dinas;
       document.getElementById('id_pegawai_dinas_edit').value = id_pegawai_dinas;
       document.getElementById('estimasi_harga_akomodasi').value = estimasi_harga_nilai;
       document.getElementById('estimasi_harga').value = estimasi_harga;
       document.getElementById('akomodasi_edit').value = akomodasi;
       document.getElementById('detil_akomodasi_edit').value = detil_akomodasi;
       document.getElementById('transportasi_awal').value = transportasi_awal;
       document.getElementById('transportasi_awal').innerHTML = ket_transportasi_awal;
       document.getElementById('transportasi_akhir').value = transportasi_akhir;
       document.getElementById('transportasi_akhir').innerHTML = ket_transportasi_akhir;
       document.getElementById('tgl_dinas_awal').value = tgl_dinas_awal;
       document.getElementById('tgl_dinas_akhir').value = tgl_dinas_akhir;
       document.getElementById('keterangan').value = keterangan;
       // alert(ket_transportasi_akhir);

     }
   });


  }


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


</script>