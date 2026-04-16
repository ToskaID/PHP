<?php

//static properti / method adalah  property dan method itu sendiri milik class
//jadi untuk mengakses ya tidak perlu instanc objek dlu 
//langsung saja panggil class ya

class Student
{
    public static $fullname;
    public static $umur;

    public static function sayHello($nama,$umur){
        //karena static jadi gunakan self bukan this
        self::$fullname = $nama;
        self::$umur = $umur;

        return 'Hallo nama saya ' .self::$fullname. ' dan umur saya ' . self::$umur . " tahun";

    }
}

Student::$fullname="Joko";
Student::$umur=56;

echo Student::$fullname="Joko";
echo '<br>';
echo Student::$umur=56;
echo '<br>';
echo Student::sayHello("Leonardo",50);
