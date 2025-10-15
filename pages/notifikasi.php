<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SPPD | askrida</title>
  <link rel="icon" href="../dist/img/logo_aba.png">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <div class="image">
    <img class="card-img-top" src="../dist/img/photo1.png" alt="sppd_bgr" height="200" width="1000">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="home.html" class="nav-link">Beranda</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">2</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">2 Notifikasi</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 2 Permintaan Dinas Diterima
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>

    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="../dist/img/logo_aba.png" alt="Askrida Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SPPD | ASKRIDA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">PIC SPPD</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-header text-center">MENU PIC</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                PERJALANAN DINAS
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="umum/peng_perj_dinas.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Perjalanan Dinas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="umum/peng_biaya_realisasi.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Realisasi Perjalanan Dinas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="umum/ajukan_biaya.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Biaya Dinas</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <!-- <i class="nav-icon fas fa-hotel"></i> -->
              <p>
                DAFTAR AKOMODASI
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="umum/regis_akomodasi.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Registrasi Akomodasi</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="umum/data_akomodasi2.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Data Akomodasi</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
            <!--  <i class="nav-icon far fa-plus-square"></i> -->
              <p>
                NOTIFIKASI
              </p>
            </a>
          </li>
          
          <li class="nav-header text-center">MENU PENGGUNA</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                PERJALANAN DINAS
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="user/jadwal_perj_dinas.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Jadwal Perjalanan Dinas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="user/riwayat_perj_dinas.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Riwayat Perjalanan Dinas</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                UNDANGAN DINAS
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="user/undangan_masuk.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Undangan Masuk</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="user/undangan_keluar.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Undangan Keluar</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
            <!--  <i class="nav-icon far fa-plus-square"></i> -->
              <p>
                NOTIFIKASI
              </p>
            </a>
          </li>

          <li class="nav-header text-center">MENU KEUANGAN</li>
          <li class="nav-item">
            <a href="#" class="nav-link">
           <!-- <i class="nav-icon far fa-plane-up"></i> -->
              <p>
                PENGAJUAN BIAYA DINAS & REALISASI
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="keuangan/biaya_akomodasi_transport.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Biaya Akomodasi</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="keuangan/biaya_transport_berangkat.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Biaya Transportasi Keberangkatan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="keuangan/biaya_transport_pulang.html" class="nav-link">
               <!--   <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Biaya Transportasi Kepulangan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="keuangan/uang_saku.html" class="nav-link">
                <!--  <i class="far fa-circle nav-icon"></i> -->
                  <p>Pengajuan Uang Saku</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link active">
            <!--  <i class="nav-icon far fa-plus-square"></i> -->
              <p>
                NOTIFIKASI
              </p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <br>
     
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <br>
              <h3 class="text-center">Notifikasi</h3>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered" style="border-radius:5px;">
                  <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                  <tr>
                    <th></th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Detail</th>
                  </tr>
                  </thead>

                  <tbody style="text-align: left; font-size: 1em;">
                  <tr>
                    <td><i class="fas fa-bell" style="color:#DAA520"></i> </td>
                    <td>12-12-2023  15:30:00</td>
                    <td>Permohonan perjalanan dinas D-SDM1223097 telah disetujui oleh Divisi SDM</td>
                    <td><a href="#" class="nav-link">Lihat</a></td>
                  </tr>
                  <tr>
                    <td><i class="fas fa-bell" style="color:#DAA520"></i> </td>
                    <td>D-SDM1223097</td>
                    <td>05XXXXXXXX / Dwityo Adi Nugroho</td>
                    <td><a href="#" class="nav-link">Lihat</a></td>
                  </tr>
                  
                  
                 
                  </tbody>
                  
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2023 <a href="#">SPPD Askrida</a>.</strong>
    All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

</div>
<!-- ./wrapper -->




<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../plugins/jszip/jszip.min.js"></script>
<script src="../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      //"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>
