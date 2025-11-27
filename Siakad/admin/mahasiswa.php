<?php
require_once "../config.php";
$data = $db->query("SELECT * FROM mahasiswa");
?>


<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard Mahasiswa</h3>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard Mahasiswa</li>
          </ol>
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-12">
          <!--begin::Card-->
          <div class="card">
            <!--begin::Card Header-->
            <div class="card-header">
              Data Mahasiswa
              <!--end::Card Title-->
              <!--begin::Card Toolbar-->
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
              </div>
              <!--end::Card Toolbar-->
            </div>
            <!--end::Card Header-->
            <!--begin::Card Body-->
            <div class="card-body">
              <a class="btn btn-primary" href="./?p=tambah">Tambah Mahasiswa</a></>
              <!--begin::Row-->
              <div class="row">
                <!--begin::Col-->
                <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th>NO</th>
                      <th>NIM</th>
                      <th>Nama Mahasiswa</th>
                      <th>Jenis Kelamin</th>
                      
                      <th>Prodi</th>
                      <th>Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    foreach ($data as $d) {
                      $nomor++;
                      if ($d['Prodi'] == 1) {
                        $prodi = "Informatika";
                      } elseif ($d['Prodi'] == 2) {
                        $prodi = "Arsitektur";
                      } else {
                        $prodi = "Prodi Tidak Diketahui";
                      }
                      switch ($d['prodi']) {
                        case '1':
                            $prodi = 'Informatika';
                            break;
                        case '2':
                            $prodi = 'Pasty Art';
                            break;
                        case '3':
                              $prodi = 'Culinary Art';
                            break;
                        default:
                            $prodi = 'Tidak diketahui';
                            break;
                        }

                      echo "<tr><td>$nomor</td><td>$d[NIM]</td><td>$d[Nama]</td><td>$d[Gender]</td><td>$prodi</td>
                        <td><a href='#' class='btn btn-xs btn-info'>Detail</a><a href='./?p=editmahasiswa' class='btn btn-xs btn-warning'>Edit</a>
                        <a href='#' class='btn btn-xs btn-danger'>Hapus</a></td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
                <!--end::Col-->
                <!--begin::Col-->
 
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-md-6">
                  <div id="sidebar-color-code" class="w-100"></div>
                </div>
                <!--end::Col-->
              </div>
              <!--end::Row-->
            </div>
            <!--end::Card Body-->
            <!--begin::Card Footer-->

            <!--end::Card Footer-->
          </div>
          <!--end::Card-->
          <!--end::Card-->
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>