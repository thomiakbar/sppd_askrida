<?php


 
  function total_bank(){
    global $koneksi;
    return $sqldata=pg_num_rows(pg_query($koneksi,"select * from param_akun where flag_akun='Y' and flag_bank='Y'"));
  }

  function list_bank($tipe,$id){
    global $koneksi;

    $sqldata=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' and flag_bank='Y' order by id_akun limit 1 offset $id"));

    if($tipe==="nama_bank"){
      return $sqldata['deskripsi'];
    }elseif($tipe==="nomor_akun"){
      return $sqldata['nomor_akun'];

    }

  }

		function jumlah_pengajuan_sdm(){
			global $koneksi;
			return $sqldata=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join unit_terundang b on (a.id_pengajuan=b.id_pengajuan) where flag_sdm='Y' and a.aktif='Y' and b.aktif='Y'"));
		}

		function setuju_pengajuan_sdm($tipe){
			global $koneksi;
			$sqldata=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join unit_terundang b on (a.id_pengajuan=b.id_pengajuan) where flag_sdm='Y' and a.aktif='Y' and b.aktif='Y'");
		
				$cektotal_y=0;
				$cektotal_x=0;
		while($datapeng=pg_fetch_array($sqldata)){
				$id_unit_terundang=$datapeng['id_unit_terundang'];

				$sqlcek=pg_num_rows(pg_query($koneksi,"select * from unit_terundang where id_unit_terundang='$id_unit_terundang' and setuju_sdm='Y' and aktif='Y' "));
				if ($sqlcek=="0") {
						$cektotal_x=$cektotal_x+1;
				}else{
					$cektotal_y=$cektotal_y+1;
				}

		}
			if ($tipe=="sudah") {
				// code...
		return $cektotal_y;
			}elseif ($tipe=="belum") {
				// code...
		return $cektotal_x;

			}

		}


function total_undangan_dinas($jenis){
  global $koneksi;

if ($jenis=="") {
	$cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join unit_terundang b on (a.id_pengajuan=b.id_pengajuan) where flag_sdm='Y' and a.aktif='Y' and b.aktif='Y';
    ");
}elseif ($jenis=="belum") {
	$cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join unit_terundang b on (a.id_pengajuan=b.id_pengajuan) where flag_sdm='Y' and setuju_sdm='N' and a.aktif='Y' and b.aktif='Y';
    ");
}elseif ($jenis=="sudah") {
	$cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a join unit_terundang b on (a.id_pengajuan=b.id_pengajuan) where flag_sdm='Y' and setuju_sdm='Y' and a.aktif='Y' and b.aktif='Y';
    ");
}
  
  $total=pg_num_rows($cektotal);

  return $total;
}


