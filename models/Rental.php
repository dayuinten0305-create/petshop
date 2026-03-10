<?php

namespace Models;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../interfaces/CrudInterface.php';

use Config\Database;
use Interfaces\CrudInterface;

class Rental implements CrudInterface{

    private $conn;

    public function __construct(){
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($data){

        $nama = $data['nama_hewan'];
        $jenis = $data['jenis'];
        $umur = $data['umur'];
        $pemilik = $data['pemilik_id'];
        $masuk = $data['tanggal_masuk'];
        $keluar = $data['tanggal_keluar'];
        $foto = $data['foto'];

        mysqli_query($this->conn,"INSERT INTO pets (nama_hewan,jenis,umur,pemilik_id,tanggal_masuk,tanggal_keluar,status,foto) 
        VALUES('$nama','$jenis','$umur','$pemilik','$masuk','$keluar','aktif','$foto')");

    }

    public function read(){

        $data = [];
        $query = mysqli_query($this->conn,"SELECT * FROM pets");

        while($row = mysqli_fetch_assoc($query)){
            $data[] = $row;
        }

        return $data;

    }

    public function update($id,$data){}

    public function delete($id){

        mysqli_query($this->conn,"DELETE FROM pets WHERE id='$id'");

    }

}