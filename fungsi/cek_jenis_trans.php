<?php
 include 'koneksi.php';

 $keterangan = $_POST['keterangan'];


 if ($keterangan ==="cek_jenis_trans") {
 	$kota=$_POST['kota'];
 	$trans=$_POST['id_transportasi'];
	$tes="ya";

$datatrans=pg_fetch_array(pg_query($koneksi, "select * from transportasi where id_transportasi=$trans and active_flag='Y'"));

$urut=$datatrans["id_transportasi"];
if ($urut==="1") {
	$urut_trans="Nama Bandara";
	$kode_trans="Kode Bandara";
}elseif ($urut==="2") {
	$urut_trans="Nama Stasiun";
	$kode_trans="Kode Stasiun";
}elseif ($urut==="3") {
	$urut_trans="Pool Travel";
	$kode_trans="Kode Travel";
}elseif ($urut==="4") {
	$urut_trans="Mobil Pribadi";
	$kode_trans="Keterangan";
}


$datakotatrans=pg_fetch_array(pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$kota' and kota='Y'"));

$id_kota=$datakotatrans['id_unit_kerja'];

$input_konteks_lokasi="<input type='text'></input>";

$datakota=pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$id_kota' and kota='Y'");
while ($cekdatakota=pg_fetch_array($datakota)) {
	$deskripsi=$cekdatakota['deskripsi'];
	$id_unit_kerja=$cekdatakota['id_unit_kerja'];

	$input_konteks_lokasix=" <input type='text'></input>";
	$input_konteks_lokasi=$input_konteks_lokasi.$input_konteks_lokasix;
}

$output['input_konteks_lokasi']=$input_konteks_lokasi;


$ket_lokasi_trans="<label>".$urut_trans."</label>";
$ket_kode_lokasi="<label>".$kode_trans."</label>";

/** $input_konteks_lokasi="<input type='text'></input>"; **/
$input_konteks_kode="<input type='text'></input>";

/**
$datakota=pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$id_kota' and kota='Y'");
while ($cekdatakota=pg_fetch_array($datakota)) {
	$deskripsi=$cekdatakota['deskripsi'];
	$id_unit_kerja=$cekdatakota['id_unit_kerja'];

	$tesbarisx=" <input type='text'></input>";
	$tesbaris=$tesbaris.$tesbarisx;
}
**/




$output['trans']=$trans;
$output['kota']=$kota;
$output['urut_trans']=$urut_trans;
$output['kode_trans']=$kode_trans;
$output['ket_lokasi_trans']=$ket_lokasi_trans;
$output['ket_kode_lokasi']=$ket_kode_lokasi;
$output['input_konteks_kode']=$input_konteks_kode;



echo json_encode($output);

}
 
?>