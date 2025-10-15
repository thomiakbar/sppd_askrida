<?php
session_start();
include '../fungsi/koneksi.php';
 $nomor_undangan=strtoupper($_REQUEST['nomor_undangan']);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Slip Transportasi_".$nomor_undangan.".xls");

$cekpengajuan =pg_query($koneksi,"
select * FROM pengajuan_perjalanan_dinas a join unit_kerja b on (a.kota_tujuan=b.id_unit_kerja) where nomor_undangan='$nomor_undangan';");
$pengajuandata = pg_fetch_array($cekpengajuan);

$tanggal_sekarang=date("d/m/Y");
$kota_tujuan=substr($pengajuandata['deskripsi'], 14);
$id_pengajuan=$pengajuandata['id_pengajuan'];

$cekdetil=pg_fetch_array(pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan';"));

$tgl_dinas_awal =  date("d M", strtotime($cekdetil['tgl_dinas_awal']));
$tgl_dinas_akhir =  date("d M Y", strtotime($cekdetil['tgl_dinas_akhir']));


?>
<table></table>
<br>

<table>
  <tr>
    <th colspan="6" style="text-align:right;"><?php echo $tanggal_sekarang;?></th>
  </tr>

</table>
<br>
<br>
<br>
<br>

<table>
<?php 

$harga_trans_awal=0;
$harga_trans_akhir=0;

$pegawaiquery=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'");
while($datapegawai=pg_fetch_array($pegawaiquery)){
 
$harga_trans_awal=$harga_trans_awal+$datapegawai['harga_trans_awal'];
$harga_trans_akhir=$harga_trans_akhir+$datapegawai['harga_trans_akhir'];

 } 
 $total_uang=number_format(($harga_trans_awal+$harga_trans_akhir),0,',','.');
 
 ?>

  <tr>

    <td >8221.00.000</td>
    <td colspan="4">Biaya pemesanan tiket pesawat melalu Smailing Tours & Travel, <br>
      Sesuai dengan SPPD No. <?php echo $nomor_undangan;?> dengan invoice terlampir:
    </td>
    <td></td>
    <td>Rp. <?php echo $total_uang;?>,-</td>
  </tr>
  <tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
  <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
  <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
  <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
  <td></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td>Note: <br>Bank BCA - BEJ <br>a/n PT Smailing Tours & Travel Service <br> Rekening No : 4583.000.987</td>
  </tr>
  <tr>
    <td colspan="6"></td>
    <td>Rp. <?php echo $total_uang;?>,-</td>
  </tr>


</table>

<br>

<table>


 

</table>
<br>






          </div>


