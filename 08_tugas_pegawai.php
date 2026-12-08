<?php
/**
 * Tugas Mandiri - Data Pegawai
 * Konsep: final method, final class, encapsulation, inheritance,
 * overriding, polymorphism, dan array of objects.
 */

class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 4000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    // Final method: NIP adalah identitas tetap, tidak boleh di-override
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
    private $tunjangan = 2000000;

    public function getJenis() {
        return "Tetap";
    }

    // Overriding: pegawai tetap mendapat gaji pokok + tunjangan
    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjangan;
    }
}

class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    // Overriding: pegawai kontrak hanya mendapat gaji pokok
    public function hitungGaji() {
        return $this->gajiPokok;
    }
}

// Final class: format laporan tidak boleh diwariskan/diubah
final class LaporanPegawai {
    public function header() {
        echo "<h2>Laporan Data Pegawai</h2>";
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";
    }

    // Polymorphism: menerima semua objek turunan Pegawai
    public function tampilkan(Pegawai $pegawai) {
        echo "<tr>";
        echo "<td>" . $pegawai->getNip() . "</td>";
        echo "<td>" . $pegawai->getNama() . "</td>";
        echo "<td>" . $pegawai->getJenis() . "</td>";
        echo "<td>Rp" . number_format($pegawai->hitungGaji(), 0, ',', '.') . "</td>";
        echo "</tr>";
    }

    public function footer() {
        echo "</table>";
    }
}

$dataPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
$laporan->header();
foreach ($dataPegawai as $pegawai) {
    $laporan->tampilkan($pegawai);
}
$laporan->footer();
