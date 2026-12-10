<html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pengguna</title>
</head>
<body>

    <form method="POST" action="">
        Nama: <input type="text" name="nama"><br>
        Umur: <input type="number" name="umur"><br>
        <input type="submit" value="Kirim">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = $_POST["nama"];
            $umur = $_POST["umur"];

            echo "Nama: " . $nama . "<br>";
            echo "Umur: " . $umur . " tahun";
        }
    ?>
</body>
</html>