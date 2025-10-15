<?php


function total_jurnal(){
  global $koneksi;
  $cektotal=pg_query($koneksi,"select * from jurnal_dinas ");
  $total=pg_num_rows($cektotal);

  return $total;
}

function data_jurnal($tipe,$id){
  global $koneksi;
  $unit_kerja_sppd=$_SESSION['unit_kerja_id'];

  $dataundangan=pg_fetch_array(pg_query($koneksi,"SELECT id_jurnal, deskripsi, nomor_akun, waktu_input, user_input, coalesce(debit,0) as debit, 
        coalesce(credit,0) as credit,  id_pegawai_dinas, flag
  FROM jurnal_dinas order by id_jurnal DESC, id_jurnal limit 1 offset $id;"));

  if ($tipe=="nomor_akun") {
    return $dataundangan['nomor_akun'];
  }

  elseif ($tipe=="deskripsi") {
    return $dataundangan['deskripsi'];
  }

  elseif ($tipe=="debit") {
    return $dataundangan['debit'];
  }

  elseif ($tipe=="credit") {
    return $dataundangan['credit'];
  }  

  elseif ($tipe=="tanggal") {
    return $tanggal=gmdate('d-m-Y',strtotime($dataundangan['waktu_input']));
  }
  elseif ($tipe=="id_pengajuan") {
    $id_pegawai_dinas=$dataundangan['id_pegawai_dinas'];
    $datapengajuan=pg_fetch_array(pg_query($koneksi,"select * from pegawai_dinas where id_pegawai_dinas ='$id_pegawai_dinas'"));
    return $datapengajuan['id_pengajuan'];

  }  




}





?>