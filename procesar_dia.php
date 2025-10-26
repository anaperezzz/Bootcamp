<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $numero=$_POST["numero"];

    switch($numero){
        case 1:
            echo"Lunes";
            break;
            case 2:
                echo"Martes";
                break;
                case 3:
                    echo"Miercoles";
                    break;
                    case 4:
                        echo"Jueves";
                        break;
                        case 5:
                            echo"Viernes";
                            break;
                            case 6:
                                echo"Sábado";
                                break;
                                case 7:
                                    echo"Domingo";
                                    break;
    default:
    echo"El número debe ser entre 1 y 7";break;
    }
}else{
    echo"Acceso no permitido";
}
?>