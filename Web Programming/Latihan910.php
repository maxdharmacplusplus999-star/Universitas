<?php
$buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

echo "Perulangan 'foreach': \n <br>";
foreach ($buah as $index => $item) {
    echo "Buah ke-" . ($index + 1) . ": $item \n <br>";
}
?>