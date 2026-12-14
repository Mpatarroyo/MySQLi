<?php

use Controllers\UsuarioController;
use Views\VistaUsuario;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaUsuario();
$controller = new UsuarioController($vista);


//echo $controller->guardarUsuario("Daniela", "3125483150");

echo $controller->mostrarUsuarios();

