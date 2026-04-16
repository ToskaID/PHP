<?php

//membuat path absolute dengan method __DIR__
require __DIR__ . '/interface.php';

class TransferBank implements PembayaranInterface
{
    public function bayar($jumlah){
        echo "Transfer sebesar Rp" . $jumlah . " melalui Transfer Bank.";
    }

    public function cekStatus(){
        echo "Mengecek status transfer...";
    }
}


$t1 = new TransferBank;
echo $t1->bayar(500000) . "<br>";
echo $t1->cekstatus();

