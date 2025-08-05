#!/bin/bash

# Script para facilitar el despliegue del proyecto
# Uso: ./deploy.sh [ambiente] [plataforma]

ENVIRONMENT=${1:-production}
PLATFORM=${2:-local}

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para imprimir mensajes con colores
print_message() {
    echo -e "${GREEN}$1${NC}"
}

print_warning() {
    echo -e "${YELLOW}$1${NC}"
}

print_error() {
    echo -e "${RED}$1${NC}"
}

print_info() {
    echo -e "${BLUE}$1${NC}"
}

# Función para verificar si un comando existe
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Función para preparar el proyecto
prepare_project() {
    print_info "🔧 Preparando proyecto para despliegue..."
    
    # Instalar dependencias PHP
    if [ -f "composer.json" ]; then
        print_info "📦 Instalando dependencias PHP..."
        composer install --optimize-autoloader --no-dev
    fi
    
    # Instalar dependencias Node.js
    if [ -f "package.json" ]; then
        print_info "📦 Instalando dependencias Node.js..."
        npm ci --only=production
    fi
    
    # Compilar assets
    print_info "🎨 Compilando assets..."
    npm run build
    
    # Limpiar cache
    print_info "🧹 Limpiando cache..."
    php artisan config:clear
    php artisan cache:clear
    php artisan view:clear
    php artisan route:clear
    
    # Optimizar para producción
    print_info "⚡ Optimizando para producción..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    print_message "✅ Proyecto preparado para despliegue"
}

# Función para verificar la configuración
check_configuration() {
    print_info "🔍 Verificando configuración..."
    
    # Verificar archivo .env
    if [ ! -f ".env" ]; then
        print_error "❌ Archivo .env no encontrado"
        print_info "💡 Copia .env.example a .env y configura las variables"
        exit 1
    fi
    
    # Verificar clave de aplicación
    if ! grep -q "APP_KEY=base64:" .env; then
        print_warning "⚠️  Clave de aplicación no generada"
        print_info "💡 Ejecutando: php artisan key:generate"
        php artisan key:generate
    fi
    
    # Verificar configuración de base de datos
    if ! grep -q "DB_CONNECTION=" .env; then
        print_error "❌ Configuración de base de datos no encontrada"
        exit 1
    fi
    
    print_message "✅ Configuración verificada"
}

# Función para ejecutar migraciones
run_migrations() {
    print_info "🗄️  Ejecutando migraciones..."
    
    if php artisan migrate --force; then
        print_message "✅ Migraciones ejecutadas correctamente"
    else
        print_error "❌ Error al ejecutar migraciones"
        exit 1
    fi
}

# Función para despliegue local
deploy_local() {
    print_info "🏠 Despliegue local..."
    
    check_configuration
    prepare_project
    run_migrations
    
    print_message "🚀 Servidor listo para iniciar"
    print_info "💡 Ejecuta: php artisan serve"
}

# Función para despliegue en Heroku
deploy_heroku() {
    print_info "☁️  Despliegue en Heroku..."
    
    if ! command_exists heroku; then
        print_error "❌ Heroku CLI no está instalado"
        print_info "💡 Instala Heroku CLI: https://devcenter.heroku.com/articles/heroku-cli"
        exit 1
    fi
    
    # Verificar si estamos en un repositorio Git
    if ! git rev-parse --git-dir > /dev/null 2>&1; then
        print_error "❌ No es un repositorio Git"
        exit 1
    fi
    
    # Verificar si Heroku está configurado
    if ! heroku apps:info &>/dev/null; then
        print_info "📦 Creando aplicación Heroku..."
        heroku create
    fi
    
    # Configurar variables de entorno
    print_info "⚙️  Configurando variables de entorno..."
    heroku config:set APP_ENV=production
    heroku config:set APP_DEBUG=false
    heroku config:set LOG_CHANNEL=stack
    
    # Desplegar
    print_info "🚀 Desplegando en Heroku..."
    git push heroku main
    
    print_message "✅ Despliegue en Heroku completado"
    print_info "🔗 URL: $(heroku info -s | grep web_url | cut -d= -f2)"
}

# Función para despliegue en Vercel
deploy_vercel() {
    print_info "☁️  Despliegue en Vercel..."
    
    if ! command_exists vercel; then
        print_error "❌ Vercel CLI no está instalado"
        print_info "💡 Instala Vercel CLI: npm i -g vercel"
        exit 1
    fi
    
    prepare_project
    
    print_info "🚀 Desplegando en Vercel..."
    vercel --prod
    
    print_message "✅ Despliegue en Vercel completado"
}

# Función para mostrar ayuda
show_help() {
    echo "🚀 Script de Despliegue - BlogApp"
    echo ""
    echo "Uso: ./deploy.sh [ambiente] [plataforma]"
    echo ""
    echo "Ambientes:"
    echo "  local       - Despliegue local (por defecto)"
    echo "  production  - Despliegue en producción"
    echo ""
    echo "Plataformas:"
    echo "  local       - Servidor local"
    echo "  heroku      - Heroku"
    echo "  vercel      - Vercel"
    echo ""
    echo "Ejemplos:"
    echo "  ./deploy.sh                    # Despliegue local"
    echo "  ./deploy.sh production heroku  # Despliegue en Heroku"
    echo "  ./deploy.sh production vercel  # Despliegue en Vercel"
}

# Función principal
main() {
    print_info "🚀 Iniciando proceso de despliegue..."
    print_info "🌍 Ambiente: $ENVIRONMENT"
    print_info "☁️  Plataforma: $PLATFORM"
    
    case $PLATFORM in
        "local")
            deploy_local
            ;;
        "heroku")
            deploy_heroku
            ;;
        "vercel")
            deploy_vercel
            ;;
        "help"|"-h"|"--help")
            show_help
            ;;
        *)
            print_error "❌ Plataforma no soportada: $PLATFORM"
            show_help
            exit 1
            ;;
    esac
    
    print_message "🎉 ¡Despliegue completado exitosamente!"
}

# Ejecutar función principal
main "$@" 