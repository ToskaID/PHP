<?php

//Interface adalah sebuah "kontrak" atau cetak biru yang menentukan metode apa saja 
// yang harus diimplementasikan oleh sebuah class
//Pakai Interface kalau mau bikin "kontrak standar" buat class-class yang beraneka ragam.

interface PembayaranInterface
{
    public function bayar($jumlah);
    public function cekStatus();
}