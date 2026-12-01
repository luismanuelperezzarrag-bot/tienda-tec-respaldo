<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/ProductoDAO.php';
require_once __DIR__ . '/../src/datos/CategoriaDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));
$categoriaSeleccionada = trim((string) ($_GET['categoria'] ?? ''));
$errorCategoria = '';
$productos = [];
$categorias = [];
$servicioDisponible = true;

try {
    $conexion = conectar();
    $dao = new ProductoDAO($conexion);
    $categoriaDAO = new CategoriaDAO($conexion);
    $categorias = $categoriaDAO->obtenerTodas();
    if ($categoriaSeleccionada !== '') {
        if (!$categoriaDAO->existe($categoriaSeleccionada)) {
            throw new OutOfBoundsException("La categoría '$categoriaSeleccionada' no existe.");
        }
        $productos = $dao->buscarPorCategoria($categoriaSeleccionada);
    } elseif ($busqueda !== '') {
        $productos = $dao->buscarPorNombre($busqueda);
    } else {
        $productos = $dao->obtenerTodos();
    }
} catch (OutOfBoundsException $error) {
    $errorCategoria = $error->getMessage();
    http_response_code(404);
} catch (AccesoDatosException $error) {
    $servicioDisponible = false;
    marcarServicioNoDisponible();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tec - Productos</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Productos</h1>
        <nav aria-label="principal">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php" aria-current="page">Catálogo</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Catálogo</h2>
        <a href="agregar-producto.php" class="boton-agregar">Agregar producto +</a>

        <form class="busqueda" method="get" action="productos.php" role="search">
            <label for="q">Buscar por nombre:</label>
            <input type="search" name="q" id="q" value="<?= escapar($busqueda) ?>">
            <button type="submit">Buscar</button>
        </form>

        <nav aria-label="Filtrar por categoría" style="margin-bottom: 16px;">
            <a class="etiqueta-categoria" href="productos.php">Todas</a>
            <?php foreach ($categorias as $categoria): ?>
                <?php $nombreCat = $categoria->obtenerNombre(); ?>
                <a class="etiqueta-categoria" href="productos.php?categoria=<?= urlencode($nombreCat) ?>">
                    <?= escapar($nombreCat) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (!$servicioDisponible): ?>
            <?php mostrarAvisoServicio(); ?>
        <?php elseif ($errorCategoria !== ''): ?>
            <p><?= escapar($errorCategoria) ?></p>
            <a class="boton-agregar" href="productos.php">Ver todos los productos</a>
        <?php elseif ($productos === []): ?>
            <?php if ($busqueda !== ''): ?>
                <p>No encontramos productos con ese nombre.</p>
            <?php else: ?>
            <p>No hay productos registrados en esta categoría.</p>
            <?php endif; ?>
        <?php else: ?>
            <section class="tarjetas-productos">
                <?php foreach ($productos as $producto): ?>
                    <?php mostrarTarjetaProducto($producto, 3); ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2026 Tienda Tec. Todos los derechos reservados</p>
    </footer>
</body>
</html>