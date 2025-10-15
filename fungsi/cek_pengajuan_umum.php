<?php

include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];

 $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek,selesai,flag_keu,bayar , flag_kacab  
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



$tesbaris="";
$keubaris="";
$sqlpegawaidinas=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'");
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
   $pukul_dinas_awal=$datadinas['pukul_dinas_awal'] ?? '';
   $tgl_dinas_akhir=$datadinas['tgl_dinas_akhir'] ?? '';
   $pukul_dinas_akhir=$datadinas['pukul_dinas_akhir'] ?? '';
   $estimasi_trans_awal=$datadinas['estimasi_trans_awal'] ?? '';
   $harga_trans_awal=$datadinas['harga_trans_awal'] ?? '';
   $estimasi_trans_akhir=$datadinas['estimasi_trans_akhir'] ?? '';
   $harga_trans_akhir=$datadinas['harga_trans_akhir'] ?? '';
   $estimasi_akomodasi=$datadinas['estimasi_akomodasi'] ?? '';
   $harga_akomodasi=$datadinas['harga_akomodasi'] ?? '0';
   $uang_saku=$datadinas['uang_saku'] ?? '';


   if ($harga_trans_awal==""||$harga_trans_akhir=="") {
     $total_trans=0;
   }else{
   $tambah_trans=$harga_trans_awal+$harga_trans_akhir;
   $total_trans=number_format($tambah_trans,"0",",",".");
}
   $id_pegawai_dinas=$datadinas['id_pegawai_dinas'];

$akomodasi=$datadinas['akomodasi'];
$dataakomodasi=pg_fetch_array(pg_query($koneksi, "select * from daftar_akomodasi where id_akomodasi='$akomodasi'"));

 $link_akomodasi=$dataakomodasi['link_akomodasi'];
     $nama_akomodasi=$dataakomodasi['nama_akomodasi'];
     $tipe_kamar=$dataakomodasi['tipe_kamar'];
     $link= "<a  href=".$link_akomodasi." target='_blank' >".$nama_akomodasi." - ".$tipe_kamar."</a><hr><b>".number_format($estimasi_akomodasi,0,",",".")."";


  $tesbarisx="<tr><td>".$no."</td><td>".$row['nama_karyawan']."</td><td>".$row['org_desc']."</td><td>".$tgl_dinas_awal."<hr>".$pukul_dinas_awal."</td><td>".$tgl_dinas_akhir."<hr>".$pukul_dinas_akhir."</td><td>".$trans_awal."<hr><b>".number_format($estimasi_trans_awal,"0",",",".")."</td><td>".$trans_akhir."<hr><b>".number_format($estimasi_trans_akhir,"0",",",".")."</td><td><b>".number_format($uang_saku,"0",",",".")."</td><td>".$hasil_setuju."</td></tr>";

  $keubarisx="<tr><td>".$no."</td><td>".$row['nama_karyawan']."</td><td>".$row['org_desc']."</td><td>".$total_trans."</td><td>".number_format($harga_akomodasi,"0",",",".")."</td><td>".number_format($uang_saku,"0",",",".")."</td></tr>";
  $tesbaris=$tesbaris.$tesbarisx;
  $keubaris=$keubaris.$keubarisx;
  $no++;
}


$cekharga=pg_fetch_array(pg_query($koneksi,"select coalesce(sum(estimasi_trans_awal),0) as est_trans_awal,coalesce(sum(estimasi_trans_akhir),0) as est_trans_akhir, coalesce(sum(estimasi_akomodasi),0) as est_akomodasi,coalesce(sum(harga_trans_awal),0) as harga_trans_awal,coalesce(sum(harga_trans_akhir),0) as harga_trans_akhir, coalesce(sum(harga_akomodasi),0) as harga_akomodasi, coalesce(sum(uang_saku),0) as uang_saku from pegawai_dinas where id_pengajuan='$id_pengajuan' "));
$sqlakom=pg_query($koneksi,"select estimasi_akomodasi,harga_akomodasi from pegawai_dinas where id_pengajuan='$id_pengajuan' order by estimasi_akomodasi desc");
$cekakom=pg_fetch_array($sqlakom);
$jumlahakom=pg_num_rows($sqlakom);

$angka_estimasi=$cekakom['estimasi_akomodasi'];
$angka_harga=$cekakom['harga_akomodasi'];

$pengaliakom=$angka_estimasi*$jumlahakom;
$pengaliakomfix=$angka_harga*$jumlahakom;


$est_trans_awal=number_format($cekharga['est_trans_awal'],0,",",".");
$est_trans_akhir=number_format($cekharga['est_trans_akhir'],0,",",".");
$est_akomodasi=number_format($cekharga['est_akomodasi'],0,",",".");

$harga_trans_awal=$cekharga['harga_trans_awal'];
$harga_trans_akhir=$cekharga['harga_trans_akhir'];
$jumlah_harga_trans=$harga_trans_awal+$harga_trans_akhir;
$harga_trans_fix=number_format($jumlah_harga_trans,0,",",".");


