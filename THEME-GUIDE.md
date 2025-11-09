# Guía del Tema BISSI Modern 2025

Tema moderno de WordPress con Tailwind CSS, SASS y Vite para el proyecto BISSI.

---

## 📋 Tabla de Contenidos

1. [Características](#características)
2. [Requisitos](#requisitos)
3. [Instalación](#instalación)
4. [Desarrollo](#desarrollo)
5. [Compilación para Producción](#compilación-para-producción)
6. [Estructura del Tema](#estructura-del-tema)
7. [Personalización](#personalización)
8. [Comandos Disponibles](#comandos-disponibles)
9. [Troubleshooting](#troubleshooting)

---

## ✨ Características

- **Tailwind CSS 3.4**: Framework CSS utility-first moderno
- **SASS**: Preprocesador CSS para estilos personalizados
- **Vite 5**: Build tool ultrarrápido con Hot Module Replacement (HMR)
- **Responsive Design**: Totalmente adaptable a todos los dispositivos
- **Optimizado para BISSI**: Soporte nativo para el Custom Post Type "bissi"
- **Accesibilidad**: Cumple con estándares WCAG
- **Performance**: Código optimizado y ligero
- **SEO-Friendly**: Estructura semántica y meta tags
- **Google Fonts**: Inter y Poppins preintegradas
- **Dark Mode Ready**: Preparado para modo oscuro (fácil de activar)

---

## 📦 Requisitos

### Software necesario:

- **Node.js**: 18.0+ ([Descargar](https://nodejs.org/))
- **npm**: 9.0+ (incluido con Node.js)
- **WordPress**: 6.0+
- **PHP**: 8.0+

### Verificar instalación:

```bash
node --version  # Debe mostrar v18.0.0 o superior
npm --version   # Debe mostrar 9.0.0 o superior
```

---

## 🚀 Instalación

### Opción 1: Instalación en entorno Docker (recomendado para este proyecto)

```bash
# 1. Navegar al directorio del tema
cd target/wp-content/themes/bissi-modern-2025

# 2. Instalar dependencias de Node.js
npm install

# 3. Compilar assets para producción
npm run build

# 4. Activar el tema desde wp-admin o con WP-CLI
docker compose exec web wp theme activate bissi-modern-2025
```

### Opción 2: Instalación en WordPress local

```bash
# 1. Clonar o copiar el tema a tu instalación de WordPress
cp -r bissi-modern-2025 /path/to/wordpress/wp-content/themes/

# 2. Navegar al directorio del tema
cd /path/to/wordpress/wp-content/themes/bissi-modern-2025

# 3. Instalar dependencias
npm install

# 4. Compilar assets
npm run build

# 5. Activar el tema desde WordPress Admin
# Ir a Apariencia > Temas > BISSI Modern 2025 > Activar
```

---

## 🛠️ Desarrollo

### Modo Desarrollo con Hot Reload

```bash
# En el directorio del tema
cd target/wp-content/themes/bissi-modern-2025

# Iniciar servidor de desarrollo Vite
npm run dev
```

**Qué hace esto:**
- Inicia Vite dev server en `http://localhost:3000`
- Habilita Hot Module Replacement (HMR)
- Los cambios en CSS/JS se reflejan instantáneamente sin recargar
- Los estilos Tailwind se regeneran automáticamente

**Mientras el servidor de desarrollo está corriendo:**
- Accede a tu sitio WordPress normalmente: `http://localhost:8080`
- Edita archivos en `src/css/` o `src/js/`
- Los cambios se aplicarán automáticamente en el navegador

### Archivos a editar durante desarrollo:

```
src/
├── css/
│   ├── main.css          # Imports de Tailwind y custom.scss
│   ├── _variables.scss   # Variables SASS (colores, spacing, etc.)
│   └── custom.scss       # Estilos SASS personalizados
└── js/
    └── main.js           # JavaScript principal
```

### Ver cambios en tiempo real:

```bash
# Terminal 1: Servidor de desarrollo
npm run dev

# Terminal 2: Docker containers (si los detienes)
docker compose up -d

# Ahora puedes:
# - Editar src/css/custom.scss
# - Editar src/js/main.js
# - Editar archivos PHP (*.php)
# - Ver cambios instantáneos en el navegador
```

---

## 📦 Compilación para Producción

### Build para producción:

```bash
# Compilar assets optimizados
npm run build
```

**Qué hace esto:**
- Compila y minifica CSS con Tailwind
- Compila y minifica JavaScript
- Optimiza imágenes
- Genera archivos en el directorio `dist/`
- Purga CSS no utilizado (reduce tamaño significativamente)

**Resultado:**
```
dist/
├── css/
│   └── main.css       # CSS compilado y minificado
└── js/
    └── main.js        # JavaScript compilado y minificado
```

### Modo Watch (útil durante desarrollo):

```bash
# Compilar y observar cambios (sin HMR)
npm run watch
```

---

## 📁 Estructura del Tema

```
bissi-modern-2025/
├── dist/                      # 🔨 Archivos compilados (generado automáticamente)
│   ├── css/
│   │   └── main.css
│   └── js/
│       └── main.js
│
├── src/                       # 📝 Archivos fuente (editar estos)
│   ├── css/
│   │   ├── main.css          # Imports de Tailwind + custom
│   │   ├── _variables.scss   # Variables SASS
│   │   └── custom.scss       # Estilos personalizados SASS
│   └── js/
│       └── main.js           # JavaScript principal
│
├── template-parts/            # 📄 Partes de template reutilizables
│   └── (vacío por ahora)
│
├── 404.php                    # Página de error 404
├── archive.php                # Archivo de posts
├── footer.php                 # Footer del sitio
├── functions.php              # ⚙️ Funciones del tema
├── header.php                 # Header del sitio
├── index.php                  # Template principal
├── page.php                   # Template de páginas
├── searchform.php             # Formulario de búsqueda
├── sidebar.php                # Barra lateral
├── single.php                 # Post individual
├── style.css                  # Archivo de información del tema (requerido)
│
├── package.json               # Dependencias de Node.js
├── tailwind.config.js         # ⚙️ Configuración de Tailwind
├── vite.config.js             # ⚙️ Configuración de Vite
├── postcss.config.js          # Configuración de PostCSS
├── .gitignore                 # Archivos ignorados por Git
│
└── README.md                  # (opcional) Documentación adicional
```

### Archivos importantes:

- **`functions.php`**: Configuración del tema, enqueue de scripts, soporte de características
- **`tailwind.config.js`**: Personalización de Tailwind (colores, fuentes, etc.)
- **`src/css/_variables.scss`**: Variables SASS globales
- **`src/css/custom.scss`**: Estilos SASS personalizados

---

## 🎨 Personalización

### 1. Colores del Tema

Edita `tailwind.config.js`:

```javascript
theme: {
  extend: {
    colors: {
      'bissi-primary': '#2563eb',    // Cambiar color primario
      'bissi-secondary': '#64748b',  // Cambiar color secundario
      'bissi-accent': '#0891b2',     // Cambiar color de acento
      // ...
    },
  },
}
```

O edita variables SASS en `src/css/_variables.scss`:

```scss
$color-primary: #2563eb;
$color-secondary: #64748b;
$color-accent: #0891b2;
```

### 2. Tipografía

**Cambiar fuentes en `tailwind.config.js`:**

```javascript
fontFamily: {
  'sans': ['Inter', 'system-ui', 'sans-serif'],
  'heading': ['Poppins', 'sans-serif'],
},
```

**Actualizar imports de Google Fonts en `header.php`:**

```html
<link href="https://fonts.googleapis.com/css2?family=TuFuente:wght@400;700&display=swap" rel="stylesheet">
```

### 3. Logo Personalizado

```bash
# Desde wp-admin
Apariencia > Personalizar > Identidad del sitio > Logo

# O con WP-CLI
docker compose exec web wp theme mod set custom_logo [ATTACHMENT_ID]
```

### 4. Menús de Navegación

**Crear menús:**

```bash
# Desde wp-admin
Apariencia > Menús > Crear nuevo menú

# Asignar a ubicaciones:
# - Menú Principal (primary)
# - Menú Footer (footer)

# O con WP-CLI
docker compose exec web wp menu create "Menú Principal"
docker compose exec web wp menu location assign menu-name primary
```

### 5. Widgets

**Áreas de widgets disponibles:**

- **Barra lateral** (`sidebar-1`)
- **Footer 1** (`footer-1`)
- **Footer 2** (`footer-2`)
- **Footer 3** (`footer-3`)

**Añadir widgets:**

```bash
# Desde wp-admin
Apariencia > Widgets

# Arrastrar widgets a las áreas disponibles
```

### 6. Añadir estilos personalizados

**En `src/css/custom.scss`:**

```scss
// Tu componente personalizado
.mi-componente {
  background: $color-primary;
  padding: $spacing-lg;
  border-radius: $radius-lg;

  &:hover {
    background: $color-accent;
  }
}
```

**Usando clases de Tailwind en templates:**

```php
<div class="bg-bissi-primary text-white p-6 rounded-lg shadow-lg">
  <!-- Contenido -->
</div>
```

---

## 📜 Comandos Disponibles

| Comando | Descripción |
|---------|-------------|
| `npm install` | Instalar dependencias |
| `npm run dev` | Iniciar servidor de desarrollo con HMR |
| `npm run build` | Compilar para producción |
| `npm run watch` | Compilar y observar cambios |
| `npm run preview` | Previsualizar build de producción |

---

## 🔧 Configuración Avanzada

### Añadir plugins de Tailwind

**Editar `tailwind.config.js`:**

```javascript
plugins: [
  require('@tailwindcss/forms'),
  require('@tailwindcss/typography'),
  require('@tailwindcss/aspect-ratio'), // Nuevo plugin
],
```

**Instalar el plugin:**

```bash
npm install -D @tailwindcss/aspect-ratio
```

### Purgar CSS no utilizado

Tailwind automáticamente purga CSS en producción. Para ajustar:

**En `tailwind.config.js`:**

```javascript
content: [
  './*.php',
  './template-parts/**/*.php',
  './src/**/*.{js,jsx,ts,tsx}',
  // Añadir más rutas si es necesario
],
```

### Optimizar imágenes

**Editar `vite.config.js` para añadir plugin de imágenes:**

```bash
npm install -D vite-plugin-image-optimizer
```

```javascript
import { ViteImageOptimizer } from 'vite-plugin-image-optimizer';

export default defineConfig({
  plugins: [ViteImageOptimizer()],
});
```

---

## 🐛 Troubleshooting

### Problema: Estilos no se cargan

**Solución:**

```bash
# 1. Verificar que existe dist/css/main.css
ls -la dist/css/

# 2. Si no existe, compilar
npm run build

# 3. Limpiar cache de WordPress
docker compose exec web wp cache flush

# 4. Verificar permisos
chmod -R 755 dist/
```

### Problema: HMR no funciona en desarrollo

**Solución:**

```bash
# 1. Verificar que el puerto 3000 está libre
lsof -i :3000

# 2. Reiniciar servidor de desarrollo
# Ctrl+C para detener
npm run dev

# 3. Verificar que WP_DEBUG está en true
# En wp-config-docker.php:
define( 'WP_DEBUG', true );
```

### Problema: "npm: command not found"

**Solución:**

```bash
# Instalar Node.js
# Mac:
brew install node

# Ubuntu/Debian:
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Verificar instalación
node --version
npm --version
```

### Problema: Cambios en Tailwind no se reflejan

**Solución:**

```bash
# 1. Detener servidor de desarrollo (Ctrl+C)

# 2. Limpiar cache de Tailwind
rm -rf node_modules/.cache

# 3. Recompilar
npm run build

# 4. Iniciar de nuevo
npm run dev
```

### Problema: Error "Cannot find module"

**Solución:**

```bash
# Reinstalar dependencias
rm -rf node_modules package-lock.json
npm install
```

### Problema: Archivos compilados muy grandes

**Solución:**

El build de producción debe purgar automáticamente. Verificar:

```bash
# 1. Asegurarse de usar build (no dev)
npm run build

# 2. Verificar tamaño
ls -lh dist/css/main.css

# Tamaño esperado: 20-50 KB (con purge)
# Si es > 2 MB, el purge no está funcionando

# 3. Verificar tailwind.config.js tiene content correcto
```

---

## 🎓 Recursos Adicionales

### Documentación oficial:

- **Tailwind CSS**: https://tailwindcss.com/docs
- **Vite**: https://vitejs.dev/guide/
- **SASS**: https://sass-lang.com/documentation
- **WordPress Theme Handbook**: https://developer.wordpress.org/themes/

### Ejemplos de uso:

#### Crear una sección hero:

```php
<section class="hero-section bg-gradient-to-r from-bissi-primary to-bissi-accent text-white py-20">
  <div class="container-custom text-center">
    <h1 class="text-5xl font-heading font-bold mb-6">
      <?php esc_html_e( 'Bienvenido a BISSI', 'bissi-modern' ); ?>
    </h1>
    <p class="text-xl mb-8">
      <?php esc_html_e( 'Sistema de Gestión de Seguridad Social', 'bissi-modern' ); ?>
    </p>
    <a href="#" class="btn btn-primary">
      <?php esc_html_e( 'Comenzar', 'bissi-modern' ); ?>
    </a>
  </div>
</section>
```

#### Crear un grid de tarjetas:

```php
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php while ( have_posts() ) : the_post(); ?>
    <article class="card">
      <div class="p-6">
        <h3 class="text-xl font-bold mb-3"><?php the_title(); ?></h3>
        <p class="text-bissi-secondary"><?php the_excerpt(); ?></p>
        <a href="<?php the_permalink(); ?>" class="btn btn-outline mt-4">
          <?php esc_html_e( 'Leer más', 'bissi-modern' ); ?>
        </a>
      </div>
    </article>
  <?php endwhile; ?>
</div>
```

---

## 📝 Notas Finales

### Buenas prácticas:

1. **Siempre compilar para producción antes de deployment**
   ```bash
   npm run build
   ```

2. **No commitear `node_modules/` ni `dist/`** (están en `.gitignore`)

3. **Usar componentes de Tailwind cuando sea posible** en lugar de CSS personalizado

4. **Mantener SASS para lógica compleja** (mixins, loops, condicionales)

5. **Probar en múltiples navegadores** (Chrome, Firefox, Safari, Edge)

### Siguientes pasos:

- [ ] Personalizar colores en `tailwind.config.js`
- [ ] Añadir logo personalizado
- [ ] Configurar menús de navegación
- [ ] Añadir widgets al footer
- [ ] Personalizar página 404
- [ ] Añadir template personalizado para posts BISSI
- [ ] Optimizar imágenes
- [ ] Configurar SEO (usar plugin como Yoast)

---

## 🤝 Contribuir

Para contribuir mejoras al tema:

1. Crear una rama feature
2. Hacer cambios
3. Compilar y probar
4. Crear Pull Request

---

## 📄 Licencia

GNU General Public License v2 or later

---

**¿Necesitas ayuda?** Consulta la [documentación principal del proyecto](README.md) o revisa [ARCHITECTURE.md](ARCHITECTURE.md) para más detalles técnicos.

**Desarrollado con ❤️ para BISSI** - 2025
