<?php

class Student
{
    //add properti
    var $lastName;
    var $firstName;
  

    //add method
    function sayHello(){

        //gunakan $this jika memanggil properti / method di dalam class itu sendiri
        return 'Hello,' .' '.$this->firstName .' '. $this->lastName;
    }
}


//instance object from class Student
$studen1 = new Student;
$studen2 = new Student;

//init value properti
$studen1->firstName = "Minsithar";
$studen1->lastName = "Tarik";

//init value properti
$studen2->firstName = "Aurora";
$studen2->lastName = "beku";



//print method
echo $studen1->sayHello() ."<br>";
echo $studen2->sayHello() ."<br>";

