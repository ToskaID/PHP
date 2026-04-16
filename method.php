<?php

class Student
{
    //add properti
    var $name;
    var $country = "none";

    //add method
    function sayHello(){
        return "Hello, Bahlull...!!!!";
    }
}


//instance object from class Student
$studen1 = new Student;
$studen2 = new Student;

//init value properti
$studen1->name = "minsithar";
$studen2->name = "aurora";

//print properti name
echo $studen1->name . "<br>";
echo $studen2->name . "<br>";

//print method
echo $studen1->sayHello() ."<br>";
echo $studen2->sayHello() ."<br>";
