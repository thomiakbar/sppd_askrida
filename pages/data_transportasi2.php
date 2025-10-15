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
			<h3 class="card-title">Daftar Data Transportasi</h3>
		</div>
		<!--.card-header -->
		<div class="card-body">
			<table id="example1" class="table table-bordered table-striped">
				<thead class="text-center">
					<tr>
						<th style="width: 20px;">No.</th>
						<th>Transportasi</th>
						<th>Aksi</th>
					</tr>
				</thead>

				<tbody>


					<?php for ($a=0; $a < total_transportasi(); $a++){

						$aa=$a+1;
					?>

					<tr>
						<td><?php echo $aa; ?></td>
						<td><?php echo transportasi('deskripsi',$a);?></td>
						<td class="text-center py-0 align-middle">
							<form method="post" action="cek_transportasi">
							<input type="text" name="deskripsi" value="<?php echo transportasi('deskripsi',$a);?>" hidden>	
							<button name="id" value="<?php echo transportasi('id',$a);?>" class="btn btn-warning"><i class="fas fa-pen"></i></button>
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
