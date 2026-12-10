<?php
for ($i = 0; $i < 10; $i++) {
    echo "perulangan for ke $i<br>";
}

$a = 0;
while ($a < 10) {
    echo "perulangan while ke $a<br>";
    $a++;
}

$b = 0;
do {
    echo "perulangan do-while ke $b<br>";
    $b++;
} while ($b < 10);

// $buah = ["Apel", "Anggur", "Pisang", "Jeruk"];
$buah = [1 => "Apel", 2 => 'Anggur', 3 => 'Pisang', 4 => "Jeruk"];
foreach ($buah as $value) {
    echo "Nama buah $value<br>";
}

$buah = [1 => "Apel", 2 => 'Anggur', 3 => 'Pisang', 4 => "Jeruk"];
foreach ($buah as $key => $value) {
    echo "$key Nama buah $value<br>";
}