# Plan de Pruebas de Gestión de Versiones (TortoiseGit + GitHub)

**Proyecto:** Plataforma Academy (`https://github.com/gvillamonte/academia.git`)  
**Líder de Configuración:** `gvillamonte`  
**Equipo:** Romi (`75449155-dot` → `dev-romi`), Efraín (`EEportilla` → `dev-efrain`), Joel (`JoelDLaCruz` → `dev-joel`)  
**Herramienta:** **TortoiseGit** (Windows) + GitHub

---

## 1. Reglas de Prefijos Evaluadas en las Pruebas

Durante la ejecución de todas las pruebas, **cada commit, rama y etiqueta deberá cumplir estrictamente con los prefijos definidos**:

- **Commits (en TortoiseGit → Git Commit):** `feat:`, `fix:`, `docs:`, `style:`, `refactor:`, `test:`, `chore:`, `revert:`
- **Ramas (en TortoiseGit → Create Branch / Switch):** `dev-<nombre>`, `feature/<modulo>`, `fix/<error>`
- **Etiquetas de versión (en TortoiseGit → Create Tag):** `v1.0.0`, `v1.0.1` *(tras `fix:`)*, `v1.1.0` *(tras `feat:`)*

> **Archivo seguro para pruebas:** Todas las prácticas de edición se harán sobre `CHANGELOG_PRUEBAS.md` para no afectar el código PHP de producción.

---

## 2. Casos de Prueba Paso a Paso (con TortoiseGit)

### CP-GIT-01: Verificación de colaboradores y protección de `master`
- **Responsable:** Líder (`gvillamonte`)
- **Pasos:**
  1. Abrir GitHub → **Settings → Collaborators** y confirmar que los 3 desarrolladores están aceptados.
  2. Abrir GitHub → **Settings → Rules → Rulesets** y verificar `Proteger master` en estado **Active**.
  3. Abrir GitHub → **Branches** y confirmar el ícono de protección en `master`.
- **Resultado esperado:** `master` protegida contra `push` directo, borrado y *force push*.
- **Pantallazos requeridos:**
  - `CP01_colaboradores.png` (lista de los 3 colaboradores activos).
  - `CP01_master_protegida.png` (regla activa y rama `master` con escudo *Protected*).

---

### CP-GIT-02: Clonación y cambio a rama asignada en TortoiseGit
- **Responsable:** Romi, Efraín y Joel
- **Pasos:**
  1. Clic derecho en `C:\laragon\www\` → **Git Clone...** → URL `https://github.com/gvillamonte/academia.git`.
  2. Verificar que la carpeta descargada **no contiene** `/html/` ni videos `.mp4` (validación de `.gitignore`).
  3. Clic derecho en `academy` → **TortoiseGit → Switch/Checkout...** → elegir `origin/dev-romi` / `origin/dev-efrain` / `origin/dev-joel` (marcar *Create New Branch* y *Track*) → **OK**.
- **Resultado esperado:** Repositorio clonado liviano y cada desarrollador ubicado en su rama `dev-*`.
- **Pantallazos requeridos:**
  - `CP02_clone_tortoise.png` (ventana de clonado exitoso).
  - `CP02_switch_rama.png` (ventana *Switch/Checkout* confirmando la rama `dev-*`).

---

### CP-GIT-03: Prueba negativa — Bloqueo de `Push` directo a `master`
- **Responsable:** Romi *(o Efraín / Joel)*
- **Pasos:**
  1. En TortoiseGit → **Switch/Checkout...** cambiarse momentáneamente a `master`.
  2. Agregar una línea de prueba al final de `CHANGELOG_PRUEBAS.md`.
  3. Clic derecho → **Git Commit -> "master"...** con mensaje: `test(seguridad): intento de subida directa a master`.
  4. Clic derecho → **TortoiseGit → Push...** hacia `origin/master` → **OK**.
  5. Tras ver el rechazo, deshacer el commit local: clic derecho → **TortoiseGit → Show Log** → clic derecho en el commit anterior → **Reset "master" to this...** (tipo **Hard**) y volver a `dev-romi`.
