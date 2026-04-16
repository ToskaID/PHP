<?php

//visibility
//public -> bisa digunakan dimana saja
//protected -> hanya bisa digunakan dalam class dan subclass saja
//private -> hanya bisa digunakan dalam class itu sendiri


//class parent
class User
{
    var $firstName = "Leonardo";
    var $lastName = "D Caprio";
    var $username = "leo";

    function fullName(){
        return $this->firstName .' '. $this->lastName;
    }

    protected function sayProtected(){
        return "hello protected";
    }

     private function sayPrivate(){
        return "hello private";
    }

    public function sayMe(){
        return $this->sayPrivate();
    }
}

//subclass 
//subclass akan mewarisi semua properti/method milik parent ya
class Customer extends User
{   
    //encapsulation method = menyembunyikan kerumitan  method sayProtected dari bagian kode yang lain
    public function sayParent(){
        return $this->sayProtected();
    }
}

$c = new Customer;
echo $c->sayParent();
echo "<br>"
echo $c->sayMe();
