<?php
require __DIR__ . '/configuracion/Conexion.php';
require __DIR__ . '/modelos/ProductosModel.php';
require __DIR__ . '/controladores/ProductosController.php';

try {
    $controlador = new ProductosController();
    $accion = $_GET['accion'] ?? 'index';
    if (!in_array($accion, ['index', 'apiGetFiltros', 'apiBuscar'], true)) {
        http_response_code(404);
        exit('Página no encontrada');
    }
    $controlador->$accion();
} catch (Throwable $error) {
    http_response_code(500);
    if (isset($_GET['accion']) && $_GET['accion'] !== 'index') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'No se pudieron cargar los datos.']);
    } else {
        echo 'No se pudo conectar con la base de datos.';
    }
}