- **Resultado esperado:** GitHub rechaza el push en rojo con `remote rejected ... GH013: Repository rule violations found for refs/heads/master`.
- **Pantallazo requerido:**
  - `CP03_push_rechazado_master.png` (ventana de TortoiseGit mostrando el rechazo en rojo).

---

### CP-GIT-04: Commit con prefijo (`feat:` / `fix:`) y Push en rama asignada
- **Responsable:** Romi (`dev-romi`), Efraín (`dev-efrain`) y Joel (`dev-joel`)
- **Pasos:**
  1. Confirmar en TortoiseGit estar en su rama `dev-*`.
  2. Editar su sección correspondiente en `CHANGELOG_PRUEBAS.md` (nombre, fecha y tarea simulada).
  3. Clic derecho → **TortoiseGit → Check for modifications** (verificar que solo aparece `CHANGELOG_PRUEBAS.md`).
  4. Clic derecho → **Git Commit -> "dev-*"...** usando prefijo obligatorio:
     - Romi: `feat(registro): agrega entrada de prueba de Romi en changelog`
     - Efraín: `fix(rutas): registra correccion de prueba de Efrain en changelog`
     - Joel: `docs(equipo): agrega registro de prueba de Joel en changelog`
  5. Clic derecho → **TortoiseGit → Push...** hacia su propia rama `dev-*` → **OK**.
- **Resultado esperado:** Commits con prefijo estándar subidos sin error a las 3 ramas `dev-*`, sin tocar `master`.
- **Pantallazos requeridos:**
  - `CP04_check_modifications.png` (ventana *Check for modifications*).
  - `CP04_commit_prefijo.png` (ventana *Git Commit* mostrando el prefijo `feat:` / `fix:` / `docs:`).
  - `CP04_push_exitoso.png` (ventana *Push* en verde hacia `dev-*`).

---

### CP-GIT-05: Auditoría y control de cambios del líder en TortoiseGit
- **Responsable:** Líder (`gvillamonte`)
- **Pasos:**
  1. Clic derecho en `C:\laragon\www\academy` → **TortoiseGit → Fetch** (descarga las 3 ramas sin modificar `master`).
  2. Clic derecho → **TortoiseGit → Show Log** y marcar abajo **All Branches**.
  3. Hacer clic en el commit de Romi (`feat(...)`) y **doble clic** en `CHANGELOG_PRUEBAS.md` para abrir **TortoiseGitMerge** (diff lado a lado).
  4. En *Show Log*, seleccionar con `Ctrl + Clic` el último commit de `master` y el commit de Efraín (`fix(...)`) → clic derecho → **Compare revisions**.
  5. Hacer clic derecho sobre `GUIA_DESARROLLADORES.md` → **TortoiseGit → Blame**.
- **Resultado esperado:** El líder visualiza autor, fecha, prefijo de commit, líneas exactas modificadas y grafo de ramas antes de aprobar.
- **Pantallazos requeridos:**
  - `CP05_show_log_ramas.png` (grafo con `master`, `origin/dev-romi`, `origin/dev-efrain` y `origin/dev-joel`).
  - `CP05_diff_tortoisegitmerge.png` (comparación lado a lado con colores).
  - `CP05_compare_revisions.png` (comparación consolidada entre ramas).
  - `CP05_blame.png` (autoría línea por línea).

---

### CP-GIT-06: Revisión y aprobación controlada hacia `master` (Pull Request / Merge)
- **Responsable:** Romi + Líder (`gvillamonte`)
- **Pasos:**
  1. Romi abre en GitHub un **Pull Request** de `dev-romi` → `master` titulado `feat(registro): entrada de prueba de Romi`.
  2. El líder (`gvillamonte`) revisa la pestaña **Files changed**, deja un comentario de revisión (ej. *"Prefijo correcto y código verificado, aprobado"*) y aprueba con **Merge pull request**.
  3. En su PC, el líder ejecuta clic derecho → **TortoiseGit → Pull** en `master`.
