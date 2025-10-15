<?php
session_start();
include 'koneksi.php';

 $id_pengajuan=$_POST['id_pengajuan'];
 $unit_kerja_user=$_SESSION['unit_kerja_id'];
 $waktu_kini=gmdate("Y-m-d h:i:s");
 $username=$_SESSION['username'];
$setujusdm=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET  selesai='Y', status='Menunggu Realisasi', bayar='N', tgl_setuju_umum='$waktu_kini' 
 WHERE id_pengajuan='$id_pengajuan';");

$sqlpengajuan=pg_query($koneksi,"select * from pegawai_dinas a join pengajuan_perjalanan_dinas b on (a.id_pengajuan=b.id_pengajuan) 
join unit_kerja c on (b.kota_tujuan=c.id_unit_kerja) where a.id_pengajuan='$id_pengajuan' ");
    while($datapengajuan=pg_fetch_array($sqlpengajuan)){
        $id_pegawai_dinas=$datapengajuan['id_pegawai_dinas'];
    $trans_awal=$datapengajuan['estimasi_trans_awal'];
    $trans_akhir=$datapengajuan['estimasi_trans_akhir'];
    $akomodasi=$datapengajuan['estimasi_akomodasi'];
    $nama_kota=substr_replace($datapengajuan['deskripsi'],"",0,13);
    $tgl_dinas_awal=$datapengajuan['tgl_dinas_awal'];
    $tgl_dinas_akhir=$datapengajuan['tgl_dinas_akhir'];
    $waktu_berangkat=gmdate('d-m-Y',strtotime($tgl_dinas_awal));
    $waktu_pulang=gmdate('d-m-Y',strtotime($tgl_dinas_akhir));
    $nomor_undangan=$datapengajuan['nomor_undangan'];
    $nirp=$datapengajuan['nirp'];

    if($datapengajuan['harga_trans_awal']===""){
      $harga_trans_a=$datapengajuan['estimasi_trans_awal'];
    }else{
      $harga_trans_a=$datapengajuan['harga_trans_awal'];
    }

    if($datapengajuan['harga_trans_akhir']===""){
      $harga_trans_z=$datapengajuan['estimasi_trans_akhir'];
    }else{
      $harga_trans_z=$datapengajuan['harga_trans_akhir'];
    }

    $total_credit=$harga_trans_a+$harga_trans_z;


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
    VALUES ( 'Biaya Perjalanan Dinas - Transportasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akun', '$waktu_kini', '$username',  
              '$total_credit','$id_pegawai_dinas','$nomor_undangan','$id_akun');");

    $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
             deskripsi, nomor_akun, waktu_input, user_input, 
            credit, id_pegawai_dinas,nomor_undangan,id_akun)
    VALUES ( 'Biaya Perjalanan Dinas - Transportasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akun_bank', '$waktu_kini', '$username',  
            '$total_credit', '$id_pegawai_dinas','$nomor_undangan','$id_akun');");

if($datapengajuan['harga_akomodasi']!=""){
  $total_credit2=$datapengajuan['harga_akomodasi'];
  $akomjurnal=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' 
      and unit_kerja=0"));
      $nomor_akom=$akomjurnal['nomor_akun'];

      $akomjurnalbank=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' 
      and flag_sementara='Y'"));
      $nomor_akom_bank=$akomjurnalbank['nomor_akun'];


  $inputdebit2=pg_query($koneksi,"INSERT INTO jurnal_dinas(
    deskripsi, nomor_akun, waktu_input, user_input,  
    debit,id_pegawai_dinas,nomor_undangan)
VALUES ( 'Biaya Perjalanan Dinas - Akomodasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akom', '$waktu_kini', '$username',  
     '$total_credit2','$id_pegawai_dinas','$nomor_undangan');");

$inputcredit2=pg_query($koneksi,"INSERT INTO jurnal_dinas(
    deskripsi, nomor_akun, waktu_input, user_input, 
   credit, id_pegawai_dinas,nomor_undangan)
VALUES ( 'Biaya Perjalanan Dinas - Akomodasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$nomor_akom_bank', '$waktu_kini', '$username',  
   '$total_credit2', '$id_pegawai_dinas','$nomor_undangan');");

}



    }

 ?>