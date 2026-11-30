# 2. Análisis del Proceso y Requerimientos

**Proyecto:** Plataforma de Educación Online — Academia CIP (`Academy`)  
**Arquitectura:** Portal Web (`http://web.academy.com`) · API RESTful (`http://api.academy.com`) · CMS (`http://cms.academy.com`)  
**Base de Datos:** MySQL (`DBAcademiaCip`)

---

## 2.1. Proceso del Negocio

El proceso del negocio de la plataforma **Academia CIP (`Academy`)** abarca el ciclo de vida completo de capacitación virtual, desde que un usuario visitante descubre la oferta académica y crea su cuenta, hasta que completa el 100% de las lecciones del curso elegido y obtiene la constancia de finalización.

### Descripción paso a paso del proceso de negocio

1. **Registro e Identificación del Estudiante:** El usuario visitante ingresa al portal web (`http://web.academy.com/register`) y registra sus credenciales (`email_user`, `password_user`). El portal envía la solicitud a la API REST (`POST http://api.academy.com/users?register=true&suffix=user`), la cual valida la llave secreta (`Authorization`), encripta la contraseña y almacena al usuario en la tabla `users` de `DBAcademiaCip`.
2. **Autenticación y Sesión Segura:** El usuario accede mediante `/login`. La API (`POST http://api.academy.com/users?login=true&suffix=user`) verifica las credenciales, genera un **Token JWT** válido por 24 horas (`token_user`, `token_exp_user`) y habilita el acceso autenticado a los recursos protegidos.
3. **Exploración y Selección del Curso:** Desde la portada (`/`) o el catálogo (`/courses`), el estudiante busca y filtra cursos por categoría, nivel, precio o calificación, e ingresa a la vista de detalle (`/course`) para revisar descripción, instructor, duración, requisitos y temario.
4. **Carrito de Compras y Matrícula (`/checkout`):** El estudiante añade el curso deseado al carrito, verifica el resumen de costos (con opción de cupón de descuento o regalo) y confirma la matrícula, registrando la inscripción mediante peticiones `POST` autorizadas con su token JWT en la API.
5. **Desarrollo del Curso y Seguimiento de Progreso:** Una vez matriculado, el estudiante accede a su panel **Mis Cursos** (`my_courses`), ingresa al aula virtual (`lessons`), reproduce las videolecciones por sección y marca cada lección completada actualizando su porcentaje de avance.
6. **Finalización del Curso Elegido:** Al completar la totalidad de las lecciones y evaluaciones del curso (100% de progreso), el sistema registra la culminación del curso y habilita la emisión/descarga del certificado o constancia de finalización.
7. **Gestión Administrativa (Soporte del Negocio):** Paralelamente, el administrador gestiona categorías, cursos, lecciones y usuarios desde el módulo `cms/` consumiendo los endpoints CRUD (`GET`, `POST`, `PUT`, `DELETE`) de `api/`.

### Diagrama de flujo del proceso de negocio

```mermaid
flowchart TD
    A["Inicio: Visitante ingresa a web.academy.com"] --> B["Registro de cuenta (/register)"]
    B --> C["API valida API Key, encripta clave y guarda en DBAcademiaCip"]
    C --> D["Inicio de sesión (/login) -> API emite Token JWT (24h)"]
    D --> E["Explorar portada (/) y filtrar catálogo (/courses)"]
    E --> F["Revisar detalle y temario del curso (/course)"]
    F --> G{"¿Desea inscribirse?"}
    G -- No --> E
    G -- Sí --> H["Agregar al carrito y confirmar en /checkout"]
    H --> I["Registro de matrícula vía API (POST con JWT)"]
    I --> J["Acceso a Mis Cursos y Aula Virtual (lecciones)"]
    J --> K["Reproducir lecciones y registrar progreso"]
    K --> L{"¿Progreso = 100%?"}
    L -- No --> K
    L -- Sí --> M["Finalización del curso y constancia de culminación"]
```

