#!/bin/bash

# Script para configurar Git y GitHub CLI automáticamente
# Uso: ./setup-git.sh [nombre-usuario] [email]

USER_NAME=${1:-"Tu Nombre"}
USER_EMAIL=${2:-"tu@email.com"}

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

# Función para instalar GitHub CLI
install_gh_cli() {
    print_info "📦 Instalando GitHub CLI..."
    
    if [[ "$OSTYPE" == "darwin"* ]]; then
        # macOS
        if command_exists brew; then
            brew install gh
        else
            print_error "❌ Homebrew no está instalado"
            print_info "💡 Instala Homebrew: https://brew.sh"
            exit 1
        fi
    elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
        # Linux
        if command_exists apt; then
            sudo apt update
            sudo apt install gh -y
        elif command_exists yum; then
            sudo yum install gh -y
        else
            print_error "❌ Gestor de paquetes no soportado"
            exit 1
        fi
    else
        print_error "❌ Sistema operativo no soportado"
        exit 1
    fi
}

# Función para configurar Git
setup_git() {
    print_info "⚙️  Configurando Git..."
    
    git config --global user.name "$USER_NAME"
    git config --global user.email "$USER_EMAIL"
    git config --global init.defaultBranch main
    git config --global pull.rebase false
    
    print_message "✅ Git configurado correctamente"
    print_info "👤 Usuario: $USER_NAME"
    print_info "📧 Email: $USER_EMAIL"
}

# Función para autenticar con GitHub
auth_github() {
    print_info "🔐 Autenticando con GitHub..."
    
    if gh auth status &> /dev/null; then
        print_message "✅ Ya estás autenticado con GitHub"
    else
        print_warning "⚠️  Necesitas autenticarte con GitHub"
        print_info "💡 Ejecuta: gh auth login"
        print_info "💡 O sigue las instrucciones en: https://cli.github.com/manual/gh_auth_login"
    fi
}

# Función para inicializar repositorio Git
init_repo() {
    if [ -d ".git" ]; then
        print_message "✅ Repositorio Git ya está inicializado"
    else
        print_info "📁 Inicializando repositorio Git..."
        git init
        print_message "✅ Repositorio Git inicializado"
    fi
}

# Función para crear .gitignore si no existe
create_gitignore() {
    if [ -f ".gitignore" ]; then
        print_message "✅ .gitignore ya existe"
    else
        print_info "📝 Creando .gitignore para Laravel..."
        cat > .gitignore << 'EOF'
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log
/.fleet
/.idea
.DS_Store
*.log
EOF
        print_message "✅ .gitignore creado"
    fi
}

# Función para hacer commit inicial
initial_commit() {
    if git log --oneline -1 &> /dev/null; then
        print_message "✅ Ya hay commits en el repositorio"
    else
        print_info "📝 Haciendo commit inicial..."
        git add .
        git commit -m "feat: commit inicial - Proyecto Laravel Blog"
        print_message "✅ Commit inicial realizado"
    fi
}

# Función principal
main() {
    print_info "🚀 Setup Git y GitHub CLI"
    print_info "👤 Usuario: $USER_NAME"
    print_info "📧 Email: $USER_EMAIL"
    
    # Verificar/instalar GitHub CLI
    if ! command_exists gh; then
        print_warning "⚠️  GitHub CLI no está instalado"
        install_gh_cli
    else
        print_message "✅ GitHub CLI ya está instalado"
    fi
    
    # Configurar Git
    setup_git
    
    # Autenticar con GitHub
    auth_github
    
    # Inicializar repositorio
    init_repo
    
    # Crear .gitignore
    create_gitignore
    
    # Commit inicial
    initial_commit
    
    print_message "🎉 ¡Setup completado exitosamente!"
    print_info "💡 Ahora puedes usar: ./smart-push.sh"
}

# Ejecutar función principal
main "$@" 