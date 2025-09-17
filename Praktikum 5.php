<?php

// ====== Class Induk ======
class Employee {
    public $nama;
    public $gaji_pokok;
    public $lama_kerja;

    public function __construct($nama, $gaji_pokok, $lama_kerja) {
        $this->nama = $nama;
        $this->gaji_pokok = $gaji_pokok;
        $this->lama_kerja = $lama_kerja;
    }

    public function hitungGaji() {
        return $this->gaji_pokok;
    }

    public function informasi() {
        echo "Nama: $this->nama, Gaji Pokok: Rp $this->gaji_pokok, Lama Kerja: $this->lama_kerja tahun<br>";
    }
}


// ====== Class Programmer (inherit Employee + overriding) ======
class Programmer extends Employee {
    public function hitungGaji() {
        $gaji = parent::hitungGaji();
        if ($this->lama_kerja < 1) {
            return $gaji;
        } elseif ($this->lama_kerja <= 10) {
            return $gaji + (0.01 * $this->lama_kerja * $gaji);
        } else {
            return $gaji + (0.02 * $this->lama_kerja * $gaji);
        }
    }

    public function informasi() {
        echo "Programmer: $this->nama, Gaji: Rp " . $this->hitungGaji() . "<br>";
    }
}


// ====== Class Direktur (inherit Employee + overriding) ======
class Direktur extends Employee {
    public function hitungGaji() {
        $gaji = parent::hitungGaji();
        $bonus = 0.5 * $this->lama_kerja * $gaji;
        $tunjangan = 0.1 * $this->lama_kerja * $gaji;
        return $gaji + $bonus + $tunjangan;
    }

    public function informasi() {
        echo "Direktur: $this->nama, Gaji Total: Rp " . $this->hitungGaji() . "<br>";
    }
}


// ====== Class Pegawai Mingguan (inherit Employee + overriding + overloading pakai __call) ======
class PegawaiMingguan extends Employee {
    public $harga_barang;
    public $stock_barang;
    public $total_penjualan;

    public function __construct($nama, $gaji_pokok, $lama_kerja, $harga_barang, $stock_barang, $total_penjualan) {
        parent::__construct($nama, $gaji_pokok, $lama_kerja);
        $this->harga_barang = $harga_barang;
        $this->stock_barang = $stock_barang;
        $this->total_penjualan = $total_penjualan;
    }

    public function hitungGaji() {
        $gaji = parent::hitungGaji();
        if ($this->total_penjualan > 0.7 * $this->stock_barang) {
            $bonus = 0.1 * $this->harga_barang * $this->total_penjualan;
        } else {
            $bonus = 0.03 * $this->harga_barang * $this->total_penjualan;
        }
        return $gaji + $bonus;
    }

    // Overloading pakai __call
    public function __call($method, $args) {
        if ($method == "total") {
            if (count($args) == 1) {
                return $args[0];
            } elseif (count($args) == 2) {
                return $args[0] * $args[1];
            }
        }
    }

    public function informasi() {
        echo "Pegawai Mingguan: $this->nama, Gaji Total: Rp " . $this->hitungGaji() . "<br>";
    }
}


// ====== Testing ======
$prog = new Programmer("Programmer ", 5000000, 5);
$prog->informasi();

$dir = new Direktur("Direktur", 10000000, 3);
$dir->informasi();

$peg = new PegawaiMingguan("Pegawai Mingguan", 2000000, 2, 50000, 100, 80);
$peg->informasi();
?>