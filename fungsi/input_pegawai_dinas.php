<?php
$username=$_SESSION['username'];
    $unit_kerja=$_SESSION['unit_kerja_id'];

$waktu_kini=gmdate("Y-m-d");
$id_pengajuan=$_REQUEST['id_pengajuan'];
 $pegawai=$_REQUEST['pegawai'];
$akomodasi=$_REQUEST['akomodasi'];
// $detil_akomodasi=$_REQUEST['detil_akomodasi'];

$transportasi_awal=$_REQUEST['transportasi_awal'];
$transportasi_akhir=$_REQUEST['transportasi_akhir'];
$tgl_dinas_awal=$_REQUEST['tgl_dinas_awal'];
$tgl_dinas_akhir=$_REQUEST['tgl_dinas_akhir'];
$selisih=strtotime($tgl_dinas_akhir)-strtotime($tgl_dinas_awal);
 $tgl_selisih= ($selisih /60/60/24)+1;

$sqljabatan=pg_fetch_array(pg_query($koneksi_json,"select master_pegawai.level_id as id_jabatan from master_pegawai where  employee_id='$pegawai' or employee_id_temporary='$pegawai'"));

$id_jabatan=$sqljabatan['id_jabatan'];

$sqluangsaku=pg_fetch_array(pg_query($koneksi,"select * from uang_saku where id_jabatan='$id_jabatan'"));

$uang_saku=$sqluangsaku['nominal_uang']*$tgl_selisih;



$estimasi_trans_awal=str_replace(".", "", $_REQUEST['estimasi_trans_awal']);
$estimasi_trans_akhir=str_replace(".", "", $_REQUEST['estimasi_trans_akhir']);
$estimasi_akomodasi=$_REQUEST['estimasi_akomodasi'];

$pukul_dinas_awal=$_REQUEST['pukul_dinas_awal'];
$pukul_dinas_akhir=$_REQUEST['pukul_dinas_akhir'];



// echo $estimasi_harga=$_REQUEST['estimasi_harga'];
$keterangan=$_REQUEST['keterangan'];

$submit=$_REQUEST['submit'];

if ($submit==="simpan") {




   $sqlpg=pg_query($koneksi,"INSERT INTO pegawai_dinas(
              nirp, id_pengajuan, tgl_dinas_awal, 
            tgl_dinas_akhir, transportasi_awal,  transportasi_akhir, akomodasi, keterangan, id_user_input, terakhir_update, 
            unit_kerja_dinas,estimasi_trans_awal,estimasi_trans_akhir,pukul_dinas_awal,pukul_dinas_akhir,estimasi_akomodasi,id_jabatan,uang_saku,aktif,unit_kerja_pegawai)
    VALUES (  '$pegawai', '$id_pengajuan', '$tgl_dinas_awal', 
            '$tgl_dinas_akhir', '$transportasi_awal', '$transportasi_akhir', '$akomodasi', '$keterangan', '$username', '$waktu_kini', 
            '$unit_kerja','$estimasi_trans_awal','$estimasi_trans_akhir','$pukul_dinas_awal','$pukul_dinas_akhir','$estimasi_akomodasi','$id_jabatan','$uang_saku','Y','$unit_kerja');");

      // $cekdata=pg_fetch_array(pg_query($koneksi,"select * from pegawai_dinas a join daftar_akomodasi b on (a.akomodasi=b.id_akomodasi) where a.id_pengajuan='$id_pengajuan' order by bintang desc"));
      


}
elseif ($submit==="edit") {
   // code...
$id_pegawai_dinas=$_REQUEST['id_pegawai_dinas'];
$sqlpg=pg_query($koneksi,"update pegawai_dinas
   SET  tgl_dinas_awal='$tgl_dinas_awal', tgl_dinas_akhir='$tgl_dinas_akhir', transportasi_awal='$transportasi_awal', transportasi_akhir='$transportasi_akhir', 
       akomodasi='$akomodasi', keterangan='$keterangan', 
       id_user_input='$username', terakhir_update='$waktu_kini'
 WHERE id_pegawai_dinas='$id_pegawai_dinas'");
}




if ($sqlpg) {
   echo "<script>alert('succeed');window.history.go(-1);location.replace(true);</script>";

}else{
	echo "<script>alert('GAGAL');window.history.go(-1);location.replace(true);</script>";
}




?>