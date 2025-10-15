<?php

include 'koneksi.php';


$keterangan=$_POST['keterangan'];

if ($keterangan==="jenis_trans"){
	$trans=$_POST['trans'];
/**	$kota=$_POST['kota'];
	$kota_tujuan=$_POST['kota_tujuan'];
	
	$tes="ya";

$datakode_trans=pg_fetch_array(pg_query($koneksi, "select daftar_kode_trans.id_kode_trans, daftar_kode_trans.deskripsi, daftar_kode_trans.id_unit_kerja, daftar_kode_trans.id_transportasi, transportasi.id_transportasi, transportasi.deskripsi as trans_desc, unit_kerja.id_unit_kerja as id_kota, unit_kerja.deskripsi as unit_kerja_desc, unit_kerja.active_flag as oke from daftar_kode_trans		left join transportasi on daftar_kode_trans.id_transportasi=transportasi.id_transportasi
		left join unit_kerja on
			daftar_kode_trans.id_unit_kerja=unit_kerja.id_unit_kerja
	where daftar_kode_trans.id_unit_kerja='$kota_tujuan' and daftar_kode_trans.id_transportasi='$trans' and daftar_kode_trans.active_flag in ('Y')"));
**/

$datajenis_trans=pg_fetch_array(pg_query($koneksi, "select * from transportasi where id_transportasi='$trans'"));

$level_trans=$datajenis_trans["id_transportasi"];
if ($level_trans=="1") {
	$trans_awal="Bandara Keberangkatan";
	$trans_tujuan="Bandara Keberangkatan";
}
elseif ($level_trans=="2"){
	$trans_awal="Stasiun Keberangkatan";
	$trans_tujuan="Stasiun Keberangkatan";
}
elseif ($level_trans=="3"){
	$trans_awal="Pool Keberangkatan";
	$trans_tujuan="Pool Keberangkatan";
}
elseif ($level_trans=="4"){
	$trans_awal="Mobil Pribadi";
	$trans_tujuan="Mobil Pribadi";
}


$ket_trans_awal="<label>".$trans_awal."</label>";
$ket_trans_tujuan="<label>".$trans_tujuan."</label>";


/**
$output['id_transportasi']=$trans;
$output['kota']=$kota;
$output['kota_tujuan']=$kota_tujuan;
**/
$output['trans']=$trans;
$output['trans_awal']=$trans_awal;
$output['ket_trans_awal']=$ket_trans_awal;
$output['trans_tujuan']=$trans_tujuan;
$output['ket_trans_tujuan']=$ket_trans_tujuan;



echo json_encode($output);
}

