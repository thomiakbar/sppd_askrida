<?php
session_start();
include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];
$proses=$_POST['proses'];
$submit=$_REQUEST['submit'] ?? '';
$waktu_kini=gmdate("Y-m-d h:i:s");
$username=$_SESSION['username'];


if ($proses=="1") {

$unit_kerja_id=$_SESSION['unit_kerja_id'];
$sqlsetuju=pg_query($koneksi,"UPDATE unit_terundang
   SET  setuju_unit='Y',setuju_sdm='N'
 WHERE id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_id';
");

$datasetuju=pg_num_rows(pg_query($koneksi,"select * from unit_terundang where id_pengajuan='$id_pengajuan' and setuju_unit='N'"));

if ($datasetuju=='0') {
    $sqlsdm=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET  flag_sdm='Y'
 WHERE id_pengajuan='$id_pengajuan';
");
}




}
elseif ($proses=="2") {
    // echo $id_pengajuan;
    // echo $proses;
    // echo $unit_kerja_id;
 $keterangan=$_POST['keterangan'];
$unit_kerja_id=$_POST['unit_kerja_sppd'];

$unit_kerja_user=$_SESSION['unit_kerja_id'];


if($submit=="tolak"){
$sqlsetuju=pg_query($koneksi,"UPDATE unit_terundang
   SET  tolak_sdm='Y',keterangan_sdm='$keterangan' 
 WHERE id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_id';
");

$notif_setuju=pg_query($koneksi,"INSERT INTO notifikasi(
             pesan, id_unit_kerja, flag, id_pengajuan, waktu_input)
    VALUES ( 'Undangan Ditolak, harap Melampiri Berkas yang Diperlukan', '$unit_kerja_id', 'Y', '$id_pengajuan', '$waktu_kini');
");


}else{

    ////////////masuk data jurnal/////////////////////////

    $sqlpengajuan=pg_query($koneksi,"select * from pegawai_dinas a join pengajuan_perjalanan_dinas b on (a.id_pengajuan=b.id_pengajuan) 
join unit_kerja c on (b.kota_tujuan=c.id_unit_kerja) where a.id_pengajuan='$id_pengajuan' and unit_kerja_dinas='$unit_kerja_id'");
    while($datapengajuan=pg_fetch_array($sqlpengajuan)){
        $id_pegawai_dinas=$datapengajuan['id_pegawai_dinas'];
    $trans_awal=$datapengajuan['estimasi_trans_awal'];
    $trans_akhir=$datapengajuan['estimasi_trans_akhir'];
    $akomodasi=$datapengajuan['estimasi_akomodasi'];
    $uang_saku=$datapengajuan['uang_saku'];
    $nama_kota=substr_replace($datapengajuan['deskripsi'],"",0,13);
    $tgl_dinas_awal=$datapengajuan['tgl_dinas_awal'];
    $tgl_dinas_akhir=$datapengajuan['tgl_dinas_akhir'];
    $waktu_berangkat=gmdate('d-m-Y',strtotime($tgl_dinas_awal));
    $waktu_pulang=gmdate('d-m-Y',strtotime($tgl_dinas_akhir));
    $nomor_undangan=$datapengajuan['nomor_undangan'];
    $nirp=$datapengajuan['nirp'];


    // $total_credit=$trans_awal+$trans_akhir+$akomodasi+$uang_saku;
    $total_credit=$uang_saku;

      $sqljurnal=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' 
      and unit_kerja='$unit_kerja_user'"));
      $nomor_akun=$sqljurnal['nomor_akun'];
      $id_akun=$sqljurnal['id_akun'];

      $sqljurnalbank=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' 
      and flag_sementara='Y'"));
      $nomor_akun_bank=$sqljurnalbank['nomor_akun'];

    $datapegawai =pg_fetch_array(pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id as unit_id_pegawai,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where  employee_id='$nirp' or employee_id_temporary='$nirp'
    "));

    $nama_pegawai=$datapegawai['nama_karyawan'];


     $inputdebit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
             deskripsi, nomor_akun, waktu_input, user_input,  
             debit,id_pegawai_dinas,nomor_undangan,id_akun)
    VALUES ( 'Biaya Perjalanan Dinas - Uang Saku ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akun', '$waktu_kini', '$username',  
              '$total_credit','$id_pegawai_dinas','$nomor_undangan','$id_akun');");

    $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
             deskripsi, nomor_akun, waktu_input, user_input, 
            credit, id_pegawai_dinas,nomor_undangan,id_akun)
    VALUES ( 'Biaya Perjalanan Dinas - Uang Saku ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akun_bank', '$waktu_kini', '$username',  
            '$total_credit', '$id_pegawai_dinas','$nomor_undangan','$id_akun');");
    }







//////////////////////////////////////////////////////////////////
        $sqlsetuju=pg_query($koneksi,"UPDATE unit_terundang
   SET  setuju_sdm='Y',setuju_umum='N',keterangan_sdm='$keterangan' 
 WHERE id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja_id';
");
$datasetuju=pg_num_rows(pg_query($koneksi,"select * from unit_terundang where id_pengajuan='$id_pengajuan' and setuju_sdm='N'"));

if ($datasetuju=='0') {
    $sqlsdm=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET  flag_umum='Y', status='Disetujui Pemegang Anggaran',selesai='N'
 WHERE id_pengajuan='$id_pengajuan';
");
    $cek_akomodasi=pg_fetch_array(pg_query($koneksi, "select id_jabatan,estimasi_akomodasi,id_pengajuan,a.akomodasi,b.id_akomodasi as id_akomodasi,bintang,harga_kamar from pegawai_dinas a join daftar_akomodasi b on (a.akomodasi=b.id_akomodasi) where id_pengajuan='$id_pengajuan' order by bintang desc"));
        $estimasi_akomodasi=$cek_akomodasi['estimasi_akomodasi'];
        $id_akomodasi=$cek_akomodasi['id_akomodasi'];

        $sql_translokal=pg_fetch_array(pg_query($koneksi,"select * from uang_transport where active='Y'"));
        $translokal=$sql_translokal['nominal_uang'];
    $update_akomodasi=pg_query($koneksi,"UPDATE pegawai_dinas
   SET  estimasi_akomodasi='$estimasi_akomodasi',akomodasi='$id_akomodasi',harga_trans_lokal='$translokal'  
 WHERE id_pengajuan='$id_pengajuan';
");

}


}

}
elseif ($proses=="3") {

}



 echo "<script>alert('succeed');window.history.go(-1);location.replace(true);</script>";


?>