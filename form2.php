<?php
require_once("navbar.php");
?>

<div class="container">
  <div class="row align-items-start">
    <div class="col-2">
    </div>
    <div class="col-8">
      <br>
   <!-- awal card -->
     <div class="card">
  <div class="card-header">
   <h3> Form Tambah User (Admin) </h3>
  </div>
  <!-- awal form -->
  <div class="card-body">
      <form>
        <h1> Data Kredensial Akun  </h1>
  <div class="mb-3">
    <label for="exampleInputNIS" class="form-label"></label>
    <input type="text" class="form-control" id="exampleInputNIS" placeholder="Username Akun | Contoh: Ujang123" aria-describedby="NISHelp">
</div>
  <div class="mb-3">
    <label for="exampleInputNamaLengkap" class="form-label"></label>
    <input type="text" class="form-control" id="exampleInputNamaLengkap" placeholder="Password Akun | Contoh: Ujang Asep" aria-describedby="NamaLengkapHelp">
</div>
<button type="SimpanData" class="btn btn-primary">SimpanData</button>
<button type="Kembali" class="btn btn-secondary">Kembali</button>
</form>
<!-- akhir form -->
    </div>
  </div>
  <?php
require_once("footer.php");
?>