elseif($keterangan==="kode_trans_awal"){
	$kota=$_POST['kota'];
	$trans=$_POST['id_transportasi'];
	$tes="ya";

$datakota=pg_fetch_array(pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$kota' and kota='Y'"));

$id_kota=$datakota['id_unit_kerja'];

$tesbaris="<option value='0'></option>";

$datakodetrans=pg_query($koneksi, "select * from daftar_kode_trans where id_unit_kerja='$id_kota' and id_transportasi='$trans'");
while ($datakode=pg_fetch_array($datakodetrans)) {
	$deskripsi=$datakode['deskripsi'];
	$id_unit_kerja=$datakode['id_unit_kerja'];
	$id_transportasi=$datakode['id_transportasi'];
	$id_kode_trans=$datakode['id_kode_trans'];

	$tesbarisx=" <option value='".$id_kode_trans."' >".$deskripsi."</option>";
	$tesbaris=$tesbaris.$tesbarisx;
}

$output['tesbaris']=$tesbaris;
$output['id_transportasi']=$trans;
$output['kota']=$kota;

echo json_encode($output);

}



elseif($keterangan==="kode_trans_tujuan"){
	$kota=$_POST['kota'];
	$trans=$_POST['id_transportasi'];
	$tes="ya";

$datakota=pg_fetch_array(pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$kota' and kota='Y'"));

$id_kota=$datakota['id_unit_kerja'];

$tesbaris="<option value='0'></option>";

$datakodetrans=pg_query($koneksi, "select * from daftar_kode_trans where id_unit_kerja='$id_kota' and id_transportasi='$trans'");
while ($datakode=pg_fetch_array($datakodetrans)) {
	$deskripsi=$datakode['deskripsi'];
	$id_unit_kerja=$datakode['id_unit_kerja'];
	$id_transportasi=$datakode['id_transportasi'];
	$id_kode_trans=$datakode['id_kode_trans'];

	$tesbarisx=" <option value='".$id_kode_trans."' >".$deskripsi."</option>";
	$tesbaris=$tesbaris.$tesbarisx;
}

$output['tesbaris']=$tesbaris;
$output['id_transportasi']=$trans;
$output['kota']=$kota;



echo json_encode($output);

}



/** 
 * elseif ($keterangan==="jenis_trans_tujuan"){
	$trans=$_POST['trans'];

$datajenis_trans=pg_fetch_array(pg_query($koneksi, "select * from transportasi where id_transportasi='$trans'"));

$level_trans=$datajenis_trans["id_transportasi"];
if ($level_trans=="1") {
	$trans_tujuan="Bandara Keberangkatan";
}
elseif ($level_trans=="2"){
	$trans_tujuan="Stasiun Keberangkatan";
}
elseif ($level_trans=="3"){
	$trans_tujuan="Pool Keberangkatan";
}
elseif ($level_trans=="4"){
	$trans_tujuan="Mobil Pribadi";
}


$ket_trans_tujuan="<label>".$trans_tujuan."</label>";

$output['trans']=$trans;
$output['trans_tujuan']=$trans_tujuan;
$output['ket_trans_tujuan']=$ket_trans_tujuan;



echo json_encode($output);
} **/


/** elseif($keterangan==="kode_trans_tujuan"){
	$kota=$_POST['kota'];
	$trans=$_POST['id_transportasi'];
	$tes="ya";

$datakode_trans=pg_fetch_array(pg_query($koneksi, "select daftar_kode_trans.id_kode_trans, daftar_kode_trans.deskripsi, daftar_kode_trans.id_unit_kerja, daftar_kode_trans.id_transportasi, transportasi.id_transportasi, transportasi.deskripsi as trans_desc, unit_kerja.id_unit_kerja as id_kota, unit_kerja.deskripsi as unit_kerja_desc, unit_kerja.active_flag as oke
		from daftar_kode_trans
		left join transportasi on daftar_kode_trans.id_transportasi=transportasi.id_transportasi
		left join unit_kerja on
			daftar_kode_trans.id_unit_kerja=unit_kerja.id_unit_kerja
	where daftar_kode_trans.id_unit_kerja='$kota' and daftar_kode_trans.id_transportasi='$trans' and daftar_kode_trans.active_flag in ('Y')"));


$datatrans=pg_fetch_array(pg_query($koneksi, "select * from transportasi where id_transportasi='$trans' and active_flag='Y' "));
$id_trans=$datatrans['id_transportasi'];

$level_trans=$datatrans["id_transportasi"];
if ($level_trans=="1") {
	$trans_tujuan="Bandara Tujuan";
}
elseif ($level_trans=="2"){
	$trans_tujuan="Stasiun Tujuan";
}
elseif ($level_trans=="3"){
	$trans_tujuan="Pool Tujuan";
}
elseif ($level_trans=="4"){
	$trans_tujuan="Mobil Pribadi";
}


$datakota=pg_fetch_array(pg_query($koneksi, "select * from unit_kerja where id_unit_kerja='$kota' and kota='Y'"));

$id_kota_tujuan=$datakota['id_unit_kerja'];

$tesbaris="<option value='0'></option>";


$sqlkode=pg_query($koneksi, "select * from daftar_kode_trans where id_transportasi='$id_trans' and id_unit_kerja='$id_kota_tujuan' and active_flag='Y' ");

while ($datakode=pg_fetch_array($sqlkode)) {
	$deskripsi=$datakode['deskripsi'];
	$id_unit_kerja=$datakode['id_unit_kerja'];
	$id_transportasi=$datakode['id_transportasi'];
	$id_kode_trans=$datakode['id_kode_trans'];

	$tesbarisx=" <option value='".$id_kode_trans."' >".$deskripsi."</option>";
	$tesbaris=$tesbaris.$tesbarisx;
}
$output['tesbaris']=$tesbaris;

$ket_trans_tujuan="<label>".$trans_tujuan."</label>";

$output['id_transportasi']=$trans;
$output['kota']=$kota;
$output['trans_tujuan']=$trans_tujuan;
$output['ket_trans_tujuan']=$ket_trans_tujuan;




echo json_encode($output);
}

**/




?>