<?php

require_once __DIR__ . '/../layouts/rutas.php';
require_once __DIR__ . '/../../modelos/catalogo.php';

$css = '<link rel="stylesheet" href="' . rutaCityFarmac('assets/css/public.css') . '">
        <link rel="stylesheet" href="' . rutaCityFarmac('assets/css/header-footer.css') . '">';

$destacados = [];
$errorCatalogo = false;

try {
    $productos = listarProductosPublicos();

    usort($productos, static function (array $a, array $b): int {
        return ((float) $b['puntaje'] <=> (float) $a['puntaje'])
            ?: ((int) $a['id'] <=> (int) $b['id']);
    });

    foreach ($productos as $posicion => $producto) {
        if ($posicion < 10 || (int) $producto['destacado'] === 1) {
            $destacados[] = $producto;
        }
    }

    shuffle($destacados);
    $destacados = array_slice($destacados, 0, 6);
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
        <section class="cf-hero">
            <div class="cf-hero-texto">
                <p class="cf-etiqueta">Tu rutina, tu bienestar</p>
                <h1>Cuidarte se siente bien.</h1>
                <p>Descubrí productos de farmacia y perfumería para acompañarte en cada momento del día.</p>
                <a href="<?= rutaCityFarmac('views/public/catalogo.php') ?>" class="cf-boton">
                    Explorar productos →
                </a>
            </div>

            <div class="cf-hero-frascos">
                <div class="cf-frasco">
                    <span>Hydra Lab</span><strong>Daily Moisture</strong><span>50 ml</span>
                </div>
                <div class="cf-frasco cf-frasco--azul">
                    <span>Dermacare</span><strong>Solar Protect</strong><span>50 ml</span>
                </div>
                <div class="cf-frasco cf-frasco--durazno">
                    <span>Dermacare</span><strong>Pure Skin</strong><span>50 ml</span>
                </div>
            </div>
        </section>

        <section>
            <div class="cf-destacados-cabecera">
                <div>
                    <p class="cf-etiqueta">Seleccionados para vos</p>
                    <h2>Productos destacados</h2>
                </div>
                <a href="<?= rutaCityFarmac('views/public/catalogo.php') ?>">Ver todos →</a>
            </div>

            <?php if ($errorCatalogo): ?>
                <p>El catálogo no está disponible. Intentá nuevamente en unos minutos.</p>
            <?php elseif (!$destacados): ?>
                <p>No hay productos para mostrar</p>
            <?php endif; ?>

            <div class="cf-grilla">
                <?php foreach ($destacados as $p): ?>
                    <?php $estrellas = (int) round((float) $p['puntaje']); ?>

                    <article class="cf-tarjeta">
                        <div class="cf-tarjeta-imagen">
                            <img src="<?= rutaCityFarmac($p['imagen'] ?: 'assets/img/products/solar.svg') ?>"
                                 alt="<?= escaparDato($p['nombre']) ?>">
                        </div>

                        <p class="cf-marca"><?= escaparDato($p['marca']) ?></p>
                        <h3 class="cf-nombre"><?= escaparDato($p['nombre']) ?></h3>

                        <p class="cf-puntaje">
                            <?= str_repeat('★', $estrellas) . str_repeat('☆', 5 - $estrellas) ?>
                            (<?= number_format((float) $p['puntaje'], 1, ',', '.') ?>)
                        </p>

                        <div class="cf-tarjeta-pie">
                            <span class="cf-precio">
                                $ <?= number_format((float) $p['precio'], 2, ',', '.') ?>
                            </span>

                            <a href="<?= rutaCityFarmac('views/public/detalle.php') ?>?id=<?= (int) $p['id'] ?>"
                               class="cf-boton-detalle">
                                Ver detalle ↗
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>

</html>