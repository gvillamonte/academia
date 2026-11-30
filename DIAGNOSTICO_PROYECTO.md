# Diagnóstico Técnico del Proyecto — Academy

**Fecha inicial de análisis:** 29 de noviembre de 2026 (15:41)  
**Última actualización:** 29 de noviembre de 2026 (18:28)  
**Ubicación:** `C:\laragon\www\academy`  
**Entorno detectado:** Laragon (Windows) · PHP `8.2.12` · Apache (`.htaccess`)

---

## 1. Resumen Ejecutivo

El proyecto corresponde a una **plataforma de educación online (LMS / e-learning)** estructurada en cuatro carpetas raíz (`web/`, `api/`, `cms/` y `html/`). Tras las actualizaciones recientes, el proyecto muestra un **avance significativo en la modularización del frontend PHP (~30–35% de avance en `web/`)**, con enrutamiento operativo y 9 de las 13 vistas creadas, aunque todavía sin lógica de backend ni base de datos, y con nuevos desajustes técnicos introducidos durante la migración (notablemente el desfase Bootstrap 5 vs Bootstrap 4 y el intercambio de contenido entre `/about` y `/policy`).

### Cambios Destacados desde el Diagnóstico Anterior

- ✅ **Error fatal de sintaxis corregido:** `web/views/pages/home/home.php` ya tiene los `;` faltantes. Los **36 archivos `.php`** del proyecto pasan `php -l` sin errores de sintaxis.
- ✅ **Enrutamiento implementado:** `web/views/template.php` se redujo de **1,942 líneas (104 KB)** a **118 líneas (4.4 KB)** y ahora enruta dinámicamente mediante `$_SERVER["REQUEST_URI"]` con lista blanca de 8 rutas (`courses`, `course`, `checkout`, `login`, `register`, `terms`, `about`, `policy`) más `home`.
- ✅ **7 páginas nuevas modularizadas:** `course`, `checkout`, `login`, `register`, `about`, `policy` y `terms`.
- ✅ **Módulo `courses` avanzado:** `filters.php` fue completado (14 KB) e incluido en `courses.php`; las rutas de imágenes en `grid.php` fueron corregidas a `/views/assets/img/...`.
- ✅ **`.htaccess` creados para `api/` y `cms/`:** Ambos cuentan ahora con `Options All -Indexes`, `Options -MultiViews` y redirección limpia con `!-f` y `!-d`.
- ✅ **Depuración de errores PHP agregada** en `web/index.php` (`display_errors`, `log_errors`, `error_log`).
- ⚠️ **Migración parcial a Bootstrap 5 sin actualizar los archivos CSS/JS:** Se actualizaron clases y atributos `data-bs-*` en múltiples vistas, pero `bootstrap.min.css` y `bootstrap.min.js` siguen siendo `v4.0.0`.

### Semáforo de Estado por Componente

| Componente | Estado | Avance aprox. | Resumen |
| :--- | :---: | :---: | :--- |
| **`web/` (Frontend PHP)** | 🟡 En progreso activo | ~35% | Enrutador base listo y 9/13 vistas creadas, pero con desfase Bootstrap 4/5, `/about` y `/policy` intercambiadas, etiquetas HTML desbalanceadas y datos estáticos. |
| **`api/` (Backend API)** | 🔴 Estructura mínima | ~5% | Ya tiene `.htaccess` limpio, pero `index.php` sigue siendo solo un `echo` de prueba. |
| **`cms/` (Panel Admin)** | 🔴 Estructura mínima | ~5% | Ya tiene `.htaccess` limpio, pero `index.php` sigue siendo solo un `echo` de prueba. |
| **`html/` (Maqueta base)** | 🟢 Completo (referencia) | 100% | 13 vistas estáticas completas y assets de referencia (duplican ~174 MB). |
| **Infraestructura / DevOps** | 🔴 Ausente | 0% | Sin Git, sin `.gitignore`, sin Composer, sin `.env`, sin base de datos ni pruebas. |

---

## 2. Inventario, Estructura y Peso en Disco

### Distribución de espacio

| Carpeta | Tamaño en disco | Observación |
| :--- | ---: | :--- |
| `html/` | **174.36 MB** | Maqueta original completa (incluye 2 videos de 166.77 MB). |
| `web/` | **173.86 MB** | Aplicación web en construcción (duplica los mismos assets y videos). |
| `api/` | `< 0.01 MB` | 2 archivos (`.htaccess` e `index.php`). |
| `cms/` | `< 0.01 MB` | 2 archivos (`.htaccess` e `index.php`). |
| **Total** | **348.22 MB** | **~95% del peso** sigue correspondiendo a videos de ejemplo duplicados. |

