# Revisión de Código Limpio — U3S09

| # | Principio | Qué encontré (archivo y método) | Qué cambié | Commit |
|---|---|---|---|---|
| 1 | Comentarios útiles (cap. 4) | `conectar.php:conectar()` tenía comentarios que no explicaban el envoltorio del error; faltaba el porqué de la excepción propia. | Se conservó un comentario breve sobre la frontera y se agregó la justificación de `AccesoDatosException`. | Pendiente |
| 2 | Manejo de errores (cap. 7) | Los errores de PDO podían salir de `conectar()` y no existía una excepción propia para las vistas. | `conectar()` y `ProductoDAO::leerRegistros()` convierten `PDOException` en `AccesoDatosException` y registran el detalle técnico. | Pendiente |
| 3 | Fronteras o DRY (cap. 12) | Las vistas dependían de JSON o contenían SQL; el aviso de servicio no tenía una función compartida. | Las tres vistas usan `ProductoDAO`, el aviso vive en `vistas.php` y las categorías se separaron en `CategoriaDAO`. | Pendiente |
