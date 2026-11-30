# Guía de Trabajo con Git y TortoiseGit — Proyecto Academy

**Repositorio oficial:** `https://github.com/gvillamonte/academia.git`  
**Herramienta oficial del equipo:** **TortoiseGit** (Windows)

---

## 1. Ramas asignadas al equipo

> [!IMPORTANT]
> **Está prohibido subir cambios directamente a `master`.**  
> Cada desarrollador debe trabajar y subir sus cambios **únicamente en su rama asignada** (o ramas con prefijo). El líder del proyecto revisará los cambios en TortoiseGit / GitHub antes de integrarlos a `master`.

| Desarrollador | Usuario GitHub | Rama asignada |
| :--- | :--- | :--- |
| **Romi** | `75449155-dot` (`Romi-ss501`) | `dev-romi` |
| **Efraín Emiliano Portilla Alanoca** | `EEportilla` | `dev-efrain` |
| **Joel D. La Cruz** | `JoelDLaCruz` | `dev-joel` |
| **Líder / Producción** | `gvillamonte` | `master` *(protegida)* |

---

## 2. Estándar Obligatorio de Prefijos (Commits, Ramas y Versiones)

### A) Prefijos obligatorios en mensajes de Commit (en **TortoiseGit → Git Commit**)
Todo commit debe iniciar con un prefijo seguido de dos puntos (`:`), respetando **Conventional Commits**:

| Prefijo | Cuándo usarlo | Ejemplo en TortoiseGit | Impacto en Versión |
| :--- | :--- | :--- | :---: |
| **`feat:`** | Nueva funcionalidad o módulo | `feat(cursos): agrega vista de lista de cursos` | Sube `MINOR` (`v1.0.0` → `v1.1.0`) |
| **`fix:`** | Corrección de error / bug | `fix(checkout): corrige rutas de imagenes del carrito` | Sube `PATCH` (`v1.0.0` → `v1.0.1`) |
| **`docs:`** | Cambios solo en documentación | `docs: actualiza manual de instalacion` | Sin cambio de versión |
| **`style:`** | Estilos CSS, formato o indentación sin cambiar lógica | `style(home): corrige margenes en tarjetas Bootstrap` | Sin cambio de versión |
| **`refactor:`** | Mejora interna de código sin cambiar comportamiento | `refactor(router): simplifica validacion de rutas` | Sin cambio de versión |
| **`test:`** | Pruebas QA o archivos de prueba | `test(git): registra prueba de merge en changelog` | Sin cambio de versión |
| **`chore:`** | Configuración, `.gitignore`, dependencias | `chore: agrega reglas de exclusion en .gitignore` | Sin cambio de versión |
| **`revert:`** | Reversión de un commit anterior (generado por TortoiseGit) | `revert: "test(git): simula error en vista"` | Según cambio revertido |

> **Formato recomendado:** `<prefijo>(<módulo opcional>): <descripción breve en presente>`  
> ❌ Incorrecto: `cambios`, `arregle error`, `subida 2`  
> ✅ Correcto: `fix(about): corrige contenido intercambiado con policy`

### B) Prefijos de Ramas (al crear ramas en **TortoiseGit → Create Branch**)
- **`dev-<nombre>`**: Rama personal asignada (`dev-romi`, `dev-efrain`, `dev-joel`).
- **`feature/<nombre>`**: Nueva funcionalidad específica (ej. `feature/modulo-lecciones`).
- **`fix/<nombre>`**: Corrección de error puntual (ej. `fix/rutas-imagenes`).
- **`hotfix/<nombre>`**: Corrección urgente en producción (`master`).
- **`docs/<nombre>`**: Cambios exclusivos de documentación.

### C) Prefijos de Etiquetas / Versiones (Tags en **TortoiseGit → Create Tag**)
Se usa **Versionado Semántico (SemVer)** con prefijo **`v`**: `vMAYOR.MENOR.PARCHE`
- **`v1.0.0`** → Primera versión base estable.
- **`v1.0.1`** → Corrección de errores (`fix:`).
- **`v1.1.0`** → Nueva funcionalidad compatible (`feat:`).
- **`v2.0.0`** → Cambio estructural mayor (*breaking change*).

---

## 3. Configuración inicial en TortoiseGit (solo la primera vez)

### Paso 1 — Aceptar la invitación en GitHub
1. Inicia sesión en [github.com](https://github.com) con tu cuenta.
2. Entra a `https://github.com/gvillamonte/academia/invitations` (o abre el correo de invitación) y haz clic en **Accept invitation**.

### Paso 2 — Instalar y configurar TortoiseGit
1. Instala **Git for Windows**: [git-scm.com/download/win](https://git-scm.com/download/win).
2. Instala **TortoiseGit**: [tortoisegit.org](https://tortoisegit.org/).
3. Haz **clic derecho en el escritorio → TortoiseGit → Settings**:
   - **General → Git.exe Path:** `C:\Program Files\Git\bin`.
   - **Git → User Info:** coloca tu **Nombre completo** y tu **Correo de GitHub**.
   - **Git → Credential:** en *Credential helper* elige **`manager`**.

### Paso 3 — Descargar el proyecto (Clonar)
1. Abre `C:\laragon\www\`.
2. Haz **clic derecho en un espacio vacío → Git Clone...**
3. Configura:
   - **URL:** `https://github.com/gvillamonte/academia.git`
   - **Directory:** `C:\laragon\www\academy`
4. Haz clic en **OK**.

### Paso 4 — Cambiarte a tu rama asignada (OBLIGATORIO antes de editar)
1. Haz **clic derecho en `C:\laragon\www\academy` → TortoiseGit → Switch/Checkout...**
2. En **Branch**, elige tu rama remota:
   - Romi: `origin/dev-romi`
   - Efraín: `origin/dev-efrain`
   - Joel: `origin/dev-joel`
3. Marca **Create New Branch** y **Track** → **OK**.

---

## 4. Flujo de trabajo diario con TortoiseGit

### Antes de programar (actualizar tu rama con lo aprobado en `master`)
1. Clic derecho en `academy` → **TortoiseGit → Pull...**
2. En **Remote Branch**, elige **`master`** → **OK**.

### Al terminar una tarea (guardar y subir cambios)
1. **Verificar cambios:** clic derecho → **TortoiseGit → Check for modifications**.
2. **Hacer Commit:** clic derecho → **Git Commit -> "dev-tu-nombre"...**
   - Escribe el mensaje **usando el prefijo obligatorio** (`feat:`, `fix:`, `docs:`, etc.).
   - Marca solo los archivos que te corresponden → **Commit**.
3. **Subir a GitHub:** clic derecho → **TortoiseGit → Push...**
   - Confirma que **Local** y **Remote** sean `dev-tu-nombre` (**NUNCA `master`**) → **OK**.
4. **Solicitar revisión:** abre un *Pull Request* en GitHub desde `dev-tu-nombre` hacia `master` (o avisa al líder para revisión en TortoiseGit).
