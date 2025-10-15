<?php
session_start();
include 'koneksi.php';

 $nomor_undangan=$_REQUEST['nomor_undangan'];
//  $id_transaksi=$_REQUEST['id_transaksi'];
 $jenis=$_REQUEST['jenis'];
 $tanggal_realisasi=date('Y-m-d H:i:s');      
 $waktu_kini=date('Y-m-d H:i:s');      
 $id_bank=$_REQUEST['id_bank'];
$username=$_SESSION['username'];

$pilah_jenis_bank="D";//sementara
$pilah_waktu=date('ym');
$pilah_cabang="0000";//sementara
$pilah_bank=substr($id_bank,5,5);

$nextval=pg_fetch_array(pg_query($koneksi,"SELECT nextval('generate_code_jurnal')"));
$grmNumber=$nextval['nextval'];
$kode_seq=str_pad((int)$grmNumber, 5, 0, STR_PAD_LEFT);

 $id_transaksi=$pilah_jenis_bank.$pilah_waktu.$pilah_cabang.$pilah_bank.$kode_seq;

 if($jenis==="uangsaku"){
//  $cek_param_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where unit_kerja='210' and flag_akun='Y';"));
    // $nomor_akun=$cek_param_akun['nomor_akun'];

    $data_akun_sementara=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' and flag_sementara='Y'"));
    $akun_sementara=$data_akun_sementara['nomor_akun'];

    $data_akun_bank=pg_fetch_array(pg_query($koneksi,"select * from param_akun where nomor_akun='$id_bank'"));
    $akun_bank=$data_akun_bank['nomor_akun'];

    $cek_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y'
     and unit_kerja='210'"));
     $id_akun=$cek_akun['id_akun'];

  
     $sqlpengajuan=pg_query($koneksi,"select * from pegawai_dinas a join pengajuan_perjalanan_dinas b on (a.id_pengajuan=b.id_pengajuan) 
     join unit_kerja c on (b.kota_tujuan=c.id_unit_kerja) where b.nomor_undangan='$nomor_undangan' ");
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
        //  $nomor_undangan=$datapengajuan['nomor_undangan'];
         $nirp=$datapengajuan['nirp'];
     
     
         // $total_credit=$trans_awal+$trans_akhir+$akomodasi+$uang_saku;
         $total_credit=$uang_saku;
     
       
     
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
                  debit,id_pegawai_dinas,nomor_undangan,id_transaksi,tanggal_realisasi,kepala_akun,id_akun)
         VALUES ( 'Biaya Perjalanan Dinas - Uang Saku ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$akun_sementara', '$waktu_kini', '$username',  
                   '$total_credit','$id_pegawai_dinas','$nomor_undangan','$id_transaksi','$tanggal_realisasi','$akun_bank','$id_akun');");
     
         $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
                  deskripsi, nomor_akun, waktu_input, user_input, 
                 credit, id_pegawai_dinas,nomor_undangan,id_transaksi,tanggal_realisasi,kepala_akun,id_akun)
         VALUES ( 'Biaya Perjalanan Dinas - Uang Saku ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$akun_bank', '$waktu_kini', '$username',  
                 '$total_credit', '$id_pegawai_dinas','$nomor_undangan','$id_transaksi','$tanggal_realisasi','$akun_bank','$id_akun');");
         }

    $update_jurnal=pg_query($koneksi,"UPDATE jurnal_dinas
   SET id_transaksi='$id_transaksi',tanggal_realisasi='$tanggal_realisasi',kepala_akun='$akun_bank' 
 WHERE nomor_undangan='$nomor_undangan' and id_akun='$id_akun';

");
    

}

elseif($jenis==="transportasi"){
    //  $cek_param_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where unit_kerja='210' and flag_akun='Y';"));
        // $nomor_akun=$cek_param_akun['nomor_akun'];
    
        $data_akun_sementara=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y' and flag_sementara='Y'"));
        $akun_sementara=$data_akun_sementara['nomor_akun'];
    
        $data_akun_bank=pg_fetch_array(pg_query($koneksi,"select * from param_akun where nomor_akun='$id_bank'"));
        $akun_bank=$data_akun_bank['nomor_akun'];
    
        $cek_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y'
         and unit_kerja='212'"));
         $id_akun=$cek_akun['id_akun'];
    
      
         $sqlpengajuan=pg_query($koneksi,"select * from pegawai_dinas a join pengajuan_perjalanan_dinas b on (a.id_pengajuan=b.id_pengajuan) 
         join unit_kerja c on (b.kota_tujuan=c.id_unit_kerja) where b.nomor_undangan='$nomor_undangan' ");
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
            //  $nomor_undangan=$datapengajuan['nomor_undangan'];
             $nirp=$datapengajuan['nirp'];
         
         
             // $total_credit=$trans_awal+$trans_akhir+$akomodasi+$uang_saku;
             $total_credit=$uang_saku;
         
           
         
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
                      debit,id_pegawai_dinas,nomor_undangan,id_transaksi,tanggal_realisasi,kepala_akun,id_akun)
             VALUES ( 'Biaya Perjalanan Dinas - Transportasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$akun_sementara', '$waktu_kini', '$username',  
                       '$total_credit','$id_pegawai_dinas','$nomor_undangan','$id_transaksi','$tanggal_realisasi','$akun_bank','$id_akun');");
         
             $inputcredit=pg_query($koneksi,"INSERT INTO jurnal_dinas(
                      deskripsi, nomor_akun, waktu_input, user_input, 
                     credit, id_pegawai_dinas,nomor_undangan,id_transaksi,tanggal_realisasi,kepala_akun,id_akun)
             VALUES ( 'Biaya Perjalanan Dinas - Transportasi ke $nama_kota,$waktu_berangkat sd $waktu_pulang,SPPD $nomor_undangan - $nama_pegawai', '$akun_bank', '$waktu_kini', '$username',  
                     '$total_credit', '$id_pegawai_dinas','$nomor_undangan','$id_transaksi','$tanggal_realisasi','$akun_bank','$id_akun');");
             }
    
        $update_jurnal=pg_query($koneksi,"UPDATE jurnal_dinas
       SET id_transaksi='$id_transaksi',tanggal_realisasi='$tanggal_realisasi',kepala_akun='$akun_bank' 
     WHERE nomor_undangan='$nomor_undangan' and id_akun='$id_akun';
    
    ");
        
    
    }
    


echo "<script>alert('succeed');window.history.go(-1);location.replace(true);</script>";

?>