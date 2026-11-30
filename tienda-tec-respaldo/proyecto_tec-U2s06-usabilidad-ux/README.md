# proyecto_tec

## Entorno de desarrollo

El entorno se arma en GitHub Codespaces con `.devcontainer/`: PHP con `pdo_mysql`, MariaDB y Adminer.

- Verificar: `php entorno/verificar-entorno.php`
- Servir la aplicación: `php -S localhost:3000 -t public`
- Administrar la base: `php -S localhost:8080 -t dev` y abrir `/adminer.php`
- Datos de desarrollo: servidor `127.0.0.1`, puerto `3306`, base `proyecto`, usuario `app`

## Cómo recrear la base de datos

1. Con MariaDB iniciada: `mysql -u app -papp123 -h 127.0.0.1 proyecto < sql/esquema.sql`
2. Comprueba con este JOIN que los datos coinciden con `datos/datos.json`:

```sql
SELECT p.id, p.nombre, c.nombre AS categoria, p.precio,
       p.descripcion, p.stock, p.imagen
FROM productos p
INNER JOIN categorias c ON c.id = p.categoria_id
ORDER BY p.id;
```

3. Abre `http://localhost:3000/productos-bd.php`; debe mostrar el mismo contenido que `productos.php`.

Para regenerar los INSERT iniciales desde el JSON:

```bash
php sql/generar-inserts.php
```

## Con la base apagada

Al detener MariaDB, PHP no pudo conectarse mediante PDO y mostró un error de conexión. La base se volvió a iniciar con:

```bash
bash .devcontainer/iniciar-mariadb.sh
```

## Preguntas de la bitácora

1. Al guardar el nombre de la categoría una sola vez, el diseño evita repeticiones y permite corregir o renombrar una categoría sin modificar cada producto. Ahora, si alguien borra una categoría usada, la llave foránea impide que queden productos apuntando a una categoría inexistente.

2. El error que más sorprendió fue el de borrar una categoría con productos, porque la tabla padre ya no puede eliminarse si existen hijos. La regla que lo provocó fue la llave foránea `productos.categoria_id -> categorias.id`, sin borrado en cascada.

3. Al migrar los datos cambió su almacenamiento: los nombres de categoría dejaron de repetirse y pasaron a una relación por identificador. Se conservaron el mismo conjunto de campos que consume `Producto`: id, nombre, categoria, precio, descripcion, stock e imagen. Mantener ese conjunto hace compatible la vista y permite comparar el catálogo JSON con el catálogo de la base sin cambiar el contrato.