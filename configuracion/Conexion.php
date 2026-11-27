<?php

class Conexion
{
    public static function obtener(): PDO
    {
        $servidor = '127.0.0.1';
        $puerto = '3306';
        $baseDatos = 'laboratorio_ajax_eav';
        $usuario = 'root';
        $clave = '';

        $configuracionLocal = __DIR__ . '/conexion.local.php';
        if (file_exists($configuracionLocal)) {
            require $configuracionLocal;
        }

        $conexion = new PDO(
            "mysql:host=$servidor;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
            $usuario,
            $clave
        );
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    }
}
