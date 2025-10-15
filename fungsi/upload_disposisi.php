<?php
    $unit_kerja=$_SESSION['unit_kerja_id'];
    $id_pengajuan=$_REQUEST['id_pengajuan'];




if (empty($_FILES['file'])) {
    // exit();
}
$temp = $_FILES['file']['tmp_name'];
$filename = round(microtime(true)).'-'. $_FILES['file']['name'];  
move_uploaded_file($temp,'file-uploads/'.$filename);



 $sqlpg=pg_query($koneksi,"UPDATE unit_terundang
   SET  tolak_sdm='N', file_disposisi='$filename'
 WHERE id_pengajuan='$id_pengajuan' and id_unit_kerja='$unit_kerja';
;");



if ($sqlpg) {
 echo "<script>alert('BERHASIL!');window.history.go(-1);location.replace(true);</script>";

}else{
	echo "<script>alert('GAGAL');</script>";
}




?>