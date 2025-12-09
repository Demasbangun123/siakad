<?php
require_once ("../config.php");
$keyword = $_POST['keyword'] ?? '';
$category = $_POST['category'] ?? '';
$sql = "select * from mhs";
$pesan = "";

if (isset($_POST["tombol-cari"])) {
  if (!empty($keyword) and !empty($category)) {

    if ($category == "prodi") {
      if ($keyword == "INF") {
        $prodi = 1;
      } elseif ($keyword == "ARS") {
        $prodi = 2;
      } elseif ($keyword == "ILK") {
        $prodi = 3;
      } else{
        $prodi = "prodi tidak diketahui";
      }
      $sql = "select * from mhs where $category like '%$prodi%'";
    } else {
      $sql = "select * from mhs where $category like '%$keyword%'";
    }
  }
}

$data = $db->query($sql);
$jumlah_data = $data->num_rows;

if (($_POST["tombol-cari"]) && !empty($keyword)) {
  if ($jumlah_data > 0) {
    $pesan = "<p style='color:green;margin-top:8px;'>✅ Data dengan kata kunci <b>$keyword</b> ditemukan di kategori <b>$category</b></p>";
  } else {
    $pesan = "<p style='color:red;margin-top:8px;'>❌ Data dengan kata kunci <b>$keyword</b> tidak ditemukan di kategori <b>$category</b>.</p>";
  }
}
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
                    <div class="card mt-4">
                        <!--begin::Card Header-->
                        <div class="card-header">
                            <!--begin::Card Title-->
                            <h3 class="card-title">Mahasiswa</h3>
                            <!--end::Card Title-->
                            <!--begin::Card Toolbar-->
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    title="Remove"> 
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <!--end::Card Toolbar-->
                        </div>
                        <!--end::Card Header-->
                        <!--begin::Card Body-->
                        <div class="card-body">
                         <form action="#" method="post"> 
                        <table>
                        <tr>
                          <td>
                            <a href="./?p=Tambah mahasiswa">
                              <div class="bg-primary d-inline-block p-1 rounded-2 text-white cursor-pointer px-1 py-2">
                                 Tambah Mahasiswa
                              </div>
                            </a>
                          </td>
                          <td width="8"></td>
                          <td><input type="text" placeholder="Masukan kata kunci..." class="form-control w-100" name="keyword" style="width: 200px;" value="<?= $keyword ?>"></td>
                          <td>
                            <select name="category" class="form-control w-100">
                              <option value="nim" <?php if ($category == "nim") echo "selected" ?>>NIM</option>
                              <option value="nama" <?php if ($category == "nama") echo "selected" ?>>NAMA</option>
                              <option value="gender" <?php if ($category == "gender") echo "selected" ?>>JENIS KELAMIN</option>
                              <option value="prodi" <?php if ($category == "prodi") echo "selected" ?>>PRODI</option>
                            </select>
                          </td>
                          <td><input type="submit" value="cari" name="tombol-cari" class="mx-2 py-1 px-2 rounded-1"></td>
                        </tr>
                      </table>
                      <?= $pesan ?>
                        <table class="table table-striped table-hover">
                          <thead>
                          <tr>
                          <th>No</th>
                          <th>NIM</th>
                          <th>Nama Mahasiswa</th>
                          <th>Jenis Kelamin</th>
                          <th>Prodi</th>
                          <th>0psi</th></tr>
                          </thead>
                          <tbody>
                          <?php
                          foreach ($data as $d) {
                          $nomor++;
                          if($d['prodi']==1){

                          $prodi="INF";
                          }elseif ($d['prodi']==2) {

                          $prodi="ARS";
                          }else{

                          $prodi="DKV";
                          }
                          echo"<tr><td>$nomor</td><td>$d[nim]</td><td>$d[nama]</td><td>$d[gender]</td><td>$prodi</td>

                          <td><a href='./?p=Detail-mhs&id=$d[id]' class='btn btn-xs btn-info'>Detail</a><a href='./?p=edit-mhs&id=$d[id]' class='btn btn-xs btn-warning'>Edit</a>
                          <a href='./?p=hapus-mhs&id=$d[id]' class='btn btn-xs btn-danger'>Hapus</a></td></tr>";
                          }
                          ?>
                          </tbody>
                          </table>
                        </form>  
                        </div>
                        <!--end::Card Footer-->
                    </div>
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