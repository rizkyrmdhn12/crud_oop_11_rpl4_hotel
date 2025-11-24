<?php

class koneksi {
    private $host = "localhost", $username = "root", $pass = "", $db = "hotel";
    public $koneksi;

    function __construct() {
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->pass, $this->db);

        if ($this->koneksi) {
            echo "";
            return $this->koneksi;
        } else {
            echo "koneksi database gagal";
        }
        
    }
}

$koneksi = new koneksi();