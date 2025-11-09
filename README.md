# BISSI - Sistema de Gestión de Seguridad Social

## 📋 Descripción del Proyecto

BISSI es un sistema de gestión de contenidos (CMS) basado en WordPress, especializado en la administración y validación de información sobre prestaciones de seguridad social y bienestar social en países de América Latina y la Península Ibérica.

El proyecto proporciona una plataforma completa para documentar, organizar y validar información sobre legislación de seguridad social, prestaciones, y estructuras organizativas de más de 20 países de habla hispana y portuguesa.

### 🌍 Países Cubiertos

Argentina • Bolivia • Brasil • Chile • Colombia • Costa Rica • Cuba • Ecuador • El Salvador • España • Guatemala • Honduras • México • Nicaragua • Panamá • Paraguay • Perú • Portugal • República Dominicana • Uruguay • Venezuela

### 📊 Alcance del Proyecto

- **~9,000 registros** de legislación de seguridad social
- **21 países** latinoamericanos e ibéricos
- **16 categorías** de prestaciones (Vejez, Asistencia Sanitaria, Invalidez, Desempleo, etc.)
- Sistema completo de validación de campos ACF
- Gestión de roles por países para editores especializados

---

## 🚀 Inicio Rápido

### Prerrequisitos

- Docker y Docker Compose instalados
- 2GB de espacio en disco libre
- Puertos 8080, 8081 y 3306 disponibles

### Instalación

1. **Clonar el repositorio:**
   ```bash
   git clone <repository-url>
   cd wp-test-validation-flow
   ```

2. **Iniciar los contenedores:**
   ```bash
   docker compose up -d
   ```

3. **Acceder a la aplicación:**
   - WordPress: http://localhost:8080
   - Administración WP: http://localhost:8080/wp-admin
   - Adminer (BD): http://localhost:8081

4. **Importar datos de prueba (opcional):**
   ```bash
   # Dataset reducido para pruebas
   docker compose exec web wp db import /var/www/html/bissi_shortened.sql

   # O ejecutar el script de importación
   docker compose exec web wp eval-file /var/www/html/import_bissi.php
   ```

### Credenciales por Defecto

- **Base de datos:**
  - Usuario: `manager`
  - Contraseña: `secret`
  - Base de datos: `bissi2`

---

## 🏗️ Estructura del Proyecto

```
wp-test-validation-flow/
├── target/                          # Instalación de WordPress
│   ├── wp-content/
│   │   ├── plugins/
│   │   │   ├── bissi-acf-validator/         # Validación de campos ACF
│   │   │   ├── bissi-custom-post-types/     # Registro de CPTs
│   │   │   ├── bissi-taxonomy-manager/      # Gestión de taxonomías
│   │   │   └── bissi-user-and-roles-manager/ # Roles y permisos
│   │   └── themes/                          # Temas de WordPress
│   ├── cpt.json                     # Definiciones de CPT y campos ACF
│   ├── bissi.sql                    # Dump completo de base de datos
│   ├── bissi_shortened.sql          # Dataset reducido para pruebas
│   └── import_bissi.php             # Script de importación
├── docker-compose.yaml              # Configuración de Docker
├── AGENTS.md                        # Guía para desarrollo
├── ARCHITECTURE.md                  # Documentación técnica
├── CLAUDE.md                        # Guía para trabajar con Claude
└── README.md                        # Este archivo
```

---

## 🔌 Plugins Personalizados

### 1. bissi-custom-post-types
Registra 16 tipos de contenido personalizados para diferentes categorías de prestaciones:
- Organización
- Financiación
- Asistencia Sanitaria
- Vejez
- Prestaciones económicas por enfermedad
- Prestaciones por desempleo
- Accidentes laborales y enfermedades profesionales
- Prestaciones familiares
- Y más...

### 2. bissi-taxonomy-manager
Gestiona 3 taxonomías principales:
- **País** (pais): Taxonomía no jerárquica para países
- **Concepto** (concepto): Categorías de prestaciones
- **Subconcepto** (subconcepto): Subcategorías

### 3. bissi-acf-validator
Sistema de validación que:
- Verifica que todos los campos ACF estén completados
- Proporciona una interfaz de administración para ver posts incompletos
- Genera reportes de validación
- Incluye estilos personalizados para la interfaz de administración

### 4. bissi-user-and-roles-manager
Gestión avanzada de usuarios y permisos:
- Crea el rol "Editor país" para editores especializados por país
- Gestiona metadata de usuarios para asignación de países
- Controla capacidades y restricciones de usuario
- Desactiva el editor de código en el editor de bloques

