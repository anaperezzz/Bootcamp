<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $option = $_POST['option'];

    switch($option){
        case 1:
            echo "has elegido ver perfil";
        break;
        case 2:
            echo "has elegido editar perfil";
        break;
        case 3:
            echo "has elegido cambair contraseña";
        break;
        case 4:
            echo "has elegido cerrar sesión";
        break;
    default:
    echo "Opcion no valida";
    break;
    }
}else{
        echo "Acceso no permitido";
    }
?>