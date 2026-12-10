<?php
class Person
{
    public $name;
    public $address;
    public $country;
    const COUNTRY_DEFAULT = 'Indonesia'; // constant

    // Constructor
    public function __construct($name, $address) // parameter
    {
        $this->name = $name;
        $this->address = $address;
        $this->country = self::COUNTRY_DEFAULT;
    }

    // Menampilkan data
    public function getinfo()
    {
        echo "<br> ---------------------------- <br>";
        echo "Nama : " . $this->name . "<br>";
        echo "Alamat : " . $this->address . "<br>";
        echo "Negara : " . $this->country . "<br>";
    }
}


$m = new Person('Max', 'Maluku'); // M embuat object
$m->getinfo(); // Menampilkan data

$f = new Person('Farhan', 'Jambi'); // Membuat object
$f->getinfo(); // Menampilkan data

// Mengakses constant dari luar class
echo "Default Negara : " . Person::COUNTRY_DEFAULT;