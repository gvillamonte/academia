# 4. Estrategia y Ejecución de Pruebas de Software

## 4.1. Identificación y Justificación de las Pruebas Aplicadas en el Proyecto

Con el objetivo de garantizar la calidad técnica, el cumplimiento de las Historias de Usuario (`HE-001` a `HE-012`), la estabilidad de la API RESTful (`http://api.academy.com`) y la seguridad de la plataforma **Academia CIP (`Academy`)**, se definió una estrategia integral compuesta por **siete niveles y tipos de pruebas**, seleccionando herramientas estándar de la industria (**PHPUnit**, **Postman**, **Cypress**, **Apache JMeter** y **OWASP ZAP**).

### Matriz Resumen de Pruebas Aplicadas

| Tipo de Prueba | Herramienta Principal | Alcance / Módulos Evaluados | Historias / Req. Asociados | Estado |
| :--- | :--- | :--- | :--- | :---: |
| **1. Pruebas Unitarias** | PHP `8.2.12` CLI (`php -l` y suites de aserciones aisladas) | `LoginController` (`web/controllers/login.controller.php`), `TemplateController` (`web/controllers/template.controller.php`) y `Connection` (`api/models/connection.php`). | `RF-02`, `RF-04`, `RF-13`, `RF-14` | Aplicadas (19/19 PASS) |
| **2. Pruebas de Integración** | **Postman** (`Academy.postman_collection.json`) | Comunicación `api/` ↔ MySQL (`DBAcademiaCip`): registro encriptado, login JWT, CRUD (`GET`, `POST`, `PUT`, `DELETE`) y validación de cabeceras CORS/`Authorization`. | `RF-01`, `RF-02`, `RF-09`, `RF-13`, `RF-14` | Aplicadas |
| **3. Pruebas Funcionales / de Sistema** | **Cypress** (E2E) + Validación manual | Flujos completos del usuario en `http://web.academy.com`: registro, login, portada, catálogo, detalle de curso, carrito y páginas legales. | `HE-001` a `HE-012`, `RF-01`..`RF-15` | En ejecución |
| **4. Pruebas de Regresión** | **Cypress** + **Postman** (Collection Runner) | Re-ejecución automatizada tras cada *Merge* en `master` (cambios de `dev-romi`, `dev-efrain`, `dev-joel`) para asegurar que no se rompan módulos previos. | Todos los módulos integrados en `master` | Planificadas / Continuas |
| **5. Pruebas de Aceptación** | **Cypress** + Checklist de Criterios (`Dado/Cuando/Entonces`) | Verificación formal con el *Product Owner* (`gvillamonte`) de cada criterio de aceptación de `HE-001` a `HE-012` antes de etiquetar una versión (`v1.0.0`). | `HE-001` a `HE-012` | Parciales (Sprint 1–2) |
| **6. Pruebas No Funcionales (Rendimiento)** | **Apache JMeter** | Pruebas de carga, concurrencia y estrés sobre `http://web.academy.com` y `http://api.academy.com` midiendo latencia, *throughput* y tasa de error. | `RNF-05`, `RNF-06`, `RNF-07`, `RNF-08` | Por ejecutar / En configuración |
| **7. Pruebas de Seguridad y Vulnerabilidades** | **OWASP ZAP** (OWASP Top 10) + Postman | Escaneo pasivo y activo en `web` y `api`: SQL Injection, XSS, control de acceso (API Key/JWT), exposición de `php_error_log`, cabeceras HTTP y librerías JS/CSS obsoletas. | `RNF-01`, `RNF-02`, `RNF-03`, `RNF-10` | En ejecución |

---

### Detalle y Justificación de cada Tipo de Prueba