- **Resultado esperado:** El cambio de Romi queda integrado en `master` con registro de aprobación del líder.
- **Pantallazos requeridos:**
  - `CP06_pull_request_revision.png` (PR con revisión/comentario en GitHub).
  - `CP06_merge_aprobado.png` (PR en estado **Merged** en morado).

---

### CP-GIT-07: Sincronización del equipo desde `master`
- **Responsable:** Efraín y Joel
- **Pasos:**
  1. Estando en `dev-efrain` / `dev-joel`, clic derecho → **TortoiseGit → Pull...**
  2. Seleccionar **Remote Branch: `master`** → **OK**.
  3. Abrir `CHANGELOG_PRUEBAS.md` y verificar que ya aparece el cambio aprobado de Romi.
- **Resultado esperado:** Ramas del equipo actualizadas con los cambios aprobados en `master`.
- **Pantallazo requerido:**
  - `CP07_pull_desde_master.png` (ventana de TortoiseGit Pull exitosa).

---

### CP-GIT-08: Simulación y resolución de conflicto (*Merge Conflict*) con TortoiseGitMerge
- **Responsable:** Efraín + Joel + Líder (`gvillamonte`)
- **Pasos:**
  1. Efraín (en `dev-efrain`) edita la línea `ZONA DE CONFLICTO:` en `CHANGELOG_PRUEBAS.md` escribiendo `Version propuesta por Efrain`, hace commit `fix(conflicto): actualiza linea de prueba Efrain` y hace **Push**.
  2. Joel (en `dev-joel`) edita la **misma línea** `ZONA DE CONFLICTO:` escribiendo `Version propuesta por Joel`, hace commit `fix(conflicto): actualiza linea de prueba Joel` y hace **Push**.
  3. El líder (`gvillamonte`), estando en `master`:
     - Ejecuta **TortoiseGit → Fetch**.
     - Ejecuta **TortoiseGit → Merge...** con `origin/dev-efrain` (fusión limpia) → **OK**.
     - Ejecuta **TortoiseGit → Merge...** con `origin/dev-joel` → **salta el conflicto**.
  4. Clic derecho en `CHANGELOG_PRUEBAS.md` → **TortoiseGit → Edit conflicts** (se abre **TortoiseGitMerge** en 3 paneles).
  5. Elegir la resolución final (o combinar ambos bloques), hacer clic en **Mark as resolved** y guardar.
  6. Hacer **Git Commit -> "master"...** con mensaje `fix(merge): resuelve conflicto entre dev-efrain y dev-joel` y **TortoiseGit → Push**.
- **Resultado esperado:** Conflicto detectado y resuelto visualmente en TortoiseGitMerge sin pérdida de código.
- **Pantallazos requeridos:**
  - `CP08_alerta_conflicto.png` (mensaje de conflicto en TortoiseGit).
  - `CP08_tortoisegitmerge_resolucion.png` (editor de 3 paneles resolviendo el conflicto).
  - `CP08_commit_conflicto_resuelto.png` (commit de resolución en *Show Log*).

---

### CP-GIT-09: Reversión segura de un error (*Rollback* con `revert:`)
- **Responsable:** Líder (`gvillamonte`)
- **Pasos:**
  1. En `master`, agregar una línea `"ERROR SIMULADO EN PRODUCCION"` en `CHANGELOG_PRUEBAS.md`.
  2. Hacer commit en TortoiseGit con mensaje: `test(rollback): simula error en changelog` y **Push**.
  3. Abrir **TortoiseGit → Show Log**, clic derecho sobre ese commit → **Revert change by this commit** → confirmar y hacer commit (TortoiseGit genera el prefijo `Revert "test(rollback): ..."`).
  4. Hacer **TortoiseGit → Push**.
