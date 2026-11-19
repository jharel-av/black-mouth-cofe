# 🚀 Plan de Acción Realista: HuellaVet en Laravel (Clínica + Pet Shop)

Antes de empezar, una aclaración rápida sobre el comando que mencionaste:
* El comando correcto es **`php artisan make:model Nombre -m`** (primero el modelo, y `-m` le dice a Laravel *"créame también su migración"*).
* **Regla de oro de Laravel:** El modelo va en **Singular y Mayúscula** (`Cliente`, `Mascota`, `Venta`), y Laravel crea automáticamente la tabla en **plural y minúsculas** (`clientes`, `mascotas`, `ventas`).

---

## 1. Análisis Completo: ¿Qué cuenta como "Servicio" vs. "Producto"?

En nuestra tabla unificada `productos`, usamos el campo booleano **`es_servicio`**:
* **`es_servicio = false` (Producto físico):** Tiene stock real, se guarda en almacén/refrigeradora, puede vencer y **descuenta stock** al venderse o aplicarse.
* **`es_servicio = true` (Servicio intangible):** Es tiempo, mano de obra o uso de equipos. Su `stock` siempre se ignora (no se agota ni lanza alerta de stock bajo).

### Catálogo real de Servicios (`es_servicio = true`) en una Veterinaria + Pet Shop

| Categoría | Ejemplos concretos de Servicios | Cómo se cobra |
| :--- | :--- | :--- |
| **1. Consultas Médicas** | Consulta general, consulta de especialidad (dermatología, oftalmología), consulta de emergencia/nocturna, control post-operatorio, emisión de certificado de salud/viaje. | Unidad por atención. |
| **2. Procedimientos Menores** | Retiro de puntos, curación de herida, limpieza ótica, drenaje de glándulas anales, corte de uñas médico, aplicación de inyectable (solo mano de obra), colocación de vía endovenosa. | Por procedimiento realizado. |
| **3. Laboratorio e Imágenes** | Hemograma completo, bioquímica sanguínea, citología ótica, raspado cutáneo, examen coprológico, radiografía, ecografía abdominal, test rápido (parvovirus/distemper/FeLV). | Por prueba solicitada. |
| **4. Cirugías y Quirófano** | Esterilización (ovariohisterectomía), castración (orquiectomía), limpieza dental (profilaxis), extirpación de masas/lipomas, sutura de herida, cesárea. | Por cirugía (a veces según rango de peso: perro pequeño/mediano/grande). |
| **5. Hospitalización / Estancia** | Día de internamiento (jaula/box), monitoreo nocturno, sesión de fluidoterapia/oxigenoterapia (el servicio de cuidado; la bolsa de suero puede ir incluida o aparte). | Por día o turno de 12 h. |
| **6. Estética / Grooming (Pet Shop)** | Baño estético (talla S/M/L), baño medicado (con clorhexidina), corte de pelo, deslanado, limpieza de oídos estética. | Por sesión según talla/pelo. |
| **7. Paquetes / Planes** | Plan Bienestar Cachorro, Plan Adulto Anual, Plan Senior (como los que salen en la Interfaz 8 del PDF). | Por suscripción o paquete. |

### Caso especial: Vacunas y Desparasitaciones (¿Producto o Servicio?)
En la vida real, una vacuna tiene el **frasco físico** (que está en la refri y tiene stock) más la **aplicación**.
* **Forma simple para tu proyecto:** Registra las vacunas y desparasitantes como **`es_servicio = false`** (con su stock físico) y pon en `precio_venta` el precio final que ya incluye la aplicación (ej. *Vacuna Triple Felina — S/ 65.00*). Así controlas el inventario de tu refrigeradora sin obligar al cajero a cobrar dos líneas separadas por cada vacuna.

### Catálogo de Productos Físicos (`es_servicio = false`)
* **Farmacia:** Antibióticos (tabletas/frascos), antiinflamatorios, gotas óticas, sueros, suplementos (Omega 3).
* **Preventivos:** Vacunas (Séxtuple, Triple felina, Antirrábica, FeLV), pipetas antipulgas, pastillas antiparasitarias.
* **Pet Shop:** Alimento balanceado (bolsas o a granel), snacks, juguetes, correas, arneses, collares isabelinos, arena para gatos, champús, camas.

---

## 2. Recorte Realista de Tablas (Versión Universitaria Limpia)

Como recién empiezan Laravel y aún no ven Modelos/Relaciones, meter 17 o 21 tablas con JSONs complejos y colas de mensajería es un suicidio académico. Vamos a podar sin perder nada importante:

