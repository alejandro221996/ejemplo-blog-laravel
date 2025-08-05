# 🚀 BlogApp - Plataforma de Blog Moderna

Una aplicación web moderna desarrollada con **Laravel 12** que incluye un sistema completo de blog con gestión de usuarios, posts, comentarios y landing page dinámica.

## ✨ Características Principales

### 🎨 **Interfaz Moderna**
- ✅ **Diseño glassmorphism** con efectos visuales modernos
- ✅ **Animaciones suaves** y transiciones fluidas
- ✅ **Responsive design** para todos los dispositivos
- ✅ **Gradientes y efectos** visuales atractivos
- ✅ **Iconos SVG** y tipografía moderna

### 📝 **Sistema de Blog**
- ✅ **Gestión completa de posts** con editor moderno
- ✅ **Sistema de categorías** para organizar contenido
- ✅ **Comentarios interactivos** con respuestas
- ✅ **Vista previa en tiempo real** al crear/editar posts
- ✅ **Estados de publicación** (borrador/publicado)
- ✅ **Contador de palabras y caracteres** en tiempo real

### 👥 **Gestión de Usuarios**
- ✅ **Autenticación completa** con Laravel Breeze
- ✅ **Roles de usuario** (admin/regular)
- ✅ **Perfiles personalizables** con avatar y bio
- ✅ **Vistas públicas** de perfiles de autores
- ✅ **Sistema de avatares** automático

### 🎯 **Landing Page Dinámica**
- ✅ **Configuración desde panel admin**
- ✅ **Contenido editable** sin tocar código
- ✅ **Sistema de contacto** integrado
- ✅ **Testimonios** y características destacadas
- ✅ **Animaciones de entrada** escalonadas

### 💬 **Sistema de Comentarios**
- ✅ **Comentarios públicos** con moderación
- ✅ **Sistema de respuestas** a comentarios
- ✅ **Avatares generados** automáticamente
- ✅ **Formularios interactivos** con validación
- ✅ **Estados de carga** y feedback visual

## 🛠️ Tecnologías Utilizadas

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Tailwind CSS, Alpine.js, Vite
- **Base de datos**: SQLite (configurable)
- **Autenticación**: Laravel Breeze
- **Testing**: PHPUnit
- **Gestión de repos**: Scripts personalizados

## 🚀 Instalación y Configuración

### Prerrequisitos
- PHP 8.2 o superior
- Composer
- Node.js y npm
- Git

### Pasos de instalación

1. **Clonar el repositorio**:
   ```bash
   git clone <tu-repositorio>
   cd ejemplo
   ```

2. **Instalar dependencias PHP**:
   ```bash
   composer install
   ```

3. **Instalar dependencias Node.js**:
   ```bash
   npm install
   ```

4. **Configurar variables de entorno**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar base de datos**:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Compilar assets**:
   ```bash
   npm run build
   ```

7. **Iniciar servidor**:
   ```bash
   php artisan serve
   ```

## 📦 Scripts de Gestión de Repositorios

El proyecto incluye scripts personalizados para facilitar la gestión de repositorios de GitHub:

### 🚀 smart-push.sh
Script básico para hacer push creando automáticamente el repositorio remoto.

```bash
# Uso básico
./smart-push.sh

# Con parámetros
./smart-push.sh mi-blog-laravel public
```

### ⚡ smart-push-enhanced.sh
Versión mejorada con validaciones, colores y mejor manejo de errores.

```bash
# Uso con descripción
./scripts/smart-push-enhanced.sh mi-blog-laravel public "Blog moderno con Laravel"
```

### ⚙️ setup-git.sh
Script para configurar Git y GitHub CLI automáticamente.

```bash
# Configuración básica
./scripts/setup-git.sh

# Con datos personalizados
./scripts/setup-git.sh "Tu Nombre" "tu@email.com"
```

### 📚 Documentación completa
Consulta `scripts/README.md` para instrucciones detalladas.

## 🎨 Características de Diseño

### **Navegación Moderna**
- Glassmorphism con efectos blur
- Iconos SVG en todos los enlaces
- Efectos hover mejorados
- Navegación sticky

### **Dashboard Interactivo**
- Cards de estadísticas con gradientes
- Perfil de usuario mejorado
- Lista de posts con diseño moderno
- Estados visuales para posts

### **Editor de Posts**
- Tabs de navegación (Editor/Vista Previa)
- Contador de palabras en tiempo real
- Categorías con checkboxes visuales
- Estados con emojis

### **Sistema de Comentarios**
- Avatares generados automáticamente
- Formularios con animaciones
- Funcionalidad de respuesta
- Estados de carga mejorados

## 📊 Estructura de Base de Datos

- **Users**: Usuarios con roles, bio, avatar
- **Posts**: Artículos del blog con estados
- **Comments**: Comentarios en posts
- **Categories**: Categorías para organizar posts
- **LandingInfo**: Configuración de la landing page
- **ContactMessage**: Mensajes de contacto

## 🔧 Configuración Avanzada

### Variables de entorno importantes
```env
APP_NAME=BlogApp
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite
```

### Comandos útiles
```bash
# Ejecutar seeders
php artisan db:seed --class=BlogDemoSeeder

# Limpiar cache
php artisan config:clear
php artisan cache:clear

# Compilar assets en desarrollo
npm run dev

# Ejecutar tests
php artisan test
```

## 🎯 Funcionalidades Destacadas

### **Experiencia de Usuario**
- ✅ Animaciones suaves y transiciones
- ✅ Feedback visual en todas las acciones
- ✅ Estados de carga con spinners
- ✅ Notificaciones toast mejoradas
- ✅ Navegación intuitiva

### **Rendimiento**
- ✅ Assets optimizados con Vite
- ✅ Lazy loading de componentes
- ✅ Caché inteligente
- ✅ Compresión de assets
- ✅ Minificación automática

### **Accesibilidad**
- ✅ Navegación por teclado
- ✅ Contraste de colores adecuado
- ✅ Textos alternativos
- ✅ Estructura semántica
- ✅ Soporte para lectores de pantalla

## 🚀 Despliegue

### Heroku
```bash
# Configurar buildpack
heroku buildpacks:set heroku/php

# Variables de entorno
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false

# Desplegar
git push heroku main
```

### Vercel
```bash
# Instalar Vercel CLI
npm i -g vercel

# Desplegar
vercel --prod
```

## 🤝 Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 🙏 Agradecimientos

- **Laravel Team** por el framework increíble
- **Tailwind CSS** por el sistema de diseño
- **Alpine.js** por la reactividad ligera
- **GitHub CLI** por la automatización

---

**Desarrollado con ❤️ usando Laravel 12**