- **Resultado esperado:** La línea errónea desaparece de `CHANGELOG_PRUEBAS.md` manteniendo trazabilidad completa en el historial.
- **Pantallazos requeridos:**
  - `CP09_revert_tortoise.png` (opción *Revert change by this commit* en *Show Log*).
  - `CP09_historial_revertido.png` (commit original + commit `Revert` visibles en *Show Log*).

---

### CP-GIT-10: Versionado semántico con prefijo `v` (*Tags* en TortoiseGit)
- **Responsable:** Líder (`gvillamonte`)
- **Pasos:**
  1. Al completar la versión base en `master`: clic derecho → **TortoiseGit → Create Tag...**
     - **Tag:** `v1.0.0`
     - **Message:** `Release v1.0.0 - Version base estabilizada del proyecto Academy`
     - Clic en **OK**.
  2. Tras integrar un `fix:` (CP-08): crear tag **`v1.0.1`** (`Release v1.0.1 - Correccion de rutas y conflictos`).
  3. Tras integrar un `feat:` (CP-06): crear tag **`v1.1.0`** (`Release v1.1.0 - Nueva funcionalidad aprobada`).
  4. Clic derecho → **TortoiseGit → Push...** → marcar la casilla **Include Tags** → **OK**.
  5. Verificar las etiquetas `v1.0.0`, `v1.0.1`, `v1.1.0` en GitHub (**Tags / Releases**) y en **TortoiseGit → Show Log** (etiquetas amarillas).
- **Resultado esperado:** Versiones etiquetadas con prefijo `v` visibles tanto en TortoiseGit como en GitHub.
- **Pantallazos requeridos:**
  - `CP10_create_tag_tortoise.png` (ventana *Create Tag* con prefijo `v1.0.0`).
  - `CP10_push_include_tags.png` (ventana *Push* con *Include Tags* marcado).
  - `CP10_tags_github_y_log.png` (etiquetas amarillas en *Show Log* y pestaña *Tags* en GitHub).

---

## 3. Registro de Ejecución y Evidencias

| ID | Prefijo utilizado | Responsable | Fecha | Estado | Archivo de Pantallazo |
| :--- | :--- | :--- | :---: | :---: | :--- |
| **CP-GIT-01** | *(Reglas `master`)* | `gvillamonte` | __/__/2026 | `[ ]` | `CP01_*.png` |
| **CP-GIT-02** | `dev-*` | Romi / Efraín / Joel | __/__/2026 | `[ ]` | `CP02_*.png` |
| **CP-GIT-03** | `test(seguridad):` | Romi | __/__/2026 | `[ ]` | `CP03_*.png` |
| **CP-GIT-04** | `feat:` / `fix:` / `docs:` | Romi / Efraín / Joel | __/__/2026 | `[ ]` | `CP04_*.png` |
| **CP-GIT-05** | *(Auditoría)* | `gvillamonte` | __/__/2026 | `[ ]` | `CP05_*.png` |
| **CP-GIT-06** | `feat(registro):` | Romi + `gvillamonte` | __/__/2026 | `[ ]` | `CP06_*.png` |
| **CP-GIT-07** | *(Sync `master`)* | Efraín / Joel | __/__/2026 | `[ ]` | `CP07_*.png` |
| **CP-GIT-08** | `fix(conflicto):` / `fix(merge):` | Efraín + Joel + `gvillamonte` | __/__/2026 | `[ ]` | `CP08_*.png` |
| **CP-GIT-09** | `test(rollback):` / `Revert` | `gvillamonte` | __/__/2026 | `[ ]` | `CP09_*.png` |
| **CP-GIT-10** | `v1.0.0` / `v1.0.1` / `v1.1.0` | `gvillamonte` | __/__/2026 | `[ ]` | `CP10_*.png` |
