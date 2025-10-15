<?php

$username=$_SESSION['username'];
    $unit_kerja=$_SESSION['unit_kerja_id'];

$id_kota=$_REQUEST['id_kota'];
$id_akomodasi=$_REQUEST['id_akomodasi'];
$nama_akomodasi=$_REQUEST['nama_akomodasi'];
$alamat=$_REQUEST['alamat'];
$bintang=$_REQUEST['bintang'];
$link_akomodasi=$_REQUEST['link_akomodasi'];
$tipe_kamar=$_REQUEST['tipe_kamar'];
$format_rupiah=$_REQUEST['format_rupiah'];
$format_harga=$_REQUEST['format_harga'];

$submit=$_REQUEST['edit'];


if ($submit==="edit") {
	
	$id_akomodasi=$_SESSION['id_akomodasi'];
	$sqlpg=pg_query($koneksi, "update daftar_akomodasi SET id_akomodasi='$id_akomodasi', id_unit_kerja='$id_kota', alamat='$alamat', nama_akomodasi='$nama_akomodasi', bintang='$bintang', link_akomodasi='$link_akomodasi', tipe_kamar='$tipe_kamar', harga_kamar='$format_harga', active_flag='Y' where id_akomodasi='$id_akomodasi'");

}



if ($sqlpg) {
 echo "<script>alert('BERHASIL');window.history.go(-1);location.replace(true);</script>";

}else{
	echo "<script>alert('GAGAL');window.history.go(-1);location.replace(true);</script>";
}


?>