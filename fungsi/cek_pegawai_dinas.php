<?php

include 'koneksi.php';

 $id_pegawai_dinas=$_POST['id_pegawai_dinas'];
 $id_pengajuan=$_POST['id_pengajuan'];
 // $pj_akomodasi=$_POST['pj_akomodasi'];


/** $cekpengajuan =pg_query($koneksi,"
      select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
       kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
       tanggal_input, id_user_input, undangan_cek
  FROM pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan';

      ");
    $pengajuandata = pg_fetch_array($cekpengajuan);

    $nomor_undangan=$pengajuandata['nomor_undangan'];


$id_jenis_perj_dinas=$pengajuandata['id_jenis_perj_dinas'];
$sqljenis=pg_query($koneksi,"select id_jenis_perj_dinas, deskripsi, active_flag
  FROM jenis_perj_dinas where id_jenis_perj_dinas='$id_jenis_perj_dinas'; ");
   $datajenis=pg_fetch_array($sqljenis);
   $jenis_dinas=$datajenis['deskripsi'];



$id_unit_kerja=$pengajuandata['kota_tujuan'];
    $sqlkota=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
  FROM unit_kerja where id_unit_kerja='$id_unit_kerja' ;");
   $datakota=pg_fetch_array($sqlkota);
   $kota=$datakota['deskripsi'];
   $nama_kota=substr_replace($kota,"",0,13);



$detil_tujuan=$pengajuandata['detil_tujuan'];
$agenda_dinas=$pengajuandata['agenda_dinas'];

**/

