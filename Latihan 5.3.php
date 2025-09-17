<?php 
class Shape { 
    const PI = 3.142 ; 

    // magic method __call akan dipanggil kalau method yang dipanggil tidak ada secara eksplisit
    function __call($name,$arg){ 
        if($name == 'area') 
            switch(count($arg)){ 
                case 0 : 
                    return 0 ; 
                case 1 : 
                    // kalau hanya ada 1 argumen → dianggap menghitung luas lingkaran
                    return self::PI * $arg[0] * $arg[0]; 
                case 2 : 
                    // kalau ada 2 argumen → dianggap menghitung luas persegi panjang
                    return $arg[0] * $arg[1]; 
            } 
    } 
} 

// buat objek lingkaran
$circle = new Shape(); 
echo "Luas Lingkaran (r=3): " . $circle->area(3) . "<br/>"; 

// buat objek persegi panjang
$rect = new Shape(); 
echo "Luas Persegi Panjang (8x6): " . $rect->area(8,6); 
?>
