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
}

$p1 = new Product("baju","biru");
$p2= new Product("boxer","kuning");