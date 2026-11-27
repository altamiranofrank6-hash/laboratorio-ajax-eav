<?php
class ProductosModel
{
    private PDO $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::obtener();
    }

    public function categorias(): array
    {
        $sql = 'SELECT id, nombre FROM categorias ORDER BY nombre';
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filtros(int $categoriaId): array
    {
        $sql = 'SELECT a.id, a.nombre, v.valor
                FROM productos p
                JOIN valores_productos v ON v.id_producto = p.id
                JOIN atributos a ON a.id = v.id_atributo
                WHERE p.id_categoria = :categoria
                GROUP BY a.id, a.nombre, v.valor
                ORDER BY a.nombre, v.valor';
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['categoria' => $categoriaId]);
        $filtros = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $id = (int) $fila['id'];
            if (!isset($filtros[$id])) {
                $filtros[$id] = ['id' => $id, 'nombre' => $fila['nombre'], 'valores' => []];
            }
            $filtros[$id]['valores'][] = $fila['valor'];
        }
        return array_values($filtros);
    }

    public function buscar(int $categoriaId, string $texto, array $filtros): array
    {
        $sql = 'SELECT p.id, p.nombre, c.nombre AS categoria
                FROM productos p
                JOIN categorias c ON c.id = p.id_categoria
                WHERE p.id_categoria = :categoria AND p.nombre LIKE :nombre';
        $parametros = [
            'categoria' => $categoriaId,
            'nombre' => '%' . $texto . '%',
        ];

        $i = 0;
        foreach ($filtros as $atributo => $valor) {
            if (!ctype_digit((string) $atributo) || !is_string($valor) || $valor === '') {
                continue;
            }

            $sql .= " AND EXISTS (
                SELECT 1 FROM valores_productos v
                WHERE v.id_producto = p.id
                  AND v.id_atributo = :atributo$i
                  AND v.valor = :valor$i
            )";
            $parametros["atributo$i"] = (int) $atributo;
            $parametros["valor$i"] = $valor;
            $i++;
        }

        $sql .= ' ORDER BY p.nombre';
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
