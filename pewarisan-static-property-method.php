<?php

//static properti bersifat shared variables
//prubahan nilai pada parent class mempengaruhi subclass
//prubahan nilai pada subclass mempengaruhi parent class

class Student
{
    public static $fullname;
    public static $umur;
    public static $grades=['SD','SMP','SMA'];

    public  static function sayHello($nama,$umur){
        //karena static jadi gunakan self bukan this
        self::$fullname = $nama;
        self::$umur = $umur;

        return 'Hallo nama saya ' .self::$fullname. ' dan umur saya ' . self::$umur . " tahun";

    }
}

class SubStudent extends Student
{

}

echo SubStudent::$grades[2] . '<br>';

//menambahkan value dari properti $grade dengan class subclass SubStudent
echo SubStudent::$grades[] = 'Alumni' . '<br>';

//cek value properti $grade dengan class Student apakah bertambah
echo implode(',',Student::$grades);

