<?php 
  session_start();
  $username = $_REQUEST['username'];
  // $password = MD5($_REQUEST['password']);
    
    $sql= "SELECT * FROM user_sppd where username_sppd='$username'";
    $res = pg_query($koneksi,$sql);
    if(pg_num_rows($res)===1) { //jika username dan userpass benar
        $data = pg_fetch_array($res); // ambil data user dari database
        $unit_kerja_id=$data['unit_kerja_id'];

        $data_unit=pg_fetch_array(pg_query($koneksi,"select * from unit_kerja where id_unit_kerja='$unit_kerja_id'"));

        $_SESSION['flag_cabang']=$data_unit['kota'];  

        // $_SESSION['id_user']=$data['id_user_sppd'];
        $_SESSION['username'] = $data['username_sppd']; 
        $_SESSION['nama'] = $data['nama']; 
        $_SESSION['unit_kerja_id'] = $data['unit_kerja_id'];
        $_SESSION['sudahlogin'] = true; //variabel status sudah login
        $_SESSION['status'] = "done"; //variabel status sudah login
        $_SESSION['cek_pj_akomodasi'] = $data_unit['id_pj_akomodasi'];

        $_SESSION['flag_kepala_unit'] = $data['kepala_unit']; //variabel status sudah login
        if ($data['role']==1) {
            
        $_SESSION['akses'] = "ok"; //variabel status sudah login
        }else{
        $_SESSION['akses'] = "no"; //variabel status sudah login

        }



    ?>
 <script>  
       window.location.href="home";
   
  </script> 

 <?php
    }
    else {
      
         echo "<script>alert('Username atau Password Salah!!');javascript: history.go(-1)</script>";
    }
?>