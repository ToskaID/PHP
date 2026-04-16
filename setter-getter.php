<?php
//salah satu fungsi setter getter adalah melalakukan preprocessing sebelum
//data itu disimpan atau di tampilkan
class User
{
    private $name;

    public function setName($name)
    {
        // Kita bersihkan spasi di depan/belakang dan paksa jadi huruf kecil
        // agar database kita konsisten.
        $this->firstName = strtolower(trim($name));
    }

    public function getName() {
        // Mengubah 'leonardo' jadi 'Leonardo'
        return ucfirst($this->firstName); 
    }
}


$user1 = new User;
$user1->setName("BAMBANG");
echo $user1->getName();