<?php
session_start();
include '../fungsi/koneksi.php';
 $nomor_undangan=strtoupper($_REQUEST['nomor_undangan']);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Slip Uang Saku_".$nomor_undangan.".xls");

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
    <th colspan="9" style="text-align:right;"><?php echo $tanggal_sekarang;?></th>
  </tr>

</table>
<br>
<br>
<br>
<br>

<table>
  <tr>

    <td >8221.00.000</td>
    <td colspan="7">Biaya Perjalan Dinas ke <?php echo $kota_tujuan;?> pada tanggal <?php echo $tgl_dinas_awal;?> s/d <?php echo $tgl_dinas_akhir;?> <br>
      Sesuai dengan SPPD No. <?php echo $nomor_undangan;?> dengan <br> perincian terlampir:
    </td>
  </tr>


</table>

<br>

<table>

<?php 

$totalpegawai=pg_num_rows(pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'"));
$sqltransport=pg_fetch_array(pg_query($koneksi,"select * from uang_transport"));
$uang_trans=$sqltransport['nominal_uang'];
$total_uang_trans=$totalpegawai*$uang_trans;

$pegawaiquery=pg_query($koneksi,"select * from pegawai_dinas where id_pengajuan='$id_pengajuan'");
while($datapegawai=pg_fetch_array($pegawaiquery)){
  $nirp=$datapegawai['nirp'];
  $cekhcis=pg_fetch_array(pg_query($koneksi_json,"
  select master_pegawai.employee_id,master_pegawai.employee_id_temporary,nama_karyawan,param_organization.description as org_desc, param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah, rkap_id, master_pegawai.level_id 
  from master_pegawai
  left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
  left join param_organization on master_pegawai.organization_id=param_organization.organization_id
  where master_pegawai.employee_id='$nirp' "));
$nama_karyawan=$cekhcis['nama_karyawan'];


$selisih=strtotime($datapegawai['tgl_dinas_akhir'])-strtotime($datapegawai['tgl_dinas_awal']);
 $tgl_selisih= ($selisih /60/60/24)+1;

 $uang_saku=$datapegawai['uang_saku'];
 $pembagi_uang=number_format(($uang_saku/$tgl_selisih),0,',','.');
 $total_uang=number_format($uang_saku,0,',','.');

?>
 <tr>
    <td></td>
    <td colspan="6">'- Uang Saku <?php echo $nama_karyawan;?> Rp. <?php echo $pembagi_uang;?>,- x <?php echo $tgl_selisih;?> hari</td>
    <td></td>
    <td>Rp. <?php echo $total_uang;?>,-</td>
  </tr>

<?php } ?>
 

    <tr>
      <td></td>
    <td colspan="6">'- Transport Lokal untuk <?php echo $totalpegawai;?> orang x Rp. <?php echo number_format($uang_trans,0,',','.');?>,-</td>
    <td></td>
    <td>Rp. <?php echo number_format($total_uang_trans,0,',','.');?>,-</td>
  </tr>
</table>
<br>






          </div>


