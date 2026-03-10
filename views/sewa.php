<?php
require_once "../config/database.php";

use Config\Database;

$db = new Database();
$conn = $db->connect();

/* SIMPAN DATA */
if(isset($_POST['simpan']))
{

$nama_hewan = $_POST['nama_hewan'];
$jenis = $_POST['jenis'];
$umur = $_POST['umur'];
$pemilik_id = $_POST['pemilik_id'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$tanggal_keluar = $_POST['tanggal_keluar'];

$status = "aktif";

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$foto);

mysqli_query($conn,"INSERT INTO pets
(nama_hewan,jenis,umur,pemilik_id,foto,tanggal_masuk,tanggal_keluar,status)
VALUES
('$nama_hewan','$jenis','$umur','$pemilik_id','$foto','$tanggal_masuk','$tanggal_keluar','$status')
");

header("Location: sewa.php");

}

/* AMBIL DATA */
$data = mysqli_query($conn,"SELECT * FROM pets WHERE status='aktif'");

?>

<!DOCTYPE html>
<html>

<head>

<title>Titip Hewan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container mt-4">

<h3 class="mb-4">Titip Hewan 🐾</h3>

<!-- FORM INPUT -->

<div class="card mb-4">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6">
<label>Nama Hewan</label>
<input type="text" name="nama_hewan" class="form-control" required>
</div>

<div class="col-md-6">
<label>Jenis Hewan</label>
<input type="text" name="jenis" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Umur</label>
<input type="number" name="umur" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Pemilik</label>
<input type="number" name="pemilik_id" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Tanggal Masuk</label>
<input type="date" name="tanggal_masuk" class="form-control" required>
</div>

<div class="col-md-6 mt-3">
<label>Tanggal Keluar</label>
<input type="date" name="tanggal_keluar" class="form-control" required>
</div>

<div class="col-md-12 mt-3">
<label>Foto Hewan</label>
<input type="file" name="foto" class="form-control" required>
</div>

<div class="col-md-12 mt-3">

<button type="submit" name="simpan" class="btn btn-primary">
<i class="fa fa-save"></i> Simpan
</button>

</div>

</div>

</form>

</div>

</div>


<?php ?>

</tbody>

</table>

</div>

</div>

</div>

</body>

</html>