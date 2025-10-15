<?php

include 'koneksi.php';
session_start();
 $id_pengajuan=$_POST['id_pengajuan'];
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
$waktu_kini=gmdate("Y-m-d h:i:s");



$sqlpengundang=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where unit_pengundang='$unit_kerja_sppd' and id_pengajuan='$id_pengajuan'"));
$unit_pengundang=$sqlpengundang['unit_pengundang'];
if ($sqlpengundang) {////tombol hapus karena sebagai pembuat undangan
 
$sqlcekpegawai= pg_fetch_array(pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'"));

if ($sqlcekpegawai) {
$sqlpg2 =pg_query($koneksi,"
                  update pegawai_dinas set aktif='N' 
  where id_pengajuan='$id_pengajuan'
      ");
$cek = pg_fetch_array($sqlpg2);
  
}


////////////non aktif table pengajuan perjalanan dinas
$sqlpg =pg_query($koneksi,"
                  update pengajuan_perjalanan_dinas set aktif='N' 
  where id_pengajuan='$id_pengajuan'
      ");
$cek = pg_fetch_array($sqlpg);


////////////non aktif table notifikasi
$sqlnotif =pg_query($koneksi,"
                  delete from notifikasi  
  where id_pengajuan='$id_pengajuan'
      ");


////////////non aktif table unit terundang
$sqlunit=pg_query($koneksi,"update unit_terundang set aktif='N' where id_pengajuan='$id_pengajuan' ");

}


else{////////tombol hanya menonaktifkan/tolakan dari unit terundang


$sqlpg=pg_query($koneksi," update pegawai_dinas set aktif='N' 
  where id_pengajuan='$id_pengajuan' and unit_kerja_pegawai='$unit_kerja_sppd'");

$sqlpg2=pg_query($koneksi,"update unit_terundang set aktif='N' where id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_sppd'");



$sqlhcis =pg_fetch_array(pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where  master_pegawai.unit_kerja_id='$unit_kerja_sppd'
    "));
$deskripsi_unit=$sqlhcis['unit_desc'];


$sqlpeng=pg_fetch_array(pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where id_pengajuan='$id_pengajuan'"));
$unit_pengundang=$sqlpeng['unit_pengundang'];
$nomor_undangan=$sqlpeng['nomor_undangan'];


///////////////////////////insert notifikasi
 $sqlnotif=pg_query($koneksi,"insert into notifikasi( pesan,  id_unit_kerja, flag, id_pengajuan,waktu_input)
    VALUES ( 'Undangan ditolak oleh $deskripsi_unit dengan nomor : $nomor_undangan',  '$unit_pengundang', 'Y', '$id_pengajuan','$waktu_kini');
");


}



?>