<?php
$username=$_SESSION['username'];
$unit_kerja=$_SESSION['unit_kerja_id'];

$id_transportasi=$_REQUEST['id_transportasi'];
$kota_awal=$_REQUEST['kota_awal'];
$kota_tujuan=$_REQUEST['kota_tujuan'];
$iata_awal=$_REQUEST['iata_awal'];
$iata_tujuan=$_REQUEST['iata_tujuan'];

$deskripsi=$kota_awal."-".$kota_tujuan;

$estimasi_harga=str_replace(".", "", $_REQUEST['estimasi_harga']);

$submit=$_REQUEST['submit'];

if ($submit==="simpan"){

   $sqlpg=pg_query($koneksi, "insert into daftar_transportasi(id_transportasi, deskripsi, kota_awal, iata_awal, kota_tujuan, iata_tujuan, estimasi_harga, active_flag)
      VALUES ( '$id_transportasi', '$deskripsi', '$kota_awal', '$iata_awal', '$kota_tujuan', '$iata_tujuan', '$estimasi_harga', 'Y');");
}


elseif ($submit==="edit"){
   $id_daftar_trans=$_REQUEST['id_daftar_trans'];

   $sqlpg=pg_query($koneksi, "update daftar_transportasi SET id_transportasi='$id_transportasi', deskripsi='$deskripsi', kota_awal='$kota_awal', iata_awal='$iata_awal', kota_tujuan='$kota_tujuan', iata_tujuan='$iata_tujuan', estimasi_harga='$estimasi_harga', active_flag='Y' where id_daftar_trans='$id_daftar_trans' ");
}




if ($sqlpg) {
   echo "<script>alert('BERHASIL');window.location.href='data_transportasi';</script>";

}else{
	echo "<script>alert('GAGAL');window.location.href='data_transportasi';</script>";
}




?>