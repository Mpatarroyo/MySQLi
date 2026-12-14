<?php

namespace Controllers;

use Models\Usuario;
use Views\VistaUsuario;

class UsuarioController
{
    private VistaUsuario $vista;
    private Usuario $usuarioModel;

    public function __construct(VistaUsuario $vista)
    {
        $this->vista = $vista;
        $this->usuarioModel = new Usuario();
    }

    public function guardarUsuario(string $nombre, string $telefono): string
    {
        $ok = $this->usuarioModel->crear($nombre, $telefono);
        return $this->vista->mostrarMensaje($ok ? "Usuario creado." : "Error al crear el usuario.");
    }

    public function mostrarUsuarios(): string
    {
        $usuarios = $this->usuarioModel->obtenerTodos();
        return $this->vista->mostrarLista($usuarios);
    }

    public function actualizarUsuario(int $id, string $nombre, string $telefono): string
    {
        $ok = $this->usuarioModel->actualizar($id, $nombre, $telefono);
        return $this->vista->mostrarMensaje($ok ? "Usuario actualizado." : "Error al actualizar el usuario.");
    }

    public function eliminarUsuario(int $id): string
    {
        $ok = $this->usuarioModel->eliminar($id);
        return $this->vista->mostrarMensaje($ok ? "Usuario eliminado." : "Error al eliminar el usuario.");
    }
}