#### 1. Pruebas Unitarias
- **Justificación:** Verifican en aislamiento el comportamiento de las unidades más pequeñas de código sin depender de la red ni de la base de datos en ejecución, permitiendo detectar fallos y regresiones tempranas antes de integrar módulos al repositorio compartido. Gracias a esta suite se detectaron y corrigieron de inmediato dos regresiones reales: la pérdida del método `TemplateController::pageTitle()` tras una refactorización del controlador y la referencia a la vista renombrada `breadcrump.php` → `breadcrumb.php`.
- **Herramientas:** PHP `8.2.12` CLI (`php -l` para validación sintáctica y ejecutor unificado `tests/run_unit_tests.php` con stubs/mocks HTTP).
- **Unidades evaluadas:**
  - **`LoginController` (`web/controllers/login.controller.php`):** validación de credenciales obligatorias, formato de correo electrónico, longitud mínima de contraseña (6 caracteres), normalización de entrada (`trim`/`strtolower`), generación y verificación estricta de token CSRF (`hash_equals`), manejo de respuestas simuladas (stubs/mocks HTTP `200`, `400 Wrong password`, `400 Wrong email` y error de conexión) y renderizado de controles de vista (`breadcrumb.php` y `form.php`).
  - **`TemplateController` (`web/controllers/template.controller.php`):** resolución de títulos dinámicos por ruta registrada, normalización de espacios/mayúsculas y valor por defecto ante rutas no registradas.
  - **`Connection` (`api/models/connection.php`):** configuración de base de datos (`DBAcademiaCip`), estructura y vigencia exacta de 24 horas (`86,400 s`) del payload JWT (`Connection::jwt()`), validación de la clave `Connection::apikey()` y rechazo aislado de nombres de tabla inválidos en `Connection::getColumnsData()`.

##### Resultados de Ejecución (`php tests/run_unit_tests.php`)

| ID | Unidad Evaluada | Caso de Prueba | Descripción / Comportamiento Verificado | Aserciones | Estado |
| :--- | :--- | :--- | :--- | :---: | :---: |
| **PU-01** | `LoginController` | `testValidateCredentialsRejectsEmptyFields` | Rechaza correo y contraseña vacíos reportando ambos errores obligatorios. | 4 | **PASS** |
| **PU-02** | `LoginController` | `testValidateCredentialsRejectsInvalidEmail` | Rechaza correos con formato inválido. | 2 | **PASS** |
| **PU-03** | `LoginController` | `testValidateCredentialsRejectsShortPassword` | Rechaza contraseñas menores a 6 caracteres. | 2 | **PASS** |
| **PU-04** | `LoginController` | `testValidateCredentialsAcceptsValidInputAndNormalizesEmail` | Acepta credenciales válidas y normaliza entrada con `trim`/`strtolower`. | 4 | **PASS** |
| **PU-05** | `LoginController` | `testValidateForgotPassword` | Valida y normaliza correo en el flujo de recuperación de contraseña. | 4 | **PASS** |
| **PU-06** | `LoginController` | `testCsrfTokenGenerationAndVerification` | Genera token CSRF hexadecimal de 64 caracteres y verifica estrictamente con `hash_equals`. | 8 | **PASS** |
| **PU-07** | `LoginController` | `testAuthenticateSucceedsWithMockApi` | Stub/Mock HTTP `200`: endpoint, payload normalizado, cabecera `Authorization` y `token_user`. | 6 | **PASS** |
| **PU-08** | `LoginController` | `testAuthenticateHandlesWrongPassword` | Stub/Mock HTTP `400 Wrong password`: retorna error con mensaje de contraseña incorrecta. | 2 | **PASS** |
| **PU-09** | `LoginController` | `testAuthenticateHandlesWrongEmail` | Stub/Mock HTTP `400 Wrong email`: retorna error indicando cuenta no registrada. | 2 | **PASS** |
| **PU-10** | `LoginController` | `testAuthenticateHandlesUnreachableApi` | Simulación de fallo de conexión (`http_code: 0`): retorna error controlado sin depender de red. | 2 | **PASS** |
| **PU-11** | `LoginController` | `testHandleRequestProcessesLoginAndForgotPasswordWithCsrf` | Rechaza CSRF inválido y procesa flujos `forgot_password` y `login` con mock HTTP. | 8 | **PASS** |
| **PU-12** | `LoginController` | `testLoginViewsRenderTitlesAndControls` | Renderiza vistas de login verificando título H1, campos `login-email`/`login-password`/`forgot-email`, `toggleForm()` y enlace `/register`. | 8 | **PASS** |
| **PU-13** | `TemplateController` | `testPageTitleResolvesRegisteredRoutes` | Resuelve los 12 títulos dinámicos de las rutas registradas del portal. | 12 | **PASS** |
| **PU-14** | `TemplateController` | `testPageTitleNormalizesWhitespaceAndCase` | Normaliza espacios y mayúsculas/minúsculas al resolver el título por ruta. | 2 | **PASS** |
| **PU-15** | `TemplateController` | `testPageTitleReturnsDefaultForUnregisteredRoutes` | Devuelve el título por defecto (`Academia CIP — Plataforma de Educación Online`) ante rutas no registradas. | 2 | **PASS** |
| **PU-16** | `Connection` | `testInfoDatabaseReturnsExpectedConfiguration` | Verifica claves de configuración y nombre de base de datos `DBAcademiaCip`. | 10 | **PASS** |
| **PU-17** | `Connection` | `testJwtPayloadStructureAndExact24HourValidity` | Verifica estructura (`iat`, `exp`, `data.id`, `data.email`) y vigencia exacta de **24 horas (86,400 s)**. | 9 | **PASS** |
| **PU-18** | `Connection` | `testApikeyReturnsValidConfiguredKey` | Verifica tipo, longitud mínima, ausencia de espacios y coincidencia de `Connection::apikey()`. | 4 | **PASS** |
| **PU-19** | `Connection` | `testGetColumnsDataRejectsInvalidTableNameInIsolation` | Rechaza nombres de tabla con inyección SQL por validación regex sin invocar PDO. | 1 | **PASS** |

