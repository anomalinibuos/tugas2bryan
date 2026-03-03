<?php
class User {

    private $nama;
    private $email;

    // Constructor
    public function __construct($nama, $email) {
        $this->nama  = $nama;
        $this->email = $email;
    }

    // Setter & Getter
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getEmail() {
        return $this->email;
    }
}
?>