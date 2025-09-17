<?php
// class induk
class Kendaraan {
    public $merek;
    public $harga;

    public function __construct($merek, $harga) {
        $this->merek = $merek;
        $this->harga = $harga;
    }
}

// class turunan
class Pesawat extends Kendaraan {
    // properti private
    private $tinggiMaks;
    private $kecepatanMaks;

    // setter tinggi & kecepatan
    public function setTinggiMaks($tinggi) {
        $this->tinggiMaks = $tinggi;
    }

    public function setKecepatanMaks($kecepatan) {
        $this->kecepatanMaks = $kecepatan;
    }

    // getter
    public function bacaTinggiMaks() {
        return $this->tinggiMaks;
    }

    public function bacaKecepatanMaks() {
        return $this->kecepatanMaks;
    }

    // menghitung biaya operasional
    public function biayaOperasional() {
        $harga = $this->harga * 1000000; // karena harga dalam juta
        $tinggi = $this->tinggiMaks;
        $kecepatan = $this->kecepatanMaks;

        if ($tinggi > 5000 && $kecepatan > 800) {
            return 0.3 * $harga;
        } elseif ($tinggi > 3000 && $tinggi <= 5000 && $kecepatan >= 500 && $kecepatan <= 800) {
            return 0.2 * $harga;
        } elseif ($tinggi > 3000 && $kecepatan < 500) {
            return 0.1 * $harga;
        } else {
            return 0.05 * $harga;
        }
    }
}

// data pesawat
$pesawat1 = new Pesawat("Boeing 737", 2000);
$pesawat1->setTinggiMaks(7500);
$pesawat1->setKecepatanMaks(650);

$pesawat2 = new Pesawat("Boeing 747", 3500);
$pesawat2->setTinggiMaks(5800);
$pesawat2->setKecepatanMaks(750);

$pesawat3 = new Pesawat("Cassa", 750);
$pesawat3->setTinggiMaks(3500);
$pesawat3->setKecepatanMaks(500);

// output
$pesawat = [$pesawat1, $pesawat2, $pesawat3];

foreach ($pesawat as $p) {
    echo "Biaya operasional pesawat <b>" . $p->merek . "</b> dengan harga Rp " . 
         number_format($p->harga * 1000000, 0, ',', '.') .
         " yang memiliki tinggi maksimum " . $p->bacaTinggiMaks() . " feet dan kecepatan maksimum " . 
         $p->bacaKecepatanMaks() . " km/jam adalah Rp " . 
         number_format($p->biayaOperasional(), 0, ',', '.') . "<br><br>";
}
?>