function undangan_dinas($jenis,$tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
if ($jenis=="") {
  $cekpengajuan =pg_query($koneksi,"
      select a.id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, setuju_sdm, tolak_sdm
       tanggal_input, id_user_input, undangan_cek, dokumen,unit_pengundang,UPPER(status) as status, c.deskripsi as deskripsi_unit, id_unit_terundang ,a.aktif,b.aktif    
  FROM pengajuan_perjalanan_dinas a join unit_terundang b on(a.id_pengajuan=b.id_pengajuan) join unit_kerja c on (b.id_unit_kerja=c.id_unit_kerja) where flag_sdm='Y'  and a.aktif='Y' and b.aktif='Y' order by a.id_pengajuan DESC, id_unit_terundang limit 1 offset $id;

      ");
}elseif ($jenis=="belum") {
$cekpengajuan =pg_query($koneksi,"
      select a.id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, setuju_sdm, tolak_sdm 
       tanggal_input, id_user_input, undangan_cek, dokumen,unit_pengundang,UPPER(status) as status, c.deskripsi as deskripsi_unit, id_unit_terundang,a.aktif,b.aktif     
  FROM pengajuan_perjalanan_dinas a join unit_terundang b on(a.id_pengajuan=b.id_pengajuan) join unit_kerja c on (b.id_unit_kerja=c.id_unit_kerja) where flag_sdm='Y'  and setuju_sdm='N' and a.aktif='Y' and b.aktif='Y' order by a.id_pengajuan DESC, id_unit_terundang limit 1 offset $id;

      ");
}elseif ($jenis=="sudah") {
$cekpengajuan =pg_query($koneksi,"
      select a.id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, setuju_sdm, tolak_sdm 
       tanggal_input, id_user_input, undangan_cek, dokumen,unit_pengundang,UPPER(status) as status, c.deskripsi as deskripsi_unit, id_unit_terundang,a.aktif,b.aktif    
  FROM pengajuan_perjalanan_dinas a join unit_terundang b on(a.id_pengajuan=b.id_pengajuan) join unit_kerja c on (b.id_unit_kerja=c.id_unit_kerja) where flag_sdm='Y'  and setuju_sdm='Y'  and a.aktif='Y' and b.aktif='Y' order by a.id_pengajuan DESC, id_unit_terundang limit 1 offset $id;

      ");
}
    $pengajuandata = pg_fetch_array($cekpengajuan);

     if($tipe==='id_pengajuan'){
    return $ok=$pengajuandata['id_peng'];
  }
  elseif($tipe==='mata'){
    if($pengajuandata['setuju_sdm']==="Y"){
      return $ok='success';
    }elseif(($pengajuandata['setuju_sdm']==="N")&&($pengajuandata['tolak_sdm']==="Y")){
      return $ok='danger';

    }
    else{
      return $ok='default';
    }
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$pengajuandata['nomor_undangan'];
  }
  elseif ($tipe==='id_unit_terundang') {
    return $ok=$pengajuandata['id_unit_terundang'];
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
      $sqlcek=pg_query($koneksi,"select replace(deskripsi,'DIVISI','') as desk from unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where a.id_pengajuan='$id_pengajuan' and setuju_unit='N' and aktif='Y'");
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
     
   
   return $ok=$pengajuandata['deskripsi_unit'];

  }

   
elseif($tipe==='tombol_slip'){
  $setuju_sdm=$pengajuandata['setuju_sdm'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
  $nomor_undangan=$pengajuandata['nomor_undangan'];
if($setuju_sdm==="Y"&&$unit_kerja_sppd==="210"){
  return $slip_transportasi="<a title=\"Slip\" href=\"pages/laporan/slip_uang_saku.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-default\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\"><i class=\"fas fa-book\"></i></a>";

}
else{
  return $tombol="";
}
}


}





/////////////laporan_dinas_cabang.php/////////
function jumlah_pengajuan_cabang(){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
    return $sqldata=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pj_akomodasi=2 and aktif='Y' and aktif='Y' and kota_tujuan='$unit_kerja_sppd' ;"));
}

  function  setuju_pengajuan_cabang($tipe){
    global $koneksi;
    $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

    $sqldata=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where id_pj_akomodasi=2 and kota_tujuan='$unit_kerja_sppd'  and aktif='Y' ;");
    
        $cektotal_y=0;
        $cektotal_x=0;
    while($datapeng=pg_fetch_array($sqldata)){

        $sqlcek=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pj_akomodasi=2 and flag_kacab='Y' and kota_tujuan='$unit_kerja_sppd' and aktif='Y' "));
        if ($sqlcek=="0") {
            $cektotal_x=$cektotal_x+1;
        }else{
          $cektotal_y=$cektotal_y+1;
        }

    }
      if ($tipe=="sudah") {
        // code...
    return $cektotal_y;
      }elseif ($tipe=="belum") {
        // code...
    return $cektotal_x;

      }

    }


function total_undangan_dinas_cabang($jenis){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
  $cek_pj=$_SESSION['cek_pj_akomodasi'];
if ($jenis=="") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where id_pj_akomodasi=2 and kota_tujuan='$unit_kerja_sppd' and aktif='Y';
    ");
}elseif ($jenis=="belum") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pj_akomodasi=2 and flag_kacab is null and kota_tujuan='$unit_kerja_sppd' and aktif='Y' ;
    ");
}elseif ($jenis=="sudah") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pj_akomodasi=2 and flag_kacab='Y' and kota_tujuan='$unit_kerja_sppd' and aktif='Y';
    ");
}
  
  $total=pg_num_rows($cektotal);

  return $total;
}


function undangan_dinas_cabang($jenis,$tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
if ($jenis=="") {
  $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, id_pj_akomodasi,
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, flag_kacab    
  FROM pengajuan_perjalanan_dinas  where id_pj_akomodasi=2 and aktif='Y' and kota_tujuan='$unit_kerja_sppd' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="belum") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, id_pj_akomodasi,
       tanggal_input, id_user_input, undangan_cek,aktif,  dokumen,unit_pengundang,UPPER(status) as status, flag_kacab    
  FROM pengajuan_perjalanan_dinas  where id_pj_akomodasi=2 and flag_kacab is null and kota_tujuan='$unit_kerja_sppd' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="sudah") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, id_pj_akomodasi,
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, flag_kacab    
  FROM pengajuan_perjalanan_dinas where id_pj_akomodasi=2 and flag_kacab='Y' and kota_tujuan='$unit_kerja_sppd' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}
    $pengajuandata = pg_fetch_array($cekpengajuan);

     if($tipe==='id_pengajuan'){
    return $ok=$pengajuandata['id_peng'];
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$pengajuandata['nomor_undangan'];
  }
  elseif ($tipe==='id_unit_terundang') {
    return $ok=$pengajuandata['id_unit_terundang'];
  }
  elseif($tipe==='id_pj_akomodasi'){
    return $ok=$pengajuandata['id_pj_akomodasi'];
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

  elseif ($tipe==='flag_kacab') {
    return $ok=$pengajuandata['flag_kacab'];
  }


elseif ($tipe==='unit_terundang') {
     $id_pengajuan=$pengajuandata['id_peng'];
     $sqlcoba=pg_query($koneksi,"select *
  FROM unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where id_pengajuan='$id_pengajuan' and aktif='Y' ;");
     $unit_terundang="";
   while ($datasql=pg_fetch_array($sqlcoba)) {
    $ok=$datasql['deskripsi'];
    $unit_terundang=$unit_terundang.$ok."<br>";
   }
   return $unit_terundang;

  }

  }





//////////////laporan_dinas_umums.php//////////////
function jumlah_pengajuan_umum(){
      global $koneksi;
      return $sqldata=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where flag_umum='Y'  and aktif='Y'"));
    }

    function setuju_pengajuan_umum($tipe){
      global $koneksi;
      $sqldata=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where flag_umum='Y' and aktif='Y'");
    
        $cektotal_y=0;
        $cektotal_x=0;
    while($datapeng=pg_fetch_array($sqldata)){
        $id_pengajuan=$datapeng['id_pengajuan'];
        $sqlcek=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where id_pengajuan='$id_pengajuan' and selesai='Y' and aktif='Y' "));
        if ($sqlcek==0) {
            $cektotal_x=$cektotal_x+1;
        }else{
          $cektotal_y=$cektotal_y+1;
        }

    }
      if ($tipe=="sudah") {
        // code...
    return $cektotal_y;
      }elseif ($tipe=="belum") {
        // code...
    return $cektotal_x;

      }

    }


function total_undangan_dinas_umum($jenis){
  global $koneksi;
if ($jenis=="") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where flag_umum='Y' and aktif='Y';
    ");
}elseif ($jenis=="belum") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where flag_umum='Y' and selesai='N' and aktif='Y';
    ");
}elseif ($jenis=="sudah") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where flag_umum='Y' and selesai='Y' and aktif='Y';
    ");
}
  
  $total=pg_num_rows($cektotal);

  return $total;
}