### ¿Qué tablas ELIMINAMOS para simplificar el proyecto?
1. ❌ **`movimientos_inventario` (Kardex):** Por ahora basta con sumar/restar directamente `productos.stock`.
2. ❌ **`recordatorios`:** Enviar WhatsApp/SMS requiere colas (Queues) y APIs externas. En su lugar, el Dashboard simplemente consulta qué vacunas vencen en los próximos 7 días y qué citas hay hoy.
3. ❌ **`pagos`:** Para no complicar la caja con pagos parciales múltiples, ponemos `metodo_pago` (`efectivo`, `yape_plin`, `tarjeta`, `transferencia`) y `estado` (`pagada`, `pendiente`, `anulada`) directamente en `ventas`.
4. ❌ **`cirugias` y `examenes`:** En esta versión, una cirugía se agenda en `citas` (`tipo_atencion = 'cirugia'`) y se documenta en `consultas`; los exámenes se anotan en las observaciones de la consulta y se cobran como un **servicio** en `detalle_ventas`.
5. ❌ **`receta_items`:** En lugar de otra tabla intermedia compleja, la receta se guarda en un campo `tratamiento_receta` (`TEXT`) dentro de `consultas`.
6. ❌ **`veterinarios` y `historiales_clinicos`:** Se absorben en `users` y `mascotas` respectivamente.

### ✅ Arquitectura Final Recomendada: **11 Tablas** (1 que ya trae Laravel + 10 nuevas)

Cubre **el Dashboard completo del PDF**, **Clínica Veterinaria**, **Vacunas**, **Hospitalización** y **Pet Shop / Caja**, usando **100% convenciones de Laravel** y sin campos JSON complicados:

| # | Tabla | Comando Artisan | Para qué sirve |
| :---: | :--- | :--- | :--- |
| 1 | **`users`** | *(Ya viene en Laravel)* | Login, recepcionistas y veterinarios (agregamos `rol`, `nro_colegiatura`, `especialidad`, `telefono`). |
| 2 | **`clientes`** | `make:model Cliente -m` | Dueños de mascotas y compradores del Pet Shop (`dni_ruc`, nombres, apellidos, contacto). |
| 3 | **`mascotas`** | `make:model Mascota -m` | Pacientes (`cliente_id` nullable para rescates, `codigo_historia`, especie, raza, peso, `alergias`). |
| 4 | **`citas`** | `make:model Cita -m` | Agenda del calendario (`mascota_id`, `veterinario_id`, `fecha_hora`, `tipo_atencion`, `motivo`, `canal`, `estado`). |
| 5 | **`consultas`** | `make:model Consulta -m` | Historial médico real (`cita_id` nullable, `mascota_id`, `veterinario_id`, signos vitales, `anamnesis`, `diagnostico`, `tratamiento_receta`). |
| 6 | **`vacunaciones`** | `make:model Vacunacion -m` | Carné de vacunas y desparasitaciones (`mascota_id`, `producto_id`, `veterinario_id`, `tipo`, `lote`, `fecha_aplicacion`, `proxima_fecha`). |
| 7 | **`hospitalizaciones`** | `make:model Hospitalizacion -m` | Mapa de jaulas e internados (`mascota_id`, `jaula`, `motivo`, `estado_paciente`, `fecha_ingreso`, `fecha_alta`, `estado`). |
| 8 | **`categorias`** | `make:model Categoria -m` | Agrupa el catálogo: Alimentos, Accesorios, Farmacia, Vacunas, Consultas, Cirugías, Laboratorio, Grooming. |
| 9 | **`productos`** | `make:model Producto -m` | Catálogo maestro unificado (`categoria_id`, `codigo`, `nombre`, `precio_venta`, `stock`, `stock_minimo`, `es_servicio`, `fecha_vencimiento`). |
| 10 | **`ventas`** | `make:model Venta -m` | Cabecera de boleta/factura/ticket (`cliente_id` nullable, `consulta_id` nullable, `user_id`, `tipo_comprobante`, `numero`, `metodo_pago`, totales, `estado`). |
| 11 | **`detalle_ventas`** | `make:model DetalleVenta -m` | Ítems cobrados en la venta (`venta_id`, `producto_id`, `cantidad`, `precio_unitario`, `subtotal`). |

> **Nota sobre nombres en Laravel:** Por defecto Laravel pluraliza en inglés (a `Vacunacion` le pondría `vacunacions`). Para evitar dolores de cabeza en tus migraciones, escribe explícitamente el nombre de la tabla en español al crear la migración (ej. `php artisan make:migration create_vacunaciones_table`) y luego en el Modelo pondrás `protected $table = 'vacunaciones';`.

