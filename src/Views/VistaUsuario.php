<?php

namespace Views;

class VistaUsuario
{
    public function mostrarLista(array $usuarios): string
    {
        if (count($usuarios) === 0) {
            return "No hay usuarios registrados.<br>";
        }

        $salida = "";
        foreach ($usuarios as $usuario) {
            $salida .= "ID: {$usuario['id']} | Nombre: {$usuario['nombre']} | Teléfono: {$usuario['telefono']}<br>";
        }

        return $salida;
    }

    public function mostrarMensaje(string $mensaje): string
    {
        return $mensaje . "<br>";
    }
}