$harga_akomodasi=number_format($cekharga['harga_akomodasi'],0,",",".");

$uang_saku=number_format($cekharga['uang_saku'],0,",",".");

$barisharga="<th colspan='5'>Total Biaya</th><th>".$est_trans_awal."</th><th>".$est_trans_akhir."</th><th>".$uang_saku."</th>";
$keuharga="<th colspan='3'>Total Biaya</th><th>".$harga_trans_fix."</th><th>".number_format($pengaliakomfix,0,",",".")."</th><th>".$uang_saku."</th>";

}

else{
  $tesbaris="<td colspan='8' ><center>Belum Ada Pegawai Terdaftar</center></td>";
  $barisharga="";
  $keuharga="";
}



 $umumsetuju=$pengajuandata['selesai'];
if ($umumsetuju=="Y") {
        $tombol_setuju="";
        
      }else{
        $tombol_setuju="<button type=\"submit\" onclick=\"setujui_pengajuan(this)\" id=\"id_pengajuan_setuju\" value=\"".$id_pengajuan."\" class=\"btn btn-info\">Setujui</button>";
      }

 $kacabsetuju=$pengajuandata['flag_kacab'];
      if ($kacabsetuju=="Y") {
        $tombol_kacab="";
        
      }else{
        $tombol_kacab="<button type=\"submit\" onclick=\"setujui_pengajuan(this)\" id=\"id_pengajuan_setuju\" value=\"".$id_pengajuan."\" class=\"btn btn-info\">Setujui</button>";
      }

      $flag_keu=$pengajuandata['bayar'];
if ($flag_keu=="Y") {
        $tombol_selesai="";
        
      }else{
        $tombol_selesai="<button type=\"submit\" onclick=\"selesai_pengajuan(this)\" id=\"id_pengajuan_setuju\"  value=\"".$id_pengajuan."\" class=\"btn btn-info\">Realisasi</button>";
      }

// $slip_uangsaku="<a href=\"pages/print_excel.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-info\">Slip Uang Saku </a>";
$slip_uangsaku="<a href=\"pages/laporan/slip_uang_saku.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-info\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\">Slip Uang Saku </a>";
$slip_transportasi="<a href=\"pages/laporan/slip_transportasi.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-info\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\">Slip Transportasi </a>";


// ------------------ini uang saku
$cek_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y'
     and unit_kerja='210'"));
     $id_akun=$cek_akun['id_akun'];

     $cek_jurnal=pg_fetch_array(pg_query($koneksi,"select * from jurnal_dinas where
      nomor_undangan='$nomor_undangan' and id_akun='$id_akun'  and id_transaksi is not null"));

      if($cek_jurnal){
        $form_uangsaku=$cek_jurnal['kepala_akun'];
      }else{
        $form_uangsaku="";
      }


 $jurnal_uangsaku="<a href=\"pages/laporan/jurnal_uang_saku.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-success\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\">Telah Direalisasi </a>";


 // ------------------ini Transportasi
$t_cek_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y'
and unit_kerja='212'"));
$t_id_akun=$t_cek_akun['id_akun'];

$t_cek_jurnal=pg_fetch_array(pg_query($koneksi,"select * from jurnal_dinas where
 nomor_undangan='$nomor_undangan' and id_akun='$t_id_akun' and id_transaksi is not null"));

 if($t_cek_jurnal){

   $form_transportasi=$t_cek_jurnal['kepala_akun'];
 }else{
   $form_transportasi="";
 }


$jurnal_transportasi="<a href=\"pages/laporan/jurnal_transportasi.php?nomor_undangan=".$nomor_undangan."\" class=\"btn btn-success\" style=\"width:100%\" target=\"_blank\" rel=\"noopener noreferrer\">Telah Direalisasi </a>";


$output['tesbaris']=$tesbaris;
$output['keubaris']=$keubaris;
$output['barisharga']=$barisharga;
$output['keuharga']=$keuharga;

$output['tombol_setuju']=$tombol_setuju;
$output['tombol_selesai']=$tombol_selesai;
$output['id_pengajuan_setuju']=$id_pengajuan;
$output['nomor_undangan']=$nomor_undangan;
$output['lokasi_tujuan']=$kotax;
$output['detil_tujuan']=$detil_tujuan;
$output['jenis_dinas']=$jenis_dinas;
$output['agenda_dinas']=$agenda_dinas;

$output['tombol_kacab']=$tombol_kacab;

$output['slip_transportasi']=$slip_transportasi;
$output['slip_uangsaku']=$slip_uangsaku;
$output['form_uangsaku']=$form_uangsaku;
$output['form_transportasi']=$form_transportasi;
$output['jurnal_uangsaku']=$jurnal_uangsaku;
$output['jurnal_transportasi']=$jurnal_transportasi;
echo json_encode($output);


?>