<?php

session_start();

require_once "../models/User.php";

use Models\User;

if(isset($_POST['login']))
{

$user = new User();

$email = $_POST['email'];
$password = $_POST['password'];

$data = $user->login($email,$password);

if($data)
{

$_SESSION['user'] = $data;

echo "<script>
alert('Login berhasil');
window.location='dashboard.php';
</script>";

}
else
{

echo "<script>
alert('Email atau Password salah');
</script>";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login Petshop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header text-center">
<h4>Login</h4>
</div>

<div class="card-body">

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100" name="login">
Login
</button>

</form>

<p class="text-center mt-3">

Belum punya akun?
<a href="register.php">Register</a>

</p>

</div>

</div>

</div>

</div>

</div>

</body>
</html>