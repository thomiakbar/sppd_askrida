<?php

include 'koneksi.php';

 $id_notifikasi=$_POST['id_notifikasi'];

$sqlpg =pg_query($koneksi,"
                 update notifikasi set flag='N' 
  where id_notifikasi='$id_notifikasi'");
$cek = pg_fetch_array($sqlpg);

$sqlcek=pg_fetch_array(pg_query($koneksi,"select * from notifikasi where id_notifikasi='$id_notifikasi'"));


$output['id_pengajuan']=$sqlcek['id_pengajuan'];
echo json_encode($output);

?>