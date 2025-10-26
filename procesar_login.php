<?php

$usuario=$_GET['usuario'];
$password=$_GET['password'];
$clave="1234";
$user="usuario1";
if($usuario==$user && $password==$clave){
    echo "Bienvenido al sistema";
}else{
    header("location:login.php?error=true");
}
?>