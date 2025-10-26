<?php
$productos = [
    "Café" => 1.50,
    "Pan dulce" => 0.75,
    "Jugo natural" => 1.25,
    "Empanada" => 0.90
];

foreach ($productos as $nombre => $precio) {
    echo "$nombre - $".$precio."<br>";
}
?>
