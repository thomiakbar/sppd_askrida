<?php

//echo "<br>".
$id_jenis_perj=$_REQUEST['id_jenis_perj'];
$id_tujuan_perj_dinas=$_REQUEST['id_tujuan_perj_dinas'];
$id_kota=$_REQUEST['id_kota'];
$detil_tujuan=$_REQUEST['detil_tujuan'];
$tgl_dinas=$_REQUEST['tgl_dinas'];
$agenda=$_REQUEST['agenda'];
$unit_terundang=$_REQUEST['unit_terundang'];

if (empty($_FILES['file'])) {
    exit();
}
$temp = $_FILES['file']['tmp_name'];
    $filename = round(microtime(true)).'-'. $_FILES['file']['name'];  
        move_uploaded_file($temp,'file-uploads/'.$filename);
    $simpanxxx=pg_query($koneksi,"insert into dokumen(nama_dokumen,unit_kerja_pemilik,active_flag) VALUES ('$filename','".$_SESSION['unit_kerja_id']."','Y')"); 



$cekfile=pg_query($koneksi,"select * from dokumen order by id_dokumen DESC");
$cek=pg_fetch_array($cekfile);

$id_file=$cek["id_dokumen"];

$sqlpg=pg_query($koneksi,"insert into undangan_dinas(jenis_perj_dinas, tujuan_perj_dinas, lokasi_dinas, detil_lokasi_dinas, tgl_dinas, agenda_dinas, dokumen_surat_memo, unit_terundang, unit_kerja_pengaju, keterangan) values ( '$id_jenis_perj', '$id_tujuan_perj_dinas', '$id_kota', '$detil_tujuan', '$tgl_dinas', '$agenda', '$filename', '$unit_terundang', '".$_SESSION['unit_kerja_id']."', 'Diajukan');");


$sqlcek=pg_query($koneksi,"select * from undangan_dinas order by id_undangan  DESC");
$dataundangan=pg_fetch_array($sqlcek);

$id_data_undangan=$dataundangan['id_undangan'];

    


if ($sqlpg) {
 echo "<script>alert('succeed');window.history.go(-1);location.replace(true);</script>";

}else{
	echo "<script>alert('GAGAL');</script>";
}




?>