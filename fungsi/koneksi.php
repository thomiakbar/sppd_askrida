<?php 


	$host = "localhost";
	$port = '5433';
	$user = "postgres";
	$pass = "postgres";
	$db = "sppd";



	

$koneksi = pg_connect("host=$host dbname=$db user=$user password=$pass");

	if(!$koneksi) {
		 throw new RuntimeException(' error: ' );
	} 


  	$coba='809';
    $host2 = '192.168.1.138';
		$port2 = '5432';
		$user2 = 'user_param_hris'; // ini adalah default super user di postgre
		$pass2 = 'J@sspr0d';
		$db2   = 'hris_askrida';
		$koneksi_json = pg_connect("host=$host2 port=$port2 dbname=$db2 user=$user2 password=$pass2");



		$host3 = "192.168.250.72";
		$db3 = "rkap_aba";
		$user3 = "rooot";
		$pass3 = "J@sspr0d";

		$koneksi_rkap=mysqli_connect($host3,$user3,$pass3,$db3);
		
		 $host4 = '192.168.250.52';
		$port4 = '5432';
		$user4 = 'postgres'; // ini adalah default super user di postgre
		$pass4 = 'postgres';
		$db4   = 'db_aba';
		$koneksi_core = pg_connect("host=$host4 port=$port4 dbname=$db4 user=$user4 password=$pass4");

?>