<?php
// Kelas abstract tidak bisa dibuat objek langsung
abstract class Vehicle
{
    // Method abstrak: wajib diimplementasikan oleh kelas turunan
    abstract public function move(): void;

    // Method umum (non-abtrak)
    public function start(): void
    {
        echo "Kendaraan dinyalakan...<br>";
    } 
}
// Kelas turunan pertama
class Car extends Vehicle
{
    public function move(): void 
    {
        echo "Mobil sedang berjalan di jalan raya <br>";
    }
}

// Kelas turunan kedua
class Bike extends Vehicle
{
    public function move(): void 
    {
        echo "Sepeda sedang dikayuh di jalur sepeda <br>";
    }
}

// Kelas turunan ketiga 
class Airplane extends Vehicle
{
    public function move(): void 
    {
        echo "Pesawat sedang terbang di udara <br>";
    }
}

// ___ Demonstrasi Abstraksi & Polimorfisme ___
$car = new Car();
// $car->start(); // method umum dari abstract class
// $car->move()

$bike = new Bike();
$bike->start();
$bike->move();
echo"----------------------------------------<br>";

$airplane = new Airplane();
$airplane->start();
$airplane->move();
echo"----------------------------------------<br>";
$vehicles = [
    new Bike(),
    new Airplane()
];

foreach ($vehicles as $v) {
    $v->start();
    $v->move();
    echo"----------------------------------------<br>";
}