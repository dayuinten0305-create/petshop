<?php
require_once "../models/User.php";

use Models\User;

if(isset($_POST['register']))
{
    $user = new User();

    $data = [
        "nama" => $_POST['nama'],
        "email" => $_POST['email'],
        "password" => $_POST['password']
    ];

    $user->register($data);

    echo "<script>
    alert('Registrasi berhasil, silahkan login');
    window.location='login.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register Petshop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card">

<div class="card-header text-center">

<h4>Registrasi Akun Petshop</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-success w-100">
Daftar
</button>

</form>

<hr>

<p class="text-center">
Sudah punya akun?
<a href="login.php">Login disini</a>
</p>

</div>

</div>

</div>

</div>

</div>

</body>
</html>