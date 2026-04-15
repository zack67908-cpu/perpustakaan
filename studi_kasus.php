<?php
class Kendaraan {
    protected $nama;
    protected $kapasitas;
    protected $penumpang = 0;

    public function __construct($nama, $kapasitas) {
        $this->nama = $nama;
        $this->kapasitas = $kapasitas;
    }

    public function info() {
        return "Kendaraan: $this->nama, Kapasitas: $this->kapasitas";
    }

    public function start() {
        return "$this->nama sedang berjalan.";
    }

    public function stop() {
        return "$this->nama berhenti.";
    }

    public function boarding($jumlah) {
        if($this->penumpang + $jumlah <= $this->kapasitas) {
            $this->penumpang += $jumlah;
            return "$jumlah penumpang naik ke $this->nama.";
        } else {
            return "Kapasitas penuh!";
        }
    }
}

class Bus extends Kendaraan {
    public function info() {
        return parent::info() . " (Jenis: Bus)";
    }
}

class Kereta extends Kendaraan {
    public function info() {
        return parent::info() . " (Jenis: Kereta)";
    }
}
?>