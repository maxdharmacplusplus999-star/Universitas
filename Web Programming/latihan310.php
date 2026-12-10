<?php
// Mendefinisikan variabel
$a = true;
$b = false;

echo "Nilai A: " . ($a ? "true" : "false") . "\n <br>";
echo "Nilai B: " . ($b ? "true" : "false") . "\n <br>";

// Operasi logika AND
echo "A AND B: " . (($a && $b) ? "true" : "false") . "\n <br>";

// Operasi logika OR
echo "A OR B: " . (($a || $b) ? "true" : "false") . "\n <br>";

// Operasi logika NOT
echo "NOT A: " . ((!$a) ? "true" : "false") . "\n <br>";
echo "NOT B: " . ((!$b) ? "true" : "false") . "\n <br>";

// Operasi logika XOR (exclusive OR)
echo "A XOR B: " . (($a xor $b) ? "true" : "false") . "\n <br>";
?>