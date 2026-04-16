<?php

class Student
{
    //add properti
    var $name;
    var $country = "none";
}


//instance object from class Student
$studen1 = new Student;
$studen2 = new Student;

$studen1->name = "minsithar";
$studen2->name = "aurora";

echo $studen1->name . "<br>";
echo $studen2->name . "<br>";