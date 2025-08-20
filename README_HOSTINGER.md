# 🚀 ModernCaveman WordPress Theme - Guía de Instalación en Hostinger

## 📋 **Descripción**

ModernCaveman es un tema de WordPress completamente funcional y optimizado para Hostinger, que mantiene todo el diseño original de tu sitio web pero con la funcionalidad completa de WordPress.

## 🎯 **Características del Tema**

- ✅ **Diseño original completamente preservado**
- ✅ **WordPress completamente funcional**
- ✅ **Panel de administración nativo de WordPress**
- ✅ **SEO optimizado**
- ✅ **Responsive design**
- ✅ **Sistema de categorías integrado**
- ✅ **Búsqueda avanzada**
- ✅ **Paginación automática**
- ✅ **Meta campos personalizados**

## 🏗️ **Estructura del Tema**

```
moderncaveman_web_php/
├── index.php                 # Página principal
├── header.php               # Header del sitio
├── footer.php               # Footer del sitio
├── functions.php            # Funcionalidades del tema
├── style.css                # Información del tema
├── theme.json               # Configuración moderna del tema
├── single.php               # Plantilla de artículos individuales
├── archive.php              # Plantilla de archivos y categorías
├── search.php               # Plantilla de resultados de búsqueda
├── searchform.php           # Formulario de búsqueda personalizado
├── 404.php                  # Página de error 404
├── masculinity.php          # Página de categoría Masculinidad
├── faith.php                # Página de categoría Fe
├── performance.php          # Página de categoría Performance
├── .htaccess                # Configuración de servidor
├── wp-config-sample.php     # Configuración de WordPress
└── assets/                  # Recursos estáticos
    ├── css/                 # Hojas de estilo
    ├── js/                  # JavaScript
    └── images/              # Imágenes
```

## 🚀 **Instalación en Hostinger**

### **Paso 1: Preparar Hostinger**

1. **Accede a tu panel de Hostinger**
2. **Ve a "Hosting" → Tu dominio**
3. **Abre "File Manager"**
4. **Navega a la carpeta `public_html`**

### **Paso 2: Instalar WordPress**

1. **Ve a "Auto Installer" en el panel de Hostinger**
2. **Selecciona "WordPress"**
3. **Configura:**
   - **URL del sitio**: `https://tudominio.com`
   - **Título del sitio**: `ModernCaveman`
   - **Usuario administrador**: Elige un usuario seguro
   - **Contraseña**: Contraseña fuerte y única
   - **Email**: Tu email de administración

### **Paso 3: Subir el Tema**

1. **En File Manager, ve a `public_html/wp-content/themes/`**
2. **Crea una nueva carpeta llamada `moderncaveman`**
3. **Sube todos los archivos del tema a esta carpeta**
4. **Asegúrate de que la estructura sea:**
   ```
   wp-content/themes/moderncaveman/
   ├── index.php
   ├── header.php
   ├── footer.php
   ├── functions.php
   ├── style.css
   ├── theme.json
   └── ... (otros archivos)
   ```

### **Paso 4: Activar el Tema**

1. **Ve a tu WordPress admin**: `https://tudominio.com/wp-admin`
2. **Inicia sesión con tu cuenta de administrador**
3. **Ve a "Apariencia" → "Temas"**
4. **Activa el tema "ModernCaveman"**

## ⚙️ **Configuración del Tema**

### **1. Configurar Páginas Estáticas**

1. **Ve a "Páginas" → "Añadir nueva"**
2. **Crea las siguientes páginas:**
   - **Masculinidad** (usar plantilla "Masculinity Page")
   - **Fe** (usar plantilla "Faith Page")
   - **Performance** (usar plantilla "Performance Page")

### **2. Configurar Menús**

1. **Ve a "Apariencia" → "Menús"**
2. **Crea un menú principal con:**
   - Masculinidad → Enlazar a la página Masculinidad
   - Fe → Enlazar a la página Fe
   - Performance → Enlazar a la página Performance
3. **Asigna el menú a "Primary Menu"**

### **3. Configurar Categorías**

1. **Ve a "Entradas" → "Categorías"**
2. **Crea las siguientes categorías:**
   - **Masculinity** (slug: `masculinity`)
   - **Faith** (slug: `faith`)
   - **Performance** (slug: `performance`)

### **4. Configurar Imágenes Destacadas**

1. **Ve a "Entradas" → "Añadir nueva"**
2. **Al crear un artículo:**
   - Establece una imagen destacada
   - Añade el tiempo de lectura en el meta box "ModernCaveman Post Options"
   - Marca si es un artículo destacado

## 🔧 **Configuración Avanzada**

### **1. Personalizar Colores y Tipografías**

