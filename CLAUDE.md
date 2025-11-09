# Guía de Trabajo con Claude para el Proyecto BISSI

Esta guía está diseñada para facilitar la colaboración con Claude (asistente de IA) en el desarrollo y mantenimiento del proyecto BISSI.

---

## 🎯 Contexto del Proyecto para Claude

### Propósito del Proyecto

BISSI es un sistema WordPress especializado en gestionar información de seguridad social para 21 países de América Latina y la Península Ibérica. Contiene ~9,000 registros de legislación y prestaciones sociales organizados mediante:

- Custom Post Type "bissi"
- 6 campos ACF (País, Categoría, Concepto, Subconcepto, Contenido, Notas)
- 4 plugins personalizados (CPT, Taxonomías, Validación ACF, Roles)
- Sistema de importación desde SQL legacy

### Stack Tecnológico

```
WordPress 6.8.3 + PHP 8.0 + MariaDB 12.0.2 + Docker Compose
├── Advanced Custom Fields Pro
├── 4 plugins custom (bissi-*)
└── WP-CLI para automatización
```

---

## 📁 Estructura de Archivos Crítica

Al trabajar con Claude, ten en cuenta estos directorios clave:

```
/target/
├── wp-content/plugins/
│   ├── bissi-acf-validator/         # Validación de campos
│   │   ├── bissi-acf-validator.php
│   │   ├── includes/
│   │   │   ├── class-bissi-acf-validator-admin.php
│   │   │   └── class-bissi-acf-validator-list-table.php
│   │   └── assets/css/
│   ├── bissi-custom-post-types/     # CPTs
│   │   └── bissi-custom-post-types.php
│   ├── bissi-taxonomy-manager/      # Taxonomías
│   │   └── bissi-taxonomy-manager.php
│   └── bissi-user-and-roles-manager/ # Roles/permisos
│       └── bissi-user-and-roles-manager.php
├── cpt.json                         # Definiciones ACF/CPT
├── bissi.sql                        # Dataset completo
├── bissi_shortened.sql              # Dataset reducido
└── import_bissi.php                 # Script importación
```

---

## 💡 Casos de Uso Comunes con Claude

### 1. Añadir un Nuevo Campo ACF

**Prompt sugerido:**
```
Necesito añadir un nuevo campo ACF llamado "Fecha de actualización"
al post type "bissi". Debe ser un campo de tipo fecha y aparecer
después del campo "Notas". Por favor:
1. Actualiza target/cpt.json con el nuevo campo
2. Actualiza el validador en bissi-acf-validator para incluirlo
3. Modifica import_bissi.php si es necesario
```

**Archivos que Claude modificará:**
- `target/cpt.json`
- `target/wp-content/plugins/bissi-acf-validator/includes/class-bissi-acf-validator-admin.php`
- `target/import_bissi.php` (si aplica)

### 2. Crear un Nuevo Plugin Custom

**Prompt sugerido:**
```
Crea un nuevo plugin llamado "bissi-export-manager" que permita
exportar posts de tipo "bissi" a CSV. Debe:
- Seguir la estructura de plugins existentes (bissi-*)
- Incluir un menú en wp-admin bajo "Bissi"
- Exportar todos los campos ACF
- Usar WordPress coding standards
```

**Estructura esperada:**
```
target/wp-content/plugins/bissi-export-manager/
├── bissi-export-manager.php
├── includes/
│   └── class-bissi-export-manager-admin.php
└── assets/
    └── css/
```

### 3. Modificar Validaciones ACF

**Prompt sugerido:**
```
Modifica el validador ACF para que también verifique que el
campo "Contenido" tenga al menos 50 caracteres. Muestra un
mensaje de advertencia en la lista de posts incompletos.
```

**Archivo objetivo:**
- `target/wp-content/plugins/bissi-acf-validator/includes/class-bissi-acf-validator-admin.php`

### 4. Añadir un Nuevo País

**Prompt sugerido:**
```
Añade "Puerto Rico" a la lista de países disponibles en:
1. El campo ACF "País" en cpt.json
2. El rol de usuario en bissi-user-and-roles-manager
3. La taxonomía en bissi-taxonomy-manager
```

