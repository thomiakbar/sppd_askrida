<?php

include 'koneksi.php';

 $id=$_POST['id_rakyat'];

$sqlpg =pg_query($koneksi_json,"
                  select master_pegawai.employee_id,master_pegawai.employee_id_temporary,nama_karyawan,param_organization.description as org_desc,param_unit_kerja.description as unit_desc, param_organization.flag_kepala_unit as betul, kode_daerah, rkap_id, master_pegawai.level_id 
                  from master_pegawai
                  left join param_unit_kerja on master_pegawai.unit_kerja_id=param_unit_kerja.unit_kerja_id
                  left join param_organization on master_pegawai.organization_id=param_organization.organization_id
                  where  employee_id= '$id' or employee_id_temporary='$id'


      ");
$cek = pg_fetch_array($sqlpg);


$output['namakaryawan']=$cek['nama_karyawan'];
$output['unit_deskripsi']=$cek['unit_desc'];

echo json_encode($output);


?>