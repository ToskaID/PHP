<?php

//install package faker untuk membuat data dumy
//menggunakan command composer require fakerphp/faker

//agar bisa munggakan class class yang ada di vendor
//membuat path absolute dengan method __DIR__
require __DIR__ . '/vendor/autoload.php';

//menggunakan
use Faker\Factory;

$faker = Factory::create();

echo 'Name : ' . $faker->name . "<br>";
echo 'Alamat : ' . $faker->address . "<br>";