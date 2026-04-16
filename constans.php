<?php
//constans nilai yang sudah tidak bisa diubah


class Usia
{
    public const TAHUN_LAHIR = 1999;

    public  function hitungUmur(){
        $tahunSekarang = date("Y"); //mengambil tahun otomatis
        $myUmur = $tahunSekarang - self::TAHUN_LAHIR;
        return 'Umur saya sekarang adalah ' . $myUmur . ' tahun';
    }
}

echo Usia::TAHUN_LAHIR . '<br>';
$usiaku = new Usia;
echo $usiaku->hitungUmur();