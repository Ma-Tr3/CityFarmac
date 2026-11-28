<?php

require_once __DIR__ . '/../layouts/rutas.php';
require_once __DIR__ . '/../../data/almacen.php';
require_once __DIR__ . '/../../modelos/catalogo.php';

$css = '<link rel="stylesheet" href="' . rutaCityFarmac('assets/css/public.css') . '">
        <link rel="stylesheet" href="' . rutaCityFarmac('assets/css/header-footer.css') . '">';

$busqueda = trim(filter_input(INPUT_GET, 'q') ?? '');
$categoriaFiltro = filter_input(INPUT_GET, 'categoria') ?: '';
$marcaFiltro = filter_input(INPUT_GET, 'marca') ?: '';
$orden = filter_input(INPUT_GET, 'orden') ?: 'Destacados';

$productos = [];
$marcas = [];
$categorias = [];
$errorCatalogo = false;

try {
    $productosVisibles = listarProductosPublicos();
    $categoriasRegistradas = categoriasCatalogo();

    $marcas = array_unique(array_column($productosVisibles, 'marca'));
    sort($marcas, SORT_NATURAL | SORT_FLAG_CASE);

    $principales = [];

    foreach ($categoriasRegistradas as $categoria) {
        if ((int) $categoria['estado'] === 1 && $categoria['padre_id'] === null) {
            $principales[(int) $categoria['id']] = $categoria['nombre'];
            $categorias[$categoria['nombre']] = [$categoria['nombre']];
        }
    }

    foreach ($categoriasRegistradas as $categoria) {
        $padreId = (int) $categoria['padre_id'];

        if ((int) $categoria['estado'] === 1 && isset($principales[$padreId])) {
            $categorias[$principales[$padreId]][] = $categoria['nombre'];
        }
    }

    $productos = array_values(array_filter(
        buscarArray($productosVisibles, $busqueda),
        static function (array $producto) use ($categoriaFiltro, $marcaFiltro): bool {
            $coincideCategoria = $categoriaFiltro === ''
                || $producto['categoria'] === $categoriaFiltro
                || $producto['subcategoria'] === $categoriaFiltro;

            $coincideMarca = $marcaFiltro === '' || $producto['marca'] === $marcaFiltro;

            return $coincideCategoria && $coincideMarca;
        }
    ));

    usort($productos, static function (array $a, array $b) use ($orden): int {
        $prioridad = (int) $b['destacado'] <=> (int) $a['destacado'];

        if ($prioridad !== 0) {
            return $prioridad;
        }

        $comparacion = match ($orden) {
            'A-Z' => strcmp(normalizarBusqueda($a['nombre']), normalizarBusqueda($b['nombre'])),
            'Z-A' => strcmp(normalizarBusqueda($b['nombre']), normalizarBusqueda($a['nombre'])),
            'Menor precio' => (float) $a['precio'] <=> (float) $b['precio'],
            'Mayor precio' => (float) $b['precio'] <=> (float) $a['precio'],
            'Mejor puntaje' => (float) $b['puntaje'] <=> (float) $a['puntaje'],
            default => 0,
        };

        return $comparacion ?: ((int) $a['id'] <=> (int) $b['id']);
    });
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    $errorCatalogo = true;
}

require_once __DIR__ . '/../layouts/head.php';
?>

<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <main class="cf-contenedor">

        <p class="cf-migas"><a href="<?= rutaCityFarmac('views/public/inicio.php') ?>">Inicio</a> / Productos</p>
        <h1 class="cf-titulo-pagina">Encontrá tu próximo favorito.</h1>

        <div class="cf-catalogo">

            <aside class="cf-filtros">
                <h2>Categorías</h2>
                <a href="<?= rutaCityFarmac('views/public/catalogo.php') ?>" class="cf-filtro-link">Todos los productos</a>

                <?php foreach ($categorias as $grupo => $items): ?>
                    <p class="cf-filtro-grupo">▾ <?= htmlspecialchars($grupo) ?></p>
                    <?php foreach ($items as $item): ?>
                        <a href="<?= rutaCityFarmac('views/public/catalogo.php') ?>?categoria=<?= urlencode($item) ?>" class="cf-filtro-link">
                            <?= htmlspecialchars($item) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <form method="get">
                    <input name="q" placeholder="Buscar productos" value="<?= escaparDato($busqueda) ?>">
                    <input type="hidden" name="categoria" value="<?= escaparDato($categoriaFiltro) ?>">
                    <label for="marca" class="cf-filtro-etiqueta">Marca</label>
                    <select id="marca" name="marca" class="cf-select">
                        <option value="">Todas</option>
                        <?php foreach ($marcas as $m): ?>
                            <option value="<?= escaparDato($m) ?>" <?= $marcaFiltro === $m ? 'selected' : '' ?>>
                                <?= escaparDato($m) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="orden">Ordenar</label>
                        <select id="orden" name="orden">
                            <?php foreach (['Destacados', 'Menor precio', 'Mayor precio', 'Mejor puntaje', 'A-Z', 'Z-A'] as $o): ?>
                            <option value="<?= escaparDato($o) ?>" <?= $orden === $o ? 'selected' : '' ?>>
                                <?= escaparDato($o) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    
                    <button class="cf-boton">Buscar</button>
                </form>
            </aside>

            <section>
                <div class="cf-catalogo-barra">
                    <span class="cf-cantidad"><?= count($productos) ?> productos</span>

                </div>

                <?php if ($errorCatalogo): ?>
                    <p>El catálogo no está disponible. Intentá nuevamente en unos minutos.</p>
                <?php elseif (!$productos): ?>
                    <p>No hay productos para mostrar</p>
                <?php endif; ?>
                <div class="cf-grilla">
                    <?php foreach ($productos as $p): ?>
                        <article class="cf-tarjeta">
                            <div class="cf-tarjeta-imagen">
                                <img src="<?= rutaCityFarmac($p['imagen'] ?: 'assets/img/products/solar.svg') ?>"
                                alt="<?= escaparDato($p['nombre']) ?>">
                            </div>
                            <p class="cf-marca"><?= htmlspecialchars($p['marca']) ?></p>
                            <h3 class="cf-nombre"><?= htmlspecialchars($p['nombre']) ?></h3>
                            <p class="cf-puntaje">
                                <?php $estrellas = (int) round((float) $p['puntaje']); ?>
                                <?= str_repeat('★', $estrellas) . str_repeat('☆', 5 - $estrellas) ?>
                                (<?= number_format((float) $p['puntaje'], 1, ',', '.') ?>)
                            </p>
                            <div class="cf-tarjeta-pie">
                                <span class="cf-precio">$ <?= number_format((float) $p['precio'], 2, ',', '.') ?></span>
                                <a href="<?= rutaCityFarmac('views/public/detalle.php') ?>?id=<?= $p['id'] ?>" class="cf-boton-detalle">Ver detalle ↗</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>
    </main>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>