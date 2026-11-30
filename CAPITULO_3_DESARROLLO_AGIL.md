# 3. Desarrollo Ágil del Proyecto

**Proyecto:** Plataforma de Educación Online — Academia CIP (`Academy`)  
**Repositorio:** `https://github.com/gvillamonte/academia.git`  
**Herramienta de Versionado:** Git + GitHub + **TortoiseGit**

---

## 3.1. Organización del Desarrollo

Para el desarrollo de la plataforma **Academia CIP (`Academy`)** se adoptó un enfoque **Ágil Incremental inspirado en Scrum**, organizando el trabajo en iteraciones cortas (*Sprints*) orientadas a entregas funcionales verificables a partir de las Historias de Usuario (`HE-001` a `HE-012`) y los Requerimientos Funcionales (`RF-01` a `RF-16`).

### Estructura de Roles y Responsabilidades del Equipo

| Integrante | Usuario GitHub | Rol Ágil | Rama Asignada | Responsabilidades Principales |
| :--- | :--- | :--- | :--- | :--- |
| **Guido Villamonte** | `gvillamonte` | *Product Owner / Líder Técnico / Gestor de Configuración* | `master` *(protegida)* | Definición de arquitectura en 3 capas (`web/`, `api/`, `cms/`), priorización del backlog, administración de GitHub, revisión visual de cambios en **TortoiseGit** (*Show Log*, *Diff*, *Blame*), aprobación de *Pull Requests* y emisión de etiquetas de versión (*Tags*). |
| **Romi** | `75449155-dot` (`Romi-ss501`) | *Desarrolladora Frontend & Autenticación* | `dev-romi` | Maquetación y conexión de vistas de acceso (`/register`, `/login`, recuperación de clave), validaciones de formulario y perfil del estudiante. |
| **Efraín Emiliano Portilla Alanoca** | `EEportilla` | *Desarrollador Backend / API & Base de Datos* | `dev-efrain` | Administración de la base de datos `DBAcademiaCip`, mantenimiento de endpoints RESTful (`GET`, `POST`, `PUT`, `DELETE`), seguridad JWT y pruebas en Postman. |
| **Joel D. La Cruz** | `JoelDLaCruz` | *Desarrollador Frontend / Catálogo & QA* | `dev-joel` | Vistas de catálogo (`/courses`), detalle de curso (`/course`), carrito (`/checkout`), optimización visual Bootstrap y ejecución de pruebas funcionales y de versionado. |

### Dinámica de Trabajo y Ceremonias Ágiles
- **Planificación de Sprint (*Sprint Planning*):** Selección de historias de usuario (`HE-*`) y correcciones técnicas priorizadas desde el diagnóstico del proyecto (`DIAGNOSTICO_PROYECTO.md`).
- **Seguimiento de avance:** Revisión breve del estado de cada rama `dev-*` mediante **TortoiseGit → Fetch / Show Log** para detectar bloqueos o conflictos tempranos.
- **Revisión de Sprint (*Sprint Review*):** Demostración del incremento en entorno local HTTP (`http://web.academy.com` y `http://api.academy.com`), validación en Postman y registro de evidencias.
- **Retrospectiva:** Identificación de deuda técnica (por ejemplo, migración de Bootstrap 4 a 5, corrección de nombres de columnas en BD y limpieza de rutas estáticas `.html`) para incorporarla al siguiente Sprint.

> 📌 **INSERTAR AQUÍ LA IMAGEN 15 — Organización del equipo y tablero ágil de tareas**
> - **Cómo generarla:** Crea un tablero en **Trello**, **Jira** o **GitHub Projects** con 4 columnas (*Por hacer*, *En progreso*, *En revisión*, *Terminado*) colocando las historias `HE-001` a `HE-012` y las tareas técnicas asignadas a Guido, Romi, Efraín y Joel, y toma un pantallazo completo del tablero (puedes acompañarlo con la captura de **GitHub → Settings → Collaborators**).
> - **Pie de figura:** *Figura 15. Organización del equipo y tablero ágil de seguimiento de historias de usuario.*

---

## 3.2. Iteraciones o Sprints

El desarrollo se planificó en **4 Sprints incrementales**. Al momento de este informe, el **Sprint 1** se encuentra completado, el **Sprint 2** está en fase avanzada de ejecución y los **Sprints 3 y 4** corresponden a los módulos e integraciones pendientes para el cierre completo del sistema.

