
<!-- Content Wrapper. Contains page content -->
<!-- Content Header (Page header) -->
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Data Transportasi</h1>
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
<!--				<div class="card">
					<div class="card-header">
						<h3 class="card-title">Cek Estimasi Biaya Transportasi</h3>
					</div> -->
					<!--.card-header -->
	<!--				<div class="card-body">
						<form method="post" action="cek_transportasi" enctype="multipart/form-data">

							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label>Jenis Transportasi</label>
										<select name="id_transportasi_cari" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1"  required>
											<option value="0" selected>--Pilih Transportasi--</option>
											<?php
											for ($a=0; $a < total_transportasi(); $a++) { 
												?>
												<option value="<?php echo transportasi('id',$a);?>"><?php echo transportasi('deskripsi',$a);?></option>
												<?php
											}
											?>        
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label>Pilih Kota Keberangkatan</label>
										<select name="id_awal" id="id_awal" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1"  required>
											<option value="0" selected>--Pilih Kota--</option>
											<?php
											for ($b=0; $b < total_kota(); $b++){
												?>
												<option value="<?php echo kota_trans('id_kota', $b); ?>"><?php echo kota_trans('deskripsi', $b);?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

								<div class="col-md-3">
									<div class="form-group">
										<label>Pilih Kota Tujuan</label>
										<select name="id_tujuan" id="id_tujuan" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" required>
											<option value="0" selected>--Pilih Kota--</option>
											<?php
											for ($c=0; $c < total_kota(); $c++){
												?>
												<option value="<?php echo kota_trans('id_kota', $c); ?>"><?php echo kota_trans('deskripsi', $c);?></option>
												<?php
											}
											?>
										</select>
									</div>
								</div>

							</div>
							<div class="col-sm-6" style="float: right;">
								<button type="submit" class="btn btn-info" value="cari" name="cek" id="cek" onclick="cek_data_trans()">Cari Transportasi</button>
							</div>
							
						</form>
					</div>
				</div>
	-->
		

						<div class="card">
							<div class="card-header">
								<h3 class="card-title">Daftar Transportasi</h3>
								<br>
							</div>

							<button data-toggle="modal" data-target="#modal-default" class="btn btn-success">+ Tambah Data Transporasi</button>
							<br>

							<div class="card-body">
								<table id="example1" class="table table-bordered table-striped">
									<thead class="text-center">
										<tr>
											<th >No.</th>
											<th >Transportasi</th>
											<th >Kota Awal</th>    
											<th >Kota Tujuan</th>
											<th >Estimasi Harga</th>

											<th >Pilihan</th>
										</tr>

									</thead>
									<tbody>
										<?php for ($z=0; $z < total_daftar_trans(); $z++) {
											$zz=$z+1;
											?>
										<tr>
											<td><?php echo $zz;?></td>
											<td><?php echo daftar_trans('trans_deskripsi', $z);?></td>
											<td><?php echo daftar_trans('kota_awal_deskripsi', $z);?></td>
											<td><?php echo daftar_trans('kota_tujuan_deskripsi', $z);?></td>
											<td><?php echo daftar_trans('estimasi_harga', $z); ?></td>
											<td class="text-center py-0 align-middle">
												<div class="btn-group btn-group-sm">
													<form method="post" action="edit_transportasi">
                        <input type="text" name="id_daftar_trans" value="<?php echo daftar_trans('id_daftar_trans',$z); ?>" id="id_daftar_trans" hidden/>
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
						</div>
					</div>
				</div>

			</div>
		


</section>




<form method="post" action="input_data_transportasi">
	<div class="modal fade" id="modal-default">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Data Transportasi</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">

					<section class="content">
					<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<label>Jenis Transportasi</label>
											<select name="id_transportasi" id="id_transportasi" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" onchange="jenis_trans(this)" required>
											<option value="0"  selected>--Pilih Transportasi--</option>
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
											<select name="kota_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" onchange="kode_trans_awal(this)" required>
												<option value="0" id="kota_awal" selected>--Pilih Kota--</option>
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

											<div id="konteks_jenis_trans_awal">

											</div>

											<select name="iata_awal" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" id="trans_awal_cek" required>
											
											</select>
										</div>
										<hr>
									</div>


										<div class="col-md-6">
										<div class="form-group">
											<label>Kota Tujuan</label>
											<select name="kota_tujuan" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" onchange="kode_trans_tujuan(this)" required>
												<option value="0" id="kota_tujuan" selected>--Pilih Kota--</option>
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
											<div id="konteks_jenis_trans_tujuan">

											</div>

											<select name="iata_tujuan" class="form-control select2" style="width: 100%;" data-select2-id="3" tabindex="-1" id="trans_tujuan_cek" required>
											
											</select>
										</div>
										<hr>
									</div>


									<div class="col-md-12">
										<div class="form-group" id="estimasi_harga">
											<label>Estimasi Harga</label>
											<input type="text" class="form-control" name="estimasi_harga" onkeyup="formatangka(this);" required>
										</div>
									</div>

										<hr>
									</div>
									<hr>		
								</div>
							</div>
					
					</section>
				</div>
				

				<div class="modal-footer justify-content-between">

					<button type="submit" name="submit" value="simpan" class="btn btn-success">Simpan</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
	</form>









<!-- /.content -->

<script type="text/javascript">


	function formatangka(el) {

		el.value =  el.value.replace(/[^\d]/g,'').replace(/(\d)(?=(\d\d\d)+([^\d]|$))/g, '$1.');
		mystring = el.value.replace(/\./g,'');
		document.getElementById('estimasi_harga').value = mystring;

	}


	function jenis_trans(ok){

		var trans=ok.value;
		var keterangan="jenis_trans";
		/**
		var kota=ok.value;
		var kota_tujuan=document.getElementById('kota_tujuan').value;
	  var trans=document.getElementById('id_transportasi').value;
		
		
		alert(trans);
		**/

		$.ajax({
			type: 'POST',
			url: "fungsi/cek_transportasi.php",
			//data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans},
			data: {'trans':trans, 'keterangan':keterangan},
			headers : {'Content-Type' : undefined },
			success : function(data){

				const tes = JSON.parse(data);
			//	var kota=tes.kota;
				var trans=tes.trans;
				var trans_awal=tes.trans_awal;
				var trans_tujuan=tes.trans_tujuan;
				var level_trans=tes.level_trans;
				var ket_trans_awal=tes.ket_trans_awal;
				var ket_trans_tujuan=tes.ket_trans_tujuan;

			//	var tesbaris=tes.tesbaris;

				document.getElementById('konteks_jenis_trans_awal').innerHTML = ket_trans_awal;
				document.getElementById('konteks_jenis_trans_tujuan').innerHTML=ket_trans_awal

			}
		});
	}



	function kode_trans_awal(ok){
		var kota=ok.value;
		var keterangan="kode_trans_awal";
		var trans=document.getElementById('id_transportasi').value;
		

		$.ajax({
			type: 'POST',
			url: "fungsi/cek_transportasi.php",
			data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans},
			headers : {'Content-Type' : undefined },
			success : function(data){

				const tes = JSON.parse(data);
				var kota=tes.kota;
				var tesbaris=tes.tesbaris;

				document.getElementById('trans_awal_cek').innerHTML = tesbaris;

			}
		});
	}



	function kode_trans_tujuan(ok){
		var kota=ok.value;
		var keterangan="kode_trans_tujuan";
		var trans=document.getElementById('id_transportasi').value;
		

		$.ajax({
			type: 'POST',
			url: "fungsi/cek_transportasi.php",
			data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans},
			headers : {'Content-Type' : undefined },
			success : function(data){

				const tes = JSON.parse(data);
				var kota=tes.kota;
				var tesbaris=tes.tesbaris;

				document.getElementById('trans_tujuan_cek').innerHTML = tesbaris;

			}
		});
	}

	/**
	function kode_trans_tujuan(ok){
		var kota=ok.value;
		var keterangan="kode_trans_tujuan";
		var trans=document.getElementById('id_transportasi').value;
		

		$.ajax({
			type: 'POST',
			url: "fungsi/cek_transportasi.php",
			data: {'kota':kota, 'keterangan':keterangan, 'id_transportasi':trans},
			headers : {'Content-Type' : undefined },
			success : function(data){

				const tes = JSON.parse(data);
				var kota=tes.kota;
				var trans_tujuan=tes.trans_tujuan;
				var level_trans=tes.level_trans;
				var ket_trans_tujuan=tes.ket_trans_tujuan;
				var tesbaris=tes.tesbaris;

				document.getElementById('konteks_jenis_trans_tujuan').innerHTML = ket_trans_tujuan;
				document.getElementById('trans_tujuan_cek').innerHTML = tesbaris;

			}
		});
	}

**/


</script>