### Estado de migración de vistas (`html/` → `web/views/pages/`)

| Vista en `html/` | Ruta en `web/` | Estado actual | Observaciones |
| :--- | :--- | :---: | :--- |
| `index.html` | `/` (`home`) | 🟢 Conectada | Sintaxis corregida. Pendiente renombrar carpeta `couses/` → `courses/` y actualizar Bootstrap/enlaces. |
| `courses.html` | `/courses` | 🟡 Parcial | `filters.php` y `grid.php` listos; `breadcrumb.php` sigue en **0 bytes**; `grid.php` cierra etiquetas del padre. |
| `courses_list.html` | `/courses` (`list.php`) | 🟠 Incompleta | `list.php` (819 B) está truncado: abre `<section>` y `.row` sin cursos ni etiquetas de cierre; incluido comentado. |
| `page_course.html` | `/course` | 🟡 Conectada | `header.php` y `body.php` creados; tiene 20 atributos BS5 sin BS5 cargado, 5 imágenes sin `/` inicial y `<div>` sin cerrar. |
| `shopping_cart.html` | `/checkout` | 🟡 Conectada | `breadcrumb.php` y `shopping-cart.php` creados; 2 imágenes rotas (`img/...`), 11 clases BS5 y falta 1 `</div>`. |
| `login.html` | `/login` | 🟡 Conectada | Llama a `toggoleForm()` (no definida); carpeta con typo `breadcrump/`. |
| `register.html` | `/register` | 🟡 Conectada | Llama a `toggoleForm()` (no definida); duplica bloque `.login-form hidden`; carpeta `breadcrump/`. |
| `about_us.html` | `/about` | 🔴 Intercambiada | Muestra contenido y breadcrumb de **"Privacy Policy"** en lugar de "About Us"; carpeta `breadcrump/`. |
| `privacy_policy.html` | `/policy` | 🔴 Intercambiada | Muestra contenido y breadcrumb de **"About Us"** en lugar de "Privacy Policy"; carpeta `breadcrump/`. |
| `terms_and_condition.html` | `/terms` | 🟡 Conectada | Funcional con texto placeholder; carpeta `breadcrump/` y atributos residuales `xss="removed"`. |
| `lessons.html` | *(pendiente)* | 🔴 Pendiente | Sin crear ni registrar en el enrutador. |
| `my_account.html` | *(pendiente)* | 🔴 Pendiente | Sin crear ni registrar en el enrutador. |
| `my_courses.html` | *(pendiente)* | 🔴 Pendiente | Sin crear ni registrar en el enrutador. |

---

## 3. Hallazgos Críticos (Bloqueantes / Alto Impacto)

### 3.1. Desfase crítico: HTML migrado a Bootstrap 5 con librerías Bootstrap 4.0.0
En las actualizaciones de las 18:22 se migraron clases utilitarias y atributos interactivos a **Bootstrap 5** (`data-bs-toggle`, `data-bs-target`, `float-start`, `float-end`, `me-*`, `ms-*`, `text-end`, `fw-bold`, eliminación de `.input-group-append`), acumulando **más de 70 ocurrencias** repartidas en:
- `web/views/pages/course/modules/body/body.php` (20 atributos `data-bs-*`/BS5 + 4 utilidades BS5)
- `web/views/pages/home/modules/couses/courses.php` (21 clases BS5)
- `web/views/pages/checkout/modules/shopping-cart/shopping-cart.php` (11 clases BS5)
- `web/views/pages/home/modules/highlights/highlights.php` (6 clases BS5)
- `web/views/pages/courses/modules/filters/filters.php` (5 clases/atributos BS5)
- `web/views/pages/courses/modules/grid/grid.php` (3 clases BS5)
- `web/views/pages/home/modules/hero/hero.php` y `web/views/modules/menu/menu.php`

Sin embargo, `web/views/assets/css/bootstrap.min.css` y `web/views/assets/js/bootstrap.min.js` **no se han actualizado y siguen siendo Bootstrap `v4.0.0` (2018)**. Como resultado, los acordeones del temario, filtros colapsables, alineaciones y márgenes de Bootstrap 5 **no funcionan en el navegador**.

