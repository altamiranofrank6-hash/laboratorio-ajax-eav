<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Filtrado de productos</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
<header>
    <h1>Filtrado de productos</h1>
</header>
<main>
    <section class="controles">
        <div>
            <label for="categoria">Categoría</label>
            <select id="categoria">
                <option value="">Seleccione una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>">
                        <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="buscar">Buscar producto</label>
            <input id="buscar" type="search" placeholder="Escriba el nombre del producto">
        </div>
    </section>
    <section>
        <h2>Filtros</h2>
        <div id="filtros" class="filtros">
            <p>Seleccione una categoría para ver sus filtros.</p>
        </div>
    </section>
    <section>
        <h2>Resultados</h2>
        <p id="mensaje" role="status" aria-live="polite">Seleccione una categoría.</p>
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                    </tr>
                </thead>
                <tbody id="resultados"></tbody>
            </table>
        </div>
    </section>
</main>
<script src="public/js/productos.js"></script>
</body>
</html>
