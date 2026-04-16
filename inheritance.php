<?php


//class parent
class User
{
    var $firstName = "Leonardo";
    var $lastName = "D Caprio";
    var $usernaem = "leo";

    function fullName(){
        return $this->firstName .' '. $this->lastName;
    }
}

//subclass 
//subclass akan mewarisi semua properti/method milik parent ya
class Customer extends User
{

}

//instance subclass
$c = new Customer;

//menjalankan method subclass
echo $c->firstName . '<br>';
echo $c-> lastName . '<br>';
echo $c->fullName();