### 3.2. Páginas `/about` y `/policy` con contenido intercambiado
- `web/views/pages/about/modules/breadcrump/breadcrump.php` y `web/views/pages/about/modules/content/content.php` renderizan **"Privacy Policy"**.
- `web/views/pages/policy/modules/breadcrump/breadcrump.php` y `web/views/pages/policy/modules/content/content.php` renderizan **"About Us"** (`This is about us`).

### 3.3. Función JavaScript `toggoleForm()` inexistente en `login` y `register`
Tanto `web/views/pages/login/modules/form/form.php` como `web/views/pages/register/modules/form/form.php` invocan `onclick="toggoleForm('forgot_password')"` / `'registration'` / `'login'` (6 llamadas en total) junto a `href="javascript::"`. Esta función **no existe en ningún archivo JS** de `web/`, generando `ReferenceError: toggoleForm is not defined` al hacer clic en *Forgot password*, *Sign up* o *Login*.

### 3.4. Exposición potencial del archivo `php_error_log` y `display_errors = 1`
En `web/index.php` (líneas 6–9):
```php
define('DIR', __DIR__);
ini_set("display_errors", 1);
ini_set("log_errors", 1);
ini_set("error_log", DIR."/php_error_log");
```
- El archivo `web/php_error_log` se crea **dentro del directorio público** (`DocumentRoot`). Sin una regla en `web/.htaccess` que bloquee su descarga, cualquier usuario podría leerlo en `http://web.academy.com/php_error_log`.
- `display_errors = 1` está fijo sin condición de entorno (debe desactivarse en producción).

### 3.5. Backend (`api/`), Administración (`cms/`) y `web/ajax/` sin lógica
- `api/index.php` y `cms/index.php` siguen conteniendo únicamente `echo` de prueba.
- `web/ajax/` sigue vacía.
- No hay base de datos, modelos, autenticación ni endpoints reales.

---

## 4. Errores de Código, Maquetación y Configuración (Prioridad Alta)

### 4.1. Etiquetas HTML desbalanceadas en 5 módulos
Verificado por conteo de apertura/cierre de `<div` y `<section`:

| Archivo | `<div>` (abre / cierra) | `<section>` (abre / cierra) | Problema |
| :--- | :---: | :---: | :--- |
| `courses/modules/grid/grid.php` | `+45 / -46` | `+0 / -1` | Cierra 1 `</div>` y `</section>` que pertenecen a `courses.php` (duplicando el cierre). |
| `courses/modules/list/list.php` | `+3 / -1` | `+1 / -0` | Archivo truncado: abre `<section>`, `.container` y `.row` sin cuerpo ni cierres. |
| `course/modules/header/header.php` | `+7 / -6` | `+1 / -1` | Falta cerrar 1 `</div>` (anida `.col-lg-4` dentro de `.col-lg-8`). |
| `course/modules/body/body.php` | `+100 / -98` | `+1 / -1` | Faltan 2 cierres `</div>`; además repite `id="course_1"` en líneas 29 y 449. |
| `checkout/modules/shopping-cart/shopping-cart.php` | `+29 / -28` | `+1 / -1` | Falta cerrar 1 `</div>`. |

### 4.2. Inconsistencias y errores tipográficos en nombres de carpetas
- **`breadcrump`** (con **p**) en 5 vistas nuevas: `about`, `login`, `policy`, `register` y `terms`, mientras que `courses` y `checkout` usan correctamente **`breadcrumb`** (con **b**).
- **`couses`** en `web/views/pages/home/modules/couses/courses.php` (sigue pendiente renombrar a `courses`).

