<?php
require_once("navbar.php");
?>

<!-- awal content -->
  
<!-- awal kolom -->
  <div class="container">
  <div class="row align-items-start">
    <div class="col-2">
    </div>
    <div class="col-8">
      <br>
   <!-- awal card -->
     <div class="card">
  <div class="card-header">
   <h3> Tabel </h3>
  </div>
  <div class="card-body">
      <!-- awal tabel -->
      <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Username</th>
      <th scope="col">Role</th>
      <th scope="col">Nama</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>rasya2266</td>
      <td>Siswa</td>
      <td>Rasya</td>
      <td>
        <button type="Edit" class="btn btn-warning">Edit</button>
        <button type="Hapus" class="btn btn-danger">Hapus</button>
      </td>
    </tr>
  </tbody>
</table>
      <!-- akhir tabel -->
    </div>
  </div>
   <!-- akhir card -->

    </div>
    <div class="col-2">
    </div>
  </div>
  </div>
<!-- akhir kolom -->
  
</div>
<!-- akhir content -->

<?php require_once('footer.php');
?>