- **Resumen consolidado:** **19 pruebas ejecutadas**, **19 aprobadas (100 %)**, **0 fallidas**, **92 aserciones totales**, tiempo promedio de ejecución **~12 ms** en aislamiento completo.

> 📌 **INSERTAR AQUÍ LA IMAGEN 20 — Ejecución de Pruebas Unitarias en Consola (PHP CLI)**
> - **Cómo sacarla:** Abre una terminal en `C:\laragon\www\academy`, ejecuta `php tests/run_unit_tests.php` y toma captura mostrando las 3 suites (`LoginController`, `TemplateController` y `Connection`) con los 19 casos `[PASS]` y el resumen `OK (100% APROBADAS)`.
> - **Pie de figura:** *Figura 20. Ejecución de pruebas unitarias en aislamiento sobre `LoginController`, `TemplateController` y `Connection`.*

#### 2. Pruebas de Integración
- **Justificación:** Al tratarse de una arquitectura desacoplada en tres capas (`web/`, `api/` y `cms/`) conectada a una base de datos relacional (`DBAcademiaCip`), es imprescindible comprobar que los contratos HTTP/JSON, las cabeceras (`Authorization`, CORS) y las consultas PDO funcionen correctamente en conjunto. Estas pruebas permitieron detectar y corregir inconsistencias reales entre la API y la base de datos (como la ausencia inicial de la tabla `users`, el campo `is-user` sin `AUTO_INCREMENT` y los espacios en columnas de `categories`).
- **Herramienta:** **Postman**, ejecutando la colección `api/Academy.postman_collection.json` (`POST` registro, `POST` login JWT, `GET` filtros/relaciones, `PUT` y `DELETE`).

> 📌 **INSERTAR AQUÍ LA IMAGEN 21 — Pruebas de Integración en Postman**
> - **Cómo sacarla:** Ejecuta el **Collection Runner** (o las peticiones `POST - REGISTRO DE USUARIOS` y `POST - LOGIN DE USUARIOS`) en Postman y toma captura mostrando el código `200 OK` y el cuerpo JSON devuelto por `http://api.academy.com`.
> - **Pie de figura:** *Figura 21. Evidencia de pruebas de integración de la API RESTful con `DBAcademiaCip` en Postman.*

#### 3. Pruebas Funcionales o de Sistema
- **Justificación:** Verifican el sistema de extremo a extremo (*End-to-End*) desde la perspectiva real del estudiante en el navegador, validando que los formularios, rutas amigables (`/register`, `/login`, `/courses`, `/course`, `/checkout`, `/about`, `/policy`, `/terms`), navegación y respuestas de interfaz operen conforme a las especificaciones funcionales (`RF-01` a `RF-15`).
- **Herramienta:** **Cypress**, automatizando el recorrido de navegación, llenado de formularios, verificación de elementos visibles y validación de respuestas HTTP sobre `http://web.academy.com`.

> 📌 **INSERTAR AQUÍ LA IMAGEN 22 — Pruebas Funcionales End-to-End en Cypress**
> - **Cómo sacarla:** Ejecuta una spec de **Cypress** (ej. `cypress/e2e/academy.cy.js`) probando la carga de `/`, `/register`, `/login`, `/courses`, `/course` y `/checkout` en `http://web.academy.com`, y toma captura del **Cypress Test Runner** mostrando los casos en verde (*Passed*) a la izquierda y la vista del portal a la derecha.
> - **Pie de figura:** *Figura 22. Ejecución de pruebas funcionales automatizadas en Cypress sobre el portal web.*