> 📌 **[INSERTAR AQUÍ LA IMAGEN 1 — Diagrama general del proceso de negocio y arquitectura de 3 capas]**  
> *Instrucción:* Exporta el diagrama superior (o pega un diagrama BPMN/flujo hecho en Draw.io/Lucidchart) junto con el esquema de conexión `web.academy.com` ↔ `api.academy.com` ↔ `DBAcademiaCip`.  
> *Pie de figura sugerido:* `Figura 1. Flujo del proceso de negocio y arquitectura desacoplada de la plataforma Academy.`

> 📌 **[INSERTAR AQUÍ LA IMAGEN 2 — Captura de la portada principal de la plataforma]**  
> *Instrucción:* Abre `http://web.academy.com` en el navegador (con Laragon activo) y toma una captura de pantalla completa donde se vea el menú superior, el banner principal con buscador y la sección de cursos destacados.  
> *Pie de figura sugerido:* `Figura 2. Vista principal del portal web (http://web.academy.com).`

---

## 2.2. Requerimientos Funcionales (RF)

Los requerimientos funcionales describen los servicios y comportamientos específicos que debe proveer el sistema en sus módulos **Portal Web (`web/`)**, **API RESTful (`api/`)** y **Panel Administrativo (`cms/`)**.

| Código | Módulo | Requerimiento Funcional | Descripción detallada | Prioridad |
| :--- | :--- | :--- | :--- | :---: |
| **RF-01** | `web` / `api` | Registro de usuarios | El sistema debe permitir registrar nuevos estudiantes enviando correo y contraseña encriptada a través de `/register` y `POST /users?register=true&suffix=user`. | Alta |
| **RF-02** | `web` / `api` | Inicio de sesión con JWT | El sistema debe autenticar credenciales válidas en `/login` y `POST /users?login=true&suffix=user`, devolviendo un token JWT con expiración de 24 horas almacenado en BD. | Alta |
| **RF-03** | `web` | Recuperación de contraseña | El sistema debe ofrecer un formulario de recuperación de contraseña ingresando el correo registrado del usuario. | Media |
| **RF-04** | `web` | Enrutamiento amigable MVC | El portal debe resolver rutas limpias (`/`, `/courses`, `/course`, `/checkout`, `/login`, `/register`, `/about`, `/policy`, `/terms`) mediante lista blanca sin exponer archivos `.php`. | Alta |
| **RF-05** | `web` | Visualización de portada y buscador | La portada debe mostrar barra de navegación con categorías, buscador rápido, bloque de beneficios y carrusel de cursos destacados. | Alta |
| **RF-06** | `web` | Catálogo y filtrado de cursos | El sistema debe listar cursos en vista de cuadrícula (*grid*) y lista (*list*), permitiendo filtrar por categoría, precio, nivel, idioma y calificación. | Alta |
| **RF-07** | `web` | Visualización de detalle del curso | Al seleccionar un curso, el sistema debe mostrar título, descripción, instructor, valoración, temario desplegable, requisitos, precio y acciones de compra/lista de deseos. | Alta |
| **RF-08** | `web` | Gestión del carrito y checkout | El estudiante debe poder agregar o eliminar cursos del carrito, visualizar subtotales/total, aplicar cupones y confirmar la inscripción en `/checkout`. | Alta |
| **RF-09** | `web` / `api` | Registro de matrícula | Al confirmar la compra o inscripción gratuita, el sistema debe registrar la matrícula del estudiante en `DBAcademiaCip` usando su token JWT vigente. | Alta |
| **RF-10** | `web` | Panel "Mis Cursos" y Perfil | El estudiante autenticado debe poder consultar la lista de cursos en los que está matriculado (`my_courses`) y editar sus datos de cuenta (`my_account`). | Alta |
| **RF-11** | `web` | Reproducción de lecciones y avance | El aula virtual (`lessons`) debe permitir reproducir las videolecciones por sección y marcar cada lección como completada, actualizando el porcentaje de avance. | Alta |
| **RF-12** | `web` / `api` | Finalización del curso elegido | Al alcanzar el 100% de lecciones completadas, el sistema debe registrar el estado *Finalizado* del curso y habilitar la visualización/descarga de la constancia. | Alta |
| **RF-13** | `api` | Autorización por API Key | Toda petición a endpoints privados de `api.academy.com` debe validar la llave secreta en la cabecera HTTP `Authorization`, rechazando con código `400` las peticiones no autorizadas. | Alta |
| **RF-14** | `api` | Operaciones CRUD dinámicas | La API debe soportar consultas (`GET` con filtros, relaciones, búsqueda y rangos), inserciones (`POST`), actualizaciones (`PUT`) y eliminaciones (`DELETE`) validando tablas y columnas en `information_schema`. | Alta |
| **RF-15** | `web` | Páginas institucionales y legales | El portal debe mostrar las páginas de *Acerca de nosotros* (`/about`), *Políticas de privacidad* (`/policy`) y *Términos y condiciones* (`/terms`). | Baja |
| **RF-16** | `cms` / `api` | Administración de catálogo | El módulo `cms/` debe permitir a los administradores crear, editar y eliminar categorías, cursos, lecciones y gestionar usuarios a través de la API REST. | Media |

