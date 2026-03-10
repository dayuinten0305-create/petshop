<?php

require_once "../models/Rental.php";

use Models\Rental;

$rental = new Rental();

$id = $_GET['id'];

$rental->delete($id);

echo "<script>
alert('Data berhasil dihapus');
window.location='daftar_sewa.php';
</script>";

?>