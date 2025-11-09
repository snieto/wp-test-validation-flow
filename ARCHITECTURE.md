# Arquitectura Técnica del Proyecto BISSI

## 📐 Visión General de la Arquitectura

BISSI es una aplicación WordPress modular diseñada para gestionar contenido estructurado de seguridad social mediante un sistema de plugins personalizados, campos ACF, y un modelo de datos relacional.

```
┌─────────────────────────────────────────────────────────────┐
│                    CAPA DE PRESENTACIÓN                      │
│  WordPress Admin UI + ACF Field Groups + Custom Admin Pages │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                    CAPA DE LÓGICA DE NEGOCIO                │
│                                                              │
│  ┌──────────────────┐  ┌──────────────────┐                │
│  │ bissi-acf-       │  │ bissi-custom-    │                │
│  │ validator        │  │ post-types       │                │
│  └──────────────────┘  └──────────────────┘                │
│                                                              │
│  ┌──────────────────┐  ┌──────────────────┐                │
│  │ bissi-taxonomy-  │  │ bissi-user-and-  │                │
│  │ manager          │  │ roles-manager    │                │
│  └──────────────────┘  └──────────────────┘                │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                    WORDPRESS CORE                            │
│  Post Types • Taxonomies • Meta API • User Management       │
└─────────────────────────────────────────────────────────────┘
                              │
┌─────────────────────────────────────────────────────────────┐
│                    CAPA DE DATOS                            │
│                    MariaDB 12.0.2                           │
│  wp_posts • wp_postmeta • wp_terms • wp_users              │
└─────────────────────────────────────────────────────────────┘
```

---

## 🗂️ Modelo de Datos

### Estructura de Base de Datos

#### Tabla: `wp_posts`

Posts del tipo "bissi":

```sql
┌─────────────────┬──────────────────┬────────────────────┐
│ Campo           │ Tipo             │ Propósito          │
├─────────────────┼──────────────────┼────────────────────┤
│ ID              │ bigint(20)       │ Clave primaria     │
│ post_title      │ text             │ Título del post    │
│ post_content    │ longtext         │ Contenido legacy   │
│ post_type       │ varchar(20)      │ 'bissi'            │
│ post_status     │ varchar(20)      │ publish/draft/etc  │
│ post_author     │ bigint(20)       │ FK a wp_users      │
│ post_date       │ datetime         │ Fecha creación     │
│ post_modified   │ datetime         │ Última modificación│
└─────────────────┴──────────────────┴────────────────────┘
```

#### Tabla: `wp_postmeta`

Almacena valores de campos ACF:

```sql
┌─────────────────┬──────────────────┬────────────────────────────┐
│ Campo           │ Tipo             │ Ejemplos de meta_key       │
├─────────────────┼──────────────────┼────────────────────────────┤
│ meta_id         │ bigint(20)       │ Clave primaria             │
│ post_id         │ bigint(20)       │ FK a wp_posts              │
│ meta_key        │ varchar(255)     │ pais, categoria, concepto, │
│                 │                  │ subconcepto, contenido,    │
│                 │                  │ notas                      │
│ meta_value      │ longtext         │ Valores ACF serializados   │
└─────────────────┴──────────────────┴────────────────────────────┘
```

#### Tabla: `wp_term_relationships`

Relaciona posts con taxonomías:

```sql
┌─────────────────┬──────────────────┬────────────────────┐
│ object_id       │ term_taxonomy_id │ Relación           │
├─────────────────┼──────────────────┼────────────────────┤
│ [post_id]       │ [term_id]        │ Post → Taxonomy    │
└─────────────────┴──────────────────┴────────────────────┘
```

#### Tabla: `wp_users` + `wp_usermeta`

Gestión de usuarios y metadata de país:

```sql
-- wp_usermeta
┌─────────────────┬──────────────────┬────────────────────┐
│ user_id         │ meta_key         │ meta_value         │
├─────────────────┼──────────────────┼────────────────────┤
│ 5               │ bissi_pais       │ Argentina          │
│ 6               │ bissi_pais       │ Chile              │
└─────────────────┴──────────────────┴────────────────────┘
```