> 📌 **[INSERTAR AQUÍ LA IMAGEN 3 — Pruebas funcionales de la API REST en Postman (Registro y Login JWT)]**  
> *Instrucción:* Toma dos capturas en Postman:  
> 1) `POST http://api.academy.com/users?register=true&suffix=user` mostrando respuesta `200 OK` (`"The process was successful"`).  
> 2) `POST http://api.academy.com/users?login=true&suffix=user` mostrando el objeto usuario con `token_user` (JWT generado) y `token_exp_user`.  
> *Pie de figura sugerido:* `Figura 3. Validación funcional de los endpoints de registro y autenticación JWT en Postman.`

> 📌 **[INSERTAR AQUÍ LA IMAGEN 4 — Estructura de la base de datos `DBAcademiaCip`]**  
> *Instrucción:* Abre phpMyAdmin o HeidiSQL, selecciona `DBAcademiaCip` y toma una captura donde se observen las tablas (`users`, `categories`, `products`) y los registros creados tras la prueba en Postman.  
> *Pie de figura sugerido:* `Figura 4. Persistencia de usuarios registrados en la base de datos DBAcademiaCip.`

---

## 2.3. Requerimientos No Funcionales (RNF)

Los requerimientos no funcionales establecen los criterios de calidad, seguridad, rendimiento, arquitectura y mantenimiento del sistema.

| Código | Categoría | Requerimiento No Funcional | Criterio de cumplimiento / Métrica |
| :--- | :--- | :--- | :--- |
| **RNF-01** | Seguridad | Protección de contraseñas | Las contraseñas de usuarios deben almacenarse cifradas mediante `crypt()` (hash Blowfish `$2a$`) y nunca devolverse en respuestas JSON ni guardarse en texto plano. |
| **RNF-02** | Seguridad | Control de acceso API + JWT | Las peticiones a la API deben requerir cabecera `Authorization` (API Key) y, para escritura/modificación de datos, un token JWT válido con expiración máxima de 24 horas. |
| **RNF-03** | Seguridad | Protección de directorios Apache | Los archivos `.htaccess` de `web/`, `api/` y `cms/` deben mantener `Options All -Indexes` y `Options -MultiViews` para impedir el listado de carpetas del servidor. |
| **RNF-04** | Arquitectura | Desacoplamiento en 3 capas | La presentación (`web/`), los servicios de datos (`api/`) y la administración (`cms/`) deben mantenerse en subdominios independientes comunicados mediante JSON sobre HTTP con soporte CORS. |
| **RNF-05** | Entorno | Operación local sin SSL (`http://`) | En fase de desarrollo y pruebas locales sobre Laragon/Apache, los subdominios `web.academy.com`, `api.academy.com` y `cms.academy.com` deben operar exclusivamente por `http://` (puerto 80). |
| **RNF-06** | Compatibilidad | Entorno de ejecución estándar | El backend debe ser compatible con PHP `8.2.x`, Apache `mod_rewrite`, MySQL/MariaDB con codificación `utf8mb4` y navegadores modernos (Chrome, Edge, Firefox). |
| **RNF-07** | Usabilidad | Diseño responsivo (*Responsive*) | Todas las vistas del portal web deben adaptarse correctamente a resoluciones de escritorio, tablet y dispositivos móviles mediante rejilla Bootstrap. |
| **RNF-08** | Rendimiento | Carga eficiente y manejo de multimedia | Las respuestas JSON de la API deben ejecutarse en menos de 1 segundo en entorno local; los videos pesados (`.mp4`) deben quedar fuera del repositorio Git para alojamiento externo (ej. S3). |
| **RNF-09** | Mantenibilidad | Control de versiones y trazabilidad | Todo cambio en el código debe gestionarse con Git, GitHub y **TortoiseGit** usando rama `master` protegida, ramas `dev-*` por desarrollador, prefijos *Conventional Commits* (`feat:`, `fix:`, `docs:`) y etiquetas SemVer (`vX.Y.Z`). |
| **RNF-10** | Observabilidad | Registro controlado de errores | Los errores PHP deben registrarse en archivos de log (`php_error_log`) excluidos del repositorio y bloqueados frente a acceso público en producción. |