### Resumen de Sprints

| Sprint | Objetivo Principal | Historias / Módulos | Estado Actual |
| :---: | :--- | :--- | :---: |
| **Sprint 1** | Base arquitectónica en 3 capas, entorno HTTP local, enrutador MVC, maquetación modular de vistas públicas y repositorio Git protegido. | `HE-001`, `HE-002`, `HE-004`, `HE-005`, `HE-006`, `HE-007`, `HE-012` *(interfaz)* | **Completado (100%)** |
| **Sprint 2** | API RESTful CRUD + JWT, normalización de BD `DBAcademiaCip`, corrección de deuda técnica frontend y pruebas de versionado con TortoiseGit. | `RF-01`, `RF-02`, `RF-13`, `RF-14`, `CP-GIT-01` a `CP-GIT-10` | **En progreso (~70%)** |
| **Sprint 3** | Integración real `web/` ↔ `api/`, migración de vistas privadas del estudiante (`my_courses`, `my_account`, `lessons`) y lógica de finalización (100%). | `HE-003`, `HE-008`, `HE-009`, `HE-010`, `HE-011` | **Pendiente (0%)** |
| **Sprint 4** | Implementación del panel administrativo (`cms/`), endurecimiento de seguridad (`.env`, CSRF), almacenamiento multimedia externo y preparación a producción. | `RF-16`, `RNF-01`..`RNF-10` *(cierre productivo)* | **Pendiente (0%)** |

---

### Detalle por Iteración

#### **Sprint 1 — Arquitectura Base y Modularización del Portal Web *(Completado)***
- **Entregables completados:**
  - Configuración de subdominios locales HTTP sin SSL en Laragon (`http://web.academy.com`, `http://api.academy.com`, `http://cms.academy.com`) y archivos `.htaccess` con `mod_rewrite` y `Options All -Indexes`.
  - Implementación del enrutador MVC con lista blanca en `web/views/template.php` (reducido de 1,942 a 118 líneas).
  - Modularización de 9 páginas principales (`home`, `courses`, `course`, `checkout`, `login`, `register`, `about`, `policy`, `terms`) con 0 errores de sintaxis PHP.
  - Inicialización del repositorio en GitHub (`https://github.com/gvillamonte/academia.git`), limpieza de `.gitignore` (excluyendo `/html/` y videos `.mp4` > 100 MB), creación de ramas `dev-romi`, `dev-efrain`, `dev-joel` y protección de `master`.

#### **Sprint 2 — API RESTful, Base de Datos y Estabilización Técnica *(En progreso — ~70%)***
- **Entregables completados:**
  - Implementación completa de `api/` con controladores y modelos CRUD dinámicos (`GET`, `POST`, `PUT`, `DELETE`), cabeceras CORS, validación por API Key (`Authorization`) y generación/validación de tokens JWT (`firebase/php-jwt`).
  - Creación y corrección de la tabla `users` (`id_user` con `AUTO_INCREMENT`, `email_user`, `password_user`, `token_user`, `token_exp_user`) en `DBAcademiaCip`.
  - Validación funcional de registro y autenticación en Postman (`Academy.postman_collection.json`).
  - Elaboración de la guía de desarrolladores (`GUIA_DESARROLLADORES.md`) y el plan de pruebas de versionado (`PLAN_PRUEBAS_VERSIONADO.md`).
- **Actividades pendientes para cerrar el Sprint 2:**
  - Actualizar `bootstrap.min.css` y `bootstrap.bundle.min.js` en `web/views/assets/` a **Bootstrap 5.3.x** para alinear con las clases ya migradas (`data-bs-*`, `me-*`, `ms-*`, `text-end`).
  - Corregir el contenido intercambiado entre `/about` y `/policy`, las 2 rutas de imagen rotas en `/checkout` (`shopping-cart.php`), las etiquetas HTML desbalanceadas y los enlaces estáticos `.html`.
  - Normalizar las columnas con espacios en la tabla `categories` y diseñar/crear las tablas faltantes en `DBAcademiaCip` (`courses`, `lessons`, `enrollments`, `orders`).
  - Completar con todo el equipo las capturas del plan de pruebas `CP-GIT-01` a `CP-GIT-10` en TortoiseGit.

