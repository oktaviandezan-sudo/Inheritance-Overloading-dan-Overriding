<?php
// class induk (parent class)
class Manusia {
    // property class Manusia
    public $abilities = [];

    // constructor untuk memberi abilities dasar
    function __construct() {
        $this->abilities = ["Cook", "Sing", "Dance", "Teach"];
    }

    // method untuk menampilkan abilities
    function tampilkanKemampuan() {
        echo "Kemampuan dasar: " . implode(", ", $this->abilities) . "<br/>";
    }
}

// class anak (child class)
class AnakLaki extends Manusia {
    function __construct() {
        parent::__construct(); // mewarisi abilities dasar
        // menambahkan skill baru
        $this->abilities[] = "Fly Planes";
        $this->abilities[] = "Play Football";
    }
}

class AnakPerempuan1 extends Manusia {
    function __construct() {
        parent::__construct();
        $this->abilities[] = "Code";
    }
}

class AnakPerempuan2 extends Manusia {
    function __construct() {
        parent::__construct();
        $this->abilities[] = "Shoot Guns";
        $this->abilities[] = "Repair Electronics";
    }
}

// buat objek dari tiap anak
$laki = new AnakLaki();
$perempuan1 = new AnakPerempuan1();
$perempuan2 = new AnakPerempuan2();

// tampilkan hasil
echo "<b>Anak Laki-laki:</b><br/>";
$laki->tampilkanKemampuan();

echo "<br/><b>Anak Perempuan 1:</b><br/>";
$perempuan1->tampilkanKemampuan();

echo "<br/><b>Anak Perempuan 2:</b><br/>";
$perempuan2->tampilkanKemampuan();
?>
