<?php

namespace Controllers;

use Models\User;

class AuthController{

    public function login($data){

        $userModel = new User();

        $user = $userModel->login(
            $data['email'],
            $data['password']
        );

        if($user){

            session_start();

            $_SESSION['user']=$user;

            header("Location:views/dashboard.php");

        }else{

            echo "Login gagal";

        }

    }

}