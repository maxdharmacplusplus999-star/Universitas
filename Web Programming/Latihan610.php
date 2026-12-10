<?php
$hari = "Senin";

echo "Hari ini: $hari \n <br>";

switch ($hari) {
    case "Senin":
        echo "Hari kerja pertama dalam seminggu.\n <br>";
        break;
    case "Sabtu":
        echo "Hari untuk bersantai atau liburan!\n <br>";
        break;
    case "Minggu":
        echo "Hari libur nasional!\n <br>";
        break;
    default:
        echo "Hari biasa lainnya.\n <br>";
        break;
}
?>