#### 4. Pruebas de Regresión
- **Justificación:** Debido a que tres desarrolladores trabajan en paralelo en ramas separadas (`dev-romi`, `dev-efrain`, `dev-joel`) y sus cambios se integran progresivamente en `master` (incluyendo refactorizaciones importantes como la migración de Bootstrap 4 a Bootstrap 5 y la corrección de rutas), las pruebas de regresión aseguran que una nueva funcionalidad (`feat:`) o corrección (`fix:`) no introduzca fallos en módulos que ya funcionaban.
- **Herramientas:** Re-ejecución de suites automatizadas en **Cypress** (para `web/`) y **Postman Collection Runner** (para `api/`) después de cada *Merge* en `master` aprobado por el líder en TortoiseGit.

#### 5. Pruebas de Aceptación
- **Justificación:** Validan que cada incremento entregado cumple exactamente con las expectativas del negocio y con los criterios de aceptación (*Dado / Cuando / Entonces*) definidos en las Historias de Usuario **`HE-001` a `HE-012`**, desde el registro inicial del estudiante hasta la finalización del curso elegido. Son el requisito previo para que el *Product Owner* (`gvillamonte`) apruebe el pase a `master` y genere la etiqueta semántica (`v1.0.0`, `v1.1.0`).
- **Herramientas:** Escenarios E2E de **Cypress** alineados a `HE-001`–`HE-012` y lista de verificación de aceptación firmada por el líder del proyecto.

#### 6. Pruebas No Funcionales (Rendimiento, Carga y Estrés)
- **Justificación:** Una plataforma de educación online puede recibir picos de concurrencia durante campañas de matrícula o inicio de clases. Evaluar el comportamiento bajo carga permite verificar el cumplimiento de `RNF-08` (tiempos de respuesta < 1 segundo en local), detectar cuellos de botella en Apache/MySQL, confirmar el impacto de imágenes sin optimizar (como `home-banner.jpg` de 2.33 MB) y validar la estabilidad de los endpoints JSON de `api.academy.com`.
- **Herramienta:** **Apache JMeter**, configurando un *Thread Group* (por ejemplo, 20, 50 y 100 usuarios virtuales concurrentes con *Ramp-Up* progresivo) sobre `http://web.academy.com/` y `http://api.academy.com/users`, analizando los reportes **Summary Report**, **Aggregate Report** y **View Results Tree**.

> 📌 **INSERTAR AQUÍ LA IMAGEN 23 — Pruebas No Funcionales de Carga en Apache JMeter**
> - **Cómo sacarla:** Abre **Apache JMeter**, crea un plan de pruebas con un *Thread Group* (ej. 50 usuarios, 10 s de Ramp-Up) apuntando a `http://web.academy.com` y `http://api.academy.com`, añade los listeners **Summary Report** y **Response Time Graph**, ejecútalo y captura los resultados (tiempo promedio en ms, mínimo, máximo, *Error %* y *Throughput*).
> - **Pie de figura:** *Figura 23. Resultados de pruebas no funcionales de rendimiento y carga ejecutadas con Apache JMeter.*

#### 7. Pruebas de Seguridad y Vulnerabilidades
- **Justificación:** Al gestionar cuentas de usuario, contraseñas, tokens JWT y acceso a una base de datos institucional (`DBAcademiaCip`), es indispensable evaluar riesgos críticos del estándar **OWASP Top 10** (como *Broken Access Control*, *Injection*, *Cryptographic Failures*, *Security Misconfiguration* y *Vulnerable and Outdated Components*). Estas pruebas permiten comprobar el bloqueo por API Key (`400`), verificar la expiración de JWT (`303`), detectar cabeceras de seguridad faltantes (`X-Frame-Options`, `Content-Security-Policy`), evitar la exposición de `web/php_error_log` y evidenciar la necesidad de actualizar dependencias frontend obsoletas (jQuery `3.2.1`/`3.3.1`, Bootstrap `4.0.0`, TinyMCE `4.7.9`).
- **Herramientas:** **OWASP ZAP** (escaneo automatizado pasivo y activo sobre `http://web.academy.com` y `http://api.academy.com`) complementado con pruebas negativas de autorización en **Postman**.

> 📌 **INSERTAR AQUÍ LA IMAGEN 24 — Análisis de Seguridad y Vulnerabilidades con OWASP ZAP**
> - **Cómo sacarla:** Abre **OWASP ZAP**, elige **Automated Scan**, ingresa `http://web.academy.com` (y en una segunda corrida `http://api.academy.com`), haz clic en **Attack** y al finalizar captura la pestaña **Alerts** mostrando el desglose de hallazgos por severidad (*High / Medium / Low / Informational*) junto con el reporte generado.
> - **Pie de figura:** *Figura 24. Escaneo de seguridad y reporte de alertas OWASP Top 10 generado con OWASP ZAP.*
