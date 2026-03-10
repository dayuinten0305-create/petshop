<?php

require_once "../models/Rental.php";

use Models\Rental;

$rental = new Rental();

$id = $_GET['id'];

if(isset($_POST['update']))
{

$data = [

"masuk"=>$_POST['masuk'],
"keluar"=>$_POST['keluar']

];

$rental->update($id,$data);

echo "<script>
alert('Data berhasil diupdate');
window.location='daftar_sewa.php';
</script>";

}

include "navbar.php";

?>

<div class="container mt-4">

<h3>Edit Data Sewa</h3>

<form method="POST">

<label>Tanggal Masuk</label>
<input type="date" name="masuk" class="form-control mb-2">

<label>Tanggal Keluar</label>
<input type="date" name="keluar" class="form-control mb-3">

<button class="btn btn-primary" name="update">Update</button>

</form>

</div>