> 📌 **[INSERTAR AQUÍ LA IMAGEN 5 — Evidencia de seguridad (Rechazo `400` sin API Key en Postman y protección de rama `master` en GitHub/TortoiseGit)]**  
> *Instrucción:* Toma una captura de Postman enviando una petición a `http://api.academy.com/users` **sin** el header `Authorization` (mostrando `"status": 400, "results": "You are not authorized to make this request"`) y una captura de **TortoiseGit → Show Log (All Branches)** mostrando el control de ramas del equipo.  
> *Pie de figura sugerido:* `Figura 5. Evidencia de controles no funcionales: autorización de API y trazabilidad en TortoiseGit.`

---

## 2.4. Casos de Uso e Historias de Usuario (`HE-001` a `HE-012`)

Las siguientes **Historias de Usuario (nomenclatura `HE-001` a `HE-012`)** documentan secuencialmente el recorrido completo del estudiante desde el **inicio del registro** hasta la **finalización del curso elegido**, incluyendo sus criterios de aceptación verificables y el punto exacto donde insertar cada captura de evidencia.

### Resumen de Historias de Usuario

| Código | Historia de Usuario | Etapa del Ciclo | Prioridad | Estado en el Proyecto |
| :--- | :--- | :--- | :---: | :--- |
| **HE-001** | Registro de nuevo estudiante | 1. Registro | Alta | Implementado (`/register` + API `POST`) |
| **HE-002** | Inicio de sesión y obtención de token JWT | 2. Acceso | Alta | Implementado (`/login` + API `POST`) |
| **HE-003** | Recuperación de contraseña | 2. Acceso | Media | Interfaz lista (`/login`) |
| **HE-004** | Exploración de portada y búsqueda rápida | 3. Descubrimiento | Alta | Implementado (`/`) |
| **HE-005** | Navegación y filtrado del catálogo de cursos | 3. Descubrimiento | Alta | Implementado parcial (`/courses`) |
| **HE-006** | Consulta de detalle y temario del curso | 4. Selección | Alta | Implementado (`/course`) |
| **HE-007** | Gestión del carrito de compras y cupones | 5. Matrícula | Alta | Implementado (`/checkout`) |
| **HE-008** | Confirmación de matrícula al curso elegido | 5. Matrícula | Alta | API CRUD lista / Integración pendiente |
| **HE-009** | Acceso a "Mis Cursos" y gestión de perfil | 6. Aula Virtual | Alta | Prototipo HTML (`my_courses.html` / `my_account.html`) |
| **HE-010** | Reproducción de lecciones y avance por módulo | 7. Aprendizaje | Alta | Prototipo HTML (`lessons.html`) |
| **HE-011** | Finalización del curso elegido y constancia | 8. Culminación | Alta | Planificado (integración API + progreso 100%) |
| **HE-012** | Consulta de páginas institucionales y políticas | Soporte | Baja | Implementado (`/about`, `/policy`, `/terms`) |

---

### Detalle de Historias de Usuario

