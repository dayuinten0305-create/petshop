<?php

namespace Models;

require_once __DIR__ . '/../config/database.php';

use Config\Database;

class User{

    protected $conn;

    public function __construct(){

        $db = new Database();
        $this->conn = $db->connect();

    }

    public function register($data){

        $nama = $data['nama'];
        $email = $data['email'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users 
                VALUES(NULL,'$nama','$email','$password','pelanggan')";

        mysqli_query($this->conn,$sql);

    }

    public function login($email,$password){

        $sql = "SELECT * FROM users WHERE email='$email'";

        $result = mysqli_query($this->conn,$sql);

        $user = mysqli_fetch_assoc($result);

        if($user && password_verify($password,$user['password'])){
            return $user;
        }

        return false;

    }

}