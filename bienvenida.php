<?php

$usuario = $_POST["usuario"];
$clave = $_POST["clave"];

// Usuario y contraseña definidos en el código
$usuarioCorrecto = "admin";
$claveCorrecta = "1234";

// Verificación
if($usuario == $usuarioCorrecto && $clave == $claveCorrecta){

    echo "<h1>Bienvenido, ".$usuario."</h1>";
    echo "<p>Has iniciado sesión correctamente.</p>";

}else{

    echo "<h1>Acceso denegado</h1>";
    echo "<p>Usuario o contraseña incorrectos.</p>";

}

?>