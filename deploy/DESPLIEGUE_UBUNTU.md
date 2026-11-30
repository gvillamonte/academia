# Guía de Despliegue en Ubuntu Server — Academia CIP (`web`, `api`, `cms`)

> La carpeta `html/` es solo la maqueta de referencia y **no debe subirse** al servidor de producción.

## 0. Despliegue rápido desde Windows con PowerShell (`deploy/desplegar.ps1`)

Puedes subir todas las actualizaciones (`web/`, `api/`, `cms/`, `database/`, `deploy/`) automáticamente al servidor `18.218.198.106` sin sobrescribir `.env` ni subir `html/`:

```powershell
# Despliegue normal de actualizaciones de código
.\deploy\desplegar.ps1 -KeyPath "C:\ruta\tu-llave.pem"

# Primer despliegue completo (código + importar BD dbacademiacip + configurar Apache2)
.\deploy\desplegar.ps1 -User ubuntu -Port 22 -KeyPath "C:\ruta\tu-llave.pem" -SyncDatabase -ConfigureApache

# Simulación local (sin subir nada)
.\deploy\desplegar.ps1 -DryRun
```

---

## 1. Requisitos previos en Ubuntu Server (22.04 / 24.04)

```bash
sudo apt update
sudo apt install -y apache2 mysql-server php8.2 php8.2-cli php8.2-mysql php8.2-curl php8.2-mbstring php8.2-xml libapache2-mod-php8.2
sudo a2enmod rewrite headers
```

## 2. Subir el proyecto y configurar permisos

Coloca el proyecto en `/var/www/academy` (solo `web/`, `api/`, `cms/`, `database/`, `.env.example`, `deploy/`):

```bash
sudo chown -R www-data:www-data /var/www/academy
sudo find /var/www/academy -type d -exec chmod 755 {} \;
sudo find /var/www/academy -type f -exec chmod 644 {} \;
```

## 3. Crear la base de datos `dbacademiacip`

```bash
sudo mysql -u root -p < /var/www/academy/database/dbacademiacip.sql
```

Opcionalmente crea un usuario dedicado para la aplicación:

```sql
CREATE USER 'academiacip'@'127.0.0.1' IDENTIFIED BY 'TuClaveSegura2026!';
GRANT ALL PRIVILEGES ON dbacademiacip.* TO 'academiacip'@'127.0.0.1';
FLUSH PRIVILEGES;
```

## 4. Configurar `.env` en `/var/www/academy/.env`

```bash
cp /var/www/academy/.env.example /var/www/academy/.env
nano /var/www/academy/.env
```

Ajusta los valores para producción:
- `APP_ENV=production`
- `DB_HOST=127.0.0.1`, `DB_NAME=dbacademiacip`, `DB_USER=academiacip`, `DB_PASS=...`
- `API_URL=http://api.tudominio.com` (o `https://...`)
- `WEB_URL=http://web.tudominio.com`
- `CMS_URL=http://cms.tudominio.com`
- Cambia `API_KEY` y `JWT_SECRET` por cadenas aleatorias seguras (compartidas automáticamente por `api`, `web` y `cms`).

Protege `.env`:
```bash
sudo chmod 640 /var/www/academy/.env
```

## 5. Configurar VirtualHosts de Apache2

```bash
sudo cp /var/www/academy/deploy/apache-ubuntu.conf /etc/apache2/sites-available/academy.conf
sudo nano /etc/apache2/sites-available/academy.conf   # Ajusta ServerName si cambias el dominio
sudo a2ensite academy.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

## 6. Verificación rápida desde la consola de Ubuntu

```bash
curl -s http://api.academy.com/
curl -s -H "Authorization: sfgfgdfhdfhdgfhrtwertwedsfasdfasde" http://api.academy.com/courses
```

## Credenciales iniciales (semilla)
- **Administrador CMS / Web:** `admin@academiacip.com` / `Admin123*` (también `user@admin.com` / `Admin123*`)
- **Estudiante de prueba:** `estudiante@academiacip.com` / `Estudiante123*`
