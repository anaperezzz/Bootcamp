<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];

    if ($numero % 2 == 0) {
        echo "El número $numero es <strong>par</strong>.";
    } else {
        echo "El número $numero es <strong>impar</strong>.";
    }
} else {
    echo "Por favor, envía un número desde el formulario.";
}
?>
