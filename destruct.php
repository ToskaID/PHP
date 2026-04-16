//method yang otomatis berjalan ketika suatu objek dihapus dari memori

<?php

class  Hitung
{
    public static $instanceCount = 0;

    public function __construct(){
        self::$instanceCount++;
    }
    public function __destruct(){
        self::$instanceCount--;
    }
}

$c1 = new Hitung;
echo Hitung::$instanceCount; //1

unset($c1);
echo Hitung::$instanceCount; //0