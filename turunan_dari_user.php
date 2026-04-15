class Guru extends User {
    private $mataPelajaran;

    public function __construct($nama, $mataPelajaran) {
        parent::__construct($nama, "Guru");
        $this->mataPelajaran = $mataPelajaran;
    }

    public function login() {
        return parent::login() . "Mengajar $this->mataPelajaran <br>";
    }

    public function beriNilai($nilai) {
        return "Guru $this->nama memberi nilai: $nilai <br>";
    }
}