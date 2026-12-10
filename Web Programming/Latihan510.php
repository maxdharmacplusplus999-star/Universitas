<?php
$nilai = 85;

echo "Nilai: $nilai \n <br>";

if ($nilai >= 90) {
    echo "Grade: A \n <br>";
} elseif ($nilai >= 80) {
    echo "Grade: B \n <br>";
} elseif ($nilai >= 70) {
    echo "Grade: C \n <br>";
} elseif ($nilai >= 60) {
    echo "Grade: D \n <br>";
} else {
    echo "Grade: E \n <br>";
}
?>