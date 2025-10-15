<?php
?>
<!-- Content Wrapper. Contains page content -->
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Data Jenis Transportasi</h1>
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
			<h3 class="card-title">Daftar Data Jenis Transportasi</h3>
		</div>
		<!--.card-header -->
		<div class="card-body">
			<table id="example1" class="table table-bordered table-striped">
				<thead class="text-center">
					<tr>
						<th style="width: 20px;">No.</th>
						<th>Jenis Transportasi</th>
						<th>Aksi</th>
					</tr>
				</thead>

				<tbody>
					<?php for ($a=0; $a < total_jenis_trans(); $a++){

						$aa=$a+1;
					?>

					<tr>
						<td><?php echo $aa; ?></td>
						<td><?php echo jenis_trans('deskripsi', $a);?></td>
						<td class="text-center py-0 align-middle">
							<form method="post" action="daftar_jenis_trans">
							<input type="text" name="deskripsi" value="<?php echo jenis_trans('deskripsi', $a); ?>" hidden>	
							<button name="id_transportasi" id="id_transportasi" value="<?php echo jenis_trans('id_transportasi', $a);?>" class="btn btn-success"><i class="fas fa-eye"></i></button>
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







