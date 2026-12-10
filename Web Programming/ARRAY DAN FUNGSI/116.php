<?php
// Fungsi untuk menjumlahkan semua elemen dalam array
function jumlahkanArray($array) {
    $total = 0;
    foreach ($array as $nilai) {
        $total += $nilai;
    }
    return $total;
}

// Menggunakan fungsi
$angka = [10, 20, 30, 40, 50];
$jumlah = jumlahkanArray($angka);

echo "Jumlah semua angka dalam array adalah: " . $jumlah . "<br>";
?>