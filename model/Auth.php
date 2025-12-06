<?php 

require_once ('Koneksi.php');

class Auth extends Koneksi{
    private $conn;
    public function __construct(){
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($username, $password){
        $sql = "SELECT * FROM auth WHERE username = '".$username."'";
        $query = $this->conn->query($sql);

        if($query->num_rows>0){
            $row = $query->fetch_array();
            if (password_verify($password, $row["password"])){
                // echo 'berhasil login';
                return true;
            } else {
                return false;
                // echo 'gagal login. password salah';
            }
            
        } else {
            return false;
            // echo 'gagal login! username salah';
        }
    }
}

// $test = new Auth();
// $test->login('admin@gmail.com', '12345');