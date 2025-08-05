# 🚀 Scripts de Gestión de Repositorios

Este directorio contiene scripts útiles para la gestión de repositorios de GitHub.

## 📦 smart-push.sh

Script inteligente para hacer push a GitHub, creando automáticamente el repositorio remoto si no existe.

### 📋 Prerrequisitos

1. **GitHub CLI instalado**:
   ```bash
   # macOS
   brew install gh
   
   # Ubuntu/Debian
   sudo apt install gh
   
   # Windows
   winget install GitHub.cli
   ```

2. **Autenticado con GitHub**:
   ```bash
   gh auth login
   ```

3. **Git configurado**:
   ```bash
   git config --global user.name "Tu Nombre"
   git config --global user.email "tu@email.com"
   ```

### 🎯 Uso

#### Sintaxis básica:
```bash
./smart-push.sh [nombre-del-repo] [público|privado]
```

#### Ejemplos de uso:

1. **Crear repositorio privado con nombre automático**:
   ```bash
   ./smart-push.sh
   ```

2. **Crear repositorio público con nombre específico**:
   ```bash
   ./smart-push.sh mi-proyecto-laravel public
   ```

3. **Crear repositorio privado con nombre específico**:
   ```bash
   ./smart-push.sh mi-proyecto-laravel private
   ```

4. **Hacer push a repositorio existente**:
   ```bash
   ./smart-push.sh
   ```

### 🔧 Funcionalidades

- ✅ **Detección automática** de repositorio existente
- ✅ **Creación automática** de repositorio si no existe
- ✅ **Configuración de visibilidad** (público/privado)
- ✅ **Push automático** del código
- ✅ **Mensajes informativos** con emojis
- ✅ **Manejo de errores** básico

### 📝 Flujo de trabajo

1. **Primera vez** (repositorio no existe):
   ```bash
   ./smart-push.sh mi-blog-laravel public
   ```
   - Crea el repositorio en GitHub
   - Configura el remote origin
   - Hace push del código

2. **Subsecuentes** (repositorio ya existe):
   ```bash
   ./smart-push.sh
   ```
   - Detecta el remote origin existente
   - Hace push normal

### 🛠️ Personalización

Puedes modificar el script para agregar más funcionalidades:

- **Agregar descripción al repositorio**:
  ```bash
  gh repo create "$REPO_NAME" --public --description "Mi proyecto Laravel" --push --source=.
  ```

- **Agregar topics**:
  ```bash
  gh repo create "$REPO_NAME" --public --add-topic laravel,php,blog --push --source=.
  ```

- **Configurar branch por defecto**:
  ```bash
  gh repo create "$REPO_NAME" --public --default-branch main --push --source=.
  ```

### 🔍 Troubleshooting

#### Error: "gh: command not found"
```bash
# Instalar GitHub CLI
brew install gh  # macOS
sudo apt install gh  # Ubuntu
```

#### Error: "not logged in to any hosts"
```bash
# Autenticarse con GitHub
gh auth login
```

#### Error: "remote origin already exists"
```bash
# Verificar el remote actual
git remote -v

# Cambiar el remote si es necesario
git remote set-url origin https://github.com/usuario/nuevo-repo.git
```

### 📚 Comandos útiles relacionados

```bash
# Verificar estado del repositorio
git status

# Agregar todos los cambios
git add .

# Hacer commit
git commit -m "feat: agregar nuevas funcionalidades"

# Ver remotes configurados
git remote -v

# Ver branches
git branch -a
```

### 🎨 Integración con el proyecto

Este script está diseñado para trabajar perfectamente con proyectos Laravel:

- ✅ **Ignora archivos sensibles** (.env, storage, vendor)
- ✅ **Respeto por .gitignore** del proyecto
- ✅ **Compatibilidad** con estructura Laravel
- ✅ **Manejo de assets** compilados

### 📈 Próximas mejoras

- [ ] Agregar validación de cambios pendientes
- [ ] Soporte para múltiples branches
- [ ] Integración con GitHub Actions
- [ ] Backup automático antes del push
- [ ] Notificaciones de éxito/error 