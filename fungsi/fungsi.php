<?php


function cek_pengajuan($tipe, $id){
  global $koneksi;
  $cekpengajuan=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join pj_akomodasi b on (a.id_pj_akomodasi=b.id_pj_akomodasi) where id_pengajuan='$id' "));

  if ($cekpengajuan) {
    
  

  if ($tipe==="cekdis") {
    // code...
  

  if($cekpengajuan['id_pj_akomodasi']==""){
      return "";
  }
  else{
    return "disabled";
  }

}

elseif ($tipe==="cekdespj") {
    return $cekpengajuan['deskripsi'];
  

}

elseif ($tipe==="cekidpj") {
    return $cekpengajuan['id_pj_akomodasi'];
}

elseif ($tipe==="cekdpjcabang") {
    // code...
}
  

  if($cekpengajuan['id_pj_akomodasi']=="2"){
      return "disabled";
  }
  else{
    return "";
  }




}


else{
  return "";
}

}



function cek_undangan($tipe,$id){
  global $koneksi;
  $dataundangan=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pengajuan='$id'"));

  if($tipe==='nomor_undangan'){
   return $ok=$dataundangan['nomor_undangan'];
 }
 elseif ($tipe==='jenis_perjalanan') {
   $jenis=$dataundangan['id_jenis_perj_dinas'];
   $sqlcoba=pg_query($koneksi,"select * 
    FROM jenis_perj_dinas where id_jenis_perj_dinas='$jenis' ;");
   $datasql=pg_fetch_array($sqlcoba);
   return $ok="<option value='".$jenis."' selected>".$datasql['deskripsi']."</option>";

 }

 elseif ($tipe==='tujuan_perjalanan') {
   $tujuan=$dataundangan['id_tujuan_perj_dinas'];
   $sqlcoba=pg_query($koneksi,"select * 
    FROM tujuan_perj_dinas where id_tujuan_perj_dinas='$tujuan' ;");
   $datasql=pg_fetch_array($sqlcoba);
   return $ok="<option value='".$tujuan."' selected>".$datasql['deskripsi']."</option>";

 }

 elseif ($tipe==='lokasi_tujuan') {
  $kota_tujuan=$dataundangan['kota_tujuan'];
  $sqlcoba=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
    FROM unit_kerja where id_unit_kerja='$kota_tujuan' ;");
  $datasql=pg_fetch_array($sqlcoba);
  $kota=$datasql['deskripsi'];
  return $ok="<option value='".$kota_tujuan."' selected>".substr_replace($kota,"",0,13)."</option>";
}
elseif ($tipe==='detil_tujuan') {
  return $ok=$dataundangan['detil_tujuan'];
}
elseif ($tipe==='agenda_dinas') {
  return $ok=$dataundangan['agenda_dinas'];
}
elseif ($tipe==='dokumen') {
  return $ok=$dataundangan['dokumen'];
}
elseif ($tipe==='status') {
  return $ok=$dataundangan['status'];
}
elseif ($tipe==='unit_terundang') {
 $id_pengajuan=$dataundangan['id_pengajuan'];
 $sqlcoba=pg_query($koneksi,"select *
  FROM unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where id_pengajuan='$id_pengajuan' ;");
 $unit_terundang="";
 while ($datasql=pg_fetch_array($sqlcoba)) {
  $ok=$datasql['deskripsi'];
  $unit_terundang=$unit_terundang.$ok."<br>";
}
return $unit_terundang;

}

elseif($tipe==='rekom_akomodasi'){
  $sqlcekid=pg_fetch_array(pg_query($koneksi,"select akomodasi, fix_akomodasi from pegawai_dinas where id_pengajuan='$id'"));
  $id_akomodasi=$sqlcekid['akomodasi'];
  $sqldata=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_akomodasi'"));
  return $ok_akom="<a href='".$sqldata['link_akomodasi']."' target='_blank'><b>".$sqldata['nama_akomodasi']."</b></a><p>".$sqldata['alamat']."</p>";
}


elseif($tipe==='fix_akomodasi'){
  $sqlcekid=pg_fetch_array(pg_query($koneksi,"select akomodasi, fix_akomodasi,harga_akomodasi from pegawai_dinas where id_pengajuan='$id'"));
  $id_akomodasi=$sqlcekid['fix_akomodasi'];
  if($id_akomodasi== null){
    return " - ";
  }else{
  $sqldata=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_akomodasi'"));
  return $ok_akom="<a href='".$sqldata['link_akomodasi']."' target='_blank'><b>".$sqldata['nama_akomodasi']."</b></a><p>".$sqldata['alamat']."</p><br><label>Rp. ".number_format($sqlcekid['harga_akomodasi'],0,',','.').",-</label>";
  }
}

elseif($tipe==='flag_akomodasi'){
  $sqlcekid=pg_fetch_array(pg_query($koneksi,"select fix_akomodasi from pegawai_dinas where id_pengajuan='$id'"));
  $id_akomodasi=$sqlcekid['fix_akomodasi'];
  if($id_akomodasi==null){
    return "#db5a66";
  }else{
    return "#4ba35f";
  }
}


}



function total_jenis_perj_dinas(){
	global $koneksi;
  $cektotal=pg_query($koneksi,"select * from jenis_perj_dinas where active_flag in ('Y') ");
  $total=pg_num_rows($cektotal);

  return $total;
}

function jenis_perj_dinas($tipe,$id){
  global $koneksi;
  $cekdata=pg_query($koneksi,"select * from jenis_perj_dinas where active_flag in ('Y') order by id_jenis_perj_dinas ASC, id_jenis_perj_dinas limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);

  if($tipe==='deskripsi'){
   return $ok=$cek['deskripsi'];
 }
 elseif ($tipe==='id') {
  return $ok=$cek['id_jenis_perj_dinas'];
}   
}


function total_pj_akomodasi(){
  global $koneksi;
  $cektotal=pg_query($koneksi,"select * from pj_akomodasi where active_flag in ('Y') ");
  $total=pg_num_rows($cektotal);

  return $total;
}

function jenis_pj_akomodasi($tipe,$id){
  global $koneksi;
  $cekdata=pg_query($koneksi,"select * from pj_akomodasi where active_flag in ('Y') order by id_pj_akomodasi ASC, id_pj_akomodasi limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);

  if($tipe==='deskripsi'){
   return $ok=$cek['deskripsi'];
 }
 elseif ($tipe==='id') {
  return $ok=$cek['id_pj_akomodasi'];
}   
}


function total_tujuan_perj_dinas(){
	global $koneksi;
	$cektotal=pg_query($koneksi, "select * from tujuan_perj_dinas where active_flag in ('Y')");
	$total=pg_num_rows($cektotal);

	return $total;
}

function tujuan_perj_dinas($tipe,$id){
	global $koneksi;
	$cekdata=pg_query($koneksi, "select * from tujuan_perj_dinas where active_flag in ('Y') order by id_tujuan_perj_dinas ASC, id_tujuan_perj_dinas limit 1 offset $id;");
	$cek=pg_fetch_array($cekdata);

	if ($tipe==='deskripsi') {
		return $ok=$cek['deskripsi'];
	}
	elseif ($tipe==='id') {
    return $ok=$cek['id_tujuan_perj_dinas'];
  }
}


function total_kota(){
	global $koneksi;
	$cektotal=pg_query($koneksi, "select * from unit_kerja where active_flag in ('Y') and kota in ('Y')");
	$total=pg_num_rows($cektotal);

	return $total;
}

function kota_cabang($tipe){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
  $cekkotacabang=pg_query($koneksi, "select * from unit_kerja where active_flag='Y' and id_unit_kerja='$unit_kerja_sppd'");
  $cek=pg_fetch_array($cekkotacabang);

  if ($tipe==='deskripsi') {
    $kotacabang=$cek['deskripsi'];
    return $ok=substr_replace($kotacabang,"",0,13);
  }
  elseif ($tipe==='id_kota') {
    return $ok=$cek['id_unit_kerja'];
  }
  elseif ($tipe==='id_cabang') {
    return $ok=$cek['kode_cabang'];
  }
  elseif ($tipe==='deskripsi') {
    return $ok=$cek['deskripsi'];
  }
}

function kota_tujuan($tipe,$id){
	global $koneksi;
	$cekdata=pg_query($koneksi, "select * from unit_kerja where active_flag in ('Y') and kota in ('Y') order by id_unit_kerja ASC, id_unit_kerja limit 1 offset $id;");
	$cek=pg_fetch_array($cekdata);

	if ($tipe==='deskripsi') {
    $kota=$cek['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='id') {
    return $ok=$cek['id_unit_kerja'];
  }
  elseif ($tipe==='cabang') {
    return $ok=$cek['deskripsi'];
  }
}




function total_unit_kerja(){
	global $koneksi;
	$cektotal=pg_query($koneksi, "select * from unit_kerja where active_flag in ('Y')");
	$total=pg_num_rows($cektotal);

	return $total;
}

function unit_kerja($tipe,$id){
	global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $cekdata=pg_query($koneksi, "select * from unit_kerja where active_flag in ('Y') order by id_unit_kerja ASC, id_unit_kerja limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);

  if ($tipe==='deskripsi') {
    return $ok=$cek['deskripsi'];
  }
  elseif ($tipe==='id') {
    return $ok=$cek['id_unit_kerja'];
  }

  elseif ($tipe==='self') {
   $id_unit_kerja=$cek['id_unit_kerja'];
   if ($id_unit_kerja==$unit_kerja_sppd) {
     return $ok=1;
   }else{
    return $ok=0;
  }
}
}


function total_transportasi(){
	global $koneksi;
	$cektotal=pg_query($koneksi, "select * from transportasi where active_flag in ('Y')");
	$total=pg_num_rows($cektotal);

	return $total;
}

function transportasi($tipe,$id){
	global $koneksi;
	$cekdata=pg_query($koneksi, "select * from transportasi where active_flag in ('Y') order by id_transportasi ASC, id_transportasi limit 1 offset $id;");
	$cek=pg_fetch_array($cekdata);

	if ($tipe==='deskripsi') {
		return $ok=$cek['deskripsi'];
	}
	elseif ($tipe==='id') {
    return $ok=$cek['id_transportasi'];
  }
}




function user_total_pegawai(){
  global $koneksi_json;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $cektotal=pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,nama_karyawan,param_organization.description as org_desc, param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah, rkap_id, master_pegawai.level_id 
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where master_pegawai.unit_kerja_id='$unit_kerja_sppd' and  master_pegawai.active_flag='YES' and master_pegawai.level_id not in (9) ORDER BY employee_id DESC


    ");
  $total=pg_num_rows($cektotal);

  return $total;

}

function user_pegawai($tipe,$id){
  global $koneksi_json;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $sqlpg =pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah, rkap_id, master_pegawai.level_id 
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where master_pegawai.unit_kerja_id='$unit_kerja_sppd' and   master_pegawai.active_flag='YES' and master_pegawai.level_id not in (9) order by level_id ASC, nama_karyawan ASC, employee_id limit 1 offset $id


    ");
  $cek = pg_fetch_array($sqlpg);
  $namakaryawan=$cek['nama_karyawan'];
  $unit_deskripsi=$cek['unit_desc'];

  if($tipe==='nama_karyawan'){
    return $ok=$cek['nama_karyawan'];
  }
  elseif ($tipe==='user_id') {
    $user_id=$cek['employee_id'];
    if ($user_id=="") {
      return $ok=$cek['employee_id_temporary'];
    }else{
      return $ok=$cek['employee_id'];
    }
  }
  elseif ($tipe==='deskripsi') {
    return $ok=$cek['org_desc'];

  }

}



function total_undangan_dinas(){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
  $cektotal=pg_query($koneksi,"select  *
    FROM pengajuan_perjalanan_dinas a join unit_terundang b on(a.id_pengajuan=b.id_pengajuan) where b.id_unit_kerja='$unit_kerja_sppd' and a.aktif='Y' and b.aktif='Y';
    ");
  $total=pg_num_rows($cektotal);

  return $total;
}

function undangan_dinas($tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $cekpengajuan =pg_query($koneksi,"
    select a.id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
    kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
    tanggal_input, id_user_input, undangan_cek, dokumen,unit_pengundang,UPPER(status) as status, a.aktif as aktif_und,b.aktif as aktif_peg, setuju_sdm,setuju_umum  
    FROM pengajuan_perjalanan_dinas a join unit_terundang b on(a.id_pengajuan=b.id_pengajuan) where b.id_unit_kerja='$unit_kerja_sppd' and a.aktif='Y' and b.aktif='Y' order by a.id_pengajuan DESC, a.id_pengajuan limit 1 offset $id;

    ");
  $pengajuandata = pg_fetch_array($cekpengajuan);

  if($tipe==='id_pengajuan'){
    return $ok=$pengajuandata['id_peng'];
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$pengajuandata['nomor_undangan'];
  }

  elseif ($tipe==='jenis_perjalanan') {
   $jenis=$pengajuandata['id_jenis_perj_dinas'];
   $sqlcoba=pg_query($koneksi,"select * 
    FROM jenis_perj_dinas where id_jenis_perj_dinas='$jenis' ;");
   $datasql=pg_fetch_array($sqlcoba);
   return $ok=$datasql['deskripsi'];

 }

 elseif ($tipe==='lokasi_tujuan') {
  $kota_tujuan=$pengajuandata['kota_tujuan'];
  $sqlcoba=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
    FROM unit_kerja where id_unit_kerja='$kota_tujuan' ;");
  $datasql=pg_fetch_array($sqlcoba);
  $kota=$datasql['deskripsi'];
  return $ok=substr_replace($kota,"",0,13);
}
elseif ($tipe==='detil_tujuan') {
  return $ok=$pengajuandata['detil_tujuan'];
}
elseif ($tipe==='agenda_dinas') {
  return $ok=$pengajuandata['agenda_dinas'];
}
elseif ($tipe==='dokumen') {
  return $ok=$pengajuandata['dokumen'];
}
elseif ($tipe==='status') {
  return $ok=$pengajuandata['status'];
}

elseif ($tipe==='disetujui') {
 $id_pengajuan=$pengajuandata['id_peng'];
 $sqlcek=pg_query($koneksi,"select replace(deskripsi,'DIVISI','') as desk from unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where a.id_pengajuan='$id_pengajuan' and setuju_unit='N' and a.aktif='Y' ");
 $cekdata=pg_num_rows($sqlcek);
 if ($cekdata=="0") {
   $barisok="KEPALA UNIT <br>";

   return $barisok;
 }else{
  return $ok="";
        // return $ok="";

}

}

elseif ($tipe==='unit_terundang') {
 $id_pengajuan=$pengajuandata['id_peng'];
 $sqlcoba=pg_query($koneksi,"select *
  FROM unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where id_pengajuan='$id_pengajuan' and a.aktif='Y';");
 $unit_terundang="";
 while ($datasql=pg_fetch_array($sqlcoba)) {
  $ok=$datasql['deskripsi'];
  $unit_terundang=$unit_terundang.$ok."<br>";
}
return $unit_terundang;

}

elseif ($tipe==='tombol_hapus') {
 $id_pengajuan=$pengajuandata['id_peng'];
 $unit_pengundang=$pengajuandata['unit_pengundang'];

 if ($unit_pengundang===$unit_kerja_sppd) {
   return "Batal";
 }else{
   return "Tolak";

 }
}

elseif ($tipe==='cek_setuju') {
 $id_pengajuan=$pengajuandata['id_peng'];
 $unit_pengundang=$pengajuandata['unit_pengundang'];
$sqlcoba=pg_fetch_array(pg_query($koneksi,"select * from unit_terundang where id_pengajuan='$id_pengajuan' and setuju_unit='Y' and id_unit_kerja='$unit_kerja_sppd'"));
 if ($sqlcoba) {
   return "N";
 }else{
   return "Y";

 }
}





   //$sqlcoba=pg_fetch_array(pg_query($koneksi, "select * from unit_terundang where id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_sppd'"));


}


function total_pegawai_dinas($id_peng){
  global $koneksi;
  $username=$_SESSION['username'];
  $cektotal=pg_query($koneksi,"select id_pegawai_dinas,aktif 
    FROM pegawai_dinas where id_pengajuan='$id_peng' and aktif='Y';
    ");
  $total=pg_num_rows($cektotal);

  return $total;
}




function pegawai_dinas($tipe,$id,$id_peng){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];

  $cekdata=pg_query($koneksi,"select id_pegawai_dinas, nirp, id_pengajuan, tgl_dinas_awal, 
   tgl_dinas_akhir, transportasi_awal, transportasi_akhir, akomodasi, keterangan, id_user_input, terakhir_update, unit_kerja_dinas, estimasi_trans_awal, 
   estimasi_trans_akhir, pukul_dinas_awal, pukul_dinas_akhir, estimasi_akomodasi, 
   akomodasi, id_jabatan, uang_saku, harga_trans_awal, harga_trans_akhir, 
   harga_akomodasi, detil_trans_awal, detil_trans_akhir, tiket_awal, tiket_akhir, aktif, fix_akomodasi, pj_akomodasi     
   FROM pegawai_dinas where id_pengajuan='$id_peng' and aktif='Y' order by id_pegawai_dinas DESC, id_pegawai_dinas limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);



  $nirp=$cek['nirp'];
  $pj_akomodasi=$cek['pj_akomodasi'];

  $sqlpg =pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id as unit_id_pegawai,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where  employee_id='$nirp' or employee_id_temporary='$nirp' ;");
  $row = pg_fetch_array($sqlpg);


  $cekpengajuan =pg_query($koneksi,"
    select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
    kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
    tanggal_input, id_user_input, undangan_cek,aktif
    FROM pengajuan_perjalanan_dinas where id_pengajuan='$id_peng' and aktif='Y';

    ");
  $pengajuandata = pg_fetch_array($cekpengajuan);



  if($tipe==='id_pegawai_dinas'){
    return $ok=$cek['id_pegawai_dinas'];
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$cek['nomor_undangan'];
  }
  elseif ($tipe==='unit_id_pegawai') {
    return $ok=$row['unit_id_pegawai'];
  }
  elseif ($tipe==='nama_karyawan') {

    return $nama_karyawan=$row['nama_karyawan'];
  }
  elseif ($tipe==='pj_akomodasi') {
    return $ok=$cek['pj_akomodasi'];
  }
  elseif($tipe==='jabatan'){
    return $ok=$row['org_desc'];
  }
  elseif($tipe==='pukul_dinas_awal'){
    return $ok=$cek['pukul_dinas_awal'];
  }
  elseif($tipe==='pukul_dinas_akhir'){
    return $ok=$cek['pukul_dinas_akhir'];
  }
  elseif($tipe==='estimasi_trans_awal'){
    return $ok=number_format($cek['estimasi_trans_awal'],0,",",".");
  }
  elseif($tipe==='estimasi_trans_akhir'){
    return $ok=number_format($cek['estimasi_trans_akhir'],0,",",".");
  }
  elseif($tipe==='estimasi_akomodasi'){
    return $ok=number_format($cek['estimasi_akomodasi'],0,",",".");
  }
  elseif($tipe==='harga_trans_awal'){
    return $ok=number_format($cek['harga_trans_awal'],0,",",".");
  }
  elseif($tipe==='detil_trans_awal'){
    return $ok=$cek['detil_trans_awal'];
  }
  elseif($tipe==='tiket_awal'){
    if($cek['tiket_awal']!=""){
      return $ok="href='file-uploads/".$cek['tiket_awal']."'  target='_blank'";

    }else{
      return $ok="href=\"#\" onclick=\"alert('Tiket Belum Diupload')\"";
    }
  }
  elseif($tipe==='harga_trans_akhir'){
    return $ok=number_format($cek['harga_trans_akhir'],0,",",".");
  }
  elseif($tipe==='detil_trans_akhir'){
    return $ok=$cek['detil_trans_akhir'];
  }
  elseif($tipe==='tiket_akhir'){
    if($cek['tiket_akhir']!=""){
      return $ok="href='file-uploads/".$cek['tiket_akhir']."' target='_blank'";

    }else{
      return $ok="href=\"#\" onclick=\"alert('Tiket Belum Diupload')\"";
    }
  }
  elseif($tipe==='harga_akomodasi'){
    return $ok=number_format($cek['harga_akomodasi'],0,",",".");
  }
  elseif($tipe==='uang_saku'){
    return $ok=number_format($cek['uang_saku'],0,",",".");
  }
  elseif ($tipe==='agenda_dinas') {
    return $ok=$cek['tgl_pengajuan_undangan'];
  }
  elseif ($tipe==='lokasi_tujuan') {
    $kota_tujuan=$pengajuandata['kota_tujuan'];
    $sqlcoba=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
      FROM unit_kerja where id_unit_kerja='$kota_tujuan' ;");
    $datasql=pg_fetch_array($sqlcoba);
    $kota=$datasql['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='akomodasi') {
   $id_akomodasi=$cek['akomodasi'];
   $datasql=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_akomodasi'"));
   $link_akomodasi=$datasql['link_akomodasi'];
   $nama_akomodasi=$datasql['nama_akomodasi'];
   $tipe_kamar=$datasql['tipe_kamar'];

   if ($id_akomodasi!="") {
     $link= "<a  href=".$link_akomodasi." target='_blank' >".$nama_akomodasi."</a>";
     return $link;
   }else{
    return $tes="";
  }
}

elseif ($tipe==='fix_akomodasi') {
   $id_akomodasi=$cek['fix_akomodasi'];
   
   if ($id_akomodasi!="") {
   $datasql=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_akomodasi'"));
   $link_akomodasi=$datasql['link_akomodasi'];
   $nama_akomodasi=$datasql['nama_akomodasi'];
   $tipe_kamar=$datasql['tipe_kamar'];

     $link= "<a  href=".$link_akomodasi." target='_blank' >".$nama_akomodasi."</a>";
     return $link;
   }else{
    return $tes="";
  }
}

elseif ($tipe==='transportasi_awal') {
  $transportasi_awal=$cek['transportasi_awal'];
  if ($transportasi_awal!="") {
      // code...

    $sqlcoba=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_awal' ;");
    $datasql=pg_fetch_array($sqlcoba);

    return $ok=$datasql['deskripsi'];

    // return $ok="1";

  }else{
    return $ok="";
  }
}

elseif ($tipe==='transportasi_akhir') {
  $transportasi_akhir=$cek['transportasi_akhir'];
  if ($transportasi_akhir!="") {
      // code...

    $sqlcoba=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_akhir' ;");
    $datasql=pg_fetch_array($sqlcoba);

    return $ok=$datasql['deskripsi'];

    // return $ok="1";

  }else{
    return $ok="";
  }
}


elseif ($tipe==='tgl_dinas_awal') {
  $tgl_dinas_awal=$cek['tgl_dinas_awal'];
  if ($tgl_dinas_awal!="") {

   return $ok=$tgl_dinas_awal;

 }else{
  return $ok="";
}
}

elseif ($tipe==='tgl_dinas_akhir') {
  $tgl_dinas_akhir=$cek['tgl_dinas_akhir'];
  if ($tgl_dinas_akhir!="") {

   return $ok=$tgl_dinas_akhir;

 }else{
  return $ok="";
}
}

elseif ($tipe==='agenda_dinas') {
  return $ok=$pengajuandata['agenda_dinas'];
}

elseif ($tipe==='dokumen_surat_memo') {
  return $ok="file-uploads/".$cek['dokumen_surat_memo'];
}   

}




function total_pengajuan_perjalanan(){
  global $koneksi;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $cektotal=pg_query($koneksi,"select pengajuan_perjalanan_dinas.nomor_undangan,pengajuan_perjalanan_dinas.aktif  
    FROM pengajuan_perjalanan_dinas inner join pegawai_dinas 
    ON (pengajuan_perjalanan_dinas.id_pengajuan=pegawai_dinas.id_pengajuan) 
    where pegawai_dinas.unit_kerja_dinas = '$unit_kerja_sppd' and pengajuan_perjalanan_dinas.aktif='Y' 
    group by pengajuan_perjalanan_dinas.nomor_undangan 
    
    ");
  $total=pg_num_rows($cektotal);

  return $total;
}



function pengajuan_perjalanan($tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $cekdata=pg_query($koneksi,"select distinct ppd.nomor_undangan as nomor,ppd.dokumen as dokumen,ppd.id_pengajuan as id,ppd.id_jenis_perj_dinas as id_jenis,
    ppd.kota_tujuan as id_kota,ppd.detil_tujuan as detil_tujuan,ppd.agenda_dinas,ppd.aktif as agenda
    FROM pengajuan_perjalanan_dinas ppd inner join pegawai_dinas pd
    ON (ppd.id_pengajuan=pd.id_pengajuan) 
    where pd.unit_kerja_dinas = '$unit_kerja_sppd' and ppd.aktif='Y' 
    order by ppd.id_pengajuan DESC, ppd.id_pengajuan limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);

  if($tipe==='nomor_undangan'){
    return $ok=$cek['nomor'];
  }
  elseif ($tipe==='dokumen') {
    return $ok=$cek['dokumen'];
  }
  elseif ($tipe==='id_pengajuan') {
    return $ok=$cek['id'];
  }
  elseif ($tipe==='jenis_perjalanan') {
   $jenis=$cek['id_jenis'];
   $sqlcoba=pg_query($koneksi,"select * 
    FROM jenis_perj_dinas where id_jenis_perj_dinas='$jenis' ;");
   $datasql=pg_fetch_array($sqlcoba);
   return $ok=$datasql['deskripsi'];

 }

 elseif ($tipe==='lokasi_tujuan') {
  $kota_tujuan=$cek['id_kota'];
  $sqlcoba=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
    FROM unit_kerja where id_unit_kerja='$kota_tujuan' ;");
  $datasql=pg_fetch_array($sqlcoba);
  $kota=$datasql['deskripsi'];
  return $ok=substr_replace($kota,"",0,13);
}
elseif ($tipe==='detil_tujuan') {
  return $ok=$cek['detil_tujuan'];
}
elseif ($tipe==='agenda_dinas') {
  return $ok=$cek['agenda'];
}


}



function total_data_akomodasi(){
  global $koneksi;
  $cektotal=pg_query($koneksi, "select deskripsi, id_unit_kerja FROM unit_kerja where active_flag in ('Y') and kota in('Y') 
   ");
  return $total=pg_num_rows($cektotal);
}

function data_akomodasi($tipe,$id){
  global $koneksi;
  $cekdata=pg_query($koneksi, "select deskripsi, id_unit_kerja FROM unit_kerja where active_flag in ('Y') and kota in('Y') order by id_unit_kerja ASC, id_unit_kerja limit 1 offset $id;");

  $cek=pg_fetch_array($cekdata);

  if ($tipe==='deskripsi') {
    $kota=$cek['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='id_kota'){
    return $ok=$cek['id_unit_kerja'];
  }

}




function total_daftar_trans(){
  global $koneksi;
  $cektotal=pg_query($koneksi, "select * FROM daftar_transportasi where active_flag in ('Y') 
   ");
  return $total=pg_num_rows($cektotal);
}

function daftar_trans($tipe,$id){
  global $koneksi;
  $cekdata=pg_query($koneksi, "select a.iata_awal as iata_awal, id_daftar_trans, a.id_transportasi, kota_awal,  kota_tujuan, a.iata_tujuan as iata_tujuan, a.deskripsi, estimasi_harga, b.deskripsi as trans_deskripsi
    FROM daftar_transportasi a join transportasi b on(a.id_transportasi=b.id_transportasi) where a.active_flag='Y' order by a.id_daftar_trans DESC, a.id_daftar_trans limit 1 offset $id;");

  $cek=pg_fetch_array($cekdata);

  if ($tipe==='id_daftar_trans') {
    return $ok=$cek['id_daftar_trans'];
  }
  elseif ($tipe==='trans_deskripsi') {
    return $ok=$cek['trans_deskripsi'];
  }
  elseif ($tipe==='id_transportasi') {
    return $ok=$cek['id_transportasi'];
  }
  elseif ($tipe==='kota_awal_deskripsi') {
    $jenis1=$cek['kota_awal'];
    $sqlcoba=pg_query($koneksi, "select id_unit_kerja, deskripsi, active_flag FROM unit_kerja where id_unit_kerja='$jenis1' ;");
    $datasql=pg_fetch_array($sqlcoba);
    $kota_awal=$datasql['deskripsi'];
    $kota_awal_desc=substr_replace($kota_awal, "",0,13);

    $jenis2=$cek['iata_awal'];
    $sqlcoba2=pg_query($koneksi, "select id_kode_trans, deskripsi, id_unit_kerja, id_transportasi FROM daftar_kode_trans where id_kode_trans='$jenis2' ;");
    $datasql2=pg_fetch_array($sqlcoba2);
    $iata_awal=$datasql2['deskripsi'];

    return $ok=$kota_awal_desc." "."-"." "."(".$iata_awal.")";
  }
  elseif ($tipe==='kota_tujuan_deskripsi') {
    $jenis1=$cek['kota_tujuan'];
    $sqlcoba=pg_query($koneksi, "select id_unit_kerja, deskripsi, active_flag FROM unit_kerja where id_unit_kerja='$jenis1' ;");
    $datasql=pg_fetch_array($sqlcoba);
    $kota_tujuan=$datasql['deskripsi'];
    $kota_tujuan_desc=substr_replace($kota_tujuan, "",0,13);

    $jenis2=$cek['iata_tujuan'];
    $sqlcoba2=pg_query($koneksi, "select id_kode_trans, deskripsi, id_unit_kerja, id_transportasi FROM daftar_kode_trans where id_kode_trans='$jenis2' ;");
    $datasql2=pg_fetch_array($sqlcoba2);
    $iata_tujuan=$datasql2['deskripsi'];

    return $ok=$kota_tujuan_desc." "."-"." "."(".$iata_tujuan.")";
  }
  elseif ($tipe==='estimasi_harga') {
    return $ok=number_format($cek['estimasi_harga'],0,",",".");
  }

}



function cek_daftar_trans($tipe,$id){
  global $koneksi;
  $datadaftartrans=pg_fetch_array(pg_query($koneksi, "select * from daftar_transportasi where id_daftar_trans='$id'"));

  if ($tipe==='id_daftar_trans') {
    return $ok=$datadaftartrans['id_daftar_trans'];
  }
  elseif($tipe==='id_transportasi'){
    return $ok=$datadaftartrans['id_transportasi'];
  }
  elseif($tipe==='jenis_trans'){
    $jenis=$datadaftartrans['id_transportasi'];
    $sqlcoba=pg_query($koneksi, "select * FROM transportasi where id_transportasi='$jenis' ;");
    $datasql=pg_fetch_array($sqlcoba);
    return $ok=$datasql['deskripsi'];
  }
  elseif ($tipe==='kota_awal'){
    return $ok=$datadaftartrans['kota_awal'];
  }
  elseif ($tipe==='kota_awal_deskripsi') {
    $jenis=$datadaftartrans['kota_awal'];
    $sqlcoba=pg_query($koneksi,"select replace(deskripsi, 'KANTOR CABANG','') as deskripsi FROM unit_kerja where id_unit_kerja='$jenis';");
    $datasql=pg_fetch_array($sqlcoba);
    return $ok=$datasql['deskripsi'];
  }
  elseif ($tipe==='kota_tujuan'){
    return $ok=$datadaftartrans['kota_tujuan'];
  }
  elseif ($tipe==='kota_tujuan_deskripsi') {
    $jenis=$datadaftartrans['kota_tujuan'];
    $sqlcoba=pg_query($koneksi,"select replace(deskripsi, 'KANTOR CABANG','') as deskripsi FROM unit_kerja where id_unit_kerja='$jenis';");
    $datasql=pg_fetch_array($sqlcoba);
    return $ok=$datasql['deskripsi'];
  }
   elseif ($tipe==='estimasi_harga') {
    return $ok=number_format($datadaftartrans['estimasi_harga'],0,",",".");
  }

}



function total_jenis_trans(){
  global $koneksi;
  $cektotal=pg_query($koneksi, "select * FROM transportasi where active_flag='Y' ");
  return $total=pg_num_rows($cektotal);
}

function jenis_trans($tipe,$id){
      global $koneksi;
      $cekdata=pg_query($koneksi, "select * FROM transportasi where active_flag='Y' order by id_transportasi ASC, id_transportasi limit 1 offset $id;");

      $cek=pg_fetch_array($cekdata);
      
      if ($tipe==='deskripsi'){
        return $ok=$cek['deskripsi'];
      }
      elseif ($tipe==='id_transportasi'){
        return $ok=$cek['id_transportasi'];
      }
    }


function cek_jenis_trans($tipe,$id){
  global $koneksi;
  $cekdata=pg_fetch_array(pg_query($koneksi, "select * from transportasi where id_transportasi='$id' "));
  if ($tipe==='deskripsi') {
    $jenis=$cekdata['id_transportasi'];
    return $ok="<option value='".$jenis."' selected>".$cekdata['deskripsi']."</option>";
  }
  elseif ($tipe==='id_transportasi'){
    return $ok=$cekdata['id_transportasi'];
  }
}


function cek_trans($tipe,$id){
  global $koneksi;
  $datatrans=pg_fetch_array(pg_query($koneksi, "select deskripsi, id_transportasi from transportasi where id_transportasi='$id' "));
  if ($tipe==='deskripsi') {
    return $ok=$datatrans['deskripsi'];
  }
  elseif ($tipe==='id_transportasi'){
    return $ok=$datatrans['id_transportasi'];

  }
}



function kota($tipe,$id){
  global $koneksi;
  $cekdata=pg_query($koneksi, "select * from unit_kerja where active_flag in ('Y') and kota in ('Y') order by id_unit_kerja ASC, id_unit_kerja limit 1 offset $id;");
  $cek=pg_fetch_array($cekdata);

  if ($tipe==='deskripsi') {
    $kota=$cek['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='id') {
    return $ok=$cek['id_unit_kerja'];
  }
  elseif ($tipe==='id_cabang') {
    return $ok=$cek['kode_cabang'];
  }
  elseif ($tipe==='kota') {
    return $ok=$cek['deskripsi'];
  }
}




function total_list_akomodasi(){
  global $koneksi;
  $id_kota=$_REQUEST['id_kota'];

  $cektotal=pg_query($koneksi, "select * FROM daftar_akomodasi a join unit_kerja b on(a.id_unit_kerja=b.id_unit_kerja) where a.id_unit_kerja='$id_kota'and a.active_flag in ('Y')");
  $total=pg_num_rows($cektotal);

  return $total;
}

function list_akomodasi($tipe,$id){
  global $koneksi;
  $id_kota=$_REQUEST['id_kota'];

  $cekakomodasi = pg_query($koneksi,"select a.id_unit_kerja as id_kota, id_akomodasi, nama_akomodasi, link_akomodasi, alamat, harga_kamar, bintang, tipe_kamar
    FROM daftar_akomodasi a join unit_kerja b on(a.id_unit_kerja=b.id_unit_kerja) where a.id_unit_kerja='$id_kota' and b.active_flag in ('Y') order by a.id_akomodasi DESC, a.id_akomodasi limit 1 offset $id;");

  $akomodasidata=pg_fetch_array($cekakomodasi);

  if ($tipe==='id_akomodasi') {
    return $ok=$akomodasidata['id_akomodasi'];
  }
  elseif ($tipe==='id_kota') {
    return $ok=$akomodasidata['id_kota'];
  }
  elseif ($tipe==='id_unit_kerja') {
    return $ok=$akomodasidata['id_kota'];
  }
  elseif ($tipe==='nama_akomodasi') {
    return $ok=$akomodasidata['nama_akomodasi'];
  }
  elseif ($tipe==='deskripsi') {
    $jenis=$akomodasidata['id_kota'];
    $sqlcoba=pg_query($koneksi,"select * FROM unit_kerja where id_unit_kerja='$jenis';");
    $datasql=pg_fetch_array($sqlcoba);
    $kota=$datasql['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='link_akomodasi'){
    return $ok=$akomodasidata['link_akomodasi'];
  }
  elseif ($tipe==='alamat') {
    return $ok=$akomodasidata['alamat'];
  }
  elseif ($tipe==='harga_kamar') {
    return $ok=number_format($akomodasidata['harga_kamar'],0,',','.');
  }
  elseif ($tipe==='bintang'){
    return $ok=$akomodasidata['bintang'];
  }
  elseif ($tipe==='tipe_kamar') {
    return $ok=$akomodasidata['tipe_kamar'];
  }
}


function total_list_jenis_trans(){
  global $koneksi;
  $id_transportasi=$_REQUEST['id_transportasi'];

  $cektotal=pg_query($koneksi, "select * FROM daftar_kode_trans a join transportasi b on(a.id_transportasi=b.id_transportasi) where a.id_transportasi='$id_transportasi' and a.active_flag in ('Y')");
  $total=pg_num_rows($cektotal);

  return $total;
}


function list_jenis_trans($tipe,$id){
  global $koneksi;
  $id_transportasi=$_REQUEST['id_transportasi'];

  $cekjenistrans=pg_query($koneksi, "select a.id_unit_kerja as id_kota, a.id_transportasi, a.id_kode_trans, a.deskripsi, a.ket_lokasi, b.deskripsi as trans_deskripsi, c.deskripsi as kota
    FROM daftar_kode_trans a
    left join transportasi b on a.id_transportasi=b.id_transportasi
    left join unit_kerja c on a.id_unit_kerja=c.id_unit_kerja
    where a.id_transportasi='$id_transportasi' and a.active_flag='Y' and b.active_flag='Y' and c.kota='Y' order by a.id_kode_trans ASC, a.id_kode_trans limit 1 offset $id;
    ");
  $jenistransdata=pg_fetch_array($cekjenistrans);

  if($tipe==='id_transportasi'){
    return $ok=$jenistransdata['id_transportasi'];
  }
  elseif ($tipe==='kota'){
    $jenis=$jenistransdata['id_kota'];
    $sqlcoba=pg_query($koneksi, "select deskripsi FROM unit_kerja where id_unit_kerja='$jenis';");
    $datasql=pg_fetch_array($sqlcoba);
    $kota=$datasql['deskripsi'];
    return $ok=substr_replace($kota,"",0,13);
  }
  elseif ($tipe==='ket_lokasi'){
    return $ok=$jenistransdata['ket_lokasi'];
  }
  elseif ($tipe==='kode'){
    return $ok=$jenistransdata['deskripsi'];
  }
  elseif ($tipe==='id_kode_trans') {
    return $ok=$jenistransdata['id_kode_trans'];
  }

}



function cek_kota($tipe,$id_kota){
  global $koneksi;
  $datakota=pg_fetch_array(pg_query($koneksi, "select replace(deskripsi,'KANTOR CABANG','') as deskripsi, id_unit_kerja from unit_kerja where id_unit_kerja='$id_kota'"));
  if ($tipe==='deskripsi') {
    return $ok=$datakota['deskripsi'];
  }
  elseif ($tipe==='id_kota'){
    return $ok=$datakota['id_unit_kerja'];

  }

}



function cek_akomodasi($tipe,$id_kota){
  global $koneksi;
  $dataakomodasi=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_akomodasi='$id_kota'"));

  if($tipe==='id_kota'){
    return $ok=$dataakomodasi['id_unit_kerja'];
  }
  elseif($tipe==='deskripsi'){
    $kota=$dataakomodasi['id_unit_kerja'];
    $sqlcoba=pg_query($koneksi, "select replace(deskripsi, 'KANTOR CABANG','') as deskripsi FROM unit_kerja where id_unit_kerja='$kota';");
    $datasql=pg_fetch_array($sqlcoba);
    return $ok=$datasql['deskripsi'];
  }
  elseif ($tipe==='nama_akomodasi') {
    return $ok=$dataakomodasi['nama_akomodasi'];
  }
  elseif ($tipe==='alamat') {
    return $ok=$dataakomodasi['alamat'];
  }
  elseif ($tipe==='bintang'){
    return $ok=$dataakomodasi['bintang'];
    // $id_hotel=$dataakomodasi['id_akomodasi'];
    // $sqlcoba=pg_query($koneksi,"select bintang 
    //   FROM daftar_akomodasi where id_akomodasi='$bintang' ;");
    // $datasql=pg_fetch_array($sqlcoba);
    // return $ok="<option value='".$bintang."' selected>".$datasql['bintang']."</option>";
  }
  elseif ($tipe==='link_akomodasi') {
    return $ok=$dataakomodasi['link_akomodasi'];
  }
  elseif ($tipe==='tipe_kamar') {
    return $ok=$dataakomodasi['tipe_kamar'];
  }
  elseif ($tipe==='harga_kamar') {
    return $ok= number_format($dataakomodasi['harga_kamar'],0,',','.');
  }

}


 function total_akomodasi($id){
    global $koneksi;

    $sqldata=pg_fetch_array(pg_query($koneksi,"select kota_tujuan,id_pengajuan from pengajuan_perjalanan_dinas where id_pengajuan='$id'"));
    $kota_tujuan=$sqldata['kota_tujuan'];
    $sqltotal=pg_num_rows(pg_query($koneksi,"select * from daftar_akomodasi where id_unit_kerja='$kota_tujuan'"));
    return $sqltotal;
  }

   function all_akomodasi($tipe,$id_pengajuan,$id){
    global $koneksi;

    $sqldata=pg_fetch_array(pg_query($koneksi,"select kota_tujuan,id_pengajuan from pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan'"));
    $kota_tujuan=$sqldata['kota_tujuan'];
    $sqlcek=pg_fetch_array(pg_query($koneksi,"select * from daftar_akomodasi where id_unit_kerja='$kota_tujuan' order by id_akomodasi ASC, id_akomodasi limit 1 offset $id;" ));

    if($tipe=="deskripsi_hotel"){
      return $sqlcek['bintang']." | ".$sqlcek['nama_akomodasi']." - ".$sqlcek['tipe_kamar'];
    }

    elseif($tipe=="id_akomodasi"){
      return $sqlcek['id_akomodasi'];
    }

  }

function notifikasi($id,$tipe){
  global $koneksi;
  $sqlcek=pg_num_rows(pg_query($koneksi,"select * from notifikasi where id_unit_kerja='$id' and flag='Y'"));

  if($tipe=="tanda"){
    if ($sqlcek==0) {
      return "";
    }else{
      return $sqlcek;
    }
  }
  elseif($tipe=="pesan"){
    if ($sqlcek==0) {
      return "Notifikasi Dinas";
    }else{
      return $sqlcek." Notifikasi Dinas";
    }
  }

  elseif ($tipe=="jumlah") {
    return $sqlcek;
  }

}


function cek_transportasi($tipe,$id){
  global $koneksi;
  $datatrans=pg_query($koneksi,"select * from transportasi where id_transportasi='$id'");

  $cek=pg_fetch_array($datatrans);

  if ($tipe==='deskripsi'){
    return $ok=$cek['deskripsi'];
  }
  elseif ($tipe==='id') {
    return $ok=$cek['id_transportasi'];
  }
}


function kota_trans($tipe,$id_kota){
  global $koneksi;
  $cekkotatrans=pg_query($koneksi,"select * from unit_kerja where active_flag in ('Y') and kota in ('Y') order by id_unit_kerja ASC, id_unit_kerja limit 1 offset $id_kota;");
  $cek=pg_fetch_array($cekkotatrans);

  if ($tipe==='deskripsi') {
    $kotatrans=$cek['deskripsi'];
    return $ok=substr_replace($kotatrans,"",0,13);
  }
  elseif ($tipe==='id_kota') {
    return $ok=$cek['id_unit_kerja'];
  }
  elseif ($tipe==='id_cabang') {
    return $ok=$cek['kode_cabang'];
  }
  elseif ($tipe==='deskripsi') {
    return $ok=$cek['deskripsi'];
  }
}





function jumlah_notifikasi($id){
  global $koneksi;
  $sqlcek=pg_num_rows(pg_query($koneksi,"select * from notifikasi where id_unit_kerja='$id' "));

  return $sqlcek;
}

function isi_notif($tipe,$id){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $sqlcek=pg_fetch_array(pg_query($koneksi,"select * from notifikasi where id_unit_kerja='$unit_kerja_sppd'  order by id_notifikasi DESC, id_notifikasi limit 1 offset $id;"));

  if ($tipe=="pesan") {
    return $sqlcek['pesan'];
  }
  elseif($tipe=="id_notifikasi"){
    return $sqlcek['id_notifikasi'];
  }

  elseif($tipe=="id_pengajuan"){
    return $sqlcek['id_pengajuan'];
  }

  elseif($tipe=="tanggal"){
    return date("d-m-Y",strtotime($sqlcek['waktu_input']));
  }  

  elseif($tipe=="terbaca"){
    $tes=$sqlcek['flag'];
    if ($tes=="Y") {
      return "background: rgba(255, 135, 0, 0.49);";
    }else{
      return "";
    }
  }

}








?>