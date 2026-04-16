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
    //menambhakan properti & method pada subclass
    var $city;
    var $country;

    function location()
    {
        return  $this->city .', '. $this->country;
    }

    //ovveride method 
    function fullName()
    {
        return "Hallo saya " . $this->firstName .' '. $this->lastName .", saya berasal dari " .  $this->city .' - '. $this->country; ;
    
    }

}

//instance subclass
$c = new Customer;

//init value
$c->city="Bekasi";
$c->country="Indonesia";

//menjalankan method subclass
echo $c->fullName();
echo "<br>";
echo $c->location();