**Archivos a modificar:**
- `target/cpt.json` (línea ~20-41)
- `target/wp-content/plugins/bissi-user-and-roles-manager/bissi-user-and-roles-manager.php`
- `target/wp-content/plugins/bissi-taxonomy-manager/bissi-taxonomy-manager.php`

### 5. Debugging de Importación

**Prompt sugerido:**
```
El script import_bissi.php está fallando al importar registros
de Costa Rica. Por favor:
1. Revisa el código de importación
2. Verifica el formato en bissi.sql
3. Añade logging para debug
4. Sugiere una solución
```

**Archivos a revisar:**
- `target/import_bissi.php`
- `target/bissi_shortened.sql` (para pruebas)

---

## 🚀 Comandos para Testing con Claude

Cuando Claude haga cambios, pídele que genere comandos de verificación:

### Verificar Plugins

```bash
# Listar plugins y verificar activación
docker compose exec web wp plugin list

# Verificar errores PHP
docker compose exec web php -l /var/www/html/wp-content/plugins/bissi-acf-validator/bissi-acf-validator.php
```

### Testing de Importación

```bash
# Usar dataset reducido para pruebas rápidas
docker compose exec web wp db import /var/www/html/bissi_shortened.sql

# Ejecutar importación
docker compose exec web wp eval-file /var/www/html/import_bissi.php

# Verificar posts creados
docker compose exec web wp post list --post_type=bissi --format=count
```

### Verificar ACF Fields

```bash
# Listar field groups
docker compose exec web wp acf export

# Verificar metadata de un post
docker compose exec web wp post meta list [POST_ID]
```

---

## 📝 Convenciones de Código para Claude

Recuerda a Claude seguir estos estándares:

### PHP WordPress Standards

```php
// ✅ CORRECTO
function bissi_get_countries() {
    return array(
        'Argentina',
        'Bolivia',
        // ...
    );
}

class Bissi_ACF_Validator {
    private $plugin_name;

    public function __construct() {
        $this->plugin_name = 'bissi-acf-validator';
    }
}

// ❌ INCORRECTO
function getCountries() {  // Usar camelCase
    return ['Argentina'];  // Usar short array syntax en código legacy
}
```

### Naming Conventions

- **Funciones**: `snake_case` con prefijo `bissi_`
- **Clases**: `StudlyCaps` con prefijo `Bissi_`
- **Archivos**: `lowercase-with-hyphens.php`
- **Handles CSS/JS**: `bissi-nombre-descriptivo`
- **Hooks**: `bissi_action_name` / `bissi_filter_name`

### Indentación

```php
// Usar TABS, no espacios
function bissi_example() {
→   if ( condition ) {
→   →   do_something();
→   }
}
```

---

## 🔍 Debugging con Claude

### Habilitar WP_DEBUG

Claude puede ayudarte a activar debugging:

```php
// En wp-config-docker.php (ya configurado)
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
```

### Ver Logs

```bash
# Ver logs de WordPress
docker compose exec web tail -f /var/www/html/wp-content/debug.log

# Ver logs de PHP
docker compose logs -f web
```

### Pedir a Claude Análisis de Errores

**Prompt sugerido:**
```
Estoy viendo este error en debug.log:
[error message here]

Por favor:
1. Identifica la causa raíz
2. Sugiere una solución
3. Proporciona código corregido
4. Incluye comandos de verificación
```

---

## 🧪 Workflow de Desarrollo con Claude

### 1. Planificación

```
Claude, necesito [funcionalidad].

Antes de implementar:
1. ¿Qué archivos necesitas modificar?
2. ¿Hay riesgos de breaking changes?
3. ¿Necesito backup de la BD?
4. ¿Cuál es el plan paso a paso?
```

### 2. Implementación

```
Procede con la implementación siguiendo:
- WordPress Coding Standards
- Estructura de plugins existentes
- Naming conventions del proyecto
- Incluye comentarios en español
```

### 3. Testing