#### **HE-001: Registro de nuevo estudiante**
- **Como** visitante interesado en capacitarse en la Academia CIP,
- **Quiero** registrarme ingresando mis datos personales, correo electrónico y contraseña,
- **Para** crear una cuenta personal que me permita matricularme y acceder a los cursos virtuales.
- **Referencia técnica:** Vista `http://web.academy.com/register` · Endpoint `POST http://api.academy.com/users?register=true&suffix=user` · Tabla `users`.
- **Criterios de aceptación:**
  1. **Dado** que ingreso al formulario `/register`, **cuando** completo nombres, correo válido y contraseña y presiono *Sign up*, **entonces** el sistema valida que todos los campos requeridos estén completos.
  2. **Dado** que la API recibe la solicitud con el header `Authorization` válido, **cuando** registra los datos en `users`, **entonces** la contraseña se guarda encriptada y la API retorna `status: 200` con `"The process was successful"`.
  3. **Dado** que se envían campos inexistentes en la tabla o sin autorización, **cuando** se procesa la solicitud, **entonces** la API rechaza la operación con `status: 400`.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 6 — Evidencia de HE-001: Pantalla `/register` + Registro exitoso en Postman]**  
> *Instrucción:* Abre `http://web.academy.com/register` y toma captura del formulario de registro completo (opcionalmente acompáñala con el resultado `200 OK` del `POST` de registro en Postman).  
> *Pie de figura sugerido:* `Figura 6. Historia de Usuario HE-001 — Formulario de registro de estudiantes.`

---

#### **HE-002: Inicio de sesión y generación de token JWT**
- **Como** estudiante registrado,
- **Quiero** iniciar sesión con mi correo electrónico y contraseña,
- **Para** autenticar mi identidad de forma segura y acceder a mis cursos y compras.
- **Referencia técnica:** Vista `http://web.academy.com/login` · Endpoint `POST http://api.academy.com/users?login=true&suffix=user`.
- **Criterios de aceptación:**
  1. **Dado** un usuario existente en `DBAcademiaCip`, **cuando** ingresa su correo y contraseña correctos, **entonces** la API valida el hash encriptado, genera un token JWT válido por 24 horas, actualiza `token_user` y `token_exp_user` y retorna `status: 200`.
  2. **Dado** un correo inexistente o contraseña incorrecta, **cuando** intenta iniciar sesión, **entonces** la API retorna error (`"Wrong email"` o `"Wrong password"`) sin emitir token.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 7 — Evidencia de HE-002: Pantalla `/login` + Respuesta JWT en Postman]**  
> *Instrucción:* Captura `http://web.academy.com/login` y la respuesta JSON del login en Postman donde se vea el campo `token_user` generado.  
> *Pie de figura sugerido:* `Figura 7. Historia de Usuario HE-002 — Inicio de sesión y autenticación mediante JWT.`

---

#### **HE-003: Recuperación de contraseña**
- **Como** estudiante registrado que olvidó su clave,
- **Quiero** solicitar el restablecimiento de mi contraseña ingresando mi correo electrónico,
- **Para** recuperar el acceso a mi cuenta sin perder mis cursos matriculados.
- **Referencia técnica:** Vista `http://web.academy.com/login` (sección *Forgot password*).
- **Criterios de aceptación:**
  1. **Dado** que el usuario hace clic en *Forgot password* en `/login`, **cuando** se despliega el formulario de recuperación, **entonces** solicita el correo electrónico registrado.
  2. **Dado** un correo válido enviado, **cuando** se procesa la solicitud, **entonces** el sistema valida su existencia y notifica las instrucciones de restablecimiento.

---

#### **HE-004: Exploración de la portada y búsqueda rápida de cursos**
- **Como** estudiante o visitante,
- **Quiero** visualizar los cursos destacados en la portada y utilizar la barra de búsqueda superior o principal,
- **Para** encontrar rápidamente temas de mi interés sin navegar manualmente por todas las categorías.
- **Referencia técnica:** Vista `http://web.academy.com/` (`web/views/pages/home/`).
- **Criterios de aceptación:**
  1. **Dado** que accedo a `http://web.academy.com/`, **cuando** carga la portada, **entonces** se muestran el menú de categorías, el buscador principal, los 3 bloques de beneficios (*Highlights*) y el carrusel *Top courses*.
  2. **Dado** que escribo una palabra clave en el buscador, **cuando** envío la búsqueda, **entonces** el sistema consulta los cursos coincidentes.

---

