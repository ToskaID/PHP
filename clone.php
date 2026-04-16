<?php
//method yang pertama kali di panggil saat membuat objek

class Product
{
    public $name;
    public $color;

    public function __construct($name,$color){
        $this->name=$name;
        $this->color=$color;

        echo "Membuat produk : " . $this->name . ' dengan warna ' .$this->color. '<br>';
    }

    //karena echo yang di method contruct tidak akan tercopy maka harus membuat clone
     public function __clone(){
        echo "Mengkloning produk : " . $this->name . ' dengan warna ' .$this->color. '<br>';
    }
}

$shirt1 = new Product("baju","biru");
//cloning objek shirt1
$shirt2 = clone $shirt1;
$shirt2->color="Ungu";
echo $shirt2->color;