function undangan_dinas_umum($jenis,$tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
if ($jenis=="") {
  $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas  where flag_umum='Y' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="belum") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif,  dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas  where flag_umum='Y'  and selesai='N' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="sudah") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas where flag_umum='Y'  and selesai='Y' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}
    $pengajuandata = pg_fetch_array($cekpengajuan);

     if($tipe==='id_pengajuan'){
    return $ok=$pengajuandata['id_peng'];
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$pengajuandata['nomor_undangan'];
  }
  elseif ($tipe==='id_unit_terundang') {
    return $ok=$pengajuandata['id_unit_terundang'];
  }

  elseif ($tipe==='setuju_umum') {
    return $pengajuandata['selesai'];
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


elseif ($tipe==='unit_terundang') {
     $id_pengajuan=$pengajuandata['id_peng'];
     $sqlcoba=pg_query($koneksi,"select *
  FROM unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where id_pengajuan='$id_pengajuan' and aktif='Y' ;");
     $unit_terundang="";
   while ($datasql=pg_fetch_array($sqlcoba)) {
    $ok=$datasql['deskripsi'];
    $unit_terundang=$unit_terundang.$ok."<br>";
   }
   return $unit_terundang;

  }

  elseif($tipe==="selesai"){
    $selesai=$pengajuandata['selesai'];
    if($selesai==="Y"){
      return $tmbl="success";
    }else{
      return $tmbl="";
    }
  }

  
elseif($tipe==='tombol_slip'){
  $setuju_umum=$pengajuandata['selesai'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
  $nomor_undangan=$pengajuandata['nomor_undangan'];
if($setuju_umum==="Y"&&$unit_kerja_sppd==="212"){
  return $slip_transportasi="<a title=\"Slip\" href=\"pages/laporan/slip_transportasi.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-default\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\"><i class=\"fas fa-book\"></i></a>";

}
else{
  return $tombol="";
}
}



}


//////////////laporan_dinas_keu.php//////////////
function jumlah_pengajuan_keu(){
  global $koneksi;
  return $sqldata=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where selesai='Y'  and aktif='Y'"));
}

function setuju_pengajuan_keu($tipe){
  global $koneksi;
  $sqldata=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where selesai='Y' and aktif='Y'");

    $cektotal_y=0;
    $cektotal_x=0;
while($datapeng=pg_fetch_array($sqldata)){
    $id_pengajuan=$datapeng['id_pengajuan'];
    $sqlcek=pg_num_rows(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where id_pengajuan='$id_pengajuan' and bayar='Y' and aktif='Y' "));
    if ($sqlcek==0) {
        $cektotal_x=$cektotal_x+1;
    }else{
      $cektotal_y=$cektotal_y+1;
    }

}
  if ($tipe=="sudah") {
    // code...
return $cektotal_y;
  }elseif ($tipe=="belum") {
    // code...
return $cektotal_x;

  }

}

function total_undangan_dinas_keu($jenis){
  global $koneksi;
if ($jenis=="") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where selesai='Y' and aktif='Y';
    ");
}elseif ($jenis=="belum") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where selesai='Y' and bayar='N' and aktif='Y';
    ");
}elseif ($jenis=="sudah") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where selesai='Y' and bayar='Y' and aktif='Y';
    ");
}
  
  $total=pg_num_rows($cektotal);

  return $total;
}

