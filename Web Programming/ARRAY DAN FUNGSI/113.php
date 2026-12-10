<?php
$angka = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

$ganjil = [];
$genap = [];

// Memisahkan angka ganjil dan genap
foreach ($angka as $nilai) {
    if ($nilai % 2 == 0) {
        $genap[] = $nilai;
    } else {
        $ganjil[] = $nilai;
    }
}

echo "Angka Ganjil: " . implode(", ", $ganjil) . "<br>";
echo "Angka Genap: " . implode(", ", $genap) . "<br>";
?>