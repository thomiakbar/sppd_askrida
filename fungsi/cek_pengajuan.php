<?php

include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];

 $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek, dokumen 
  FROM pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan';

      ");
    $pengajuandata = pg_fetch_array($cekpengajuan);

    $nomor_undangan=$pengajuandata['nomor_undangan'];
    $dokumen_pengajuan="<a href='file-uploads/".$pengajuandata['dokumen']."' class='btn btn-info'>Unduh</a>";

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



$tesbaris="";
$barisdokumen="";
$sqlpegawaidinas=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan' and aktif='Y' ");
$barispegawaidinas=pg_num_rows($sqlpegawaidinas);
if ($barispegawaidinas!="0") {
  


$no=1;
while ($datadinas=pg_fetch_array($sqlpegawaidinas)) {

   $nirp=$datadinas['nirp'];
    $unit_kerja_dinas=$datadinas['unit_kerja_dinas'];

      $sqlceksetuju=pg_fetch_array(pg_query($koneksi,"select * from unit_terundang where id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_dinas'"));
      $ceksetuju=$sqlceksetuju['setuju_unit'];

      if ($ceksetuju=="Y") {
        $hasil_setuju="<i class=\"fas fa-check\"></i>";
      }else{
        $hasil_setuju="";
      }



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
   // $tgl_dinas_awal=date('Y/m/d',strtotime($datadinas['tgl_dinas_awal']));
   $pukul_dinas_awal=$datadinas['pukul_dinas_awal'] ?? '';
   $tgl_dinas_akhir=$datadinas['tgl_dinas_akhir'] ?? '';
   $pukul_dinas_akhir=$datadinas['pukul_dinas_akhir'] ?? '';
   $estimasi_trans_awal=$datadinas['estimasi_trans_awal'] ?? '';
   $estimasi_trans_akhir=$datadinas['estimasi_trans_akhir'] ?? '';
   $estimasi_akomodasi=$datadinas['estimasi_akomodasi'] ?? '';
   $uang_saku=$datadinas['uang_saku'] ?? '';

   $id_pegawai_dinas=$datadinas['id_pegawai_dinas'];

$akomodasi=$datadinas['akomodasi'];
$dataakomodasi=pg_fetch_array(pg_query($koneksi, "select * from daftar_akomodasi where id_akomodasi='$akomodasi'"));

 $link_akomodasi=$dataakomodasi['link_akomodasi'];
     $nama_akomodasi=$dataakomodasi['nama_akomodasi'];
     $tipe_kamar=$dataakomodasi['tipe_kamar'];
     $link= "<a  href=".$link_akomodasi." target='_blank' >".$nama_akomodasi." - ".$tipe_kamar."</a><hr><b>".number_format($estimasi_akomodasi,0,",",".")."";


  $tesbarisx="<tr><td>".$no."</td><td>".$row['nama_karyawan']."</td><td>".$row['org_desc']."</td><td>".$tgl_dinas_awal."<hr>".$pukul_dinas_awal."</td><td>".$tgl_dinas_akhir."<hr>".$pukul_dinas_akhir."</td><td>".$trans_awal."<hr><b>".number_format($estimasi_trans_awal,"0",",",".")."</td><td>".$trans_akhir."<hr><b>".number_format($estimasi_trans_akhir,"0",",",".")."</td><td>".$link."</td><td><b>".number_format($uang_saku,"0",",",".")."</td><td>".$hasil_setuju."</td></tr>";
  $tesbaris=$tesbaris.$tesbarisx;

   $bukti_tiket_a=$datadinas['tiket_awal'] ? "href='file-uploads/".$datadinas['tiket_awal']."'" : "onclick=\"alert('Belum Tersedia');\"";
   $bukti_tiket_z=$datadinas['tiket_akhir'] ? "href='file-uploads/".$datadinas['tiket_akhir']."'" : "onclick=\"alert('Belum Tersedia');\"";
   $bukti_uang_saku=$datadinas['bukti_uang_saku'] ? "href='file-uploads/".$datadinas['bukti_uang_saku']."'" : "onclick=\"alert('Belum Tersedia');\"";

 $barisdokumenx="<tr class=\"text-center py-0 align-middle\"><td>".$row['nama_karyawan']."</td><td><a ".$bukti_tiket_a." target='_blank' class='btn btn-info'>Unduh</a></td><td><a ".$bukti_tiket_z." target='_blank' class='btn btn-info'>Unduh</a></td><td><a ".$bukti_uang_saku." target='_blank' class='btn btn-info'>Unduh</a></td></tr>";
  $barisdokumen=$barisdokumen.$barisdokumenx;



  $no++;
}


$cekharga=pg_fetch_array(pg_query($koneksi,"select coalesce(sum(estimasi_trans_awal),0) as est_trans_awal,coalesce(sum(estimasi_trans_akhir),0) as est_trans_akhir, coalesce(sum(estimasi_akomodasi),0) as est_akomodasi, coalesce(sum(uang_saku),0) as uang_saku from pegawai_dinas where id_pengajuan='$id_pengajuan' and aktif='Y' "));
$sqlakom=pg_query($koneksi,"select estimasi_akomodasi from pegawai_dinas where id_pengajuan='$id_pengajuan' order by estimasi_akomodasi desc");
$cekakom=pg_fetch_array($sqlakom);
$jumlahakom=pg_num_rows($sqlakom);

$angka_estimasi=$cekakom['estimasi_akomodasi'];

$pengaliakom=$angka_estimasi*$jumlahakom;


$est_trans_awal=number_format($cekharga['est_trans_awal'],0,",",".");
$est_trans_akhir=number_format($cekharga['est_trans_akhir'],0,",",".");
$est_akomodasi=number_format($cekharga['est_akomodasi'],0,",",".");
$uang_saku=number_format($cekharga['uang_saku'],0,",",".");

$barisharga="<th colspan='5'>Total Biaya</th><th>".$est_trans_awal."</th><th>".$est_trans_akhir."</th><th>".number_format($pengaliakom,0,",",".")."</th><th>".$uang_saku."</th>";

}

else{
  $tesbaris="<td colspan='8' ><center>Belum Ada Pegawai Terdaftar</center></td>";
  $barisdokumen="<td colspan='4' ><center>Belum Ada Pegawai Terdaftar</center></td>";
  $barisharga="";
}


session_start();
$unit_kerja_sppd=$_SESSION['unit_kerja_id'];

$sqlunitsetuju=pg_fetch_array(pg_query($koneksi,"select * from unit_terundang where id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_sppd'"));
 $unitsetuju=$sqlunitsetuju['setuju_unit'];
if ($unitsetuju=="Y") {
        $tombol_setuju="";
        
      }else{
        $tombol_setuju="<button type=\"submit\" onclick=\"setujui_pengajuan(this)\" id=\"id_pengajuan_setuju\" class=\"btn btn-info\">Setujui</button>";
      }

$output['tesbaris']=$tesbaris;
$output['barisdokumen']=$barisdokumen;
$output['dokumen_pengajuan']=$dokumen_pengajuan;
$output['barisharga']=$barisharga;

$output['tombol_setuju']=$tombol_setuju;
$output['id_pengajuan_setuju']=$id_pengajuan;
$output['nomor_undangan']=$nomor_undangan;
$output['lokasi_tujuan']=$kotax;
$output['detil_tujuan']=$detil_tujuan;
$output['jenis_dinas']=$jenis_dinas;
$output['agenda_dinas']=$agenda_dinas;
echo json_encode($output);


?>