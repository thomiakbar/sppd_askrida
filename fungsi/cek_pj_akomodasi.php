<?php

include 'koneksi.php';

$keterangan=$_POST['keterangan'];

if ($keterangan==="pj_akomodasi_dinas") {
 $pj_akomodasi=$_POST['pj_akomodasi'];
 $id_pengajuan=$_POST['id_pengajuan'];
 
$tes="ya";

$datapj=pg_fetch_array(pg_query($koneksi,"select id_pj_akomodasi, deskripsi FROM pj_akomodasi where active_flag='Y'"));

$datapengajuan=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan'"));

 
echo json_encode($output);


}

?>