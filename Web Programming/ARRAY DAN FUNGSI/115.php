<?php
// Fungsi untuk mencari nilai tertinggi dalam array
function nilaiTertinggi($array) {
    return max($array); // Menggunakan fungsi max() untuk mencari nilai tertinggi
}

// Menggunakan fungsi
$angka = [12, 45, 67, 23, 89, 34];
$tertinggi = nilaiTertinggi($angka);

echo "Nilai tertinggi dalam array adalah: " . $tertinggi . "<br>";
?>