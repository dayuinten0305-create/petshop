<?php
require_once "../config/database.php";

use Config\Database;

$db = new Database();
$conn = $db->connect();

/* TOTAL HEWAN */
$total_hewan = mysqli_query($conn,"SELECT COUNT(*) as total FROM pets");
$data_total = mysqli_fetch_assoc($total_hewan);

/* SEWA AKTIF */
$sewa_aktif = mysqli_query($conn,"SELECT COUNT(*) as aktif FROM pets WHERE status='aktif'");
$data_aktif = mysqli_fetch_assoc($sewa_aktif);

/* HISTORY */
$history = mysqli_query($conn,"SELECT COUNT(*) as selesai FROM pets WHERE status='selesai'");
$data_history = mysqli_fetch_assoc($history);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Petshop</title>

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

.card-icon{
    font-size:30px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
    <img src="../assets/img/logo.jpg" width="80">
    <h5 class="text-white">PetShop</h5>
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

<h2 class="mb-4">Dashboard Petshop 🐾</h2>

<div class="row">

<!-- TOTAL HEWAN -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-body d-flex justify-content-between">

<div>
<h6>Total Hewan</h6>
<h3><?= $data_total['total']; ?></h3>
</div>

<div class="card-icon text-primary">
<i class="fa fa-dog"></i>
</div>

</div>
</div>
</div>

<!-- SEWA AKTIF -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-body d-flex justify-content-between">

<div>
<h6>Sewa Aktif</h6>
<h3><?= $data_aktif['aktif'] ?></h3>
</div>

<div class="card-icon text-success">
<i class="fa fa-paw"></i>
</div>

</div>
</div>
</div>

<!-- HISTORY -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-body d-flex justify-content-between">

<div>
<h6>Total History</h6>
<h3><?= $data_history['selesai'] ?></h3>
</div>

<div class="card-icon text-warning">
<i class="fa fa-clock"></i>
</div>

</div>
</div>
</div>

</div>

</div>

</body>
</html>