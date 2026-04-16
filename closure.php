<?php

//Closure atau sering disebut Anonymous Function adalah sebuah fungsi yang tidak memiliki nama 
// dan bisa disimpan ke dalam variabel, atau dikirim sebagai argumen ke fungsi lain.


// Closure (disimpan ke variabel)
$sapaClosure = function($nama) {
    return "Halo, $nama! <br>";
};

echo $sapaClosure("Budi"); // Output: Halo, Budi!

//menangkap variabel yang ada di luarnya menggunakan kata kunci use
$diskon = 10000;

$hitungTotal = function($harga) use ($diskon) {
    return $harga - $diskon;
};

echo $hitungTotal(50000); // Output: 40000