#### **HE-005: Navegación y filtrado del catálogo de cursos**
- **Como** estudiante,
- **Quiero** explorar el catálogo de cursos aplicando filtros por categoría, precio, nivel, idioma o calificación, y alternar entre vista en cuadrícula y lista,
- **Para** comparar opciones y elegir el curso que mejor se adapte a mis necesidades.
- **Referencia técnica:** Vista `http://web.academy.com/courses` (`web/views/pages/courses/`).
- **Criterios de aceptación:**
  1. **Dado** que ingreso a `/courses`, **cuando** carga la página, **entonces** se visualiza el panel lateral de filtros (`filters.php`) y la cuadrícula de cursos (`grid.php`) con miniatura, título, instructor, calificación y precio.
  2. **Dado** que paso el cursor sobre una tarjeta de curso, **cuando** se activa el popover informativo, **entonces** se muestra cantidad de lecciones, duración, resumen y botones *Add to cart* / *Wishlist*.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 8 — Evidencia de HE-005: Catálogo y filtros de cursos (`/courses`)]**  
> *Instrucción:* Abre `http://web.academy.com/courses` y captura la pantalla mostrando los filtros a la izquierda y las tarjetas de cursos a la derecha.  
> *Pie de figura sugerido:* `Figura 8. Historia de Usuario HE-005 — Catálogo de cursos con filtros laterales.`

---

#### **HE-006: Visualización de detalle, temario y requisitos del curso**
- **Como** estudiante interesado en un curso específico,
- **Quiero** consultar la página de detalle con el temario completo, lo que aprenderé, requisitos, perfil del instructor y reseñas,
- **Para** evaluar la calidad y contenido del curso antes de inscribirme.
- **Referencia técnica:** Vista `http://web.academy.com/course` (`web/views/pages/course/`).
- **Criterios de aceptación:**
  1. **Dado** que selecciono un curso, **cuando** se abre `/course`, **entonces** se muestra el encabezado con título, nivel, calificación, número de inscritos y última actualización.
  2. **Dado** que recorro el cuerpo del curso, **cuando** consulto el plan de estudios, **entonces** puedo desplegar las secciones/lecciones, ver la tarjeta lateral con precio y botones *Buy now* / *Add to cart*.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 9 — Evidencia de HE-006: Página de detalle de un curso (`/course`)]**  
> *Instrucción:* Abre `http://web.academy.com/course` y toma una captura donde se vea el encabezado del curso, la sección de contenido/temario y la tarjeta lateral con el precio.  
> *Pie de figura sugerido:* `Figura 9. Historia de Usuario HE-006 — Detalle, temario y resumen de compra del curso.`

---

#### **HE-007: Gestión del carrito de compras y aplicación de cupones**
- **Como** estudiante,
- **Quiero** revisar los cursos añadidos a mi carrito, eliminar los que no desee, aplicar un cupón de descuento y ver el total a pagar,
- **Para** controlar mi pedido antes de confirmar la matrícula.
- **Referencia técnica:** Vista `http://web.academy.com/checkout` (`web/views/pages/checkout/`).
- **Criterios de aceptación:**
  1. **Dado** que tengo cursos seleccionados y entro a `/checkout`, **cuando** carga la vista, **entonces** se listan los ítems con miniatura, título, precio actual/original y botón de eliminar.
  2. **Dado** que visualizo el resumen lateral, **cuando** ingreso un código en *Apply coupon* o marco *Send as a gift*, **entonces** el resumen refleja el subtotal, total y el botón *Continue to payment*.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 10 — Evidencia de HE-007: Carrito de compras y resumen (`/checkout`)]**  
> *Instrucción:* Abre `http://web.academy.com/checkout` y captura el listado de cursos en el carrito junto con la tarjeta lateral de *Total* y cupón.  
> *Pie de figura sugerido:* `Figura 10. Historia de Usuario HE-007 — Carrito de compras y resumen de pago.`

---