#### **Sprint 3 — Integración End-to-End y Aula Virtual del Estudiante *(Pendiente / Planificado)***
- **Actividades planificadas:**
  - Conectar los formularios reales de `/register`, `/login`, `/courses`, `/course` y `/checkout` contra los endpoints de `http://api.academy.com` eliminando datos estáticos de prueba (`HE-001`, `HE-002`, `HE-003`, `HE-008`).
  - Migrar desde la maqueta `html/` las 3 vistas privadas pendientes del estudiante: `my_courses`, `my_account` y `lessons` (`HE-009`, `HE-010`), además de completar `courses/modules/list/list.php` y `breadcrumb.php`.
  - Implementar el registro de avance por lección y la lógica de culminación al 100% con emisión de constancia de finalización (`HE-011`).

#### **Sprint 4 — Panel CMS, Seguridad y Preparación Productiva *(Pendiente / Planificado)***
- **Actividades planificadas:**
  - Desarrollar las vistas y controladores CRUD del panel administrativo `http://cms.academy.com` (`RF-16`).
  - Migrar la `apikey` y credenciales de `api/models/connection.php` a variables de entorno (`.env`), implementar protección CSRF en formularios, restringir acceso directo a logs (`php_error_log`) y desactivar `display_errors` en producción.
  - Optimizar imágenes pesadas (`home-banner.jpg` y miniaturas), alojar videos en almacenamiento externo (ej. AWS S3) y preparar despliegue productivo con SSL/HTTPS.

> 📌 **INSERTAR AQUÍ LA IMAGEN 16 — Cronograma de Sprints / Avance del Backlog**
> - **Cómo generarla:** Captura una vista de cronograma o tabla de Sprints (en **GitHub Projects**, **Trello**, **Excel/Gantt** o **Draw.io**) diferenciando visualmente el Sprint 1 (Completado en verde), Sprint 2 (En progreso en amarillo) y Sprints 3–4 (Planificados en gris/azul).
> - **Pie de figura:** *Figura 16. Planificación y estado de avance por Sprints del proyecto Academy.*

---

## 3.3. Tecnologías Utilizadas

El stack tecnológico fue seleccionado buscando simplicidad de despliegue local, compatibilidad con servidores PHP estándar y separación clara entre frontend, API y base de datos.

