<?php
//Trait digunakan untuk menyimpan logika/isi fungsi yang bisa dipakai 
// berulang kali oleh banyak class 


trait PesanLogger
{
    public function logData($pesan){
        echo "LOG : " .$pesan;
    }
}

class Atlet
{
    use PesanLogger; // memakai trait
    public function lari(){
        //memakai fungsi dari trait
        $this->logData("Atlet mulai berlari <br> ");
        echo "Berlari dengan kecepatan tinggi";
    }
}

$atlet1 = new Atlet;
$atlet1->lari();