---

## 🏗️ Arquitectura de Plugins

### 1. bissi-custom-post-types

**Responsabilidad:** Registrar Custom Post Types para cada categoría de prestación

**Estructura de archivos:**
```
bissi-custom-post-types/
└── bissi-custom-post-types.php  (128 líneas)
```

**Funciones principales:**

```php
function bissi_register_custom_post_types() {
    $post_types = array(
        'bissi_organizacion' => 'Organización',
        'bissi_financiacion' => 'Financiación',
        'bissi_asistencia_sanitaria' => 'Asistencia Sanitaria',
        // ... 13 tipos más
    );

    foreach ( $post_types as $slug => $label ) {
        register_post_type( $slug, $args );
    }
}
add_action( 'init', 'bissi_register_custom_post_types' );
```

**Hooks utilizados:**
- `init` (priority 10): Registro de CPTs

**Custom Post Types registrados:**
1. `bissi_organizacion`
2. `bissi_financiacion`
3. `bissi_asistencia_sanitaria`
4. `bissi_vejez`
5. `bissi_prestaciones_economicas`
6. `bissi_prestaciones_desempleo`
7. `bissi_accidentes_laborales`
8. `bissi_prestaciones_familiares`
9. `bissi_prestaciones_maternidad_paternidad`
10. `bissi_invalidez`
11. `bissi_muerte_supervivencia`
12. `bissi_trabajadores_independientes`
13. `bissi_prestaciones_no_contributivas`
14. `bissi_pensiones_complementarias`
15. `bissi_prestaciones_maternidad`
16. `bissi_sociales_no_contributivas`

**Capacidades:** `supports` incluye title, editor, revisions, thumbnail, custom-fields

---

### 2. bissi-taxonomy-manager

**Responsabilidad:** Registrar taxonomías para organizar contenido

**Estructura de archivos:**
```
bissi-taxonomy-manager/
└── bissi-taxonomy-manager.php  (70 líneas)
```

**Taxonomías registradas:**

```php
register_taxonomy( 'pais', array( 'bissi' ), array(
    'hierarchical' => false,  // Como tags
    'show_in_rest' => true,
    'rewrite' => array( 'slug' => 'pais' ),
));

register_taxonomy( 'concepto', array( 'bissi' ), array(
    'hierarchical' => true,   // Como categorías
    'show_in_rest' => true,
));

register_taxonomy( 'subconcepto', array( 'bissi' ), array(
    'hierarchical' => true,
    'show_in_rest' => true,
));
```

**Hooks utilizados:**
- `init` (priority 10): Registro de taxonomías

**Diagrama de taxonomías:**
```
bissi (Post Type)
├── pais (Taxonomy, no-hierarchical)
│   ├── Argentina
│   ├── Chile
│   └── ... (21 países)
│
├── concepto (Taxonomy, hierarchical)
│   ├── Asistencia Sanitaria
│   ├── Vejez
│   └── ... (27 conceptos)
│
└── subconcepto (Taxonomy, hierarchical)
    ├── Ministerio o Departamento
    ├── Organismos gestores
    └── ... (38 subconceptos)
```

---

### 3. bissi-acf-validator

**Responsabilidad:** Validar que todos los campos ACF estén completos

**Estructura de archivos:**
```
bissi-acf-validator/
├── bissi-acf-validator.php                    # Plugin principal (activación/carga)
├── includes/
│   ├── class-bissi-acf-validator-admin.php    # Lógica de admin y validación
│   └── class-bissi-acf-validator-list-table.php  # WP_List_Table custom
└── assets/
    └── css/
        └── bissi-acf-validator-admin.css      # Estilos de admin
```

**Clase principal:** `Bissi_ACF_Validator_Admin`

