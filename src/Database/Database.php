<?php

namespace Database;

use mysqli;

class Database
{
    private static ?mysqli $conexion = null;

    public static function getConexion(): mysqli
    {

        if (self::$conexion === null) {
            self::$conexion = new mysqli('localhost', 'root', '3012', 'test', 3306);
        }

        return self::$conexion;
    }
}
