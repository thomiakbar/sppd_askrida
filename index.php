

<?php
// error_reporting(0);
include 'fungsi/koneksi.php';

$jenis=$_GET['jenis'] ?? "";



if ($jenis===''){
   include 'pages/login.php';
}
elseif ($jenis==='log_in') {
    include 'fungsi/login_json.php';
}
elseif ($jenis==='login') {
    include 'pages/login.php';
}

elseif ($jenis==='tes') {
    include 'pages/login_belakang.php';
}
elseif ($jenis==='log_in_belakang') {
    include 'fungsi/login.php';
}

elseif ($jenis==='logout') {
    include 'fungsi/logout.php';
}

else{

    session_start();


    $username_sppd=$_SESSION['username'];
    $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
    $akses_sppd=$_SESSION['akses'];
    $flag_kepala_unit=$_SESSION['flag_kepala_unit'];
    // $id_user=$_SESSION['id_user'];

//cek apakah sesuai status sudah login? kalau belum akan kembali ke form login
    if($_SESSION['status']!="done"){
        header("location:login");
    } 
///////////////////////////////////////




    if ($jenis==='home') {
        $home='active';
        include "fungsi/fungsi.php";

        include "pages/header.php";

        include 'pages/rumah.php';
    }
    

    elseif ($jenis==='unit_peng_dinas') {
        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $peng_undangan_data='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/unit_peng_dinas.php';
    }
    elseif ($jenis==='laporan_perjalanan') {
        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $peng_perjalanan_data='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/laporan_perjalanan.php';
    }

    elseif (substr($jenis,0,13)==='laporan_dinas') {
        $tipe_jenis=substr($jenis,13);

        // $prj_dinas_ok='menu-open';
        // $prj_dinas='active';

        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $prj_dinas='active';

        include "fungsi/fungsi_unit.php";
        include "pages/header.php";

        include 'pages/laporan_dinas.php';
    }

    elseif (substr($jenis,0,13)==='laporan_umums') {
        $tipe_jenis=substr($jenis,13);

        // $prj_dinas_ok='menu-open';
        // $prj_dinas='active';

        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $prj_dinas='active';

        include "fungsi/fungsi_unit.php";
        include "pages/header.php";

        include 'pages/laporan_dinas_umum.php';
    }

     elseif (substr($jenis,0,11)==='laporan_keu') {
        $tipe_jenis=substr($jenis,11);

        // $prj_dinas_ok='menu-open';
        // $prj_dinas='active';

        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $prj_dinas='active';

        include "fungsi/fungsi_unit.php";
        include "pages/header.php";

        include 'pages/laporan_dinas_keuangan.php';
    }

     elseif (substr($jenis,0,12)==='laporan_akun') {
        $tipe_jenis=substr($jenis,12);

        // $prj_dinas_ok='menu-open';
        // $prj_dinas='active';

        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $prj_dinas='active';

        include "fungsi/fungsi_unit.php";
        include "fungsi/fungsi_akun.php";
        include "pages/header.php";

        include 'pages/laporan_dinas_akuntansi.php';
    }

    elseif (substr($jenis,0,14)==='laporan_cabang') {
        $tipe_jenis=substr($jenis,14);

        // $prj_dinas_ok='menu-open';
        // $prj_dinas='active';

        $perj_dinas_head='menu-open';
        $perj_dinas_menu='active';
        $prj_dinas='active';

        include "fungsi/fungsi_unit.php";
        include "fungsi/fungsi_akun.php";
        include "pages/header.php";

        include 'pages/laporan_dinas_cabang.php';
    }

    elseif ($jenis==='data_akomodasi') {
        $data_akomodasi_dinas='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/data_akomodasi.php';
    }

    elseif ($jenis==='data_transportasi') {
        $data_trans_head='menu-open';
        $data_trans_menu='active';
        $data_transportasi_dinas='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/data_transportasi.php';
    }

    elseif ($jenis==='data_jenis_trans'){
        $data_trans_head='menu-open';
        $data_trans_menu='active';
        $data_jenis_trans='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/data_jenis_trans.php';
    }
    elseif($jenis==='daftar_jenis_trans'){
        $data_jenis_trans='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include "pages/daftar_jenis_trans.php";
    }

     elseif ($jenis==='edit_transportasi') {
        include "fungsi/fungsi.php";
        include "pages/header.php";

        include "pages/edit_transportasi.php";
    }


        elseif($jenis==='testimoni'){
        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'testimoni.php';
    }
    
    elseif(substr($jenis,0,14)==='edit_pengajuan'){
        $id_pengajuan=substr($jenis,14);
        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/edit_pengajuan.php';
    }

    elseif(substr($jenis,0,19)==='umum_edit_pengajuan'){
        $id_pengajuan=substr($jenis,19);

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/edit_pengajuan_umum.php';
    }

    elseif(substr($jenis,0,21)==='cabang_edit_pengajuan'){
        $id_pengajuan=substr($jenis,21);

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/edit_pengajuan_cabang.php';
    }


    elseif($jenis==='daftar_akomodasi'){
        $data_akomodasi_dinas='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include "pages/daftar_akomodasi.php";
    }

    elseif ($jenis==='edit_akomodasi') {
        include "fungsi/fungsi.php";
        include "pages/header.php";

        include "pages/edit_akomodasi.php";
    }

    elseif($jenis==='cek_transportasi'){
        $data_transportasi_dinas='active';

        include "fungsi/fungsi.php";
        include "pages/header.php";

        include 'pages/cek_transportasi.php';
    }

    elseif ($jenis==='daftar_notifikasi') {
        include "fungsi/fungsi.php";
        include "pages/header.php";

        include "pages/daftar_notifikasi.php";
    }


/////////////////// proses /////////////////////
    elseif($jenis==='input_undangan'){
        include 'fungsi/input_undangan.php';
    }

    elseif($jenis==='input_pengajuan'){
        include 'fungsi/input_pengajuan.php';
    }
    elseif($jenis==='input_pegawai_dinas'){
        include 'fungsi/input_pegawai_dinas.php';
    }

    elseif($jenis==='input_data_server'){
        include 'fungsi/input_data_server.php';
    }

    elseif($jenis==='input_akomodasi'){
        include 'fungsi/input_akomodasi.php';
    }
     elseif($jenis==='update_umum'){
        include 'fungsi/update_umum.php';
    }
    elseif($jenis==='cek_transportasi'){
        include 'fungsi/cek_transportasi.php';
    }
    elseif($jenis==='input_data_transportasi'){
        include 'fungsi/input_data_transportasi.php';
    }

    elseif($jenis==='upload_disposisi'){
        include 'fungsi/upload_disposisi.php';
    }




    else{
     include 'pages/404notfound.php';
 }


 include "pages/footer.php";

}

?>

