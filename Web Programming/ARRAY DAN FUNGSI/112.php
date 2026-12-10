<?php
$nilai_siswa = [
    "Budi" => 85,
    "Ani" => 72,
    "Doni" => 90,
    "Dina" => 45
];

$total_nilai = 0;
$jumlah_siswa = count($nilai_siswa);

// Menghitung total nilai dan rata-rata
foreach ($nilai_siswa as $nama => $nilai) {
    $total_nilai += $nilai;
}

$rata_rata = $total_nilai / $jumlah_siswa;
echo "Rata-rata nilai siswa: " . $rata_rata . "<br>";

// Menentukan apakah siswa lulus atau tidak
foreach ($nilai_siswa as $nama => $nilai) {
    if ($nilai >= 70) {
        echo "$nama lulus dengan nilai $nilai.<br>";
    } else {
        echo "$nama tidak lulus dengan nilai $nilai.<br>";
    }
}
?>