#### **HE-008: Confirmación de matrícula al curso elegido**
- **Como** estudiante autenticado,
- **Quiero** confirmar la inscripción/pago del curso seleccionado en mi carrito,
- **Para** quedar oficialmente matriculado y habilitar el acceso a sus lecciones.
- **Referencia técnica:** Flujo `/checkout` → Endpoint `POST http://api.academy.com/<tabla_matriculas>?token=<JWT>`.
- **Criterios de aceptación:**
  1. **Dado** que el estudiante posee un token JWT vigente, **cuando** presiona *Continue to payment* y confirma la inscripción, **entonces** la API valida el token (`Connection::tokenValidate()`), registra la matrícula en `DBAcademiaCip` y devuelve confirmación `200 OK`.
  2. **Dado** que el token expiró (> 24 h), **cuando** intenta confirmar la matrícula, **entonces** la API devuelve `status: 303` (`"Error: The token has expired"`) y solicita volver a iniciar sesión.

---

#### **HE-009: Acceso al panel "Mis Cursos" y perfil del estudiante**
- **Como** estudiante matriculado,
- **Quiero** visualizar todos mis cursos activos con su barra de progreso y administrar mis datos de perfil,
- **Para** retomar fácilmente mi aprendizaje y mantener actualizada mi cuenta.
- **Referencia técnica:** Prototipo base `html/my_courses.html` y `html/my_account.html` (migración planificada a `/my-courses` y `/my-account` en `web/`).
- **Criterios de aceptación:**
  1. **Dado** que estoy autenticado y entro a *My Courses*, **cuando** carga el panel, **entonces** veo únicamente los cursos en los que estoy matriculado, cada uno con su barra de porcentaje de avance y botón *Start lesson*.
  2. **Dado** que accedo a *My Account*, **cuando** actualizo mis datos personales o contraseña, **entonces** los cambios se guardan vía `PUT` en la API con validación JWT.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 11 — Evidencia de HE-009: Vista "Mis Cursos" del estudiante]**  
> *Instrucción:* Abre `C:\laragon\www\academy\html\my_courses.html` en tu navegador (como prototipo funcional de referencia) y captura las tarjetas de cursos inscritos con sus barras de progreso y botón *Start lesson*.  
> *Pie de figura sugerido:* `Figura 11. Historia de Usuario HE-009 — Panel "Mis Cursos" (prototipo de referencia).`

---

#### **HE-010: Reproducción de lecciones y registro de avance por módulo**
- **Como** estudiante matriculado en un curso,
- **Quiero** ingresar al aula virtual, reproducir las videolecciones organizadas por secciones y marcar cada lección completada,
- **Para** avanzar ordenadamente a mi propio ritmo y llevar el control de mi progreso.
- **Referencia técnica:** Prototipo base `html/lessons.html` (reproductor de video + acordeón de secciones y checkboxes de avance; migración planificada a `/lessons`).
- **Criterios de aceptación:**
  1. **Dado** que hago clic en *Start lesson* desde *Mis Cursos*, **cuando** abre el aula virtual, **entonces** se muestra el reproductor de video a la izquierda y el temario interactivo por secciones a la derecha.
  2. **Dado** que termino de ver una lección, **cuando** marco su casilla de completado, **entonces** el sistema guarda el avance asociado al usuario y recalcula el porcentaje total del curso.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 12 — Evidencia de HE-010: Aula virtual y reproductor de lecciones]**  
> *Instrucción:* Abre `C:\laragon\www\academy\html\lessons.html` en el navegador y toma una captura donde se vea el reproductor de video de la lección junto con el panel derecho de secciones y casillas de progreso.  
> *Pie de figura sugerido:* `Figura 12. Historia de Usuario HE-010 — Reproductor de lecciones y seguimiento de progreso.`

---

#### **HE-011: Finalización del curso elegido y emisión de constancia**
- **Como** estudiante que ha completado todas las lecciones del curso elegido,
- **Quiero** que el sistema marque mi curso como **Finalizado (100%)**, me permita calificar el curso y habilite mi constancia/certificado de culminación,
- **Para** acreditar formalmente la finalización de mi capacitación en la Academia CIP.
- **Referencia técnica:** Cierre de ciclo sobre progreso 100% en `/lessons` y `/my-courses` + actualización de estado vía API (`PUT` con JWT).
- **Criterios de aceptación:**
  1. **Dado** que el estudiante marca la última lección pendiente del curso, **cuando** el progreso alcanza el **100%**, **entonces** el sistema actualiza el estado de la matrícula a `Completado` con fecha de finalización.
  2. **Dado** un curso en estado `Completado` (100%), **cuando** el estudiante vuelve a *Mis Cursos*, **entonces** visualiza la barra al 100%, puede registrar su calificación/reseña (1 a 5 estrellas) y acceder a la descarga de su constancia de culminación.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 13 — Evidencia de HE-011: Curso completado al 100% / Calificación del curso]**  
