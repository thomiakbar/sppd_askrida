<?php

$waktu_kini=gmdate("Y-m-d");


$tipe_aksi=$_REQUEST['tipe_aksi'];
echo $id_pegawai_dinas=$_REQUEST['id_pegawai_dinas'];
$tombol_submit=$_REQUEST['submit'];

$cek_pengajuan=pg_query($koneksi,"select id_pengajuan, id_pegawai_dinas FROM pegawai_dinas where id_pegawai_dinas='$id_pegawai_dinas';");
$cek=pg_fetch_array($cek_pengajuan);

$id_pengajuan=$cek['id_pengajuan'];

 if($tipe_aksi=="transportasi"){

    $detil_trans_awal=$_REQUEST['detil_keberangkatan'];
 $harga_trans_awal=str_replace(".", "",$_REQUEST['harga_keberangkatan']);
 $detil_trans_akhir=$_REQUEST['detil_kepulangan'];
 $harga_trans_akhir=str_replace(".", "",$_REQUEST['harga_kepulangan']);

if ($tombol_submit==="semua") {
   $sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET  harga_trans_awal='$harga_trans_awal', harga_trans_akhir='$harga_trans_akhir',detil_trans_awal='$detil_trans_awal', detil_trans_akhir='$detil_trans_akhir' 
 WHERE id_pengajuan='$id_pengajuan';
");
}elseif ($tombol_submit==="satu") {
$sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET  harga_trans_awal='$harga_trans_awal', harga_trans_akhir='$harga_trans_akhir',detil_trans_awal='$detil_trans_awal', detil_trans_akhir='$detil_trans_akhir'
 WHERE id_pegawai_dinas='$id_pegawai_dinas';
");
}



 }

 elseif($tipe_aksi=="akomodasi"){
 $pj_akomodasi=$_REQUEST['id_pj_akomodasi'];
   if (isset($_REQUEST['id_akomodasi'])) {
       $id_akomodasi=$_REQUEST['id_akomodasi'];
 $harga_akomodasi=str_replace(".", "",$_REQUEST['harga_akomodasi']);

 $temp = $_FILES['file']['tmp_name'];
 $filename = round(microtime(true)).'-'. $_FILES['file']['name'];  
 move_uploaded_file($temp,'file-uploads/'.$filename);

if ($tombol_submit==="semua") {


 $sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET   harga_akomodasi='$harga_akomodasi', fix_akomodasi='$id_akomodasi', bukti_bayar_akomodasi= '$filename' 
 WHERE id_pengajuan='$id_pengajuan';
");

 $sqledit2=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET id_pj_akomodasi='$pj_akomodasi'
 WHERE id_pengajuan='$id_pengajuan';
");
}
elseif ($tombol_submit==="satu") {
 $sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET   harga_akomodasi='$harga_akomodasi', fix_akomodasi='$id_akomodasi', bukti_bayar_akomodasi= '$filename' 
 WHERE id_pegawai_dinas='$id_pegawai_dinas';
");

 $sqledit2=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET id_pj_akomodasi='$pj_akomodasi'
 WHERE id_pengajuan='$id_pengajuan';
");

}
   }else{
      if ($tombol_submit==="semua") {
 $sqledit2=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET id_pj_akomodasi='$pj_akomodasi'
 WHERE id_pengajuan='$id_pengajuan';
");
}
elseif ($tombol_submit==="satu") {

 $sqledit2=pg_query($koneksi,"UPDATE pengajuan_perjalanan_dinas
   SET id_pj_akomodasi='$pj_akomodasi'
 WHERE id_pengajuan='$id_pengajuan';
");
}
   }






 }

 elseif($tipe_aksi=="tiket"){
    $temp = $_FILES['tiket_keberangkatan']['tmp_name'];
$tiket_awal = round(microtime(true)).'-'. $_FILES['tiket_keberangkatan']['name'];  
move_uploaded_file($temp,'file-uploads/'.$tiket_awal);


$temp2 = $_FILES['tiket_kepulangan']['tmp_name'];
$tiket_akhir = round(microtime(true)).'-'. $_FILES['tiket_kepulangan']['name'];  
move_uploaded_file($temp2,'file-uploads/'.$tiket_akhir);


if ($tombol_submit==="semua") {
$sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET  tiket_awal='$tiket_awal', tiket_akhir='$tiket_akhir' 
 WHERE id_pengajuan='$id_pengajuan';
");


}

elseif ($tombol_submit==="satu") {
$sqledit=pg_query($koneksi,"UPDATE pegawai_dinas
   SET  tiket_awal='$tiket_awal', tiket_akhir='$tiket_akhir' 
 WHERE id_pegawai_dinas='$id_pegawai_dinas';
");
}



 }


 







if (($sqledit)||($sqledit2)) {
    echo "<script>alert('BERHASIL!');window.history.go(-1);location.replace(true);</script>";
    
}else{
    echo "<script>alert('gagal');window.history.go(-1);location.replace(true);</script>";
}


?>