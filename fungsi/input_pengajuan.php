<?php
$username=$_SESSION['username'];
    $unit_kerja=$_SESSION['unit_kerja_id'];

//echo "<br>".
$waktu_kini=gmdate("Y-m-d h:i:s");
$unit_terundang = $_POST['pilihanku'];
if (empty($unit_terundang)) {
    $undangan_cek="N";
}else{
    $undangan_cek="Y";
}

$id_jenis_perj=$_REQUEST['id_jenis_perj'];
$id_tujuan_perj_dinas=$_REQUEST['id_tujuan_perj_dinas'];
$id_kota=$_REQUEST['id_kota'];
$pic_cabang=$_REQUEST['pic_cabang'];
$detil_tujuan=$_REQUEST['detil_tujuan'];

// $tgl_dinas=$_REQUEST['tgl_dinas'];
$agenda=$_REQUEST['agenda'];

$submit=$_REQUEST['submit'];

if ($submit==="simpan") {

    $inisialdata=pg_fetch_array(pg_query($koneksi,"select * from unit_kerja where id_unit_kerja='$unit_kerja'"));
    $inisial=$inisialdata['inisial'];


    $nextval=pg_fetch_array(pg_query($koneksi,"SELECT nextval('nomor_tanpa_undangan')"));
    $grmNumber=$nextval['nextval'];
    $nomor_undangan=$inisial.date('dmy').str_pad((int)$grmNumber, 4, 0, STR_PAD_LEFT);


if (empty($_FILES['file'])) {
    // exit();
}
$temp = $_FILES['file']['tmp_name'];
$filename = round(microtime(true)).'-'. $_FILES['file']['name'];  
move_uploaded_file($temp,'file-uploads/'.$filename);
// $simpanxxx=pg_query($koneksi,"insert into dokumen(nama_dokumen,unit_kerja_pemilik,active_flag) VALUES ('$filename','".$_SESSION['unit_kerja_id']."','Y')"); 
// $cekfile=pg_query($koneksi,"select * from dokumen order by id_dokumen DESC");
// $cek=pg_fetch_array($cekfile);

// $id_file=$cek["id_dokumen"];

$sqlpg=pg_query($koneksi,"insert INTO pengajuan_perjalanan_dinas(
    nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
    kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
    tanggal_input, id_user_input, undangan_cek, dokumen,unit_pengundang,status,aktif,pic_cabang)
    VALUES ( '$nomor_undangan', '$id_jenis_perj', '$id_tujuan_perj_dinas', 
    '$id_kota', '$detil_tujuan', null, null, '$agenda', 
    '$waktu_kini', '$username', '$undangan_cek', '$filename','$unit_kerja','pengajuan','Y','$pic_cabang');");



$sqlcek=pg_query($koneksi,"select id_pengajuan, nomor_undangan, id_jenis_perj_dinas, id_tujuan_perj_dinas, 
 kota_tujuan, detil_tujuan, tgl_dinas_awal, tgl_dinas_akhir, agenda_dinas, 
 tanggal_input, id_user_input, undangan_cek
 FROM pengajuan_perjalanan_dinas order by id_pengajuan DESC;
 ");

$datacek=pg_fetch_array($sqlcek);

$id_pengajuan=$datacek['id_pengajuan'];




foreach($unit_terundang as $value) {



 $sqlpg2=pg_query($koneksi,"insert INTO unit_terundang(id_unit_kerja,id_pengajuan,setuju_unit,aktif)
   VALUES ('$value','$id_pengajuan','N','Y');");


///////////////////////////insert notifikasi
 $sqlnotif=pg_query($koneksi,"insert into notifikasi( pesan,  id_unit_kerja, flag, id_pengajuan,waktu_input)
    VALUES ( 'Ada undangan masuk dengan nomor : $nomor_undangan',  '$value', 'Y', '$id_pengajuan','$waktu_kini');
");

  $sqlnotifhcis=pg_query($koneksi_json,"INSERT INTO notification(
            description, user_accept,  link, 
            create_date, create_who, read_flag)
    VALUES ( 'undangan dinas masuk dengan nomor : $nomor_undangan', '', '', 
            '$waktu_kini', '', '0');
");

}

 $sqlpg3=pg_query($koneksi,"insert INTO unit_terundang(id_unit_kerja,id_pengajuan,setuju_unit,aktif)
   VALUES ('$unit_kerja','$id_pengajuan','N','Y');");


///////////////////////////insert notifikasi
// $sqlnotif2=pg_query($koneksi,"insert into notifikasi( pesan, id_unit_kerja, flag, id_pengajuan,waktu_input)
//     VALUES ( 'Ada undangan masuk dengan nomor : $nomor_undangan', '$unit_kerja', 'Y', '$id_pengajuan','$waktu_kini');
// ");


}


elseif ($submit==="edit") {
echo "edit berhasil";
    }


if ($sqlpg) {
 echo "<script>alert('BERHASIL!');window.history.go(-1);location.replace(true);</script>";

}else{
	echo "<script>alert('GAGAL');</script>";
}




?>