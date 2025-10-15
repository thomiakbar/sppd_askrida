<?php
session_start();
include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];

$setujusdm=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET  flag_kacab='Y' 
 WHERE id_pengajuan='$id_pengajuan';");
 ?>