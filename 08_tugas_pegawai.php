<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 4000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getJenis() {
        return "Pegawai";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    private $tunjanganTetap = 2000000;

    public function getJenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjanganTetap;
    }
}

class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        echo "NIP   : " . $pegawai->getNip() . "<br>";
        echo "Nama  : " . $pegawai->getNama() . "<br>";
        echo "Jenis : " . $pegawai->getJenis() . "<br>";
        echo "Gaji  : Rp " . number_format($pegawai->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}

$dataPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
foreach ($dataPegawai as $pegawai) {
    $laporan->tampilkan($pegawai);
}