---

## 3. ¿Cuánto tiempo toma programarlo todo? (Estimación Realista)

Siendo 100% honestos con tu nivel actual (dominan Blade, Tailwind, Alpine.js y migraciones, y aún están por aprender Modelos Eloquent y Controladores):

### 🌙 Lo que SÍ puedes tener listo HOY para presentar MAÑANA (2 a 3 horas)
No intentes programar el backend completo esta noche porque sin haber visto Controladores ni Eloquent te vas a trabar y llegarás sin dormir. En cambio, **mañana puedes lucirte presentando un avance de arquitectura + interfaz + BD real**:

1. **Base de datos migrada en Laravel (45 - 60 min):**
   * Crear las 10 migraciones + modificar `users` respetando el orden de llaves foráneas.
   * Ejecutar `php artisan migrate` y mostrarle al profesor en **phpMyAdmin (pestaña Diseñador)** todas las tablas creadas, limpias, relacionadas y en convenciones de Laravel.
2. **Plantilla Maestra en Blade + Tailwind + Alpine.js (60 - 90 min):**
   * Crear `layouts/app.blade.php` con el menú lateral verde oscuro y barra superior del diseño **HuellaVet**.
   * Maquetar la vista del **Dashboard (`dashboard.blade.php`)** con Tailwind (las 4 tarjetas KPI, tabla de citas, gráfico de barras y alertas) y al menos un modal interactivo con **Alpine.js** (por ejemplo, el panel lateral de *"+ Nueva cita"* o el selector de pestañas del *Historial Clínico*).
3. **Sustentación de Arquitectura (15 min):**
   * Explicar al docente por qué descartaron el SQL legacy de 9 tablas (tablas aisladas, sin historial clínico, sin detalle de factura ni Pet Shop) y cómo la tabla unificada `productos` (`es_servicio`) resuelve Clínica + Pet Shop. *Eso suma muchísimos puntos.*

---

### 📅 Tiempo total para programar el sistema completo (A ritmo de 2 clases/semana)

Suponiendo que tú llevas el liderazgo técnico del grupo mientras tus compañeros apoyan en vistas Blade/Tailwind:

| Fase | Qué se construye | Horas estimadas (Nivel principiante) | Calendario sugerido |
| :--- | :--- | :---: | :--- |
| **Fase 0: Cimientos (HOY)** | Migraciones (11 tablas), Layout Blade + Tailwind + Alpine.js, vista base del Dashboard. | **2.5 – 3 hrs** | **Hoy noche** |
| **Fase 1: Modelos y Catálogos** | Configurar relaciones en los 11 Modelos (`belongsTo`/`hasMany`), Seeders de prueba y CRUDs de `Clientes`, `Mascotas`, `Categorías` y `Productos/Servicios`. | **8 – 10 hrs** | Semana 1 |
| **Fase 2: Módulo Clínico** | Agenda de `Citas`, formulario de `Consultas` (signos vitales + diagnóstico + receta), ficha de `Historial Clínico`, registro de `Vacunaciones` y tablero de `Hospitalizaciones`. | **10 – 14 hrs** | Semanas 2 y 3 |
| **Fase 3: Caja y Pet Shop (POS)** | Pantalla de `Ventas` con carrito dinámico en **Alpine.js** (buscar producto o servicio, sumar subtotales + IGV 18%, elegir método de pago), guardar `ventas` + `detalle_ventas` y descontar `stock` solo si `es_servicio == false`. | **8 – 10 hrs** | Semana 4 |
| **Fase 4: Dashboard Real y Pulido** | Conectar los KPIs y alertas del Dashboard a consultas reales de la BD, login con Breeze/roles básicos y vista imprimible de boleta/receta. | **5 – 7 hrs** | Semana 5 |
| **TOTAL PROYECTO COMPLETO** | **Sistema HuellaVet (Clínica + Pet Shop) 100% funcional** | **~34 – 44 horas efectivas** | **4 a 5 semanas** *(en paralelo a tus clases)* |

### 💡 Consejo para repartir trabajo con compañeros de ritmo más lento
Aprovecha que ya saben **Tailwind + Blade**:
* **Tus compañeros:** Pueden encargarse de maquetar las vistas Blade (formularios de Clientes, tabla de Productos, diseño de la Receta, diseño del Carné de Vacunas) usando Tailwind.
* **Tú:** Te encargas de las **Migraciones**, los **Modelos**, los **Controladores** y el carrito con **Alpine.js** para conectar sus vistas HTML a la base de datos. Así nadie bloquea a nadie.