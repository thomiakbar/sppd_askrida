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

$cek_akun=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_akun='Y'
and unit_kerja='212'"));
$id_akun=$cek_akun['id_akun'];
$uangsaku_akun=$cek_akun['nomor_akun'];


$cek_sementara=pg_fetch_array(pg_query($koneksi,"select * from param_akun where flag_sementara='Y'"));
$akun_sementara=$cek_sementara['nomor_akun'];

$buku_jurnal=pg_fetch_array(pg_query($koneksi,"select *,b.nomor_akun as no_akun,b.deskripsi as nama_akun
 from jurnal_dinas a join param_akun b 
on (a.kepala_akun=b.nomor_akun) where 
nomor_undangan='$nomor_undangan' and a.id_akun='$id_akun' 
and a.nomor_akun not in ('$akun_sementara','$uangsaku_akun')"));

$no_akun=$buku_jurnal['no_akun'];
$nama_akun=$buku_jurnal['nama_akun'];
$head_id_transaksi=$buku_jurnal['id_transaksi'];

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

@media print{@page {size: A4 landscape}}

    .table-kepala th, .table-kepala td {
            padding: 1px; /* Adds padding to each cell */
            text-align: center;
            border: 0px;
             /* Adds a border to each cell */
        }

        .ini-badan th {
            padding: 15px; /* Adds padding to each cell */
            text-align: center;
            border: 1px solid black; /* Adds a border to each cell */
            font-size: 15px;
            background-color: #8f8f8f;
            text-transform: uppercase;
        }

         .ini-badan td {
            padding: 15px; /* Adds padding to each cell */
            text-align: left;
            border: 1px solid black; /* Adds a border to each cell */
            font-size: 12px;
            border-top: none;
            border-bottom: none;
        }
  </style>
</head>
<body>
    <div class="wrapper">
    <section class="invoice">

    <table width="100%" class="table-kepala">
        
        <tr>
            <td >
     <b>BUKU : <?php echo $nama_akun;?></b>
            </td>
        </tr>
        <tr>
            <td >
       <!-- <b>TANGGAL : </b> -->
            </td>
        </tr>
        </table>

     
        <b><?php echo $no_akun; ?></b>
        <table width="100%"  class="ini-badan">
            <tr>
                <th width="5%">No</th>
                <th>Tanggal</th>
                <th>Transaksi</th>
                <th>akun</th>
                <th>uraian</th>
                <th>debit</th>
                <th>kredit</th>
                <th>saldo</th>
            </tr>

           
            <?php
                $sql_jurnal=pg_query($koneksi,"select * from jurnal_dinas where
                 nomor_undangan='$nomor_undangan' and id_akun='$id_akun' 
                 and nomor_akun not in ('$akun_sementara','$no_akun')
                 order by id_pegawai_dinas,nomor_akun desc");
                $no=1;
                $total_debit=0;
                $total_credit=0;
                 while($data_jurnal=pg_fetch_array($sql_jurnal)){
                    $id_transaksi=$data_jurnal['id_transaksi'];
                    $debit=$data_jurnal['debit'] ? $data_jurnal['debit'] : 0;
                    $credit=$data_jurnal['credit'] ? $data_jurnal['credit'] : 0;

                    $total_debit=$total_debit+$debit;
                    $total_credit=$total_credit+$credit;
                    echo "<tr>";
                    echo "<td>".$no."</td>";
                    echo "<td>".date("d/m/Y",strtotime($data_jurnal['waktu_input']))."</td>";
                    echo "<td>".$head_id_transaksi."</td>";
                    echo "<td>".$data_jurnal['nomor_akun']."</td>";
                    echo "<td>".$data_jurnal['deskripsi']."</td>";
                    echo "<td>".number_format($data_jurnal['debit'],0,',','.')."</td>";
                    echo "<td>".number_format($data_jurnal['credit'],0,',','.')."</td>";
                    if($id_transaksi==""){
                        echo "<td></td>";

                    }else{
                        echo "<td>0</td>";
                    }
                    echo "</tr>";



                   $no++; 
                   $head_id_transaksi="";    

                 }
            ?>

            <tr>
                <th colspan="5">SALDO</th>
                <th><?php echo number_format($total_debit,0,',','.'); ?></th>
                <th><?php echo number_format($total_credit,0,',','.'); ?></th>
                <th><?php echo number_format(($total_debit-$total_credit),0,',','.');?></th>
            </tr>

        </table>

    </section>
    </div>
<script>
    window.addEventListener("load",window.print());
</script>
</body>
</html>