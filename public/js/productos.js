const categoria = document.getElementById('categoria');
const buscador = document.getElementById('buscar');
const contenedorFiltros = document.getElementById('filtros');
const resultados = document.getElementById('resultados');
const mensaje = document.getElementById('mensaje');
let temporizador;
let versionFiltros = 0;
let versionBusqueda = 0;

async function solicitar(url) {
    const respuesta = await fetch(url);
    if (!respuesta.ok) {
        throw new Error('No se pudieron cargar los datos.');
    }
    return await respuesta.json();
}

async function cargarFiltros() {
    clearTimeout(temporizador);
    const version = ++versionFiltros;
    ++versionBusqueda;
    contenedorFiltros.replaceChildren();
    resultados.replaceChildren();
    if (!categoria.value) {
        contenedorFiltros.textContent = 'Seleccione una categoría para ver sus filtros.';
        mensaje.textContent = 'Seleccione una categoría.';
        return;
    }
    mensaje.textContent = 'Cargando productos...';
    try {
        const parametros = new URLSearchParams({
            accion: 'apiGetFiltros',
            categoria_id: categoria.value
        });
        const filtros = await solicitar('index.php?' + parametros);
        if (version !== versionFiltros) {
            return;
        }

        for (const filtro of filtros) {
            const grupo = document.createElement('div');
            const etiqueta = document.createElement('label');
            etiqueta.textContent = filtro.nombre;
            etiqueta.htmlFor = 'filtro-' + filtro.id;
            const select = document.createElement('select');
            select.id = etiqueta.htmlFor;
            select.dataset.atributo = filtro.id;
            const todos = document.createElement('option');
            todos.value = '';
            todos.textContent = 'Todos';
            select.append(todos);
            for (const valor of filtro.valores) {
                const opcion = document.createElement('option');
                opcion.value = valor;
                opcion.textContent = valor;
                select.append(opcion);
            }
            select.addEventListener('change', () => {
                clearTimeout(temporizador);
                cargarProductos();
            });
            grupo.append(etiqueta, select);
            contenedorFiltros.append(grupo);
        }
        if (!filtros.length) {
            contenedorFiltros.textContent = 'No hay filtros disponibles.';
        }
        await cargarProductos();
    } catch (error) {
        if (version === versionFiltros) {
            mensaje.textContent = error.message;
        }
    }
}

async function cargarProductos() {
    if (!categoria.value) {
        return;
    }

    const version = ++versionBusqueda;
    const parametros = new URLSearchParams({
        accion: 'apiBuscar',
        categoria_id: categoria.value,
        buscar: buscador.value.trim()
    });

    contenedorFiltros.querySelectorAll('select').forEach(select => {
        if (select.value) {
            parametros.append(`filtros[${select.dataset.atributo}]`, select.value);
        }
    });
    try {
        const productos = await solicitar('index.php?' + parametros);
        if (version !== versionBusqueda) {
            return;
        }

        resultados.replaceChildren();
        for (const producto of productos) {
            const fila = document.createElement('tr');
            for (const valor of [producto.id, producto.nombre, producto.categoria]) {
                const celda = document.createElement('td');
                celda.textContent = valor;
                fila.append(celda);
            }
            resultados.append(fila);
        }
        mensaje.textContent = productos.length ? `Resultados: ${productos.length}` : 'No se encontraron productos.';
    } catch (error) {
        if (version === versionBusqueda) {
            mensaje.textContent = error.message;
        }
    }
}

categoria.addEventListener('change', cargarFiltros);
buscador.addEventListener('input', () => {
    clearTimeout(temporizador);
    ++versionBusqueda;
    temporizador = setTimeout(cargarProductos, 400);
});