```php
class Bissi_ACF_Validator_Admin {
    private $required_fields = array(
        'pais',
        'categoria',
        'concepto',
        'subconcepto',
        'contenido',
        'notas'
    );

    public function get_incomplete_posts() {
        $args = array(
            'post_type'      => 'bissi',
            'posts_per_page' => -1,
            'post_status'    => 'any',
        );

        $posts = get_posts( $args );
        $incomplete = array();

        foreach ( $posts as $post ) {
            foreach ( $this->required_fields as $field ) {
                $value = get_field( $field, $post->ID );
                if ( empty( $value ) ) {
                    $incomplete[] = array(
                        'post' => $post,
                        'missing_fields' => [...],
                    );
                    break;
                }
            }
        }

        return $incomplete;
    }
}
```

**Flujo de validación:**

```
Usuario accede a wp-admin/admin.php?page=bissi-acf-validator
                    ↓
        Bissi_ACF_Validator_Admin::display_validation_page()
                    ↓
            get_incomplete_posts()
                    ↓
    Para cada post tipo "bissi":
        ↓
    Verificar campos ACF (pais, categoria, concepto, etc.)
        ↓
    Si algún campo vacío → Marcar como "incompleto"
        ↓
    Renderizar WP_List_Table con resultados
```

**Hooks utilizados:**
- `admin_menu`: Añadir página de validación
- `admin_enqueue_scripts`: Cargar CSS custom

**Endpoints:**
- `/wp-admin/admin.php?page=bissi-acf-validator` → Página de validación

---

### 4. bissi-user-and-roles-manager

**Responsabilidad:** Gestionar roles de usuario y permisos por país

**Estructura de archivos:**
```
bissi-user-and-roles-manager/
└── bissi-user-and-roles-manager.php  (159 líneas)
```

**Rol custom creado:** `editor_pais`

```php
function bissi_create_editor_pais_role() {
    add_role(
        'editor_pais',
        __( 'Editor País', 'bissi' ),
        array(
            'read'                   => true,
            'edit_posts'             => true,
            'edit_published_posts'   => true,
            'publish_posts'          => true,
            'delete_posts'           => true,
            'delete_published_posts' => true,
            'upload_files'           => true,
            // No puede editar otros usuarios ni instalar plugins
        )
    );
}
add_action( 'init', 'bissi_create_editor_pais_role' );
```

**User meta:** `bissi_pais`

```php
// Guardar país asignado al usuario
update_user_meta( $user_id, 'bissi_pais', 'Argentina' );

// Recuperar país del usuario
$pais = get_user_meta( $user_id, 'bissi_pais', true );
```

**Flujo de restricción de contenido:**

```
Usuario "editor_pais" → Login
        ↓
Sistema verifica meta "bissi_pais" → "Chile"
        ↓
Pre-get posts (filter 'pre_get_posts')
        ↓
Modificar query: mostrar solo posts donde ACF "pais" = "Chile"
        ↓
Usuario solo ve/edita posts de su país asignado
```

**Hooks utilizados:**
- `init`: Crear rol custom
- `show_user_profile` / `edit_user_profile`: Mostrar campo de país
- `personal_options_update` / `edit_user_profile_update`: Guardar país
- `admin_init`: Deshabilitar editor de código

---

## 🔄 Flujo de Datos: Importación

### Script: `import_bissi.php`

**Propósito:** Importar datos desde SQL legacy a WordPress con ACF

**Flujo de importación:**

```
┌──────────────────────┐
│  bissi.sql           │  (~9000 registros)
│  (Legacy database)   │
└──────────────┬───────┘
               │
               ↓
┌──────────────────────┐
│  import_bissi.php    │
│                      │
│  1. Parse SQL        │
│  2. Extract rows     │
└──────────────┬───────┘
               │
               ↓
┌──────────────────────────────────────────────┐
│  Para cada fila (PAIS, CUADRO, CONCEPTO...)  │
│                                              │
│  wp_insert_post([                            │
│    'post_type'   => 'bissi',                 │
│    'post_title'  => "{PAIS} - {CONCEPTO}",   │
│    'post_status' => 'publish'                │
│  ])                                          │
└──────────────┬───────────────────────────────┘
               │
               ↓
┌──────────────────────────────────────────────┐
│  ACF update_field()                          │
│                                              │
│  update_field('pais', $PAIS, $post_id)       │
│  update_field('categoria', $CUADRO, $pid)    │
│  update_field('concepto', $CONCEPTO, $pid)   │
│  update_field('subconcepto', $SUBC, $pid)    │
│  update_field('contenido', $CONTENT, $pid)   │
│  update_field('notas', $NOTAS, $pid)         │
└──────────────┬───────────────────────────────┘
               │
               ↓
┌──────────────────────────────────────────────┐
│  WordPress Database                          │
│                                              │
│  wp_posts: nuevo post "bissi"                │
│  wp_postmeta: 6 campos ACF                   │
│  wp_term_relationships: taxonomías           │
└──────────────────────────────────────────────┘
```

