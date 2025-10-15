<?php
?>

<!-- Content Wrapper. Contains page content -->
<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Registrasi Akomodasi</h1>
      </div>
      <!-- <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">DataTables</li>
        </ol>
      </div> -->
    </div>
  </div><!-- /.container-fluid -->
</section>

<!---- Main Content ---->
    <section class="content">
      <br>
      <div class="container-fluid">
            <div class="card card-default">
              <br>
              <h3 class="text-center">Form Registrasi Akomodasi</h3>
              <!-- /.card-header -->
            <div class="card-body">
              <br>
            <form method="post" action="regis_akomodasi">
            <div class="row">
              <div class="col-md-6">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Kota</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option>Aceh</option>
                    <option>Ambon</option>
                    <option>Bandung</option>
                    <option>Bandar Lampung</option>
                    <option>Bangka Belitung</option>
                    <option>Banjarmasin</option>
                    <option>Denpasar</option>
                  </select>
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Alamat</label>
                  <textarea rows="3" class="form-control"></textarea>
                </div>
                <!-- /.form-group -->

                <div class="form-group">
                  <label>Nama Akomodasi/Hotel</label>
                  <input type="text" class="form-control">
                </div>
                <!-- /.form-group -->
                <div class="form-group">
                  <label>Bintang Hotel</label>
                  <select class="form-control select2" required style="width: 100%;">
                    <option selected="selected">-- Select --</option>
                    <option value="melati">Melati</option>
                    <option value="1">Bintang 1</option>
                    <option value="2">Bintang 2</option>
                    <option value="3">Bintang 3</option>
                    <option value="4">Bintang 4</option>
                    <option value="5">Bintang 5</option>
                  </select>
                </div>
                <!-- /.form-group -->
                </div>

                <div class="col-md-10">
                <div class="form-group">
                  <label for="exampleInputFile">Unggah Foto Akomodasi / Hotel</label>
                    <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                    <div class="input-group-append">
                      <span class="input-group-text">Upload</span>
                    </div>
                  </div>
                </div>
                <!-- /.form-group -->
                </div>
              

            </div>
            <!-- /.col -->
          <!-- /.col -->
              <div class="col-md-6">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Tipe Kamar</label>
                    <input type="text" class="form-control">
                </div>
                <!-- /.form-group -->

                <div class="form-group">
                  <label>Harga Kamar</label>
                  <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Rp. </span>
                  </div>
                    <input type="text" class="form-control" placeholder="ex: 600.000">
                  </div>
                </div>
                <!-- /.form-group -->
                

                <div class="row">
                  <button type="submit" class="btn btn-sm btn-warning">Tambah Data</button>
                </div>
              </div>
              <br>

              <div class="col-md-10">
              <div class="row">
                <table id="example1" class="table table-bordered">
                  <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                  <tr>
                    <th>No</th>
                    <th>Tipe Kamar Akomodasi</th>
                    <th>Harga Per/Malam</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>

                  <tbody style="text-align:left; font-size: 1em;">
                    <tr>
                      <td>1.</td>
                      <td>Deluxe Twin</td>
                      <td>Rp 900.000,-</td>
                      <td class="text-center">
                      <div>
                        <a class="btn bg-warning">
                          <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                        </a>
                        <a class="btn bg-danger">
                          <i class="fas fa-trash" style="font-size:1em;"></i>
                        </a>
                      </div>
                      </td>   
                    </tr>
                    <tr>
                      <td>2.</td>
                      <td>Grand Deluxe Twin</td>
                      <td>Rp 1.155.000,-</td>
                      <td class="text-center">
                      <div>
                        <a class="btn bg-warning">
                          <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                        </a>
                        <a class="btn bg-danger">
                          <i class="fas fa-trash" style="font-size:1em;"></i>
                        </a>
                      </div>
                      </td>   
                    </tr>
                    <tr>
                      <td>3.</td>
                      <td>Executive</td>
                      <td>Rp 1.655.000,-</td>
                      <td class="text-center">
                      <div>
                        <a class="btn bg-warning">
                          <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                        </a>
                        <a class="btn bg-danger">
                          <i class="fas fa-trash" style="font-size:1em;"></i>
                        </a>
                      </div>
                      </td>   
                    </tr>
                    
                  </tbody>
                </table>
              </div>
              </div>

              </div>
             
              
                <button type="submit" class="btn btn-success float-right">Simpan Data</button>
            </div>
            <!-- /.row -->
            <br>
            <br>
            <br>

            <div class="row">
                <table id="example1" class="table table-bordered" style="border-radius:5px;">
                  <thead class="text-center" style="background-color: #1E90FF; color: #FFFFFF; font-size: 1em;">
                  <tr>
                    <th>No</th>
                    <th>Nama Akomodasi/Hotel</th>
                    <th>Bintang Hotel</th>
                    <th>Alamat Akomodasi/Hotel</th>
                    <th>Tipe Kamar</th>
                    <th>Harga per/Malam</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>

                  <tbody style="text-align:left; font-size: 1em;">
                  <tr>
                    <td >1.</td>
                    <td rowspan="3">HARRIS Hotel Sentraland</td>
                    <td rowspan="3"><i class="fas fa-star" style="color: #FFD700;"></i><i class="fas fa-star" style="color: #FFD700;"></i><i class="fas fa-star" style="color: #FFD700;"></i><i class="fas fa-star" style="color: #FFD700;"></i></td>
                    <td rowspan="3">Ki Mangunsarkoro St. Number. 36 Semarang, Simpang Lima</td>
                    <td>Delux Twin</td>
                    <td>Rp 900.000,-</td>
                    <td class="text-center">
                      <div>
                      <a class="btn bg-warning">
                        <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                      </a>
                      <a class="btn bg-danger">
                        <i class="fas fa-trash" style="font-size:1em;"></i>
                      </a>
                      </div>
                    </td>   
                  </tr>
                  <tr>
                    <td>2.</td>
                    <td>Grand Deluxe Twin</td>
                    <td>Rp 1.155.000,-</td>
                    <td class="text-center">
                      <div>
                      <a class="btn bg-warning">
                        <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                      </a>
                      <a class="btn bg-danger">
                        <i class="fas fa-trash" style="font-size:1em;"></i>
                      </a>
                      </div>
                    </td>   
                  </tr>
                  <tr>
                    <td>3.</td>
                    <td>Executive</td>
                    <td>Rp 1.655.000,-</td>
                    <td class="text-center">
                      <div>
                      <a class="btn bg-warning">
                        <i class="fas fa-edit" style="font-size:1em; color: white;"></i>
                      </a>
                      <a class="btn bg-danger">
                        <i class="fas fa-trash" style="font-size:1em;"></i>
                      </a>
                      </div>
                    </td>   
                  </tr>
                  
                  </tbody>
                </table>
              </div>
                
            
              </form>

              </div> <!-- Card-body End -->

              <div class="card-footer">
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-paper-plane"></i>  KIRIM</button>
            </div>
              
            </div>
            
         
          </div>

    </section> 