<?php

namespace Config;

class Database
{

public function connect()
{

$conn = mysqli_connect("localhost","root","","petshop");

if(!$conn)
{
die("Koneksi gagal : ".mysqli_connect_error());
}

return $conn;

}

}