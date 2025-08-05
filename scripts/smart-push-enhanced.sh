#!/bin/bash

# Script mejorado para hacer push creando automáticamente el repositorio remoto si no existe
# Uso: ./smart-push-enhanced.sh [nombre-del-repo] [público|privado] [descripción]

REPO_NAME=${1:-$(basename "$(pwd)")}
VISIBILITY=${2:-private}
DESCRIPTION=${3:-"Proyecto Laravel - Blog moderno con sistema de comentarios"}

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

# Función para verificar si git está inicializado
check_git() {
    if ! git rev-parse --git-dir > /dev/null 2>&1; then
        print_error "❌ Este directorio no es un repositorio Git"
        print_info "💡 Ejecuta 'git init' para inicializar el repositorio"
        exit 1
    fi
}

# Función para verificar si hay cambios pendientes
check_changes() {
    if ! git diff-index --quiet HEAD --; then
        print_warning "⚠️  Hay cambios sin commitear"
        read -p "¿Deseas hacer commit de los cambios? (y/n): " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            git add .
            git commit -m "feat: actualizaciones automáticas $(date '+%Y-%m-%d %H:%M:%S')"
            print_message "✅ Cambios commiteados automáticamente"
        else
            print_error "❌ No se pueden hacer cambios sin commitear"
            exit 1
        fi
    fi
}

# Función para verificar GitHub CLI
check_gh_cli() {
    if ! command -v gh &> /dev/null; then
        print_error "❌ GitHub CLI no está instalado"
        print_info "💡 Instala GitHub CLI:"
        print_info "   macOS: brew install gh"
        print_info "   Ubuntu: sudo apt install gh"
        print_info "   Windows: winget install GitHub.cli"
        exit 1
    fi
    
    if ! gh auth status &> /dev/null; then
        print_error "❌ No estás autenticado con GitHub"
        print_info "💡 Ejecuta 'gh auth login' para autenticarte"
        exit 1
    fi
}

# Función para crear repositorio
create_repo() {
    print_info "📦 Creando repositorio: $REPO_NAME"
    
    local gh_args=""
    if [ "$VISIBILITY" = "public" ]; then
        gh_args="--public"
    else
        gh_args="--private"
    fi
    
    # Agregar descripción si se proporciona
    if [ -n "$DESCRIPTION" ]; then
        gh_args="$gh_args --description \"$DESCRIPTION\""
    fi
    
    # Agregar topics relevantes para Laravel (se pueden agregar después)
    # gh_args="$gh_args --add-topic laravel,php,blog,web-development"
    
    # Crear repositorio
    if eval "gh repo create \"$REPO_NAME\" $gh_args --push --source=."; then
        print_message "✅ Repositorio creado y código subido exitosamente!"
        print_info "🔗 URL: https://github.com/$(gh api user --jq .login)/$REPO_NAME"
    else
        print_error "❌ Error al crear el repositorio"
        exit 1
    fi
}

# Función para hacer push normal
push_existing() {
    print_info "🚀 Haciendo push al repositorio existente..."
    
    local current_branch=$(git branch --show-current)
    if git push -u origin "$current_branch"; then
        print_message "✅ Push completado exitosamente!"
        print_info "🌿 Branch: $current_branch"
    else
        print_error "❌ Error al hacer push"
        exit 1
    fi
}

# Función principal
main() {
    print_info "🚀 Smart Push - Gestión inteligente de repositorios"
    print_info "📁 Repositorio: $REPO_NAME"
    print_info "👁️  Visibilidad: $VISIBILITY"
    
    # Verificaciones
    check_git
    check_gh_cli
    check_changes
    
    # Verificar si ya existe un remote origin
    if git remote get-url origin &>/dev/null; then
        print_message "✅ Remote origin ya existe"
        push_existing
    else
        print_info "📦 No existe remote origin, creando repositorio en GitHub..."
        create_repo
    fi
    
    print_message "🎉 ¡Proceso completado exitosamente!"
}

# Ejecutar función principal
main "$@" 