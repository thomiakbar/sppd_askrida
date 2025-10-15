<?php
session_start();
include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];

 $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek
  FROM pengajuan_perjalanan_dinas where id_pengajuan=$id_pengajuan;

      ");
    $pengajuandata = pg_fetch_array($cekpengajuan);

$nomor_undangan=$pengajuandata['nomor_undangan'];

$id_jenis_perj_dinas=$pengajuandata['id_jenis_perj_dinas'];
$sqljenis=pg_query($koneksi,"select * 
  FROM jenis_perj_dinas where id_jenis_perj_dinas='$id_jenis_perj_dinas' ;");
   $datajenis=pg_fetch_array($sqljenis);
 $jenis_dinas=$datajenis['deskripsi'];




$kota_tujuan=$pengajuandata['kota_tujuan'];
$sqlkota=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
  FROM unit_kerja where id_unit_kerja='$kota_tujuan' ;");
   $datakota=pg_fetch_array($sqlkota);
   $kota=$datakota['deskripsi'];
   $kotax=substr_replace($kota,"",0,13);


$detil_tujuan=$pengajuandata['detil_tujuan'];

$agenda_dinas=$pengajuandata['agenda_dinas'];




$output['nomor_undangan']=$nomor_undangan;
$output['lokasi_tujuan']=$kotax;
$output['detil_tujuan']=$detil_tujuan;
$output['jenis_dinas']=$jenis_dinas;
$output['agenda_dinas']=$agenda_dinas;


$tesbaris="";
$sqlpegawaidinas=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'");
$no=1;
while ($datadinas=pg_fetch_array($sqlpegawaidinas)) {


  $nirp=$datadinas['nirp'];
  $sqlpg =pg_query($koneksi_json,"
      select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
      from master_pegawai
      left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
      left join param_organization on master_pegawai.organization_id=param_organization.organization_id
      where  employee_id='$nirp' or employee_id_temporary='$nirp'


      ");
    $row = pg_fetch_array($sqlpg);

    $transportasi_awal=$datadinas['transportasi_awal'];
    if ($transportasi_awal!="") {
    
    $sqltrans=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_awal' ;");
   $datatrans=pg_fetch_array($sqltrans);

   $trans_awal=$datatrans['deskripsi'];
   }else{
    $trans_awal='';
   }

   $transportasi_akhir=$datadinas['transportasi_akhir'];
    if ($transportasi_akhir!="") {
    
    $sqltrans=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_akhir' ;");
   $datatrans=pg_fetch_array($sqltrans);

   $trans_akhir=$datatrans['deskripsi'];
   }else{
    $trans_akhir='';
   }
   $tgl_dinas_awal=$datadinas['tgl_dinas_awal'] ?? '';
   $tgl_dinas_akhir=$datadinas['tgl_dinas_akhir'] ?? '';

   $id_pegawai_dinas=$datadinas['id_pegawai_dinas'];

   if ($_SESSION['flag_kepala_unit']==1) {
    $tombolkadiv="<td><div class=\"btn-group btn-group-sm\"><button onclick=\"setuju_pegawai(this)\" value=\"".$id_pegawai_dinas."\" class=\"btn btn-info\">Setujui</button></div></td>";
   }else{
    $tombolkadiv="";
   }



  $tesbarisx="<tr><td>".$no."</td><td>".$row['nama_karyawan']."</td><td>".$row['org_desc']."</td><td></td><td>".$trans_awal."</td><td>".$trans_akhir."</td><td>".$tgl_dinas_awal."</td><td>".$tgl_dinas_akhir."</td></tr>";
  $tesbaris=$tesbaris.$tesbarisx;
  $no++;
}


$output['tesbaris']=$tesbaris;





echo json_encode($output);




?>