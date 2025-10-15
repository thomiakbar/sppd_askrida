<?php
session_start();
  $username = $_REQUEST['username'];
  $userpass = $_REQUEST['password'];

function sendRequest($data,$url)
{ 
    $opts = array('http' =>
      array(
          'method'  => 'POST',
          'header'  => "Content-type: application/json",
            "userId: admin",
            "password: 123",
                       //"X-Requested-With: XMLHttpRequest \r\n".
                       //"curl/7.9.8 (i686-pc-linux-gnu) libcurl 7.9.8 (OpenSSL 0.9.6b) (ipv6 enabled)\r\n",
          'content' => $data,
          'ignore_errors' => true,
          'timeout' =>  10,
      )
    );
    $context  = stream_context_create($opts);
    return file_get_contents($url, false, $context);
}


// 1.- add your json
$data = '{"user_id":"'.$username.'","password":"'.$userpass.'"}';
    


// 2.- add api endpoint
$url= "http://192.168.1.138/WsHcis/rest/hcis_login/login"; 
// $url= "https://192.168.250.83/WsHcis/rest/hcis_login/login"; 

// 3.- fire
$result = sendRequest($data,$url);

$resultJson = json_decode($result,true);
// 4.- dump result


$unit_kerja_id=$resultJson['unit_kerja_id'];

if($resultJson['success']=='1')
{


  $_SESSION['unit_kerja_id'] = $resultJson['unit_kerja_id']; 
  $_SESSION['nama'] = $resultJson['nama_karyawan']; 
  $_SESSION['flag_kepala_unit'] = $resultJson['flag_kepala_unit']; 
  $_SESSION['username'] = $username; 
  $_SESSION['status'] = "done";

  $unitkerja=$resultJson['unit_kerja_id']; 

  $data_unit=pg_fetch_array(pg_query($koneksi,"select * from unit_kerja where id_unit_kerja='$unitkerja'"));
  $_SESSION['flag_cabang']=$data_unit['kota']; 

  $sqlakses=pg_query($koneksi,"select * from user_sppd where username_sppd='$username'");
  $aksesdata=pg_fetch_array($sqlakses);



if ($aksesdata) {
  $_SESSION['akses'] = "ok";  
}
else{
  $_SESSION['akses'] = "no";  

}

   
  ?>
  <script>  
       window.location.href="home";
   
  </script> 
<?php 
}
 

else

{

   ?>

  <script>  

alert("Username atau Password Salah!!");

window.location.href="login";
  
   
  </script> 

<?php
}
 

?>