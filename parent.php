<?php

//parent:: digunakan untuk memanggil elemen/value static milik Class Orang Tua (Parent)
//dari subclass

class Programmer
{
    public static function makeSystem(){
        return ' start coding ' . '<br>';
    }
}

class AmateurProgrammer extends Programmer
{
    public static function maskeSytem(){
        $step1= 'Read Documentaion ' . '<br>';
        //memanggil elemen/value dari class parent
        $step2=parent::makeSystem();
        $step3= ' Error & Stuck ';
        
        return $step1 . $step2 . $step3;
    }
}

echo AmateurProgrammer::maskeSytem();