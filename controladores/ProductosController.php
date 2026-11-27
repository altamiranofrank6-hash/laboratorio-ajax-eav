<?php
class ProductosController
{
    private ProductosModel $modelo;

    public function __construct()
    {
        $this->modelo = new ProductosModel();
    }

    public function index(): void
    {
        $categorias = $this->modelo->categorias();
        require __DIR__ . '/../vistas/productos.php';
    }

    public function apiGetFiltros(): void
    {
        $categoria = filter_input(INPUT_GET, 'categoria_id', FILTER_VALIDATE_INT);
        if (!$categoria || $categoria < 1) {
            $this->json(['error' => 'Seleccione una categoría válida.'], 400);
            return;
        }
        $this->json($this->modelo->filtros($categoria));
    }

    public function apiBuscar(): void
    {
        $categoria = filter_input(INPUT_GET, 'categoria_id', FILTER_VALIDATE_INT);
        if (!$categoria || $categoria < 1) {
            $this->json(['error' => 'Seleccione una categoría válida.'], 400);
            return;
        }
        $texto = isset($_GET['buscar']) && is_string($_GET['buscar']) ? trim($_GET['buscar']) : '';
        $filtros = isset($_GET['filtros']) && is_array($_GET['filtros']) ? $_GET['filtros'] : [];
        $this->json($this->modelo->buscar($categoria, $texto, $filtros));
    }

    private function json(array $datos, int $estado = 200): void
    {
        http_response_code($estado);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