```
Genera comandos de testing para verificar:
1. Sintaxis PHP
2. Activación de plugin
3. Funcionalidad específica
4. No hay regresiones
```

### 4. Documentación

```
Actualiza la documentación:
1. README.md si hay nuevas features
2. AGENTS.md si hay nuevos comandos
3. Comentarios inline en el código
4. Changelog del plugin
```

---

## 📦 Gestión de Base de Datos con Claude

### Backup antes de Cambios

```bash
# Pedir a Claude que incluya esto antes de modificaciones
docker compose exec web wp db export /var/www/html/backup-$(date +%Y%m%d-%H%M%S).sql
```

### Migraciones de Datos

**Prompt sugerido:**
```
Necesito migrar datos del campo ACF "old_field" a "new_field"
para todos los posts tipo "bissi".

Crea un script WP-CLI que:
1. Haga backup primero
2. Migre los datos
3. Verifique la migración
4. Genere un reporte
```

### Limpiar Base de Datos

```bash
# Pedir a Claude scripts de limpieza
docker compose exec web wp transient delete --all
docker compose exec web wp cache flush
docker compose exec web wp db optimize
```

---

## 🎨 Personalización de UI con Claude

### Modificar Admin CSS

**Archivos objetivo:**
- `target/wp-content/plugins/bissi-acf-validator/assets/css/bissi-acf-validator-admin.css`

**Prompt sugerido:**
```
Modifica el CSS del admin del validador ACF para:
1. Usar colores más suaves (#f0f0f0 en lugar de blanco)
2. Añadir iconos a los estados de validación
3. Hacer la tabla responsive
```

### Añadir Columnas Custom en Admin

**Prompt sugerido:**
```
En la lista de posts "bissi" en wp-admin, añade columnas para:
- País
- Categoría
- Estado de validación ACF

Hazlas ordenables y filtrables.
```

---

## 🔐 Seguridad y Permisos con Claude

### Verificar Capabilities

```bash
# Pedir a Claude comandos para verificar permisos
docker compose exec web wp role list
docker compose exec web wp cap list 'editor_pais'
docker compose exec web wp user meta list [USER_ID]
```

### Sanitización de Inputs

**Recordatorio para Claude:**
```
Al añadir nuevos campos o formularios, asegúrate de:
1. Usar sanitize_text_field() para texto
2. wp_kses_post() para HTML
3. Verificar nonces para formularios
4. Escapar outputs con esc_html(), esc_attr(), etc.
```

---

## 📊 Reportes y Analytics con Claude

### Generar Estadísticas

**Prompt sugerido:**
```
Crea un script WP-CLI que genere un reporte con:
1. Total de posts por país
2. Posts con campos vacíos
3. Últimas modificaciones por categoría
4. Usuarios más activos

Formato: Tabla en terminal + export CSV opcional
```

### Auditoría de Contenido

```
Genera un reporte de auditoría que liste:
- Posts sin contenido en "Notas"
- Posts con "Contenido" menor a 100 caracteres
- Posts sin taxonomía asignada
- Duplicados por título
```

---

## 🚨 Troubleshooting Común

### Claude no puede acceder a archivos

**Solución:**
```bash
# Verificar permisos
ls -la target/wp-content/plugins/bissi-*/

# Ajustar si es necesario
chmod -R 755 target/wp-content/plugins/bissi-*/
```

### Cambios no se reflejan

**Checklist para Claude:**
```
1. ¿Limpiaste la cache de WordPress?
   docker compose exec web wp cache flush

2. ¿Reactivaste el plugin?
   docker compose exec web wp plugin deactivate bissi-acf-validator
   docker compose exec web wp plugin activate bissi-acf-validator

3. ¿Verificaste que no hay errores PHP?
   docker compose logs web | grep -i error
```

### Import falla

**Debug con Claude:**
```
1. Verifica el SQL:
   cat target/bissi_shortened.sql | head -20

2. Prueba import directo:
   docker compose exec db mysql -u manager -psecret bissi2 < target/bissi_shortened.sql

3. Revisa permisos de archivos:
   docker compose exec web ls -la /var/www/html/*.sql
```

---

