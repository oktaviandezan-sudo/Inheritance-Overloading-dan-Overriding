<?php
// class induk
class Manusia {
    public $nama;
    public $umur;
    public $gender;

    function bicara() {
        echo "Selamat Datang<br/>";
    }

    function getInfo() {
        echo "Nama   : " . $this->nama . "<br/>";
        echo "Umur   : " . $this->umur . "<br/>";
        echo "JK     : " . $this->gender . "<br/>";
    }
}

// class turunan ayah
class Ayah extends Manusia {
    function pekerjaan() {
        echo "Pekerjaan : Pegawai Negeri Sipil<br/>";
    }
}

// class turunan ibu
class Ibu extends Manusia {
    function pekerjaan() {
        echo "Pekerjaan : Ibu Rumah Tangga<br/>";
    }
}

// class turunan anak
class Anak extends Manusia {
    function pekerjaan() {
        echo "Pekerjaan : Pelajar<br/>";
    }
}

// Membuat objek dari masing-masing class
$ayah = new Ayah();
$ayah->nama = "Budi";
$ayah->gender = "Laki-Laki";
$ayah->umur = "45";
echo "<b>Info Ayah</b><br/>";
$ayah->getInfo();
$ayah->pekerjaan();

echo "<br/>";

$ibu = new Ibu();
$ibu->nama = "Dini";
$ibu->gender = "Perempuan";
$ibu->umur = "38";
echo "<b>Info Ibu</b><br/>";
$ibu->getInfo();
$ibu->pekerjaan();

echo "<br/>";

$anak = new Anak();
$anak->nama = "Ardi";
$anak->gender = "Laki-Laki";
$anak->umur = "15";
echo "<b>Info Anak</b><br/>";
$anak->getInfo();
$anak->pekerjaan();
?>