| Capa / Categoría | Tecnología / Herramienta | Versión / Detalle | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Entorno Local** | Laragon + Apache HTTP Server | Apache con `mod_rewrite` (Puerto 80, `http://`) | Servidor web local y gestión de VirtualHosts sin SSL (`web`, `api`, `cms`). |
| **Lenguaje Backend** | PHP | `8.2.12` (ZTS x64) | Enrutamiento MVC del portal `web/`, lógica RESTful de `api/` y base de `cms/`. |
| **Base de Datos** | MySQL / MariaDB + PDO | Codificación `utf8mb4` (`DBAcademiaCip`) | Persistencia relacional de usuarios, categorías, cursos y futuras matrículas. |
| **Gestión de BD** | phpMyAdmin / HeidiSQL | Incluido en Laragon | Creación, consulta y mantenimiento de tablas de `DBAcademiaCip`. |
| **Dependencias PHP** | Composer + `firebase/php-jwt` | Instalado en `api/vendor/` | Gestión de paquetes y generación/validación de tokens JWT con expiración de 24 h. |
| **Frontend Base** | HTML5 + CSS3 + JavaScript | Estándar web | Maquetación semántica modular (`views/modules/` y `views/pages/`). |
| **Framework CSS** | Bootstrap | `v4.0.0` *(en migración a `v5.3.x`)* | Sistema de rejilla responsiva, formularios, tarjetas, modales y acordeones. |
| **Librerías UI JS** | jQuery, Font Awesome `5.3.1`, Slick, Select2, WebUI Popover, Toastr | Assets locales (`web/views/assets/`) | Carrusel de cursos, iconos, popovers informativos, notificaciones y selects. |
| **Pruebas de API e Integración** | Postman | Colección v2.1 (`Academy.postman_collection.json`) | Pruebas de integración y regresión de endpoints `GET`, `POST`, `PUT`, `DELETE`, API Key y JWT contra `DBAcademiaCip`. |
| **Pruebas Unitarias** | PHPUnit *(o scripts de aserción PHP 8.2)* | Entorno CLI PHP `8.2.12` | Validación aislada de métodos de conexión, validación de columnas (`getColumnsData`), generación JWT y rutas. |
| **Pruebas E2E / Funcionales y Regresión** | **Cypress** | Framework E2E (Node.js / navegador) | Automatización de pruebas funcionales, de regresión y de aceptación de las historias `HE-001` a `HE-012` en `http://web.academy.com`. |
| **Pruebas No Funcionales (Rendimiento)** | **Apache JMeter** | Planes de prueba `.jmx` (HTTP/REST) | Pruebas de carga, concurrencia, tiempos de respuesta y estrés sobre `http://web.academy.com` y `http://api.academy.com`. |
| **Pruebas de Seguridad y Vulnerabilidades** | **OWASP ZAP** *(estándar OWASP Top 10)* | Escaneo pasivo y activo DAST | Análisis de vulnerabilidades web y API (SQL Injection, XSS, cabeceras de seguridad, exposición de logs y librerías obsoletas). |
| **Control de Versiones** | Git + **TortoiseGit** + GitHub | Git `2.50.1` + TortoiseGitMerge | Ramificación, commits con prefijos, auditoría visual (*Diff*/*Blame*), *Merge* y *Tags*. |

> 📌 **INSERTAR AQUÍ LA IMAGEN 17 — Entorno tecnológico en ejecución (Laragon + Estructura del proyecto)**
> - **Cómo sacarla:** Abre la ventana de **Laragon** mostrando **Apache** y **MySQL** en verde (*Started*) junto al explorador de archivos (o VS Code) mostrando la estructura `C:\laragon\www\academy` (`api/`, `cms/`, `web/`), y toma una captura de pantalla.
> - **Pie de figura:** *Figura 17. Entorno de desarrollo local en Laragon y estructura modular del proyecto.*

---

## 3.4. Control de Versiones y Gestión de Cambios

La gestión de configuración y control de versiones se centraliza en GitHub (`https://github.com/gvillamonte/academia.git`) utilizando **TortoiseGit** como cliente gráfico oficial del equipo en Windows, garantizando trazabilidad, prevención de sobreescrituras y revisión obligatoria previa a cualquier integración.

### 3.4.1. Estrategia de Ramas y Protección de `master`
- **Rama `master` (Producción / Estable):** Protegida en GitHub mediante la regla activa **`Proteger master` (*Ruleset*)** con las restricciones:
  - *Restrict deletions* (impide eliminar `master`).
  - *Require a pull request before merging* (bloquea todo `push` directo de desarrolladores con error `GH013`).
  - *Block force pushes* (impide reescribir el historial).
  - *Bypass list:* restringido exclusivamente al *Repository admin* (`gvillamonte`).
- **Ramas individuales por desarrollador:** `dev-romi`, `dev-efrain` y `dev-joel`, creadas a partir de `master` para trabajar en paralelo sin interferencias.
- **Ramas auxiliares con prefijo:** `feature/<módulo>`, `fix/<problema>`, `hotfix/<urgente>` y `docs/<tema>`.

### 3.4.2. Estándar de Prefijos (Conventional Commits y SemVer)
Todo cambio registrado en **TortoiseGit → Git Commit** y toda etiqueta de versión debe seguir prefijos normalizados:

| Tipo | Prefijo | Uso obligatorio | Ejemplo real |
| :--- | :--- | :--- | :--- |
| **Commit** | `feat:` | Nueva funcionalidad | `feat(registro): agrega formulario y validacion de registro` |
| **Commit** | `fix:` | Corrección de error | `fix(checkout): corrige rutas de imagenes del carrito` |
| **Commit** | `docs:` | Documentación | `docs(git): agrega prefijos de versionado y plan de pruebas TortoiseGit` |
| **Commit** | `style:` / `refactor:` | Estilos o mejora interna | `refactor(template): simplifica lista blanca del enrutador` |
| **Commit** | `test:` / `chore:` | Pruebas o configuración | `chore: actualiza reglas de .gitignore` |
| **Commit** | `revert:` | Reversión de commit | `Revert "test(rollback): simula error en changelog"` |
| **Versión (Tag)** | `vX.Y.Z` | Versionado Semántico (*SemVer*) | `v1.0.0` (base), `v1.0.1` (tras `fix:`), `v1.1.0` (tras `feat:`) |

### 3.4.3. Política de Exclusión (`.gitignore`)
Para mantener un repositorio ligero, seguro y compatible con el límite de 100 MB por archivo de GitHub, el archivo `.gitignore` excluye explícitamente:
- Maqueta estática de referencia (`/html/`).
- Archivos multimedia pesados (`*.mp4`, `*.mov`, `*.avi`, `*.mkv`), proyectados para almacenamiento externo (AWS S3).
- Registros de errores y archivos temporales (`php_error_log`, `*.log`, `.DS_Store`, `Thumbs.db`).
- Prototipos ajenos al MVC (`/web/buscar_ingeniero.html`) y archivos sensibles (`.env`, `.env.*`, `config/secrets.php`).

### 3.4.4. Flujo de Gestión de Cambios con TortoiseGit
1. **Actualización previa:** El desarrollador ejecuta **TortoiseGit → Pull** desde `master` sobre su rama `dev-*`.
2. **Desarrollo y verificación local:** Antes de guardar, revisa archivos tocados con **TortoiseGit → Check for modifications**.
3. **Commit con prefijo y Push controlado:** Registra el cambio en **Git Commit** usando el prefijo correspondiente (`feat:`, `fix:`, `docs:`) y sube únicamente a su rama (`TortoiseGit → Push` → `dev-*`).
4. **Auditoría del líder en TortoiseGit:** El líder ejecuta **TortoiseGit → Fetch**, abre **Show Log (All Branches)** para inspeccionar el grafo, utiliza **Compare revisions** y **TortoiseGitMerge** (diff lado a lado) para revisar cada línea cambiada y **TortoiseGit → Blame** para verificar autoría.
5. **Integración y resolución de conflictos:** Si el cambio cumple estándares, se aprueba el *Pull Request* en GitHub (o se realiza **Merge** en TortoiseGit). Ante conflictos en una misma línea, se resuelven visualmente con el editor de 3 paneles **TortoiseGitMerge**.
6. **Reversión y etiquetado:** Si se detecta un defecto, se aplica **Revert change by this commit** (sin destruir historial) y, al cerrar hitos estables, se crea el tag semántico con **TortoiseGit → Create Tag** (`v1.0.0`, `v1.0.1`, `v1.1.0`) marcando *Include Tags* en el *Push*.

> 📌 **INSERTAR AQUÍ LA IMAGEN 18 — Protección de `master` y rechazo de `Push` directo (`CP-GIT-01` y `CP-GIT-03`)**
> - **Cómo sacarla (2 capturas):**
>   1. En GitHub → **Settings → Rules → Rulesets** (o pestaña **Branches**) mostrando la regla `Proteger master` activa y la etiqueta *Protected*.
>   2. En la PC de un desarrollador (Romi, Efraín o Joel): ventana de **TortoiseGit → Push** intentando subir directo a `master` y mostrando el error en rojo `remote rejected ... GH013`.
> - **Pie de figura:** *Figura 18. Regla de protección de `master` en GitHub y evidencia de bloqueo de push directo en TortoiseGit.*

> 📌 **INSERTAR AQUÍ LA IMAGEN 19 — Auditoría de cambios y Diff en TortoiseGit (`CP-GIT-04` y `CP-GIT-05`)**
> - **Cómo sacarla (2 capturas):**
>   1. Clic derecho en `C:\laragon\www\academy` → **TortoiseGit → Show Log** (con **All Branches** activado) mostrando los commits con prefijos (`docs(git):`, `feat(...):`, `fix(...):`) y las ramas `master`, `origin/dev-romi`, `origin/dev-efrain` y `origin/dev-joel`.
>   2. Doble clic en un archivo modificado dentro de *Show Log* para abrir **TortoiseGitMerge** y capturar la comparación lado a lado (verde/rojo/amarillo).
> - **Pie de figura:** *Figura 19. Historial multi-rama con prefijos y auditoría visual de diferencias en TortoiseGitMerge.*

> 📌 **INSERTAR AQUÍ LA IMAGEN 20 — Gestión de conflictos, reversión y etiquetas de versión (`CP-GIT-08`, `CP-GIT-09` y `CP-GIT-10`)**
> - **Cómo sacarla:** Captura los hitos del plan `PLAN_PRUEBAS_VERSIONADO.md`:
>   1. Ventana de 3 paneles de **TortoiseGitMerge** resolviendo un conflicto en `CHANGELOG_PRUEBAS.md`.
>   2. Commit `Revert` y etiqueta amarilla `v1.0.0` visibles en **TortoiseGit → Show Log** (o pestaña **Tags** en GitHub).
> - **Pie de figura:** *Figura 20. Resolución de conflictos, reversión controlada y versionado semántico (`v1.0.0`) con TortoiseGit.*