**Código simplificado:**

```php
<?php
// import_bissi.php (simplificado)

// 1. Parsear SQL
$sql_content = file_get_contents( '/var/www/html/bissi.sql' );
preg_match_all( "/INSERT INTO `bissi_content` VALUES \((.*?)\);/", $sql_content, $matches );

// 2. Procesar cada fila
foreach ( $matches[1] as $row_data ) {
    // 3. Extraer valores
    preg_match( "/\d+,'([^']+)','([^']+)','([^']+)','([^']+)','([^']+)','([^']*)'/", $row_data, $fields );

    list( , $pais, $cuadro, $concepto, $subconcepto, $contenido, $notas ) = $fields;

    // 4. Crear post
    $post_id = wp_insert_post( array(
        'post_type'    => 'bissi',
        'post_title'   => "$pais - $concepto - $subconcepto",
        'post_status'  => 'publish',
        'post_content' => '', // Contenido va en ACF
    ) );

    // 5. Guardar campos ACF
    if ( $post_id ) {
        update_field( 'pais', $pais, $post_id );
        update_field( 'categoria', $cuadro, $post_id );
        update_field( 'concepto', $concepto, $post_id );
        update_field( 'subconcepto', $subconcepto, $post_id );
        update_field( 'contenido', $contenido, $post_id );
        update_field( 'notas', $notas, $post_id );

        echo "✓ Imported: $pais - $concepto\n";
    }
}
```

**Performance considerations:**

- **9000 posts** → ~5-10 minutos de importación
- WP-CLI recomendado: `wp eval-file import_bissi.php`
- Dataset reducido (`bissi_shortened.sql`) para testing rápido

---

## 🎨 Configuración ACF

### Archivo: `cpt.json`

**Propósito:** Definición declarativa de ACF field groups y Custom Post Type

**Estructura JSON:**

```json
[
    {
        "key": "group_68fd12ea203c3",
        "title": "bissi",
        "fields": [
            {
                "key": "field_68fd12eae06e0",
                "label": "País",
                "name": "pais",
                "type": "select",
                "choices": {
                    "Argentina": "Argentina",
                    "Bolivia": "Bolivia",
                    // ... 21 países
                }
            },
            // ... 5 campos más
        ],
        "location": [
            [{
                "param": "post_type",
                "operator": "==",
                "value": "bissi"
            }]
        ]
    },
    {
        "key": "post_type_68fd18ec461bf",
        "title": "Bissi",
        "post_type": "bissi",
        "labels": { /* labels en español */ },
        "supports": ["title", "editor", "revisions", "thumbnail", "custom-fields"]
    }
]
```

**Importación de ACF:**

```bash
# Importar configuración ACF desde JSON
docker compose exec web wp acf import cpt.json
```

**Sincronización:**

ACF Pro detecta automáticamente cambios en `cpt.json` y muestra opción de sincronizar en:
`wp-admin/edit.php?post_type=acf-field-group`

---

## 🐳 Arquitectura de Contenedores

### docker-compose.yaml

**Servicios definidos:**

