<?php


function total_undangan_dinas_cabang($jenis){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];
if ($jenis=="") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas  where flag_umum='Y' and flag_sdm='Y' and kota_tujuan='$unit_kerja_sppd' and aktif='Y';
    ");
}elseif ($jenis=="belum") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where flag_umum='Y' and flag_sdm='Y' and kota_tujuan='$unit_kerja_sppd' and selesai='N' and aktif='Y';
    ");
}elseif ($jenis=="sudah") {
  $cektotal=pg_query($koneksi,"select * from pengajuan_perjalanan_dinas where flag_umum='Y' and flag_sdm='Y' and kota_tujuan='$unit_kerja_sppd' and selesai='Y' and aktif='Y';
    ");
}
  
  $total=pg_num_rows($cektotal);

  return $total;
}

?>