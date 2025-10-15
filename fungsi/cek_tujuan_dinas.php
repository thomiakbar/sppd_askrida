<?php
session_start();
include 'koneksi.php';

 $id_tujuan=$_POST['id_tujuan'];
$tesbaris="";

if ($id_tujuan=="1") { //luar negri
  // code...
$sqltujuandinas=pg_query($koneksi,"select nama_negara as deskripsi, id_negara as id_kota from negara; ");
}

elseif ($id_tujuan=="2") { //dalam negri
$sqltujuandinas=pg_query($koneksi,"select replace(deskripsi,'KANTOR CABANG','') as deskripsi, id_unit_kerja as id_kota from unit_kerja order by deskripsi ASC;");
  
}

$no=1;
while ($datatujuan=pg_fetch_array($sqltujuandinas)) {
    $deskripsi=$datatujuan['deskripsi'];
    $id_kota=$datatujuan['id_kota'];




  $tesbarisx="<option value='".$id_kota."' >".$deskripsi."</option>";
  $tesbaris=$tesbaris.$tesbarisx;
  $no++;
}


$output['tesbaris']=$tesbaris;





echo json_encode($output);




?>