```yaml
services:
  db:
    image: mariadb:12.0.2
    environment:
      MYSQL_ROOT_PASSWORD: somewordpress
      MYSQL_DATABASE: bissi2
      MYSQL_USER: manager
      MYSQL_PASSWORD: secret
    volumes:
      - data:/var/lib/mysql

  web:
    image: wordpress:latest
    depends_on:
      - db
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db
      WORDPRESS_DB_USER: manager
      WORDPRESS_DB_PASSWORD: secret
      WORDPRESS_DB_NAME: bissi2
      WORDPRESS_DEBUG: 1
    volumes:
      - ./target:/var/www/html

  adminer:
    image: adminer
    ports:
      - "8081:8080"
```

**Diagrama de red:**

```
┌─────────────────────────────────────────────────┐
│  Host Machine                                   │
│                                                 │
│  Port 8080 → web (WordPress)                    │
│  Port 8081 → adminer (DB Admin)                 │
│  Port 3306 → db (MariaDB)                       │
│                                                 │
│  ┌──────────────────────────────────────────┐  │
│  │  Docker Network: default                 │  │
│  │                                          │  │
│  │  ┌──────┐    ┌──────┐    ┌──────────┐  │  │
│  │  │  web │───→│  db  │←───│ adminer  │  │  │
│  │  └──────┘    └──────┘    └──────────┘  │  │
│  │     ↓            ↓                      │  │
│  │  [target/]   [data/]                    │  │
│  │  (mounted)   (volume)                   │  │
│  └──────────────────────────────────────────┘  │
└─────────────────────────────────────────────────┘
```

**Volúmenes:**

- `./target:/var/www/html` (bind mount) → Código WordPress live-mounted
- `data:/var/lib/mysql` (named volume) → Persistencia de base de datos

**Ventajas de esta arquitectura:**
- ✅ Hot-reload: cambios en `target/` se reflejan instantáneamente
- ✅ Aislamiento: cada servicio en su contenedor
- ✅ Reproducibilidad: mismo entorno en dev/staging/prod
- ✅ Limpieza fácil: `docker compose down -v` resetea todo

---

## 🔐 Seguridad

### Gestión de Credenciales

```
❌ NO commitear:
   - wp-config.php con credenciales reales
   - .env con secrets de producción
   - Exports de BD con datos sensibles

✅ Usar:
   - docker-compose.yaml (credenciales de dev)
   - Variables de entorno en producción
   - .gitignore para archivos sensibles
```

### Sanitización de Inputs

**En plugins custom:**

```php
// Sanitizar texto
$pais = sanitize_text_field( $_POST['pais'] );

// Sanitizar HTML (permite tags seguros)
$contenido = wp_kses_post( $_POST['contenido'] );

// Verificar nonce
if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'bissi_action' ) ) {
    wp_die( 'Invalid nonce' );
}

// Escapar output
echo '<h1>' . esc_html( $title ) . '</h1>';
echo '<a href="' . esc_url( $link ) . '">Link</a>';
```

### Capabilities y Permisos

```php
// Verificar permisos antes de acción crítica
if ( ! current_user_can( 'edit_posts' ) ) {
    wp_die( 'No tienes permisos' );
}

// Restringir por país (ejemplo)
$user_pais = get_user_meta( get_current_user_id(), 'bissi_pais', true );
$post_pais = get_field( 'pais', $post_id );

if ( $user_pais !== $post_pais && ! current_user_can( 'administrator' ) ) {
    wp_die( 'Solo puedes editar posts de tu país asignado' );
}
```

---

## 🚀 Performance y Escalabilidad

### Estrategias de Caché

**Object Cache (futuro):**

```php
// Cachear queries pesadas
$incomplete_posts = wp_cache_get( 'bissi_incomplete_posts', 'bissi' );

if ( false === $incomplete_posts ) {
    $incomplete_posts = $this->get_incomplete_posts();
    wp_cache_set( 'bissi_incomplete_posts', $incomplete_posts, 'bissi', 3600 );
}
```

**Transients para datos temporales:**

```php
// Cachear por 1 hora
set_transient( 'bissi_stats', $stats, HOUR_IN_SECONDS );

$stats = get_transient( 'bissi_stats' );
if ( false === $stats ) {
    $stats = bissi_calculate_stats();
    set_transient( 'bissi_stats', $stats, HOUR_IN_SECONDS );
}
```

