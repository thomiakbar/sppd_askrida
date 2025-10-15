<?php
?>
<!-- Content Wrapper. Contains page content -->
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Data Akomodasi</h1>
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
<section>

<!--	<div class="container-fluid">
		<button onclick="tambah_akomodasi(this)" value="0" class="btn btn-success">
			Tambah Akomodasi
		</button>
	</div>
-->
<br>

	<div class="card">
		<div class="card-header">
			<h3 class="card-title">Daftar Data Akomodasi</h3>
		</div>
		<!--.card-header -->
		<div class="card-body">
			<table id="example1" class="table table-bordered table-striped">
				<thead class="text-center">
					<tr>
						<th style="width: 20px;">No.</th>
						<th>Kota</th>
						<th>Aksi</th>
					</tr>
				</thead>

				<tbody>
					<?php for ($a=0; $a < total_data_akomodasi(); $a++){

						$aa=$a+1;
					?>

					<tr>
						<td><?php echo $aa; ?></td>
						<td><?php echo data_akomodasi('deskripsi',$a);?></td>
						<td class="text-center py-0 align-middle">
							<form method="post" action="daftar_akomodasi">
							<input type="text" name="deskripsi" value="<?php echo data_akomodasi('deskripsi',$a);?>" hidden>	
							<button name="id_kota" value="<?php echo data_akomodasi('id_kota',$a);?>" class="btn btn-success"><i class="fas fa-eye"></i></button>
							</form>
						</td>
					</tr>
					<?php
				}
				?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<!-- /.content -->

<!-- 
<button type="button" class="btn btn-default" data-toggle="modal" id="popup_input" data-target="#modal-default2" hidden></button>


<div class="modal fade" id="modal-default2">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<form method="post" action="input_akomodasi2">
			<div class="modal-header">
				<h4 class="modal-title">Form Data Akomodasi</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
            		<span aria-hidden="true">&times;</span>
          		</button>
			</div>

			<div class="modal-body table-responsive p-0" >
          
          	<section class="content">
            <div class="card">
            	<div class="card-header">
                	<h3 class="card-title">Pengisian Data Akomodasi</h3>

                <div class="card-tools">
                	<button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  	</button>
                </div>
              	</div>
              
              	<div class="card-body">
                <div class="col-8">
                	<div class="form-group">
                		<label>Kota</label>
                		<select name="id_kota" class="form-control select2" style="width: 100%;" data-select2-id="1" tabindex="-1" required>
                			<option value="0" selected>--select--</option>
-->

                 <?php
                /*			for ($b=0; $b < total_kota(); $b++) { 
                				?>

                				<option value="<?php echo kota_tujuan('id', $b);?>"><?php echo kota_tujuan('deskripsi', $b);?></option>
                				<?php
                			} 
                			*/
                			?> 
<!--
                		</select>
                	</div>

                	<div class="form-group">
                		<label>Nama Akomodasi</label>
                		<input type="text" name="nama_akomodasi" class="form-control" required>
                	</div>

                	<div class="form-group">
                    	<label>Alamat Akomodasi</label>
                    	<textarea rows="3" class="form-control" name="alamat_akomodasi"></textarea required>
                  	</div>

                  	<div class="form-group">
                  		<label>Bintang Hotel</label>
                  		<select class="form-control select2" style="width: 100%;" data-select2-id="2" tabindex="-1" required>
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

              	</div>
            </div>
        	</section>
    		</div> < /. modal-body 

    		<div class="modal-footer">
				<button type="submit" class="btn btn-info" name="submit">SIMPAN</button>
			</div>
		</form>
	</div>
	</div>
</div>

-->






