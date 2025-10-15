<?php
session_start();
include 'koneksi.php';
$waktu_kini=gmdate("Y-m-d h:i:s");
$username=$_SESSION['username'];

 $id_pengajuan=$_POST['id_pengajuan'];
$jenis=$_POST['jenis'];
 $sqlpengajuan=pg_query($koneksi,"select * from pegawai_dinas a join pengajuan_perjalanan_dinas b on (a.id_pengajuan=b.id_pengajuan) 
join unit_kerja c on (b.kota_tujuan=c.id_unit_kerja) where a.id_pengajuan='$id_pengajuan'");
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
    $flag_jurnal_dinas=$datapengajuan['flag_jurnal_dinas'];
    $flag_jurnal_akomodasi=$datapengajuan['flag_jurnal_akomodasi'];
 


    $total_credit=$trans_awal+$trans_akhir+$akomodasi+$uang_saku;
    $total_debit=$trans_awal+$trans_akhir+$akomodasi+$uang_saku;


    $datapegawai =pg_fetch_array(pg_query($koneksi_json,"
    select master_pegawai.employee_id,master_pegawai.employee_id_temporary,master_pegawai.unit_kerja_id as unit_id_pegawai,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah
    from master_pegawai
    left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
    left join param_organization on master_pegawai.organization_id=param_organization.organization_id
    where  employee_id='$nirp' or employee_id_temporary='$nirp'
    "));

    $nama_pegawai=$datapegawai['nama_karyawan'];

        if($jenis=="1"){
     $inputdebit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
             deskripsi, nomor_akun, waktu_input, user_input, 
             credit,id_pegawai_dinas)
    VALUES ( 'Biaya Perjalanan Dinas ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '822100000000', '$waktu_kini', '$username',  
             '$total_credit', '$id_pegawai_dinas');");

    $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
             deskripsi, nomor_akun, waktu_input, user_input, 
            debit, id_pegawai_dinas)
    VALUES ( 'Biaya Perjalanan Dinas ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '122108934500', '$waktu_kini', '$username',  
            '$total_debit', '$id_pegawai_dinas');");
        $keterangan_baru="- Transportasi dan Dinas Sudah dibayar<br>- Akomodasi Belum dibayar";

    $flagjurnal=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET  status='$keterangan_baru', flag_jurnal_dinas='Y' 
 WHERE id_pengajuan='$id_pengajuan';");

        }elseif($jenis=="2"){

        }else{
            $inputdebit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
                deskripsi, nomor_akun, waktu_input, user_input, 
                credit,id_pegawai_dinas)
       VALUES ( 'Biaya Perjalanan Dinas ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '822100000000', '$waktu_kini', '$username',  
                '$total_credit', '$id_pegawai_dinas');");
   
       $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
                deskripsi, nomor_akun, waktu_input, user_input, 
               debit, id_pegawai_dinas)
       VALUES ( 'Biaya Perjalanan Dinas ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '122108934500', '$waktu_kini', '$username',  
               '$total_debit', '$id_pegawai_dinas');");

$keterangan_baru="Sudah di Bayar";

$flagjurnal=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
SET  status='$keterangan_baru', flag_jurnal_dinas='Y' 
WHERE id_pengajuan='$id_pengajuan';");
        }

    }

    echo "<script>alert('Berhasil');window.history.go(-1);location.reload();</script>";


 ?>