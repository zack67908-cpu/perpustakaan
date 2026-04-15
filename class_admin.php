class Admin extends User {

    public function __construct($nama) {
        parent::__construct($nama, "Admin");
    }

    public function kelolaKelas() {
        return "Admin $this->nama sedang mengelola kelas <br>";
    }
}