<?php
class Karyawan
{
    public $name;
    public $gaji;

    public function __construct($name, $gaji)
    {
        $this->name = $name;
        $this->gaji = $gaji;
    }
}

class Manager extends Karyawan
{
    public $tunjangan;
    public function __construct($name, $gaji, $tunjangan)
    {
        parent::__construct($name, $gaji);
        $this->tunjangan = $tunjangan;
    }

    public function getToatalGaji()
    {
        return $this->gaji + $this->tunjangan;
    }
}

class Sales extends karyawan
{
    public $bonus;
    public $selling;

    public function __construct($nama, $gaji, $bonus, $selling)
    {
        parent::__construct($nama, $gaji);
        $this->bonus = $bonus;
        $this->selling = $selling;
    }

    public function getToatalGaji()
    {
        $tambahan = $this->bonus = $this->selling;
        return $this->gaji = $tambahan;
    }
}

$manager = new Manager("Max", 3000000, 2000000);
echo "Total Gaji Manager; " . $manager->getToatalGaji();

$manager = new Manager("Farhan", 3000000, 5000000, 4);
echo "Total Gaji Manager; " . $manager->getToatalGaji();