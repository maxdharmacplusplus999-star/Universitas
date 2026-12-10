<?php
$produk = [
    ["nama" => "Laptop", "kategori" => "Elektronik", "harga" => 5000000],
    ["nama" => "Smartphone", "kategori" => "Elektronik", "harga" => 3000000],
    ["nama" => "Meja", "kategori" => "Furniture", "harga" => 1000000],
    ["nama" => "Kursi", "kategori" => "Furniture", "harga" => 1500000],
    ["nama" => "Buku", "kategori" => "Stationery", "harga" => 50000]
];

$kelompokkan_produk = [];

// Mengelompokkan produk berdasarkan kategori
foreach ($produk as $item) {
    $kelompokkan_produk[$item['kategori']][] = $item;
}

// Menampilkan produk per kategori
foreach ($kelompokkan_produk as $kategori => $produk_kategori) {
    echo "Kategori: $kategori<br>";

    foreach ($produk_kategori as $item) {
        echo "- " . $item['nama'] . " (Rp " . number_format($item['harga'], 0, ',', '.') . ")<br>";
    }

    echo "<br>";
}
?>