function undangan_dinas_keu($jenis,$tipe,$id){
  global $koneksi;
  global $koneksi_json;
  $username=$_SESSION['username'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
if ($jenis=="") {
  $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas  where selesai='Y' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="belum") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif,  dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas  where selesai='Y'  and bayar='N' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}elseif ($jenis=="sudah") {
$cekpengajuan =pg_query($koneksi,"
      select id_pengajuan as id_peng, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,aktif, dokumen,unit_pengundang,UPPER(status) as status, selesai     
  FROM pengajuan_perjalanan_dinas where selesai='Y'  and bayar='Y' and aktif='Y' order by id_pengajuan DESC, id_pengajuan limit 1 offset $id;

      ");
}
    $pengajuandata = pg_fetch_array($cekpengajuan);

     if($tipe==='id_pengajuan'){
    return $ok=$pengajuandata['id_peng'];
  }
  elseif ($tipe==='nomor_undangan') {
    return $ok=$pengajuandata['nomor_undangan'];
  }
  elseif ($tipe==='id_unit_terundang') {
    return $ok=$pengajuandata['id_unit_terundang'];
  }

  elseif ($tipe==='setuju_umum') {
    return $pengajuandata['selesai'];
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


elseif ($tipe==='unit_terundang') {
     $id_pengajuan=$pengajuandata['id_peng'];
     $sqlcoba=pg_query($koneksi,"select *
  FROM unit_terundang a join unit_kerja b on (a.id_unit_kerja=b.id_unit_kerja) where id_pengajuan='$id_pengajuan' and aktif='Y' ;");
     $unit_terundang="";
   while ($datasql=pg_fetch_array($sqlcoba)) {
    $ok=$datasql['deskripsi'];
    $unit_terundang=$unit_terundang.$ok."<br>";
   }
   return $unit_terundang;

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
    return "Permintaan Dinas";
  }else{
  return $sqlcek." Permintaan Dinas";
}
}

elseif ($tipe=="jumlah") {
  return $sqlcek;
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