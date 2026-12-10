<?php 

// 1. Class Induk (Parent Class)
class Komputer
{
    // Public: Dapat diakses dari mana saja (luar class, class ini, maupun class turunan)
    public string $merk = "Lenovo";

    // Protected: Hanya dapat diakses di dalam class ini dan class turunannya
    protected string $processor = "Intel Core i7";

    // Private: Hanya dapat diakses secara internal di dalam class ini saja
    private string $serialNumber = "SN-99201-XYZ";

    public function getPrivateData(): string
    {
        // Membuktikan private BISA diakses dari dalam class-nya sendiri
        return "Akses dari dalam class induk -> Serial Number: " . $this->serialNumber;
    }
}

// 2. Class Turunan (Child Class)
class Laptop extends Komputer
{
    public function getProtectedData(): string
    {
        // Membuktikan protected BISA diakses oleh class turunan
        return "Akses dari class turunan -> Processor: " . $this->processor;
    }

    public function cobaAksesPrivate(): string
    {
        // Baris ini akan Error karena private TIDAK BISA diakses oleh class turunan
         return $this->serialNumber;
        return "Private milik induk tidak bisa diakses langsung di sini.";
    }
}

// --- Pengujian dan Pembuktian ---
$laptopSaya = new Laptop();

// A. Akses PUBLIC (Berhasil)
echo $laptopSaya->merk . "<br>";

// B. Akses PROTECTED
// Melalui method class turunan (Berhasil)
echo $laptopSaya->getProtectedData() . "<br>";

// C. Akses PRIVATE
// Melalui method milik class induknya sendiri (Berhasil)
echo $laptopSaya->getPrivateData() . "<br>";