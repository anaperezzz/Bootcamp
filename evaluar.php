<?php
$nota = $_POST["nota"];

switch (true) {
    case ($nota >= 9):
        echo "Resultado: Sobresaliente";
        break;
    case ($nota >= 7):
        echo "Resultado: Notable";
        break;
    case ($nota == 6):
        echo "Resultado: Aprobado";
        break;
    case ($nota < 6):
        echo "Resultado: Reprobado";
        break;
    default:
        echo "Nota no válida";
}
?>
