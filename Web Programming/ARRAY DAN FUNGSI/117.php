<?php
// Fungsi untuk menghitung luas lingkaran
function luasLingkaran($jari_jari) {
    return pi() * pow($jari_jari, 2); // rumus luas: π * r^2
}

// Fungsi untuk menghitung keliling lingkaran
function kelilingLingkaran($jari_jari) {
    return 2 * pi() * $jari_jari; // rumus keliling: 2 * π * r
}

// Menggunakan fungsi
$jari_jari = 7;
$luas = luasLingkaran($jari_jari);
$keliling = kelilingLingkaran($jari_jari);

echo "Luas Lingkaran dengan jari-jari $jari_jari adalah: " . number_format($luas, 2) . "<br>";
echo "Keliling Lingkaran dengan jari-jari $jari_jari adalah: " . number_format($keliling, 2) . "<br>";
?>