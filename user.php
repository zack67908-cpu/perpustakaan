<?php
class User {
    protected $nama;
    protected $role;

    public function __construct($nama, $role) {
        $this->nama = $nama;
        $this->role = $role;
    }

    public function login() {
        return "$this->nama berhasil login sebagai $this->role <br>";
    }

    public function getNama() {
        return $this->nama;
    }
}
?>