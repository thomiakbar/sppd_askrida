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
                $sql_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where unit_kerja='212';"));
                $id_akun=$sql_akun['id_akun'];
                $nomor_akun=$sql_akun['nomor_akun'];
                $total_trans=pg_fetch_array(pg_query($koneksi,"select sum(debit) as debit from jurnal_dinas where
                 nomor_undangan='$nomor_undangan' and id_akun='$id_akun' 
                 and nomor_akun ='$nomor_akun'"));
                
                
                echo "<td>".$sql_akun['nomor_akun']."</td>";
                ?>
<td>Biaya pemesanan tiket pesawat melalu Smailing Tours & Travel, <br>
Sesuai dengan SPPD No. <?php echo $nomor_undangan;?> dengan invoice terlampir:<br>

                </td>
                
                <td>
                    <br>
                   Rp. <?php echo number_format($total_trans['debit'],0,',','.'); ?>,-
                </td> 
            </tr>

            <tr>
                <td colspan="2" style="text-align: center;">TOTAL</td>
                <td> Rp. <?php echo number_format($total_trans['debit'],0,',','.'); ?>,-</td>
            </tr>
        </table>

    </section>
    </div>
<script>
    window.addEventListener("load",window.print());
</script>
</body>
</html>