**Resumen:** con un índice parcial y agregando los pedidos antes de cruzarlos con `clientes`, la query debería bajar de unos 700 ms a unos 80-150 ms. Para llegar a 1-5 ms hace falta tener los totales precalculados, pero con 10 ejecuciones por minuto no creo que te compense todavía. Los tiempos futuros son estimaciones mías a partir de tu plan; los actuales salen del plan.

Antes de desplegar, mira una cosa: agrupas por `c.nombre`, así que **dos clientes que se llamen igual salen sumados como si fueran uno**. La versión optimizada lo corrige, y eso puede cambiar el resultado.

### Dónde se van los 705 ms

| Paso | Tiempo | % |
|---|---|---|
| Seq scan de `pedidos` (lee 2.000.000 de filas y descarta 1.800.492) | 325 ms | 46 % |
| 199.508 búsquedas en `clientes`, una por pedido | 199 ms | 28 % |
| Ordenar por nombre, con 8 MB volcados a disco | 141 ms | 20 % |
| Agregar y quedarse con los 20 primeros | 40 ms | 6 % |

El cuello de botella principal es el seq scan, pero arreglar solo eso dejaría intacta la otra mitad del tiempo.

**Explicación técnica:**

1. **Los filtros no pueden usar un índice normal.** `EXTRACT(YEAR FROM creado_en)` y `LOWER(estado)` aplican una función a la columna. De todos modos, ahora mismo solo tienes las claves primarias.
2. **El planificador va a ciegas.** Estima 50 filas y salen 199.508, unas 4.000 veces más. No tiene estadísticas de esas expresiones y aplica un 0,5 % por defecto a cada una: 2.000.000 × 0,005 × 0,005 = 50. Por eso elige un nested loop, que es buena idea para 50 filas y mala para 200.000.
3. **Se cruza antes de agregar.** El nombre solo hace falta para las 20 filas finales.
4. **La ordenación no cabe en memoria** (`external merge  Disk: 8008kB`). Probablemente `work_mem` sigue en los 4 MB de serie.

[…]

### Índices recomendados

Basta con uno:

```sql
-- Parcial: solo contiene pedidos enviados, así que ocupa menos y no penaliza el resto.
-- creado_en como clave: permite ir directamente al rango de 2026.
-- INCLUDE: cliente_id y total viajan en el índice y no hace falta leer la tabla.
CREATE INDEX CONCURRENTLY idx_pedidos_enviados_fecha
ON pedidos (creado_en)
INCLUDE (cliente_id, total)
WHERE LOWER(estado) = 'enviado';
```

Acompáñalo de esto:

```sql
-- Enseña al planificador cuántos pedidos están realmente enviados (PostgreSQL 14+)
CREATE STATISTICS st_pedidos_estado_lower ON (LOWER(estado)) FROM pedidos;

-- Calcula esas estadísticas y permite el index-only scan
VACUUM (ANALYZE) pedidos;
```

[…]

### Query optimizada

```sql
WITH top_clientes AS (
    SELECT
        p.cliente_id,
        COUNT(*)     AS pedidos,   -- igual que COUNT(p.id), porque id es clave primaria
                                   -- y nunca es NULL; así no hace falta en el índice
        SUM(p.total) AS importe
    FROM pedidos p
    WHERE p.creado_en >= '2026-01-01'       -- rango en lugar de EXTRACT(YEAR ...):
      AND p.creado_en <  '2027-01-01'       -- ahora sí puede usar el índice
      AND LOWER(p.estado) = 'enviado'       -- debe coincidir con el WHERE del índice;
                                            -- déjalo como literal, no como parámetro
    GROUP BY p.cliente_id                   -- agrupa por cliente real, no por nombre
    ORDER BY importe DESC
    LIMIT 20                                -- recorta ANTES de cruzar con clientes
)
SELECT c.nombre, t.pedidos, t.importe
FROM top_clientes t
JOIN clientes c ON c.id = t.cliente_id      -- 20 búsquedas en lugar de 199.508
ORDER BY t.importe DESC;                    -- el JOIN no garantiza el orden
```

[…]
