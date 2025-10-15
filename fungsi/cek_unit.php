<?php

include 'koneksi.php';

 $id_unit=$_POST['id_unit'];

$sqlpg =pg_query($koneksi,"
                  select * from unit_kerja where id_unit_kerja='$id_unit'");
$cek = pg_fetch_array($sqlpg);


$output['deskripsi']=$cek['deskripsi'];

echo json_encode($output);


?>