### Optimización de Queries

**Problema:** `get_posts()` sin límite → 9000 posts en memoria

**Solución:**

```php
// Paginación
$paged = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1;

$args = array(
    'post_type'      => 'bissi',
    'posts_per_page' => 50,  // Limitar resultados
    'paged'          => $paged,
    'fields'         => 'ids',  // Solo IDs si no necesitas post completo
);

$query = new WP_Query( $args );
```

### Indexación de Base de Datos

**Índices recomendados:**

```sql
-- Indexar meta_key para búsquedas rápidas de ACF
CREATE INDEX idx_postmeta_key_value ON wp_postmeta(meta_key, meta_value(50));

-- Indexar post_type para queries de CPT
CREATE INDEX idx_posts_type_status ON wp_posts(post_type, post_status);
```

---

## 🧪 Testing y QA

### Testing Manual

**Checklist de verificación:**

```
[ ] Activar todos los plugins bissi-* sin errores
[ ] Importar bissi_shortened.sql exitosamente
[ ] Crear post "bissi" con todos los campos ACF
[ ] Verificar validador ACF muestra posts incompletos
[ ] Asignar usuario "editor_pais" y verificar restricciones
[ ] Verificar taxonomías (país, concepto, subconcepto)
```

### WP-CLI Testing

```bash
# Test 1: Plugins activos
docker compose exec web wp plugin list | grep bissi-

# Test 2: Post type registrado
docker compose exec web wp post-type list | grep bissi

# Test 3: Taxonomías registradas
docker compose exec web wp taxonomy list | grep -E '(pais|concepto|subconcepto)'

# Test 4: Contar posts
docker compose exec web wp post list --post_type=bissi --format=count

# Test 5: Verificar campo ACF
docker compose exec web wp post meta get [POST_ID] pais
```

### Testing Automatizado (Futuro)

**Estructura propuesta:**

```
target/wp-content/plugins/bissi-acf-validator/
└── tests/
    ├── bootstrap.php
    ├── test-validator.php
    └── test-import.php
```

**Ejemplo de test:**

```php
class Test_Bissi_ACF_Validator extends WP_UnitTestCase {
    public function test_incomplete_post_detected() {
        // Crear post sin campos ACF
        $post_id = $this->factory->post->create( array(
            'post_type' => 'bissi'
        ) );

        $validator = new Bissi_ACF_Validator_Admin();
        $incomplete = $validator->get_incomplete_posts();

        $this->assertContains( $post_id, wp_list_pluck( $incomplete, 'ID' ) );
    }
}
```

---

## 📊 Diagramas de Flujo

### Flujo de Creación de Post

```
Usuario accede a wp-admin/post-new.php?post_type=bissi
                    ↓
WordPress renderiza editor con ACF fields
                    ↓
Usuario completa:
    - Título
    - País (select)
    - Categoría (select)
    - Concepto (select)
    - Subconcepto (select)
    - Contenido (WYSIWYG)
    - Notas (WYSIWYG)
                    ↓
Usuario hace click en "Publicar"
                    ↓
WordPress guarda:
    - wp_posts → nuevo registro
    - wp_postmeta → 6 registros ACF
    - wp_term_relationships → taxonomías
                    ↓
Hooks ejecutados:
    - save_post (priority 10)
    - acf/save_post (priority 10)
    - {taxonomía}_edit_term (si taxonomías modificadas)
                    ↓
Post publicado ✓
```

### Flujo de Validación ACF

```
Admin accede a wp-admin/admin.php?page=bissi-acf-validator
                    ↓
Bissi_ACF_Validator_Admin::display_validation_page()
                    ↓
get_incomplete_posts()
    ↓
    WP_Query: Obtener todos los posts tipo "bissi"
    ↓
    Foreach post:
        ↓
        Foreach campo ACF requerido:
            ↓
            $value = get_field( $field, $post_id )
            ↓
            ¿Vacío? → Marcar post como incompleto
                    ↓
Array de posts incompletos
                    ↓
Bissi_ACF_Validator_List_Table::prepare_items( $incomplete )
                    ↓
Renderizar tabla HTML con:
    - ID del post
    - Título
    - Campos faltantes
    - Link a edición
                    ↓
Admin ve lista de posts incompletos
```

