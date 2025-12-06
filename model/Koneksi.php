<?php

class Koneksi{
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $password = '';
    private $dbname = 'myblog';

    public function __construct(){
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        if ($this->conn->connect_error){
            die('gagal terhubung ke database');
        } else {
            // echo 'terhubung ke database ' . $this->dbname;
        }
    }

    public function getConnection(){
        return $this->conn;
    }
    
}

// $koneksi = new Koneksi();
// $koneksi->getConnection();

