<?php
class Conexion
{
    public static function obtener(): PDO
    {
        return new PDO(
            'mysql:host=127.0.0.1;port=58475;dbname=laboratorio_ajax_eav;charset=utf8mb4',
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
}
