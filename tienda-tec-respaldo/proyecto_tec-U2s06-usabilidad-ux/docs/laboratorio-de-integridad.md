# Laboratorio de integridad — U3S08

| # | Qué provoqué | Error (número y mensaje) | Regla de mi esquema que lo causó | Qué habría pasado con mi datos.json |
|---|---|---|---|---|
| 1 | Ítem con categoría inexistente | #1452 Cannot add or update a child row | FOREIGN KEY de productos.categoria_id hacia categorias.id | El artículo podría quedar sin una categoría válida o con una categoría inventada. |
| 2 | Categoría con nombre repetido | #1062 Duplicate entry | UNIQUE uq_categorias_nombre | En datos.json habría nombres duplicados y categorías inconsistentes. |
| 3 | Borrar una categoría con ítems | #1451 Cannot delete or update a parent row | FOREIGN KEY impide borrar categorías usadas por productos | Los productos quedarían sin categoría o habría que cambiar su categoría primero. |
| 4 | Ítem sin descripción | #1364 Field 'descripcion' doesn't have a default value | La columna descripcion es NOT NULL y no tiene DEFAULT | Faltaría información en la tarjeta y al contrato de datos. |
| 5 | Consulta con tabla mal escrita | #1146 Table 'proyecto.prodcutos' doesn't exist | El nombre real de la tabla es productos | La consulta no podría encontrar los artículos del archivo JSON. |