---

## 🔌 API y Extensibilidad

### REST API Endpoints

WordPress REST API expone automáticamente:

```
GET /wp-json/wp/v2/bissi              # Listar posts bissi
GET /wp-json/wp/v2/bissi/{id}         # Post individual
POST /wp-json/wp/v2/bissi             # Crear post
PUT /wp-json/wp/v2/bissi/{id}         # Actualizar post
DELETE /wp-json/wp/v2/bissi/{id}      # Eliminar post

GET /wp-json/wp/v2/pais               # Listar términos taxonomía "pais"
GET /wp-json/wp/v2/concepto           # Listar términos "concepto"
GET /wp-json/wp/v2/subconcepto        # Listar términos "subconcepto"
```

**Ejemplo de respuesta:**

```bash
curl http://localhost:8080/wp-json/wp/v2/bissi?per_page=1
```

```json
[
  {
    "id": 123,
    "title": {
      "rendered": "Argentina - Vejez - Requisitos"
    },
    "acf": {
      "pais": "Argentina",
      "categoria": "Vejez",
      "concepto": "Prestaciones por vejez",
      "subconcepto": "Requisitos de acceso",
      "contenido": "<p>Contenido...</p>",
      "notas": "<p>Notas...</p>"
    },
    "pais": [1],  // Term IDs
    "concepto": [5]
  }
]
```

### Hooks Personalizados

**Crear hooks custom para extensibilidad:**

```php
// En bissi-acf-validator.php
do_action( 'bissi_before_validation', $post_id );

$is_valid = $this->validate_post( $post_id );

do_action( 'bissi_after_validation', $post_id, $is_valid );
```

**Uso por terceros:**

```php
// En otro plugin o theme
add_action( 'bissi_after_validation', 'my_custom_action', 10, 2 );

function my_custom_action( $post_id, $is_valid ) {
    if ( ! $is_valid ) {
        // Enviar email a admin
        wp_mail( 'admin@example.com', 'Post incompleto', "Post $post_id necesita revisión" );
    }
}
```

---

## 📚 Referencias Técnicas

### WordPress APIs utilizadas

- **Post Type API**: `register_post_type()`
- **Taxonomy API**: `register_taxonomy()`
- **Meta API**: `get_post_meta()`, `update_post_meta()`
- **User API**: `get_user_meta()`, `add_role()`
- **Options API**: `get_option()`, `update_option()`

### ACF APIs utilizadas

- **Field API**: `get_field()`, `update_field()`
- **Field Group API**: JSON import/export
- **Location Rules**: Conditional field display

### Dependencias externas

- **Advanced Custom Fields Pro** (comercial)
- **Revisionary** (workflow de publicación)
- **Capability Manager Enhanced** (gestión de roles)

---

## 🔮 Roadmap Técnico

### Mejoras Propuestas

1. **Performance:**
   - Implementar object cache (Redis/Memcached)
   - Lazy loading de ACF fields
   - Índices de BD optimizados

2. **Testing:**
   - Suite PHPUnit completa
   - Tests de integración WP-CLI
   - Tests E2E con Playwright

3. **API:**
   - GraphQL endpoint (WPGraphQL)
   - Webhooks para sincronización externa
   - API de exportación a múltiples formatos

4. **UI/UX:**
   - Dashboard de estadísticas
   - Filtros avanzados en wp-admin
   - Exportación masiva a PDF/Excel

5. **Seguridad:**
   - Two-factor authentication
   - Audit log de cambios
   - CAPTCHA en formularios públicos

---

**Última actualización:** 2025-01-09

Para guías de desarrollo, consulta [AGENTS.md](AGENTS.md).
Para trabajar con Claude, consulta [CLAUDE.md](CLAUDE.md).
Para instalación, consulta [INSTALL.md](INSTALL.md).