1. **Ve a "Apariencia" → "Personalizar"**
2. **Usa el editor de bloques para modificar:**
   - Colores del tema
   - Tipografías
   - Espaciado
   - Layout

### **2. Configurar SEO**

1. **Instala el plugin "Yoast SEO" o "Rank Math"**
2. **Configura:**
   - Títulos y descripciones por defecto
   - Sitemap XML
   - Meta robots
   - Open Graph

### **3. Configurar Caché**

1. **Instala "LiteSpeed Cache" o "WP Rocket"**
2. **Configura:**
   - Caché de páginas
   - Minificación de CSS/JS
   - Optimización de imágenes
   - Caché de base de datos

## 📱 **Responsive Design**

El tema es completamente responsive con breakpoints:
- **Desktop**: 1200px+
- **Tablet**: 768px - 1199px
- **Mobile**: 320px - 767px

## 🎨 **Personalización del Diseño**

### **Colores del Tema**
```css
:root {
  --color-primary: #000000;      /* Negro principal */
  --color-secondary: #F5F5F4;    /* Gris claro */
  --color-accent: #B1975A;       /* Dorado principal */
  --color-accent-light: #d4af37; /* Dorado claro */
  --color-accent-dark: #8B7355;  /* Dorado oscuro */
  --color-text: #333333;         /* Texto principal */
  --color-white: #ffffff;        /* Blanco */
}
```

### **Tipografías**
- **Títulos**: Playfair Display (serif)
- **Cuerpo**: Inter (sans-serif)

## 🔒 **Seguridad y Rendimiento**

### **Características de Seguridad**
- ✅ Headers de seguridad configurados
- ✅ Bloqueo de bots maliciosos
- ✅ Protección de archivos sensibles
- ✅ Sanitización de datos
- ✅ Nonces de seguridad

### **Optimizaciones de Rendimiento**
- ✅ Compresión GZIP habilitada
- ✅ Caché de navegador configurado
- ✅ Imágenes optimizadas
- ✅ CSS y JS minificados
- ✅ Lazy loading de imágenes

## 📊 **Funcionalidades del Blog**

### **Sistema de Artículos**
- ✅ Crear y editar artículos fácilmente
- ✅ Imágenes destacadas
- ✅ Categorías y tags
- ✅ Tiempo de lectura personalizable
- ✅ Artículos destacados
- ✅ Paginación automática

### **Sistema de Búsqueda**
- ✅ Búsqueda en tiempo real
- ✅ Filtros por categoría
- ✅ Resaltado de términos de búsqueda
- ✅ Sugerencias de búsqueda

### **Sistema de Categorías**
- ✅ Páginas de categoría personalizadas
- ✅ Artículos destacados por categoría
- ✅ Navegación por breadcrumbs
- ✅ Grid de artículos responsive

## 🚀 **Despliegue en Producción**

### **1. Configurar Dominio**
1. **En Hostinger, ve a "Dominios"**
2. **Configura tu dominio principal**
3. **Asegúrate de que apunte a `public_html`**

### **2. Configurar SSL**
1. **Ve a "SSL" en el panel de Hostinger**
2. **Activa SSL gratuito para tu dominio**
3. **Configura redirección HTTPS**

### **3. Configurar Email**
1. **Ve a "Email" en el panel de Hostinger**
2. **Crea cuentas de email para tu dominio**
3. **Configura email en WordPress**

## 🐛 **Solución de Problemas**

### **Error: "Tema no encontrado"**
- Verifica que los archivos estén en `wp-content/themes/moderncaveman/`
- Asegúrate de que `style.css` tenga la información del tema

### **Error: "Página no encontrada"**
- Verifica que `.htaccess` esté en la raíz
- Asegúrate de que las reglas de reescritura estén habilitadas

### **Error: "Imágenes no se muestran"**
- Verifica permisos de archivos (644 para archivos, 755 para carpetas)
- Asegúrate de que la carpeta `assets/images/` exista

### **Error: "Estilos no se cargan"**
- Verifica que `functions.php` esté cargando los estilos correctamente
- Revisa la consola del navegador para errores

## 📚 **Recursos Adicionales**

- **WordPress Codex**: https://codex.wordpress.org/
- **Hostinger Help Center**: https://www.hostinger.com/help
- **WordPress Theme Development**: https://developer.wordpress.org/themes/

## 🤝 **Soporte**

Para soporte técnico:
1. **Revisa la documentación de WordPress**
2. **Consulta el centro de ayuda de Hostinger**
3. **Verifica los logs de error del servidor**

---

**¡Tu tema ModernCaveman está listo para conquistar Hostinger! 🦾✨**

**Recuerda**: Este tema mantiene exactamente el mismo diseño visual que tenías, pero ahora con toda la funcionalidad de WordPress y optimizado para Hostinger.
