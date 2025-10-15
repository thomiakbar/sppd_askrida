<?php
session_start();
include '../../fungsi/koneksi.php';
$nomor_undangan=strtoupper($_REQUEST['nomor_undangan']);

$cekpengajuan=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas a 
join unit_kerja b on (a.kota_tujuan=b.id_unit_kerja) where 
nomor_undangan='$nomor_undangan';");
$pengajuandata= pg_fetch_array($cekpengajuan);

$tanggal_sekarang=date("d/m/Y");
$kota_tujuan=substr($pengajuandata['deskripsi'],14);
$id_pengajuan=$pengajuandata['id_pengajuan'];
$tgl_setuju_umum=date("d/m/Y", strtotime($pengajuandata['tgl_setuju_umum']));


$cekdetil=pg_fetch_array(pg_query($koneksi,"select * from pegawai_dinas where 
id_pengajuan='$id_pengajuan'"));
$tgl_dinas_awal=date("d M", strtotime($cekdetil['tgl_dinas_awal']));
$tgl_dinas_akhir=date("d M Y", strtotime($cekdetil['tgl_dinas_akhir']));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
  <style>

/* @media print{@page {size: A4 landscape}} */

    .table-kepala th, .table-kepala td {
            padding: 20px; /* Adds padding to each cell */
            text-align: center;
            border: 0px;
             /* Adds a border to each cell */
        }

        .ini-badan th {
            padding: 20px; /* Adds padding to each cell */
            text-align: center;
            border: 1px solid black; /* Adds a border to each cell */
            font-size: 20px;
        }

         .ini-badan td {
            padding: 20px; /* Adds padding to each cell */
            text-align: left;
            border: 1px solid black; /* Adds a border to each cell */
            font-size: 20px;
        }
  </style>
</head>
<body>
    <div class="wrapper">
    <section class="invoice">

    <table width="100%" class="table-kepala">
        <tr>
          <td > 
           <img src="../../dist/img/logo_aba.png" width="150px">
         </td>
        </tr>
        <tr>
            <td >
        <h4><b>SLIP PENGELUARAN KAS</b></h4><br>Tanggal : <?php echo $tgl_setuju_umum; ?>
            </td>
        </tr>
        </table>

     

        <table width="100%"  class="ini-badan">
            <tr>
                <th width="15%">Nomor</th>
                <th>URAIAN</th>
                <th width="20%">Jumlah</th>
            </tr>

            <tr>
                <?php 
                $sql_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where unit_kerja='210';"));
                echo "<td>".$sql_akun['nomor_akun']."</td>";
                ?>
<td>Biaya Perjalan Dinas ke <?php echo $kota_tujuan;?> pada tanggal <?php echo $tgl_dinas_awal;?> s/d <?php echo $tgl_dinas_akhir;?> <br>
Sesuai dengan SPPD No. <?php echo $nomor_undangan;?> dengan perincian terlampir:<br>

<?php 

$totalpegawai=pg_num_rows(pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'"));
$sqltransport=pg_fetch_array(pg_query($koneksi,"select * from uang_transport"));
$uang_trans=$sqltransport['nominal_uang'];
$total_uang_trans=$totalpegawai*$uang_trans;

$pegawaiquery=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'");
$harga_trans_lokal=0;
$jumlah_lokal=0;
$jumlah_trans=[];

while($datapegawai=pg_fetch_array($pegawaiquery)){
  $nirp=$datapegawai['nirp'];
  $cekhcis=pg_fetch_array(pg_query($koneksi_json,"
  select master_pegawai.employee_id,master_pegawai.employee_id_temporary,nama_karyawan,param_organization.description as org_desc, param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah, rkap_id, master_pegawai.level_id 
  from master_pegawai
  left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
  left join param_organization on master_pegawai.organization_id=param_organization.organization_id
  where master_pegawai.employee_id='$nirp' "));
$nama_karyawan=$cekhcis['nama_karyawan'];

$translokal=$datapegawai['harga_trans_lokal'];
$harga_trans_lokal=$harga_trans_lokal+$translokal;
$jumlah_lokal=$jumlah_lokal+1;

$selisih=strtotime($datapegawai['tgl_dinas_akhir'])-strtotime($datapegawai['tgl_dinas_awal']);
 $tgl_selisih= ($selisih /60/60/24)+1;

 $uang_saku=$datapegawai['uang_saku'];
 $pembagi_uang=number_format(($uang_saku/$tgl_selisih),0,',','.');
 $total_uang=number_format($uang_saku,0,',','.');
 $jumlah_trans[]=$uang_saku;

?>
 '- Uang Saku <?php echo $nama_karyawan;?> Rp. <?php echo $pembagi_uang;?>,- x <?php echo $tgl_selisih;?> hari<br>
  

<?php } 

echo "'- Transport lokal untuk ".$jumlah_lokal." orang x Rp. ".number_format($translokal,0,',','.').",- <br>";

?>


                </td>
                
                <td>
                    <br>
                    <br>
            <?php 
            $total=0;
                foreach($jumlah_trans as $trans_pegawai){
                $total=$total+$trans_pegawai;
                    echo "Rp. ".number_format($trans_pegawai,0,',','.').",-<br>";
                
                }
                echo "Rp. ".number_format($harga_trans_lokal,0,',','.').",-";

                $total_all=$total+$harga_trans_lokal;
            ?>

                </td> 
            </tr>

            <tr>
                <td colspan="2" style="text-align: center;">TOTAL</td>
                <td>Rp. <?php echo number_format($total_all,0,',','.');?>,-</td>
            </tr>
        </table>

    </section>
    </div>
<script>
    window.addEventListener("load",window.print());
</script>
</body>
</html>