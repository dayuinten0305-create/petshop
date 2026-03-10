<?php

require_once "../config/database.php";

use Config\Database;

$db = new Database();
$conn = $db->connect();

$data = mysqli_query($conn,"SELECT * FROM pets WHERE status='aktif' ORDER BY id DESC");

?>
<!DOCTYPE html>
<html>
<head>

<title>Daftar Sewa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
background:#f4f6f9;
}

.sidebar{
width:250px;
height:100vh;
background:#2c3e50;
position:fixed;
padding-top:20px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#34495e;
}

.logo{
text-align:center;
margin-bottom:20px;
}

.logo img{
width:80px;
}

.content{
margin-left:260px;
padding:30px;
}

.table thead{
background:#2c3e50;
color:white;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
<img src="../assets/img/logo.jpg">
<h5 class="text-white mt-2">PetShop</h5>
</div>

<a href="dashboard.php">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="sewa.php">
<i class="fa fa-paw"></i> Titip Hewan
</a>

<a href="daftar_sewa.php">
<i class="fa fa-list"></i> Daftar Sewa
</a>

<a href="history.php">
<i class="fa fa-clock"></i> History
</a>

<a href="../logout.php">
<i class="fa fa-sign-out-alt"></i> Logout
</a>

</div>

<!-- CONTENT -->
<div class="content">

<h3 class="mb-4">Daftar Hewan Dititipkan 🐾</h3>

<a href="sewa.php" class="btn btn-success mb-3">
<i class="fa fa-plus"></i> Titip Hewan
</a>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover table-bordered">

<thead>
<tr>
<th>No</th>
<th>Foto</th>
<th>Nama Hewan</th>
<th>Jenis</th>
<th>Umur</th>
<th>Pemilik</th>
<th>Masuk</th>
<th>Keluar</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

foreach($data as $row)
{
?>

<tr>

<td><?= $no++ ?></td>

<td>
<img src="../uploads/<?= $row['foto'] ?>" width="60">
<td><?= $row['nama_hewan'] ?></td>
<td><?= $row['jenis'] ?></td>
<td><?= $row['umur'] ?> Tahun</td>
<td><?= $row['pemilik_id'] ?></td>
<td><?= $row['tanggal_masuk'] ?></td>
<td><?= $row['tanggal_keluar'] ?></td>

<?php
if($row['status']=="aktif"){
echo "<span class='badge bg-success'>Aktif</span>";
}else{
echo "<span class='badge bg-secondary'>Selesai</span>";
}
?>

</td>

<td>

<a href="edit_sewa.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
<i class="fa fa-edit"></i>
</a>

<a href="hapus_sewa.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
<i class="fa fa-trash"></i>
</a>

<a href="selesai.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
Selesai
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>