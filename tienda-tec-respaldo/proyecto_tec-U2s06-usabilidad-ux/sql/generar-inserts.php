<?php
declare(strict_types=1);

$rutaJson = __DIR__ . '/../datos/datos.json';
$productos = json_decode(
    (string) file_get_contents($rutaJson),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$categorias = [];
foreach ($productos as $producto) {
    $nombre = (string) $producto['categoria'];
    if (!array_key_exists($nombre, $categorias)) {
        $categorias[$nombre] = count($categorias) + 1;
    }
}

$escapar = static fn(string $texto): string =>
    "'" . str_replace(["'", "\\"], ["''", "\\\\"], $texto) . "'";

echo "SET NAMES utf8mb4;\n\n";
echo "INSERT INTO categorias (id, nombre) VALUES\n";
$filasCategorias = [];
foreach ($categorias as $nombre => $id) {
    $filasCategorias[] = sprintf('    (%d, %s)', $id, $escapar($nombre));
}
echo implode(",\n", $filasCategorias) . ";\n\n";

echo "INSERT INTO productos\n";
echo "    (id, nombre, descripcion, precio, stock, categoria_id, imagen)\n";
echo "VALUES\n";
$filasProductos = [];
foreach ($productos as $producto) {
    $filasProductos[] = sprintf(
        '    (%d, %s, %s, %.2f, %d, %d, %s)',
        (int) $producto['id'],
        $escapar((string) $producto['nombre']),
        $escapar((string) $producto['descripcion']),
        (float) $producto['precio'],
        (int) $producto['stock'],
        $categorias[(string) $producto['categoria']],
        $escapar((string) $producto['imagen'])
    );
}
echo implode(",\n", $filasProductos) . ";\n";
