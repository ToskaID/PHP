<?php

//Gunakan Abstract Class jika Anda memiliki beberapa class yang merupakan satu keluarga 
// atau satu jenis, dan mereka berbagi banyak logika yang sama.
abstract class Pegawai {
 
    public $nama;

    
    // Logika yang sudah jadi (semua pegawai absennya sama)
    public function absen() {
        echo $this->nama . " berhasil absen pada " . date('H:i') . "<br>";
    }

    // Kontrak (setiap jabatan bonusnya beda, jadi wajib dibuat di child)
    abstract public function hitungBonus();
}

class Manager extends Pegawai {
    public function hitungBonus() {
        return 5000000;
    }
}

$m1 = new Manager;
$m1->absen();
echo $m1->hitungBonus();