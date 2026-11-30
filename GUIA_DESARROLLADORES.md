# Guía de Trabajo con Git y TortoiseGit — Proyecto Academy

**Repositorio oficial:** `https://github.com/gvillamonte/academia.git`

---

## 1. Ramas asignadas al equipo

> [!IMPORTANT]
> **Está prohibido subir cambios directamente a `master`.**  
> Cada desarrollador debe trabajar y subir sus cambios **únicamente en su rama asignada**. El líder del proyecto revisará los cambios en TortoiseGit / GitHub antes de integrarlos a `master`.

| Desarrollador | Usuario GitHub | Rama asignada |
| :--- | :--- | :--- |
| **Romi** | `75449155-dot` (`Romi-ss501`) | `dev-romi` |
| **Efraín Emiliano Portilla Alanoca** | `EEportilla` | `dev-efrain` |
| **Joel D. La Cruz** | `JoelDLaCruz` | `dev-joel` |
| **Líder / Producción** | `gvillamonte` | `master` *(protegida)* |

---

## 2. Configuración inicial (solo la primera vez)

### Paso A — Aceptar la invitación en GitHub
1. Inicia sesión en [github.com](https://github.com) con tu cuenta.
2. Revisa tu correo (o entra directamente a `https://github.com/gvillamonte/academia/invitations`) y haz clic en **Accept invitation**.

### Paso B — Instalar Git y TortoiseGit
1. Instala **Git for Windows**: [git-scm.com/download/win](https://git-scm.com/download/win) (deja las opciones por defecto).
2. Instala **TortoiseGit**: [tortoisegit.org](https://tortoisegit.org/).
3. Abre **clic derecho en el escritorio → TortoiseGit → Settings**:
   - **General → Git.exe Path:** verifica que apunte a `C:\Program Files\Git\bin`.
   - **Git → User Info:** coloca tu **Nombre completo** y tu **Correo de GitHub** (muy importante para identificar quién hizo cada cambio).
   - **Git → Credential:** en *Credential helper* elige **`manager`** (así inicias sesión con GitHub una sola vez desde el navegador).

### Paso C — Descargar el proyecto (Clonar)
1. Abre la carpeta `C:\laragon\www\`.
2. Haz **clic derecho en un espacio vacío → Git Clone...**
3. Completa los campos:
   - **URL:** `https://github.com/gvillamonte/academia.git`
   - **Directory:** `C:\laragon\www\academy`
4. Haz clic en **OK** (si pide iniciar sesión en GitHub, acepta en la ventana del navegador).

### Paso D — Cambiarte a tu rama asignada (OBLIGATORIO antes de editar)
1. Haz **clic derecho sobre la carpeta `C:\laragon\www\academy` → TortoiseGit → Switch/Checkout...**
2. En **Branch**, selecciona tu rama:
   - Romi: `origin/dev-romi`
   - Efraín: `origin/dev-efrain`
   - Joel: `origin/dev-joel`
3. Marca la casilla **Create New Branch** (se llamará `dev-romi`, `dev-efrain` o `dev-joel`) y marca **Track**.
4. Haz clic en **OK**.

---

## 3. Flujo de trabajo diario

### Antes de empezar a programar (traer actualizaciones de `master`)
1. Clic derecho en `academy` → **TortoiseGit → Pull...**
2. En **Remote Branch**, elige **`master`** y haz clic en **OK**.  
   *(Esto actualiza tu rama con los últimos cambios aprobados por el líder).*

### Al terminar una tarea (guardar y subir tus cambios)
1. **Revisar qué modificaste:** clic derecho en `academy` → **TortoiseGit → Check for modifications**.
2. **Hacer Commit:** clic derecho en `academy` → **Git Commit -> "dev-tu-nombre"...**
   - Escribe un **mensaje claro** describiendo qué hiciste (ej.: `Agrega validacion de login y corrige rutas de imagenes`).
   - Verifica que estén marcados solo los archivos que realmente modificaste.
   - Haz clic en **Commit**.
3. **Subir a GitHub (Push):** clic derecho en `academy` → **TortoiseGit → Push...**
   - Verifica que **Local** sea `dev-tu-nombre` y **Remote** sea `dev-tu-nombre` (**NUNCA `master`**).
   - Haz clic en **OK**.
4. **Avisar al líder** (o crear un *Pull Request* en GitHub desde `dev-tu-nombre` hacia `master`) para que revise y apruebe tus cambios.

---

## 4. Reglas importantes del proyecto

- ❌ **No subir videos `.mp4` ni la carpeta `/html/`** (ya están bloqueados en `.gitignore`).
- ❌ **No hacer `Push` a `master`**.
- ✅ **Hacer commits pequeños y frecuentes** con mensajes descriptivos.
- ✅ **Probar tus cambios en Laragon** antes de hacer `Push`.