> *Instrucción:* Toma captura del modal de calificación o de la tarjeta de curso con barra de progreso en `html/my_courses.html` (o de la vista final implementada cuando se conecte el módulo de certificados).  
> *Pie de figura sugerido:* `Figura 13. Historia de Usuario HE-011 — Seguimiento hasta la culminación y valoración del curso.`

---

#### **HE-012: Consulta de información institucional, políticas y términos**
- **Como** visitante o estudiante,
- **Quiero** consultar las secciones de *Acerca de nosotros*, *Políticas de privacidad* y *Términos y condiciones* desde el pie de página,
- **Para** conocer el respaldo institucional de la academia y las condiciones de uso de mis datos y matrículas.
- **Referencia técnica:** Vistas `http://web.academy.com/about`, `/policy` y `/terms`.
- **Criterios de aceptación:**
  1. **Dado** que navego al pie de página (*Footer*), **cuando** hago clic en *About*, *Privacy policy* o *Terms and condition*, **entonces** se carga la vista correspondiente con su *breadcrumb* y contenido legal.

> 📌 **[INSERTAR AQUÍ LA IMAGEN 14 — Evidencia de HE-012: Páginas institucionales y pie de página]**  
> *Instrucción:* Captura `http://web.academy.com/terms` (nota: corrige antes el intercambio entre `/about` y `/policy` si deseas capturar esas dos también).  
> *Pie de figura sugerido:* `Figura 14. Historia de Usuario HE-012 — Página de Términos y Condiciones.`

---

## Guía Rápida: Checklist de todas las imágenes a tomar e insertar

| N° | Ubicación en el documento | Dónde abrir / qué capturar |
| :---: | :--- | :--- |
| **Imagen 1** | Sección 2.1 (Proceso del Negocio) | Diagrama de flujo del proceso + arquitectura `web` / `api` / `cms` / `DBAcademiaCip`. |
| **Imagen 2** | Sección 2.1 (Proceso del Negocio) | Navegador en `http://web.academy.com` (portada principal). |
| **Imagen 3** | Sección 2.2 (Req. Funcionales) | Postman: `POST /users?register=true&suffix=user` (`200 OK`) y `POST /users?login=true&suffix=user` (JWT). |
| **Imagen 4** | Sección 2.2 (Req. Funcionales) | phpMyAdmin / HeidiSQL: tablas y registros de `DBAcademiaCip`. |
| **Imagen 5** | Sección 2.3 (Req. No Funcionales) | Postman sin `Authorization` (`400`) + **TortoiseGit → Show Log (All Branches)**. |
| **Imagen 6** | Sección 2.4 (`HE-001`) | Navegador en `http://web.academy.com/register`. |
| **Imagen 7** | Sección 2.4 (`HE-002`) | Navegador en `http://web.academy.com/login` + respuesta JWT de Postman. |
| **Imagen 8** | Sección 2.4 (`HE-005`) | Navegador en `http://web.academy.com/courses` (filtros + cuadrícula). |
| **Imagen 9** | Sección 2.4 (`HE-006`) | Navegador en `http://web.academy.com/course` (detalle y temario). |
| **Imagen 10** | Sección 2.4 (`HE-007`) | Navegador en `http://web.academy.com/checkout` (carrito y total). |
| **Imagen 11** | Sección 2.4 (`HE-009`) | Navegador abriendo `html/my_courses.html` (panel Mis Cursos). |
| **Imagen 12** | Sección 2.4 (`HE-010`) | Navegador abriendo `html/lessons.html` (reproductor de lecciones y progreso). |
| **Imagen 13** | Sección 2.4 (`HE-011`) | Captura de avance 100% / calificación de curso en `my_courses.html`. |
| **Imagen 14** | Sección 2.4 (`HE-012`) | Navegador en `http://web.academy.com/terms` (páginas legales). |
