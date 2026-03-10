<?php

namespace Models;

class Pet{

    public $nama;
    public $jenis;
    public $umur;

    public function __construct($nama,$jenis,$umur){

        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->umur = $umur;

    }

}