### 4.3. Rutas de imágenes rotas/frágiles y enlaces estáticos `.html`
- **Imágenes rotas (2)** en `web/views/pages/checkout/modules/shopping-cart/shopping-cart.php` (líneas 27 y 51): usan `src="img/course_thumbnail_default_12.jpg"` y `_13.jpg` en lugar de `/views/assets/img/...`.
- **Imágenes con ruta relativa sin `/` inicial (5)** en `web/views/pages/course/modules/body/body.php`: usan `src="views/assets/img/..."` (funciona en `/course`, pero se romperá en rutas con slug como `/course/wordpress-theme`).
- **82 enlaces estáticos `.html` pendientes de migrar a rutas limpias** (bajaron de 97 a 82 al refactorizar `template.php`, pero se agregaron 6 en los nuevos breadcrumbs):
  - `web/views/modules/menu/menu.php`: 36 (`index.html`, `courses.html`, `shopping_cart.html`, `login.html`, `register.html`).
  - `web/views/pages/home/modules/couses/courses.php`: 24 (`page_course.html`).
  - `web/views/pages/courses/modules/grid/grid.php`: 6 (`page_course.html`).
  - `web/views/modules/footer/footer.php`: 4 (`about_us.html`, `privacy_policy.html`, `terms_and_condition.html`, `login.html`).
  - `web/views/pages/courses/courses.php`: 3 (`courses.html`, `courses-list.html`).
  - `web/views/pages/courses/modules/list/list.php`: 3 (`courses.html`, `courses_list.html`).
  - Breadcrumbs de `about`, `checkout`, `login`, `policy`, `register`, `terms`: 1 c/u (`index.html`).

### 4.4. Doble carga conflictiva de jQuery y scripts globales innecesarios en `template.php`
Se mantienen sin cambios respecto al análisis anterior:
- **Doble jQuery:** `jquery-3.3.1.min.js` en `<head>` (línea 47) y `vendor/jquery-3.2.1.min.js` al final de `<body>` (línea 93).
- **Scripts pesados cargados en todas las vistas:** `tinymce.min.js` (482 KB, v4.7.9 EOL) y `O7BMTay5.js` (128 KB, JW Player 8.17.4 comercial).
- **Residuos de maqueta:** `cz-shortcut-listen="true"` en `<body>`, `<html lang="en">` con `<title>` en español, atributos `xss="removed"` en `about`/`policy`/`terms`, y formularios sin `action` funcional ni protección CSRF.

### 4.5. Enrutador sin respuesta HTTP 404 y `web/.htaccess` desactualizado
- En `web/views/template.php` (líneas 74–76), cualquier ruta desconocida hace `include "pages/home/home.php"` devolviendo código HTTP `200 OK` (soft-404), en lugar de enviar `http_response_code(404)` y mostrar una vista de error 404.
- `web/.htaccess` no fue actualizado al ritmo de `api/.htaccess` y `cms/.htaccess`: conserva `ErrorDocument 404 "¡Hola! Estás en el .htaccess de web.academy.com"`, le falta `RewriteCond %{REQUEST_FILENAME} !-d` y no bloquea el acceso a `php_error_log`.
- `web/views/pages/courses/modules/breadcrumb/breadcrumb.php` sigue vacío (**0 bytes**).

---

## 5. Limpieza, Archivos Ajenos y Rendimiento

- **Archivo ajeno en `web/`:** `web/buscar_ingeniero.html` (prototipo Tailwind CDN de "Academia CIP - Sede Cusco" con guía de pruebas QA visible) sigue en la raíz pública de `web/`.
- **Duplicación de multimedia (348.22 MB):** `html/` y `web/views/assets/` duplican los 2 videos MP4 (`148.54 MB` + `18.23 MB` = 333.54 MB duplicados).
- **Imágenes sin optimizar:** `home-banner.jpg` (2.33 MB) y miniaturas de cursos `12..20.jpg` (683 KB – 1.02 MB cada una; ~8 MB en portada).
- **Assets sobrantes/duplicados:** `jwplayer.js` (165 KB), `plyr.js` (98 KB), `toastr.js` + `toastr.min.js`, `old-fontawesome-all.min.css`.
- **`web/views/assets/js/custom.js`:** Sigue llamando `.tagsInput(...)` en camelCase frente a `bootstrap-tagsinput.min.js` (`.tagsinput()`) y ejecutando `.nestable()` globalmente.

---

## 6. Seguridad, Dependencias y Gobernanza Técnica