## 🎓 Mejores Prácticas

### 1. Contexto Claro

**❌ Malo:**
```
Arregla el validador
```

**✅ Bueno:**
```
El plugin bissi-acf-validator no está mostrando posts vacíos en la
página de administración. Al revisar wp-admin/admin.php?page=bissi-acf-validator
veo una página en blanco. Logs de error muestran:
[pegar error]

Por favor revisa:
1. La clase Bissi_ACF_Validator_Admin
2. El método que genera la tabla
3. Verifica queries a la base de datos
```

### 2. Información de Entorno

Siempre proporciona:
```
- WordPress version: 6.8.3
- PHP version: 8.0+
- Plugins activos: [lista]
- Error logs relevantes
- Pasos para reproducir
```

### 3. Requests Incrementales

**✅ Mejor enfoque:**
```
Paso 1: Añade el campo ACF "fecha_actualizacion"
Paso 2: (Después de verificar) Actualiza el validador
Paso 3: (Después de verificar) Modifica el importador
```

Mejor que: "Añade campo, actualiza validador y modifica importador" todo junto.

### 4. Verificación Continua

Pide a Claude comandos de verificación después de cada cambio:
```
Después de cada modificación, proporciona:
1. Comando para verificar sintaxis
2. Comando para verificar funcionalidad
3. Expected output
```

---

## 📚 Referencias Útiles

Al trabajar con Claude, puede ser útil referenciar:

- **WordPress Codex**: https://codex.wordpress.org/
- **ACF Documentation**: https://www.advancedcustomfields.com/resources/
- **WP-CLI Commands**: https://developer.wordpress.org/cli/commands/
- **PHP Standards**: https://make.wordpress.org/core/handbook/best-practices/coding-standards/php/

---

## ✅ Checklist de Pull Request con Claude

Cuando Claude complete una tarea, verifica:

```
[ ] Código sigue WordPress Coding Standards
[ ] Funciones prefijadas con bissi_
[ ] Clases usan StudlyCaps con Bissi_ prefix
[ ] Incluye comentarios en español
[ ] No hay errores de sintaxis PHP
[ ] Plugin se activa sin errores
[ ] Funcionalidad verificada en wp-admin
[ ] Tests de WP-CLI incluidos
[ ] Documentación actualizada
[ ] No se commitean credenciales
[ ] Backup de BD realizado antes de cambios en schema
```

---

## 🤖 Ejemplos de Prompts Efectivos

### Feature Nueva

```
Implementa un sistema de revisión de contenido para posts "bissi":

Requisitos:
1. Nuevo campo ACF "estado_revision" (borrador/revisión/publicado)
2. Solo usuarios con rol "editor_pais" pueden cambiar estado
3. Email a admin cuando post pasa a "publicado"
4. Columna en wp-admin/edit.php?post_type=bissi mostrando estado

Entregables:
- Código con WordPress standards
- Comandos de testing
- Documentación del feature
- Screenshots del UI (descripciones)
```

### Bug Fix

```
Bug en bissi-acf-validator:
- Qué: Posts con campo "Notas" vacío no aparecen en lista de validación
- Cuándo: Después de importar desde bissi.sql
- Esperado: Deben aparecer como "incompletos"
- Actual: No aparecen en la lista

Archivos probables:
- target/wp-content/plugins/bissi-acf-validator/includes/class-bissi-acf-validator-admin.php

Por favor:
1. Identifica la lógica de validación
2. Encuentra el bug
3. Propón fix con explicación
4. Incluye test case
```

### Refactoring

```
Refactoriza import_bissi.php para:
1. Usar clases en lugar de funciones procedurales
2. Añadir manejo de errores robusto
3. Implementar logging a debug.log
4. Añadir progress bar para WP-CLI
5. Permitir import parcial (por país)

Mantén compatibilidad con bissi.sql y bissi_shortened.sql existentes.
```

---

**Última actualización:** 2025-01-09

Para más información sobre desarrollo, consulta [AGENTS.md](AGENTS.md).
Para arquitectura técnica, consulta [ARCHITECTURE.md](ARCHITECTURE.md).
