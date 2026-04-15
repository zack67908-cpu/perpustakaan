class Siswa extends User {
    private $nilai = [];

    public function __construct($nama) {
        parent::__construct($nama, "Siswa");
    }

    public function tambahNilai($nilai) {
        $this->nilai[] = $nilai;
    }

    public function lihatRataRata() {
        $rata = array_sum($this->nilai) / count($this->nilai);
        return "Rata-rata nilai $this->nama adalah $rata <br>";
    }
}