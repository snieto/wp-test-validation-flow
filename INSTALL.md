# Guía de Instalación y Configuración - BISSI

Esta guía proporciona instrucciones detalladas para instalar, configurar y desplegar el proyecto BISSI en diferentes entornos.

---

## 📋 Tabla de Contenidos

1. [Requisitos del Sistema](#requisitos-del-sistema)
2. [Instalación Local (Docker)](#instalación-local-docker)
3. [Configuración de WordPress](#configuración-de-wordpress)
4. [Importación de Datos](#importación-de-datos)
5. [Configuración de Plugins](#configuración-de-plugins)
6. [Configuración de Usuarios y Roles](#configuración-de-usuarios-y-roles)
7. [Troubleshooting](#troubleshooting)
8. [Instalación en Producción](#instalación-en-producción)

---

## 🖥️ Requisitos del Sistema

### Desarrollo Local

**Software necesario:**

- **Docker**: 20.10+ ([Instalar Docker](https://docs.docker.com/get-docker/))
- **Docker Compose**: 2.0+ (incluido con Docker Desktop)
- **Git**: 2.30+
- **Editor de código**: VS Code, PHPStorm, o similar (opcional)

**Requisitos de hardware:**

- **RAM**: Mínimo 4GB, recomendado 8GB
- **Disco**: 5GB libres
- **CPU**: 2 núcleos mínimo

**Puertos necesarios:**

- `8080` - WordPress
- `8081` - Adminer (administración de BD)
- `3306` - MariaDB (opcional, solo para acceso externo)

### Producción

**Servidor:**

- **OS**: Ubuntu 20.04 LTS o superior / Debian 11+
- **Web Server**: Apache 2.4+ o Nginx 1.18+
- **PHP**: 8.0+ con extensiones: mysqli, curl, json, mbstring, xml, zip, gd
- **Database**: MariaDB 10.5+ o MySQL 8.0+
- **RAM**: Mínimo 2GB, recomendado 4GB+
- **Disco**: 10GB+ (dependiendo del volumen de uploads)

---

## 🐳 Instalación Local (Docker)

### Paso 1: Clonar el Repositorio

```bash
# Clonar el proyecto
git clone <repository-url> wp-test-validation-flow
cd wp-test-validation-flow

# Verificar contenido
ls -la
```

**Resultado esperado:**
```
drwxr-xr-x  .git/
-rw-r--r--  .gitignore
-rw-r--r--  AGENTS.md
-rw-r--r--  ARCHITECTURE.md
-rw-r--r--  CLAUDE.md
-rw-r--r--  INSTALL.md
-rw-r--r--  README.md
-rw-r--r--  docker-compose.yaml
drwxr-xr-x  target/
```

### Paso 2: Verificar Docker

```bash
# Verificar instalación de Docker
docker --version
# Esperado: Docker version 20.10.x o superior

# Verificar Docker Compose
docker compose version
# Esperado: Docker Compose version 2.x.x
```

### Paso 3: Configurar Variables de Entorno (Opcional)

Por defecto, las credenciales están en `docker-compose.yaml`. Para personalizarlas:

```bash
# Crear archivo .env (opcional)
cat > .env << EOF
MYSQL_ROOT_PASSWORD=tu_password_seguro
MYSQL_DATABASE=bissi2
MYSQL_USER=manager
MYSQL_PASSWORD=tu_password_seguro
WORDPRESS_DB_HOST=db
WORDPRESS_DB_USER=manager
WORDPRESS_DB_PASSWORD=tu_password_seguro
WORDPRESS_DB_NAME=bissi2
EOF
```

### Paso 4: Iniciar Contenedores

```bash
# Iniciar servicios en modo detached
docker compose up -d

# Ver logs en tiempo real (opcional)
docker compose logs -f
```

**Salida esperada:**
```
[+] Running 4/4
 ✔ Network wp-test-validation-flow_default    Created
 ✔ Container wp-test-validation-flow-db-1     Started
 ✔ Container wp-test-validation-flow-web-1    Started
 ✔ Container wp-test-validation-flow-adminer-1 Started
```

### Paso 5: Verificar Servicios

```bash
# Verificar que los contenedores estén corriendo
docker compose ps
```

**Esperado:**
```
NAME                                    STATUS    PORTS
wp-test-validation-flow-adminer-1      Up        0.0.0.0:8081->8080/tcp
wp-test-validation-flow-db-1           Up        3306/tcp
wp-test-validation-flow-web-1          Up        0.0.0.0:8080->80/tcp
```

### Paso 6: Acceder a WordPress

Abre tu navegador y accede a:

**WordPress:** http://localhost:8080

**Primera instalación:**

1. Selecciona idioma: **Español**
2. Click en **¡Vamos a ello!**
3. Completa la configuración (aunque ya está en docker-compose.yaml, WordPress puede pedir confirmación):
   - **Nombre de la base de datos**: bissi2
   - **Nombre de usuario**: manager
   - **Contraseña**: secret
   - **Servidor de la base de datos**: db
   - Prefijo de tabla: `wp_` (por defecto)
4. Click en **Enviar**
5. Click en **Ejecutar la instalación**
6. Completa información del sitio:
   - **Título del sitio**: BISSI - Seguridad Social
   - **Nombre de usuario**: admin (o el que prefieras)
   - **Contraseña**: (genera una segura)
   - **Email**: tu@email.com
7. Click en **Instalar WordPress**

---

## ⚙️ Configuración de WordPress

### Activar Plugins Custom

```bash
# Listar plugins disponibles
docker compose exec web wp plugin list

# Activar todos los plugins bissi-*
docker compose exec web wp plugin activate bissi-acf-validator
docker compose exec web wp plugin activate bissi-custom-post-types
docker compose exec web wp plugin activate bissi-taxonomy-manager
docker compose exec web wp plugin activate bissi-user-and-roles-manager

# Activar ACF Pro (si está disponible)
docker compose exec web wp plugin activate advanced-custom-fields-pro

# Verificar activación
docker compose exec web wp plugin list --status=active
```

**Salida esperada:**
```
+---------------------------------+---------+-----------+
| name                            | status  | update    |
+---------------------------------+---------+-----------+
| advanced-custom-fields-pro      | active  | none      |
| bissi-acf-validator             | active  | none      |
| bissi-custom-post-types         | active  | none      |
| bissi-taxonomy-manager          | active  | none      |
| bissi-user-and-roles-manager    | active  | none      |
+---------------------------------+---------+-----------+
```

### Configurar Permalinks

```bash
# Configurar permalinks a "Post name"
docker compose exec web wp rewrite structure '/%postname%/' --hard

# Flush rewrite rules
docker compose exec web wp rewrite flush
```

### Importar Configuración ACF

```bash
# Verificar que cpt.json existe
docker compose exec web ls -la /var/www/html/cpt.json

# La configuración ACF debería cargarse automáticamente
# Verificar en wp-admin > Custom Fields > Field Groups
```

**Verificación manual:**

1. Accede a http://localhost:8080/wp-admin
2. Ve a **Campos personalizados** > **Grupos de campos**
3. Deberías ver el grupo **"bissi"** con 6 campos

Si no aparece, sincronizar manualmente:
- Click en la pestaña **"Sincronizar"**
- Selecciona **"bissi"**
- Click en **"Sincronizar grupos de campos disponibles"**

---

## 📊 Importación de Datos

### Opción 1: Importar Dataset Reducido (Recomendado para Testing)

```bash
# Dataset con ~60 registros para pruebas rápidas
docker compose exec web wp db import /var/www/html/bissi_shortened.sql

# Verificar importación
docker compose exec web wp post list --post_type=bissi --format=count
```

**Esperado:** ~60 posts

### Opción 2: Importar Dataset Completo

```bash
# Dataset con ~9000 registros (tarda más tiempo)
docker compose exec web wp db import /var/www/html/bissi.sql

# Verificar importación (puede tardar)
docker compose exec web wp post list --post_type=bissi --format=count
```

**Esperado:** ~9000 posts

### Opción 3: Usar Script de Importación PHP

```bash
# Ejecutar script de importación personalizado
docker compose exec web wp eval-file /var/www/html/import_bissi.php

# Ver progreso (en otra terminal)
docker compose logs -f web
```

**Nota:** Este método crea posts de WordPress con campos ACF a partir del SQL legacy.

### Verificar Datos Importados

```bash
# Ver primeros 5 posts
docker compose exec web wp post list --post_type=bissi --posts_per_page=5

# Ver un post específico con metadata
docker compose exec web wp post get [POST_ID]

# Verificar campos ACF de un post
docker compose exec web wp post meta list [POST_ID] | grep -E '(pais|categoria|concepto)'
```

---

## 🔌 Configuración de Plugins

### bissi-custom-post-types

**Verificación:**

```bash
# Listar custom post types registrados
docker compose exec web wp post-type list | grep bissi
```

**Esperado:**
```
bissi
bissi_organizacion
bissi_financiacion
bissi_asistencia_sanitaria
... (16 tipos en total)
```

**Acceso en wp-admin:**

- Menú lateral izquierdo → **Bissi**
- Submenús: Todos Bissi, Añadir nuevo, Categorías, Etiquetas

### bissi-taxonomy-manager

**Verificación:**

```bash
# Listar taxonomías custom
docker compose exec web wp taxonomy list | grep -E '(pais|concepto|subconcepto)'
```

**Esperado:**
```
pais          bissi       0
concepto      bissi       0
subconcepto   bissi       0
```

**Crear términos de taxonomía (ejemplo):**

```bash
# Crear término en taxonomía "pais"
docker compose exec web wp term create pais "Argentina" --slug=argentina

# Listar términos
docker compose exec web wp term list pais
```

### bissi-acf-validator

**Acceso:**

1. Ir a http://localhost:8080/wp-admin
2. Menú lateral → **Bissi** → **Validación ACF**
3. Deberías ver una tabla con posts que tienen campos vacíos

**Verificación por WP-CLI:**

No hay comando directo, pero puedes verificar que la página carga:

```bash
# Verificar que el plugin está activo
docker compose exec web wp plugin status bissi-acf-validator
```

### bissi-user-and-roles-manager

**Verificación del rol "Editor País":**

```bash
# Listar roles disponibles
docker compose exec web wp role list

# Ver capacidades del rol "editor_pais"
docker compose exec web wp cap list editor_pais
```

**Esperado:**
```
editor_pais
  - read: true
  - edit_posts: true
  - edit_published_posts: true
  - publish_posts: true
  - delete_posts: true
  - upload_files: true
```

---

## 👥 Configuración de Usuarios y Roles

### Crear Usuario Administrador

```bash
# Crear admin
docker compose exec web wp user create admin admin@example.com \
  --role=administrator \
  --user_pass=secure_password \
  --display_name="Administrador"

# Listar usuarios
docker compose exec web wp user list
```

### Crear Editores por País

```bash
# Crear usuario "Editor País" para Argentina
docker compose exec web wp user create editor_argentina argentina@example.com \
  --role=editor_pais \
  --user_pass=password123 \
  --display_name="Editor Argentina"

# Asignar país al usuario
docker compose exec web wp user meta update [USER_ID] bissi_pais "Argentina"

# Verificar metadata
docker compose exec web wp user meta get [USER_ID] bissi_pais
```

**Repetir para cada país:**

```bash
# Script para crear editores de múltiples países
for pais in "Chile" "México" "Colombia" "España"; do
  username="editor_$(echo $pais | tr '[:upper:]' '[:lower:]' | tr ' ' '_')"
  email="${username}@example.com"

  docker compose exec web wp user create "$username" "$email" \
    --role=editor_pais \
    --user_pass=password123 \
    --display_name="Editor $pais"

  user_id=$(docker compose exec web wp user get "$username" --field=ID)
  docker compose exec web wp user meta update "$user_id" bissi_pais "$pais"
done
```

### Configurar País en Perfil de Usuario (Interfaz Web)

1. Ir a http://localhost:8080/wp-admin/users.php
2. Click en **Editar** en el usuario deseado
3. Scroll hasta **"País asignado"**
4. Seleccionar país del dropdown
5. Click en **Actualizar perfil**

---

## 🔍 Verificación Post-Instalación

### Checklist de Verificación

```bash
# 1. WordPress instalado y funcionando
curl -I http://localhost:8080
# Esperado: HTTP/1.1 200 OK

# 2. Adminer accesible
curl -I http://localhost:8081
# Esperado: HTTP/1.1 200 OK

# 3. Base de datos conectada
docker compose exec web wp db check
# Esperado: Success: Database connection is valid.

# 4. Plugins activos
docker compose exec web wp plugin list --status=active --format=count
# Esperado: 5+ (bissi-* + ACF)

# 5. Custom post type registrado
docker compose exec web wp post-type get bissi
# Esperado: Información del post type

# 6. Posts importados
docker compose exec web wp post list --post_type=bissi --format=count
# Esperado: >0

# 7. Taxonomías registradas
docker compose exec web wp taxonomy list | grep -c -E '(pais|concepto|subconcepto)'
# Esperado: 3

# 8. Rol "editor_pais" existe
docker compose exec web wp role list | grep -c editor_pais
# Esperado: 1
```

### Verificación Manual en wp-admin

**Checklist visual:**

- [ ] Login en http://localhost:8080/wp-admin funciona
- [ ] Menú lateral muestra **"Bissi"**
- [ ] Menú **Bissi** → **Todos Bissi** muestra posts importados
- [ ] Menú **Bissi** → **Validación ACF** muestra interfaz de validación
- [ ] **Campos personalizados** → **Grupos de campos** muestra grupo "bissi"
- [ ] **Usuarios** → **Añadir nuevo** muestra campo "País asignado" para rol editor_pais
- [ ] Crear nuevo post "Bissi" muestra los 6 campos ACF

---

## 🐛 Troubleshooting

### Problema: Puerto 8080 ya en uso

**Error:**
```
Error response from daemon: Ports are not available: exposing port TCP 0.0.0.0:8080 -> 0.0.0.0:0: listen tcp 0.0.0.0:8080: bind: address already in use
```

**Solución:**

```bash
# Opción 1: Detener servicio que usa el puerto
sudo lsof -i :8080
sudo kill -9 [PID]

# Opción 2: Cambiar puerto en docker-compose.yaml
# Editar docker-compose.yaml, cambiar "8080:80" por "8888:80"
docker compose up -d
# Acceder en http://localhost:8888
```

### Problema: Contenedores no inician

**Error:**
```
Error: failed to start containers: web
```

**Solución:**

```bash
# Ver logs detallados
docker compose logs web

# Reiniciar servicios
docker compose down
docker compose up -d

# Si persiste, resetear completamente
docker compose down -v
docker compose up -d
```

### Problema: Error de conexión a base de datos

**Error en WordPress:**
```
Error establishing a database connection
```

**Solución:**

```bash
# 1. Verificar que el contenedor de BD está corriendo
docker compose ps db

# 2. Verificar credenciales en docker-compose.yaml
cat docker-compose.yaml | grep -A5 "db:"

# 3. Probar conexión manual
docker compose exec db mysql -u manager -psecret bissi2 -e "SELECT 1;"

# 4. Recrear contenedores
docker compose down -v
docker compose up -d
```

### Problema: Plugins no aparecen

**Síntoma:** No se ven los plugins bissi-* en wp-admin

**Solución:**

```bash
# 1. Verificar que los archivos existen
docker compose exec web ls -la /var/www/html/wp-content/plugins/

# 2. Verificar permisos
docker compose exec web chown -R www-data:www-data /var/www/html/wp-content/plugins/

# 3. Activar manualmente
docker compose exec web wp plugin activate bissi-acf-validator
docker compose exec web wp plugin activate bissi-custom-post-types
docker compose exec web wp plugin activate bissi-taxonomy-manager
docker compose exec web wp plugin activate bissi-user-and-roles-manager
```

### Problema: Importación falla

**Error:**
```
ERROR: Failed to import SQL file
```

**Solución:**

```bash
# 1. Verificar que el archivo existe
docker compose exec web ls -la /var/www/html/bissi*.sql

# 2. Verificar permisos
docker compose exec web chmod 644 /var/www/html/bissi.sql

# 3. Intentar importación directa a MySQL
docker compose exec db mysql -u manager -psecret bissi2 < target/bissi_shortened.sql

# 4. Usar script PHP alternativo
docker compose exec web wp eval-file /var/www/html/import_bissi.php
```

### Problema: Campos ACF no aparecen

**Síntoma:** Al crear un post "bissi", no se muestran los campos custom

**Solución:**

```bash
# 1. Verificar que ACF Pro está activo
docker compose exec web wp plugin status advanced-custom-fields-pro

# 2. Verificar que cpt.json existe
docker compose exec web cat /var/www/html/cpt.json | head -20

# 3. Sincronizar field groups manualmente
# Ir a wp-admin > Campos personalizados > Sincronizar
# O por WP-CLI:
docker compose exec web wp acf sync
```

### Problema: Permisos de archivos

**Error:** Changes you made may not be saved.

**Solución:**

```bash
# Ajustar permisos de archivos
docker compose exec web chown -R www-data:www-data /var/www/html/wp-content
docker compose exec web chmod -R 755 /var/www/html/wp-content
docker compose exec web chmod -R 644 /var/www/html/wp-content/plugins/*/*.php
```

---

## 🚀 Instalación en Producción

### Requisitos Previos

- Servidor con Ubuntu 20.04+ / Debian 11+
- Acceso SSH con permisos sudo
- Dominio apuntando al servidor
- Certificado SSL (Let's Encrypt recomendado)

### Paso 1: Preparar Servidor

```bash
# Actualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar dependencias
sudo apt install -y \
  apache2 \
  mariadb-server \
  php8.1 \
  php8.1-mysql \
  php8.1-curl \
  php8.1-gd \
  php8.1-mbstring \
  php8.1-xml \
  php8.1-zip \
  php8.1-intl \
  php8.1-bcmath \
  unzip \
  git

# Instalar WP-CLI
curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
chmod +x wp-cli.phar
sudo mv wp-cli.phar /usr/local/bin/wp
wp --version
```

### Paso 2: Configurar Base de Datos

```bash
# Asegurar MariaDB
sudo mysql_secure_installation

# Crear base de datos y usuario
sudo mysql -u root -p << EOF
CREATE DATABASE bissi2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bissi_user'@'localhost' IDENTIFIED BY 'PASSWORD_SEGURO_AQUI';
GRANT ALL PRIVILEGES ON bissi2.* TO 'bissi_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
EOF
```

### Paso 3: Clonar Proyecto

```bash
# Clonar en directorio web
cd /var/www/
sudo git clone <repository-url> bissi
cd bissi

# Mover contenido de target/ al root de Apache
sudo mv target/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html/
sudo chmod -R 755 /var/www/html/
```

### Paso 4: Configurar WordPress

```bash
# Crear wp-config.php desde template
cd /var/www/html
sudo cp wp-config-sample.php wp-config.php

# Editar configuración
sudo nano wp-config.php
```

**Configurar:**

```php
define( 'DB_NAME', 'bissi2' );
define( 'DB_USER', 'bissi_user' );
define( 'DB_PASSWORD', 'PASSWORD_SEGURO_AQUI' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// Generar keys en: https://api.wordpress.org/secret-key/1.1/salt/
define( 'AUTH_KEY',         'valor_generado' );
// ... resto de keys

// Desactivar debug en producción
define( 'WP_DEBUG', false );
```

### Paso 5: Configurar Apache

```bash
# Crear VirtualHost
sudo nano /etc/apache2/sites-available/bissi.conf
```

**Contenido:**

```apache
<VirtualHost *:80>
    ServerName tu-dominio.com
    ServerAlias www.tu-dominio.com
    DocumentRoot /var/www/html

    <Directory /var/www/html>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/bissi_error.log
    CustomLog ${APACHE_LOG_DIR}/bissi_access.log combined

    # Habilitar .htaccess y mod_rewrite
    <IfModule mod_rewrite.c>
        RewriteEngine On
    </IfModule>
</VirtualHost>
```

**Activar sitio:**

```bash
# Habilitar mod_rewrite
sudo a2enmod rewrite

# Activar sitio
sudo a2ensite bissi.conf
sudo a2dissite 000-default.conf

# Reiniciar Apache
sudo systemctl restart apache2
```

### Paso 6: Configurar SSL con Let's Encrypt

```bash
# Instalar Certbot
sudo apt install -y certbot python3-certbot-apache

# Obtener certificado
sudo certbot --apache -d tu-dominio.com -d www.tu-dominio.com

# Verificar renovación automática
sudo systemctl status certbot.timer
```

### Paso 7: Instalar WordPress y Plugins

```bash
cd /var/www/html

# Instalar WordPress core
wp core install \
  --url="https://tu-dominio.com" \
  --title="BISSI - Seguridad Social" \
  --admin_user="admin" \
  --admin_password="PASSWORD_SEGURO" \
  --admin_email="admin@tu-dominio.com" \
  --allow-root

# Activar plugins
wp plugin activate bissi-acf-validator --allow-root
wp plugin activate bissi-custom-post-types --allow-root
wp plugin activate bissi-taxonomy-manager --allow-root
wp plugin activate bissi-user-and-roles-manager --allow-root
wp plugin activate advanced-custom-fields-pro --allow-root

# Configurar permalinks
wp rewrite structure '/%postname%/' --hard --allow-root
```

### Paso 8: Importar Datos

```bash
# Importar dataset
wp db import /var/www/html/bissi.sql --allow-root

# O usar script PHP
wp eval-file /var/www/html/import_bissi.php --allow-root
```

### Paso 9: Configuraciones de Seguridad

```bash
# Bloquear acceso a archivos sensibles
sudo nano /var/www/html/.htaccess
```

**Añadir:**

```apache
# Proteger wp-config.php
<files wp-config.php>
  order allow,deny
  deny from all
</files>

# Proteger archivos SQL
<FilesMatch "\.(sql|md)$">
  Order allow,deny
  Deny from all
</FilesMatch>

# Desactivar listado de directorios
Options -Indexes
```

**Configurar firewall:**

```bash
# Instalar UFW
sudo apt install -y ufw

# Configurar reglas
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
sudo ufw enable

# Verificar
sudo ufw status
```

### Paso 10: Optimizaciones de Performance

```bash
# Instalar y configurar Redis para object cache (opcional)
sudo apt install -y redis-server php8.1-redis

# Instalar plugin de caché
wp plugin install wp-super-cache --activate --allow-root

# Optimizar base de datos
wp db optimize --allow-root

# Configurar cron de WordPress
sudo crontab -e
# Añadir: */15 * * * * cd /var/www/html && wp cron event run --due-now --allow-root
```

### Paso 11: Backups Automatizados

```bash
# Crear script de backup
sudo nano /usr/local/bin/backup-bissi.sh
```

**Contenido:**

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/bissi"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

# Backup de base de datos
wp db export $BACKUP_DIR/db_backup_$DATE.sql --allow-root --path=/var/www/html

# Backup de archivos
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz /var/www/html/wp-content/uploads

# Limpiar backups antiguos (más de 30 días)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

echo "Backup completado: $DATE"
```

**Hacer ejecutable y programar:**

```bash
sudo chmod +x /usr/local/bin/backup-bissi.sh

# Añadir a crontab (diario a las 2 AM)
sudo crontab -e
# Añadir: 0 2 * * * /usr/local/bin/backup-bissi.sh >> /var/log/backup-bissi.log 2>&1
```

---

## ✅ Verificación Final

### Checklist Post-Instalación Producción

- [ ] Sitio accesible en https://tu-dominio.com
- [ ] Certificado SSL válido y renovación automática configurada
- [ ] WordPress instalado y funcionando
- [ ] Todos los plugins bissi-* activos
- [ ] Datos importados correctamente
- [ ] Usuarios y roles configurados
- [ ] Backups automatizados funcionando
- [ ] Firewall configurado
- [ ] wp-config.php con WP_DEBUG = false
- [ ] Archivos sensibles protegidos (.htaccess)
- [ ] Permisos de archivos correctos (755/644)
- [ ] Redis o sistema de caché funcionando (opcional)

### Monitoreo

```bash
# Ver logs de Apache
sudo tail -f /var/log/apache2/bissi_error.log

# Ver logs de MySQL
sudo tail -f /var/log/mysql/error.log

# Monitorear uso de recursos
htop

# Ver backups
ls -lah /var/backups/bissi/
```

---

## 📚 Recursos Adicionales

- **Documentación de WordPress**: https://wordpress.org/support/
- **WP-CLI Handbook**: https://make.wordpress.org/cli/handbook/
- **ACF Documentation**: https://www.advancedcustomfields.com/resources/
- **MariaDB Docs**: https://mariadb.com/kb/en/documentation/

---

**Última actualización:** 2025-01-09

Para más información, consulta:
- [README.md](README.md) - Documentación general
- [AGENTS.md](AGENTS.md) - Guías de desarrollo
- [ARCHITECTURE.md](ARCHITECTURE.md) - Arquitectura técnica
- [CLAUDE.md](CLAUDE.md) - Trabajar con Claude
