<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio1 Dia 2</title>
</head>
<body>
    <?php
    $nombre="Ana Maria Pérez";
    $edad=18;
    $nota=10;
    if($edad>=6){
        $mensaje=" Aprobado";
    }else{
        $mensaje=" No pasaste ";
    }
    echo "Hola <strong> ".$nombre . " </strong> tu edad es " .$edad . " Tu nota es " .$nota . " y estas: " .
    $mensaje ;

    ?>
</body>
</html>