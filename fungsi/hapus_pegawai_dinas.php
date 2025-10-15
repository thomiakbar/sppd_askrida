<?php

include 'koneksi.php';

 $id_pegawai_dinas=$_POST['id_pegawai_dinas'];

$sqlpg =pg_query($koneksi,"
                 update pegawai_dinas set aktif='N' 
  where id_pegawai_dinas='$id_pegawai_dinas'");
$cek = pg_fetch_array($sqlpg);



?>