---

## 📦 Campos ACF del Custom Post Type "bissi"

Cada entrada de BISSI contiene los siguientes campos:

| Campo | Tipo | Descripción |
|-------|------|-------------|
| **País** | Select | País de origen de la información (21 opciones) |
| **Categoría** | Select | Categoría de prestación (16 opciones) |
| **Concepto** | Select | Concepto específico de la prestación |
| **Subconcepto** | Select | Subconcepto detallado |
| **Contenido** | WYSIWYG | Contenido principal de la documentación |
| **Notas** | WYSIWYG | Notas adicionales y observaciones |

---

## 🔧 Comandos Útiles

### Gestión de Contenedores

```bash
# Iniciar servicios
docker compose up -d

# Ver logs
docker compose logs -f web

# Detener servicios
docker compose down

# Reiniciar con volúmenes limpios
docker compose down -v && docker compose up -d
```

### WP-CLI Commands

```bash
# Listar plugins activos
docker compose exec web wp plugin list

# Ver estado de la base de datos
docker compose exec web wp db check

# Importar datos
docker compose exec web wp db import /var/www/html/bissi.sql

# Ejecutar script PHP
docker compose exec web wp eval-file /var/www/html/import_bissi.php

# Crear usuario administrador
docker compose exec web wp user create admin admin@example.com --role=administrator

# Activar/desactivar plugin
docker compose exec web wp plugin activate bissi-acf-validator
docker compose exec web wp plugin deactivate bissi-acf-validator
```

### Gestión de Base de Datos

```bash
# Exportar base de datos
docker compose exec web wp db export /var/www/html/backup.sql

# Buscar y reemplazar URLs
docker compose exec web wp search-replace 'http://oldurl.com' 'http://localhost:8080'

# Optimizar base de datos
docker compose exec web wp db optimize
```

---

## 🧪 Testing

El proyecto utiliza validación basada en datasets y pruebas manuales:

1. **Pruebas de smoke con WP-CLI:**
   ```bash
   docker compose exec web wp plugin list
   docker compose exec web wp post list --post_type=bissi
   ```

2. **Validación de importación:**
   ```bash
   docker compose exec web wp eval-file /var/www/html/import_bissi.php
   ```

3. **Pruebas de validador ACF:**
   - Acceder a `/wp-admin`
   - Navegar a "Bissi" > "Validación ACF"
   - Verificar que se muestran posts incompletos

---

## 🔒 Seguridad y Configuración

- Las credenciales están definidas únicamente en `docker-compose.yaml`
- No se deben commitear credenciales reales
- WordPress en modo debug para desarrollo
- Se recomienda usar `.env` para configuración específica del entorno

### Buenas Prácticas

- No editar directamente archivos en `wp-admin/` o `wp-includes/`
- Extender funcionalidad mediante plugins personalizados
- Mantener actualizaciones de WordPress separadas del código personalizado
- Usar prefijo `bissi-` para evitar colisiones de nombres

---

## 📚 Documentación Adicional

- **[AGENTS.md](AGENTS.md)**: Guías de desarrollo, estándares de código y convenciones
- **[ARCHITECTURE.md](ARCHITECTURE.md)**: Documentación técnica de arquitectura
- **[CLAUDE.md](CLAUDE.md)**: Guía para trabajar con Claude en este proyecto
- **[INSTALL.md](INSTALL.md)**: Guía detallada de instalación y configuración

---

## 🛠️ Tecnologías Utilizadas

- **WordPress 6.8.3** - CMS base
- **PHP 8.0+** - Lenguaje backend
- **MariaDB 12.0.2** - Base de datos
- **Docker / Docker Compose** - Contenedorización
- **Advanced Custom Fields Pro** - Campos personalizados
- **Revisionary** - Workflow de publicación
- **Capability Manager Enhanced** - Gestión de permisos
- **WP-CLI** - Interfaz de línea de comandos

---

## 🤝 Contribuir

Para contribuir al proyecto:

1. Leer [AGENTS.md](AGENTS.md) para entender los estándares de código
2. Crear una rama feature para tus cambios
3. Seguir las convenciones de WordPress (snake_case, StudlyCaps)
4. Incluir pruebas y documentación
5. Crear un Pull Request con descripción detallada

---

## 📄 Licencia

[Especificar licencia del proyecto]

---

## 📞 Soporte y Contacto

Para reportar problemas o sugerencias, por favor crea un issue en el repositorio.

---

**Desarrollado para la gestión de información de seguridad social en América Latina y la Península Ibérica** 🌎