| Aspecto | Estado actual | Riesgo / Acción requerida |
| :--- | :--- | :--- |
| **Control de versiones (Git)** | ❌ Inexistente | Inicializar Git + `.gitignore` (excluir `html/`, `.mp4`, `php_error_log`, `.env`, `vendor/`). |
| **Dependencias / Entorno** | ❌ Sin `composer.json` ni `.env` | Adoptar Composer + `.env` antes de desarrollar `api/` y `cms/`. |
| **Bootstrap CSS/JS** | ⚠️ `v4.0.0` (2018) | Actualizar a **Bootstrap 5.3.x** (`bootstrap.min.css` + `bootstrap.bundle.min.js`) para alinear con el HTML ya migrado y corregir CVEs. |
| **jQuery** | ⚠️ `3.2.1` + `3.3.1` duplicado | Eliminar `3.2.1` y actualizar a `3.7.x` (o migrar scripts a JS nativo). |
| **TinyMCE / JW Player** | ⚠️ `4.7.9` (EOL) / `8.17.4` (comercial) | Retirar de carga global; usar solo en `cms/` o `lessons` (evaluar Plyr/Video.js open-source). |
| **Log público** | ⚠️ `web/php_error_log` expuesto | Mover logs fuera de `web/` (p. ej. `../storage/logs/php_error.log`) o bloquear por `.htaccess`. |
| **Acceso directo a PHP internos** | ⚠️ Sin bloqueo | Proteger `views/` y `controllers/` vía `.htaccess` o validación `defined('DIR')`. |

---

## 7. Plan de Acción Recomendado (Actualizado)

### Fase 0 — Estabilización Inmediata (Prioridad Crítica)
- [x] Corregir error de sintaxis fatal en `web/views/pages/home/home.php`.
- [x] Implementar enrutamiento inicial en `web/views/template.php`.
- [x] Crear `.htaccess` en `api/` y `cms/`.
- [ ] **Actualizar `bootstrap.min.css` y `bootstrap.bundle.min.js` a Bootstrap 5.3.x** (y quitar `popper.min.js` separado) para que el HTML migrado funcione correctamente.
- [ ] **Intercambiar los contenidos de `/about` y `/policy`** (tanto `breadcrump` como `content`).
- [ ] **Unificar nombres de carpetas:** `breadcrump/` → `breadcrumb/` (en 5 páginas) y `couses/` → `courses/` (en `home`).
- [ ] **Definir `toggoleForm()`** (o reemplazar por enlaces limpios `/login`, `/register` y toggle JS para *Forgot password*).
- [ ] **Corregir etiquetas HTML desbalanceadas** en `grid.php`, `list.php`, `course/header.php`, `course/body.php` y `shopping-cart.php`.
- [ ] **Corregir rutas de imágenes:** `shopping-cart.php` (`img/...` → `/views/assets/img/...`) y `course/body.php` (`views/...` → `/views/...`).
- [ ] **Limpiar `web/views/template.php`:** quitar `vendor/jquery-3.2.1.min.js`, `tinymce.min.js`, `O7BMTay5.js` y `cz-shortcut-listen="true"`.
- [ ] **Actualizar `web/.htaccess` y proteger logs:** quitar mensaje debug, añadir `RewriteCond %{REQUEST_FILENAME} !-d`, bloquear `php_error_log` (o moverlo fuera de `web/`).
- [ ] **Inicializar Git + `.gitignore`** y decidir destino de `web/buscar_ingeniero.html`.

### Fase 1 — Completar Frontend Estático y Navegación (`web/`)
1. Reemplazar los **82 enlaces `.html`** por rutas limpias (`/`, `/courses`, `/course`, `/checkout`, `/login`, `/register`, `/about`, `/policy`, `/terms`).
2. Completar `courses/modules/breadcrumb/breadcrumb.php` y `courses/modules/list/list.php`.
3. Migrar las 3 vistas pendientes: `lessons`, `my_account` y `my_courses`, y agregar una vista `404` con `http_response_code(404)`.
4. Definir `BASE_URL` configurable y optimizar imágenes (`home-banner.jpg` y miniaturas < 150 KB).

### Fase 2 — Backend (`api/`), Base de Datos y `cms/`
1. Diseñar esquema de base de datos (cursos, categorías, subcategorías, instructores, lecciones, usuarios, matrículas, carrito y órdenes).
2. Construir `api/` con Composer, `.env`, PHP 8.2 + PDO (consultas preparadas), autenticación (JWT/sesiones) y respuestas JSON estandarizadas.
3. Conectar `web/` a `api/` y sustituir todo el catálogo/carrito hardcodeado.
4. Implementar el panel administrativo en `cms/`.

### Fase 3 — Seguridad, Rendimiento y Pruebas
1. Implementar protección CSRF, escape consistente (`htmlspecialchars`), cabeceras de seguridad HTTP y desactivar `display_errors` en producción.
2. Cargar scripts pesados (`tinymce`, reproductor de video) únicamente en las vistas que los utilicen.
3. Añadir pruebas de endpoints de API y un procedimiento de despliegue que excluya `html/`.
