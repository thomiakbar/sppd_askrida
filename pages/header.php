  <?php
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SPPD | ASKRIDA</title>
  <link rel="icon" href="dist/img/logo_aba.png">


  <!-- BS Stepper -->
  <link rel="stylesheet" href="plugins/bs-stepper/css/bs-stepper.min.css">
  <!-- dropzonejs -->
  <link rel="stylesheet" href="plugins/dropzone/min/dropzone.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- calendar -->
  <link rel="stylesheet" type="text/css" href="style.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

 


  
  <!-- <div class="content-header">
      <div class="container-fluid justify-content-center">
            <h1 class="m-0 text-center"><b>SPPD<b></h1>
      </div>
  </div> -->


  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav">
      <li class="nav-item d-none d-sm-inline-block">
        <a href="home" class="nav-link">Beranda</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-danger navbar-badge"><?php echo notifikasi($unit_kerja_sppd,"tanda"); ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">Notifikasi</span>
          <div class="dropdown-divider"></div>
          <a href="daftar_notifikasi" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> <?php echo notifikasi($unit_kerja_sppd,"pesan");?>  
          </a>
          <div class="dropdown-divider"></div>
          <!-- <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a> -->
        </div>
      </li>

      <li class="nav-item">
        <a onclick="return confirm('Apa Anda yakin ingin Keluar ?');" class="nav-link" href="logout" role="button">Log Out
          <i class="fas fa-solid fa-arrow-right-from-bracket"></i>
        </a>
      </li>

    </ul>

    
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="dist/img/logo_aba.png" alt="Askrida Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SPPD | ASKRIDA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">
          <p style="color: white;"><?php echo $_SESSION['nama'];?></p>
          </a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->


          <li class="nav-item <?php echo $perj_dinas_head;?>">
            <a href="#" class="nav-link <?php echo $perj_dinas_menu;?>">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                PERJALANAN DINAS
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              
              <?php if($akses_sppd=="ok"){ ?>
              <li class="nav-item">
                <a href="unit_peng_dinas" class="nav-link <?php echo $peng_undangan_data;?>">
                  <p>Pengajuan Dinas</p>
                </a>
              </li>

              <?php } ?>
              <li class="nav-item">
                <a href="laporan_perjalanan" class="nav-link <?php echo $peng_perjalanan_data;?>">
                  <p>Laporan Pengajuan Dinas</p>
                </a>
              </li>

              <?php if($_SESSION['flag_cabang']=="Y"){ ?>
                <li class="nav-item">
                <a href="laporan_cabang" class="nav-link <?php echo $prj_dinas;?>">
                  <p>Laporan Penyesuaian Akomodasi Dinas</p>
                </a>
              </li>
             <?php  }
            ?>

                <?php if($_SESSION['unit_kerja_id']=="210"){ ?>
             
              <li class="nav-item">
                <a href="laporan_dinas" class="nav-link <?php echo $prj_dinas;?>">
                  <p>Persetujuan Anggaran</p>
                </a>
              </li>
            </ul>
          

        <?php } ?>


         <?php if($_SESSION['unit_kerja_id']=="212"){ ?>


        
              
             
              <li class="nav-item">
                <a href="laporan_umums" class="nav-link <?php echo $prj_dinas;?>">
                  <p>Penyesuaian Estimasi Anggaran Dinas</p>
                </a>
              </li>
            

        <?php } ?>

        <?php if(($_SESSION['unit_kerja_id']=="207")||($_SESSION['unit_kerja_id']=="210")||($_SESSION['unit_kerja_id']=="212")){ ?>


        
              
             
              <li class="nav-item">
                <a href="laporan_akun" class="nav-link <?php echo $prj_dinas;?>">
                  <p>Jurnal Kas Bank</p>
                </a>
              </li>
            

        <?php } ?>


         <?php if($_SESSION['unit_kerja_id']=="804"){ ?>


        
              
             
              <li class="nav-item">
                <a href="laporan_keu" class="nav-link <?php echo $prj_dinas;?>">
                  <p>Laporan Keuangan Dinas</p>
                </a>
              </li>
            

        <?php } ?>

              </li>
            </ul>
          

            

          

         
          <?php if(($_SESSION['unit_kerja_id']=="212")||($_SESSION['flag_cabang']=="Y")){ ?>


          <li class="nav-item ">
            <?php if($_SESSION['unit_kerja_id']=="212"){ ?>
            <a href="data_akomodasi" class="nav-link <?php echo $data_akomodasi_dinas;?>">

            <?php } else{
              ?>
              <a href="daftar_akomodasi&id_kota=<?php echo $_SESSION['unit_kerja_id']; ?>" class="nav-link <?php echo $data_akomodasi_dinas;?>">
              <?php
            } ?>
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                DATA AKOMODASI
              </p>
            </a>
          </li>

        <?php } ?>


        

        <?php if(($_SESSION['unit_kerja_id']=="212")){ ?>

          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->


          <li class="nav-item <?php echo $data_trans_head;?>">
            <a href="#" class="nav-link <?php echo $data_trans_menu;?>">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                DATA TRANSPORTASI
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              
              
              <li class="nav-item">
                <a href="data_transportasi" class="nav-link <?php echo $data_transportasi_dinas;?>">
                  <p>Daftar Transportasi</p>
                </a>
              </li>

              
              <li class="nav-item">
                <a href="data_jenis_trans" class="nav-link <?php echo $data_jenis_trans;?>">
                  <p>Daftar Jenis Transportasi</p>
                </a>
              </li>

               

              </li>
            </ul>

        <?php } ?>
        
        
      </nav>




      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <div class="content-wrapper">