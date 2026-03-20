# DevPortfolio | FilamentPHP CMS

Este es un sitio web de portafolio profesional construido con **Laravel 11** y **FilamentPHP v3**. Incluye una página de aterrizaje (landing page) dinámica con efecto *glassmorphism* y un potente panel de administración para gestionar proyectos y usuarios.

## 🚀 Características

### 🛠️ Panel de Administración (CMS)
- **Gestión de Proyectos**: CRUD completo para dar de alta, editar y eliminar proyectos.
    - Soporte para carga de imágenes.
    - Editor de texto enriquecido para descripciones detalladas.
    - Etiquetas (tags) dinámicas para especificar tecnologías utilizadas.
- **Gestión de Usuarios**: Control de acceso basado en roles:
    - `admin`: Acceso total al panel de administración.
    - `user`: Usuario estándar.
    - `suscrito`: Usuario con suscripción habilitada.

### 🎨 Frontend
- **Landing Page Dinámica**: La sección de proyectos se alimenta automáticamente de la base de datos.
- **Micro-animaciones**: Efectos de hover y transiciones fluidas con Tailwind CSS.
- **Sección de Habilidades**: Exposición clara del stack tecnológico.
- **Formulario de Contacto**: Integrado y funcional (simulación).

## 🔑 Acceso al Panel

Para gestionar el contenido, utiliza las siguientes credenciales:

- **URL**: `/admin`
- **Email**: `admin@admin.com`
- **Password**: `password`

> [!IMPORTANT]
> Se recomienda encarecidamente cambiar la contraseña por defecto después del primer inicio de sesión por motivos de seguridad.

## 📦 Instalación y Configuración

Si deseas ejecutar el proyecto localmente:

1. **Clonar el repositorio** e instalar dependencias:
   ```bash
   composer install
   npm install
   ```
2. **Configurar el entorno**:
   - Renombrar `.env.example` a `.env`.
   - Generar la clave de la aplicación: `php artisan key:generate`.
3. **Base de Datos**:
   - El proyecto está configurado para usar SQLite por defecto.
   - Ejecutar las migraciones: `php artisan migrate`.
4. **Almacenamiento**:
   - Crear el enlace simbólico para las imágenes de los proyectos:
   ```bash
   php artisan storage:link
   ```
5. **Iniciar Servidor**:
   ```bash
   php artisan serve
   ```

## ✅ Verificación

El proyecto ha sido verificado mediante pruebas automatizadas (`php artisan test`) para asegurar que la integración de los modelos y las rutas principales funcionan correctamente.
