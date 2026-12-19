<?php

$id=$_GET['id'];

//cari dari tbl pengumuman berdasarkan id=$id
if(!empty($id)){
$data=$db->get("pengumuman",['id'=>$id]);
}
//var_dump($data);
//exit;


if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=$_POST['tisi'];
  //2026-11-12 16:33:00
  $waktu=date('Y-m-d H:i:s');

  //echo "($tjudul.$tisi.$waktu)";

  if(empty($id)){
    $db->insert("pengumuman",[
      'judul'=>$tjudul,
      'isipengumuman'=>$tisi,
      'waktu'=>$waktu
    ]);
  }else{
    $db->save("pengumuman",[
      'judul'=>$tjudul,
      'isipengumuman'=>$tisi,
      'waktu'=>$waktu
    ],['id'=>$id]);
  }

  echo"<script>window.location.assign('./?page=pengumuman');</script>";
}

?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tambah Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Pengumuman</li>
                  </ol>
                </nav>
              </div>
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
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Masukkan data dengan benar</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        aria-label="Remove card"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
<form method="post" action="#">
  <table>
    <tr><td>Judul</td><td>
      <input type="text" name="tjudul" class="form-control" value="<?=$data['judul'];?>">
    </td></tr>
    <tr><td>Isi Pengumuman</td><td>
      <textarea class="form-control" name="tisi"><?=$data['isipengumuman'];?></textarea>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
    </td></tr>
  </table>
</form>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>