$sqlpg =pg_query($koneksi,"
                  select a.id_pegawai_dinas, a.nirp, a.id_pengajuan, a.tgl_dinas_awal, 
       a.tgl_dinas_akhir, a.transportasi_awal, a.transportasi_akhir, a.keterangan, 
       a.id_user_input, a.terakhir_update, a.unit_kerja_dinas, a.estimasi_trans_awal, 
       a.estimasi_trans_akhir, a.pukul_dinas_awal, a.pukul_dinas_akhir, a.estimasi_akomodasi, 
       a.akomodasi, a.id_jabatan, a.uang_saku, a.harga_trans_awal, a.harga_trans_akhir,
       a.harga_akomodasi, b.nomor_undangan, c.nama_akomodasi, c.tipe_kamar, c.link_akomodasi, a.tiket_awal, a.tiket_akhir, a.pj_akomodasi, b.id_jenis_perj_dinas, b.id_tujuan_perj_dinas, b.kota_tujuan, b.detil_tujuan, b.tgl_dinas_awal, b.tgl_dinas_akhir, b.agenda_dinas, 
       b.tanggal_input, b.id_user_input, b.undangan_cek,a.detil_trans_awal , a.detil_trans_akhir
   FROM pegawai_dinas a
   left join pengajuan_perjalanan_dinas b on a.id_pengajuan=b.id_pengajuan
   left join daftar_akomodasi c on a.akomodasi=c.id_akomodasi
    where a.id_pegawai_dinas='$id_pegawai_dinas' and a.id_pengajuan='$id_pengajuan';
      ");
$cek = pg_fetch_array($sqlpg);

$nomor_undangan=$cek['nomor_undangan'];

$id_jenis_perj_dinas=$cek['id_jenis_perj_dinas'];
$sqljenis=pg_query($koneksi,"select id_jenis_perj_dinas, deskripsi, active_flag
  FROM jenis_perj_dinas where id_jenis_perj_dinas='$id_jenis_perj_dinas'; ");
   $datajenis=pg_fetch_array($sqljenis);
   $jenis_dinas=$datajenis['deskripsi'];


$id_unit_kerja=$cek['kota_tujuan'];
    $sqlkota=pg_query($koneksi,"select id_unit_kerja, deskripsi, active_flag, kota
  FROM unit_kerja where id_unit_kerja='$id_unit_kerja' ;");
   $datakota=pg_fetch_array($sqlkota);
   $kota=$datakota['deskripsi'];
   $nama_kota=substr_replace($kota,"",0,13);


$detil_tujuan=$cek['detil_tujuan'];
$agenda_dinas=$cek['agenda_dinas'];


$nirp=$cek['nirp'];
$id_pengajuan=$cek['id_pengajuan'];
$akomodasi=$cek['akomodasi'] ?? '';


$nama_akomodasi=$cek['nama_akomodasi'] ?? '';
$tipe_kamar=$cek['tipe_kamar'] ?? '';
$link_akomodasi=$cek['link_akomodasi'] ?? '';


if($cek['tiket_awal']){
    $tiket_awal="<a href='file-uploads/".$cek['tiket_awal']."'>".$cek['tiket_awal']."</a>";
}else{
    $tiket_awal="";
}

if($cek['tiket_akhir']){
    $tiket_akhir="<a href='file-uploads/".$cek['tiket_akhir']."'>".$cek['tiket_akhir']."</a>";
}else{
    $tiket_akhir="";
}

$detil_akomodasi="<a href='".$link_akomodasi."'>".$nama_akomodasi." - ".$tipe_kamar."</a>";

$keterangan=$cek['keterangan'] ?? '';
$estimasi_harga=$cek['estimasi_akomodasi'] ?? '';
$estimasi_akomodasi=number_format(($cek['estimasi_akomodasi']?? 0),0,',','.');

$periodeawal=strtotime($cek['tgl_dinas_awal']);
    $tgl_dinas_awal=date('Y-m-d', $periodeawal);

$periodeakhir=strtotime($cek['tgl_dinas_akhir']);
    $tgl_dinas_akhir=date('Y-m-d', $periodeakhir);

$transportasi_awal=$cek['transportasi_awal']?? '';
if($transportasi_awal==''){
   $ket_transportasi_awal='';
}
else{
 $sqlawal=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_awal' ;");
   $dataawal=pg_fetch_array($sqlawal);
   $ket_transportasi_awal=$dataawal['deskripsi'];
}


$transportasi_akhir=$cek['transportasi_akhir'] ?? '';
if($transportasi_akhir==''){
   $ket_transportasi_akhir='';
}
else{
 $sqlakhir=pg_query($koneksi,"select * from transportasi where id_transportasi='$transportasi_akhir' ;");
   $dataakhir=pg_fetch_array($sqlakhir);
   $ket_transportasi_akhir=$dataakhir['deskripsi'];
}


 $sqlpegawai =pg_query($koneksi_json,"
      select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
      from master_pegawai
      left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
      left join param_organization on master_pegawai.organization_id=param_organization.organization_id
      where  employee_id='$nirp' or employee_id_temporary='$nirp'


      ");
    $datapegawai = pg_fetch_array($sqlpegawai);

$jabatan=$datapegawai['org_desc'];
$nama_karyawan=$datapegawai['nama_karyawan'];




//$output['nomor_undangan']=$pengajuandata['nomor_undangan'];
$output['id_pegawai_dinas']=$id_pegawai_dinas;
$output['nomor_undangan']=$nomor_undangan;
$output['jenis_dinas']=$jenis_dinas;
$output['nama_kota']=$nama_kota;
$output['detil_tujuan']=$detil_tujuan;
$output['agenda_dinas']=$agenda_dinas;
$output['nama_karyawan']=$nama_karyawan;
$output['jabatan']=$jabatan;
$output['ket_transportasi_awal']=$ket_transportasi_awal;
$output['transportasi_akhir_ket']=$ket_transportasi_akhir;
$output['akomodasi']=$akomodasi;
$output['detil_akomodasi']=$detil_akomodasi;
$output['estimasi_akomodasi']=$estimasi_akomodasi;
$output['transportasi_awal']=$transportasi_awal;
$output['transportasi_akhir']=$transportasi_akhir;
$output['tgl_dinas_awal']=$tgl_dinas_awal;
$output['tgl_dinas_akhir']=$tgl_dinas_akhir;
$output['keterangan']=$keterangan;
$output['tiket_awal']=$tiket_awal;
$output['tiket_akhir']=$tiket_akhir;
$output['harga_trans_awal']=$cek['harga_trans_awal'];
$output['harga_trans_akhir']=$cek['harga_trans_akhir'];
$output['detil_trans_awal']=$cek['detil_trans_awal'];
$output['detil_trans_akhir']=$cek['detil_trans_akhir'];

echo json_encode($output);


?>