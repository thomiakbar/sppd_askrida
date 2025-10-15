<?php

include 'koneksi.php';

$keterangan=$_POST['keterangan'];

if ($keterangan==="hotel") {
 $nirp=$_POST['nirp'];
 $id_pengajuan=$_POST['id_pengajuan'];
  $tes="ya";

$datapegawai=pg_fetch_array(pg_query($koneksi_json,"select master_pegawai.employee_id,master_pegawai.level_id as level,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
      from master_pegawai
      left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
      left join param_organization on master_pegawai.organization_id=param_organization.organization_id
      where  employee_id='$nirp' or employee_id_temporary='$nirp'"));

  $level=$datapegawai["level"];
  if (($level=="8")||($level=="7")) {
    $bintang="3";
  }elseif (($level=="6")||($level=="5")) {
    $bintang="4";
  }
  elseif (($level=="4")||($level=="3")||($level=="2")) {
    $bintang="5";
  }

$datapengajuan=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan'"));

$id_kota_pengajuan=$datapengajuan['kota_tujuan'];

$tesbaris="<option value='0'></option>";

$sqlakomodasi=pg_query($koneksi,"select * from daftar_akomodasi where id_unit_kerja='$id_kota_pengajuan' and bintang='$bintang'");

while($dataakomodasi=pg_fetch_array($sqlakomodasi)){
$nama_akomodasi=$dataakomodasi['nama_akomodasi'];
$id_akomodasi=$dataakomodasi['id_akomodasi'];
$alamat=$dataakomodasi['alamat'];
$tipe_kamar=$dataakomodasi['tipe_kamar'];

$tesbarisx=" <option value='".$id_akomodasi."' >".$nama_akomodasi." - ".$tipe_kamar."</option>";
$tesbaris=$tesbaris.$tesbarisx;
}
$output['tesbaris']=$tesbaris;


$ket_bintang="<label>Hotel Bintang ".$bintang."</label>";


$output['nirp']=$nirp;
$output['level']=$level;
$output['bintang']=$bintang;
$output['ket_bintang']=$ket_bintang;
echo json_encode($output);


}
elseif($keterangan==="detil"){

  $id_akomodasi=$_POST['id_akomodasi'];

  $dataakomodasi=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_akomodasi'"));

$link_akomodasi=$dataakomodasi['link_akomodasi'];
$alamat=$dataakomodasi['alamat'];
$harga_kamar=number_format($dataakomodasi['harga_kamar'],0,',','.');
$estimasi_harga=$dataakomodasi['harga_kamar'];

$informasi= "<a class='btn btn-info' href=".$link_akomodasi." target='_blank' >Cek Hotel</a><p>".$alamat."</p><label>Estimasi : RP. ".$harga_kamar."</label>";

$output['informasi']=$informasi;
$output['estimasi_harga']=$estimasi_harga;
echo json_encode($output);


}





?>