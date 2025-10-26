<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootcamp en programación</title>
</head>
<body>
    <?php
    echo"<h2> USO DE VARIABLES </h2>";
    $nombre="Ana Pérez";
    $edad=18;
    if($edad>=18){
        $mensaje=" Eres mayor de edad ";
    }else{
        $mensaje=" Eres menor de edad ";
    }
    echo "Hola <strong> ".$nombre . " </strong> tu edad es " .$edad . 
    $mensaje;

    ?>
</body>
</html>