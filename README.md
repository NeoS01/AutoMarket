# AutoMarket - Sistema de Venta de Autos

Sistema completo de gestión y venta de automóviles con panel administrativo y sitio público.

## 👥 Equipo de Desarrollo

**Proyecto Académico - Diseño Web 2**

Este proyecto fue desarrollado con fines académicos como parte de la materia Diseño Web 2.

### Integrantes del Grupo:
- **Daniel Medrano Mollo** - Líder del Proyecto
- **Franco Maras Valencia**
- **Brandon Garay Fuertes**
- **Jose Tiago Sanchez Zabala**

---

## 🚀 Características

### Sitio Público
- Catálogo de autos disponibles con diseño moderno y responsive
- Integración con WhatsApp para consultas directas
- Sistema de tracking de interacciones automático
- Diseño limpio y profesional

### Panel Administrativo
- Sistema de autenticación seguro
- CRUD completo de autos (Crear, Leer, Actualizar, Eliminar)
- Dashboard con estadísticas en tiempo real
- Sistema de reportes con análisis de interacciones
- Gestión de imágenes mediante URLs
- Interfaz intuitiva y moderna

## 📋 Requisitos

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Laravel 11.x
- Node.js y NPM (opcional, para assets)

## 🔧 Instalación

### 1. Clonar el repositorio o descargar los archivos

\`\`\`bash
git clone <tu-repositorio>
cd automarket
\`\`\`

### 2. Instalar dependencias de PHP

\`\`\`bash
composer install
\`\`\`

### 3. Configurar el archivo de entorno

\`\`\`bash
cp .env.example .env
\`\`\`

Edita el archivo `.env` y configura tu base de datos:

\`\`\`env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=automarket
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

# Configura tu número de WhatsApp (incluir código de país)
WHATSAPP_NUMBER=5491234567890
\`\`\`

### 4. Generar la clave de la aplicación

\`\`\`bash
php artisan key:generate
\`\`\`

### 5. Crear la base de datos

Opción A: Ejecutar el script SQL directamente en MySQL:

\`\`\`bash
mysql -u tu_usuario -p < database/automarket.sql
\`\`\`

Opción B: Usar las migraciones de Laravel:

\`\`\`bash
# Crear la base de datos manualmente primero
mysql -u tu_usuario -p -e "CREATE DATABASE automarket CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders para datos de ejemplo
php artisan db:seed
\`\`\`

### 6. Iniciar el servidor de desarrollo

\`\`\`bash
php artisan serve
\`\`\`

La aplicación estará disponible en: `http://localhost:8000`

## 👤 Credenciales de Acceso

**Panel Administrativo:**
- URL: `http://localhost:8000/login`
- Email: `admin@automarket.com`
- Password: `admin123`

## 📁 Estructura del Proyecto

\`\`\`
automarket/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   ���   │   ├── Admin/
│   │   │   │   ├── AutoController.php      # CRUD de autos
│   │   │   │   ├── DashboardController.php # Dashboard admin
│   │   │   │   └── ReporteController.php   # Reportes
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php     # Autenticación
│   │   │   └── PublicController.php        # Sitio público
│   │   └── Middleware/
│   │       └── Authenticate.php            # Middleware de auth
│   └── Models/
│       ├── Auto.php                        # Modelo de Auto
│       └── User.php                        # Modelo de Usuario
├── database/
│   ├── migrations/                         # Migraciones de BD
│   ├── seeders/                            # Datos de ejemplo
│   └── automarket.sql                      # Script SQL completo
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── layout.blade.php           # Layout admin
│       │   ├── dashboard.blade.php        # Dashboard
│       │   ├── reportes.blade.php         # Reportes
│       │   └── autos/
│       │       ├── index.blade.php        # Lista de autos
│       │       ├── create.blade.php       # Crear auto
│       │       └── edit.blade.php         # Editar auto
│       ├── auth/
│       │   └── login.blade.php            # Login
│       └── public/
│           └── index.blade.php            # Sitio público
├── routes/
│   └── web.php                            # Rutas de la aplicación
├── .env.example                           # Ejemplo de configuración
└── README.md                              # Este archivo
\`\`\`

## 🎯 Uso del Sistema

### Sitio Público

1. Accede a `http://localhost:8000`
2. Navega por el catálogo de autos disponibles
3. Haz clic en "Consultar" para contactar por WhatsApp
4. El sistema registrará automáticamente la interacción

### Panel Administrativo

#### Acceder al Panel
1. Ve a `http://localhost:8000/login`
2. Ingresa las credenciales de administrador
3. Serás redirigido al dashboard

#### Gestionar Autos

**Crear un nuevo auto:**
1. Ve a "Gestionar Autos" en el menú lateral
2. Haz clic en "+ Agregar Nuevo Auto"
3. Completa el formulario:
   - Marca (ej: Toyota)
   - Modelo (ej: Corolla)
   - Año (ej: 2023)
   - Precio (ej: 25000)
   - Descripción
   - URL de la imagen
4. Haz clic en "Guardar Auto"

**Editar un auto:**
1. En la lista de autos, haz clic en "Editar"
2. Modifica los campos necesarios
3. Haz clic en "Actualizar Auto"

**Eliminar un auto:**
1. En la lista de autos, haz clic en "Eliminar"
2. Confirma la eliminación

#### Ver Reportes

1. Ve a "Reportes" en el menú lateral
2. Visualiza:
   - Estadísticas generales
   - Top 10 autos más consultados
   - Distribución de interacciones
   - Nivel de interés por auto

## 🔐 Seguridad

- Las contraseñas se almacenan hasheadas con bcrypt
- Protección CSRF en todos los formularios
- Middleware de autenticación en rutas administrativas
- Validación de datos en el servidor

## 🌐 Configuración de WhatsApp

Para configurar tu número de WhatsApp:

1. Edita el archivo `.env`
2. Modifica la variable `WHATSAPP_NUMBER`
3. Usa el formato internacional sin espacios ni símbolos: `5491234567890`
   - 54: Código de país (Argentina en este ejemplo)
   - 9: Código de área móvil
   - 1234567890: Número de teléfono

## 📊 Base de Datos

### Tabla: users
- `id`: ID único del usuario
- `name`: Nombre del administrador
- `email`: Email (usado para login)
- `password`: Contraseña hasheada
- `created_at`, `updated_at`: Timestamps

### Tabla: autos
- `id`: ID único del auto
- `marca`: Marca del vehículo
- `modelo`: Modelo del vehículo
- `anio`: Año de fabricación
- `precio`: Precio en USD
- `descripcion`: Descripción del auto
- `imagen`: URL de la imagen
- `interacciones`: Contador de consultas
- `created_at`, `updated_at`: Timestamps

## 🎨 Personalización

### Cambiar colores del sitio público

Edita `resources/views/public/index.blade.php` y modifica las variables CSS en la sección `<style>`.

### Cambiar colores del panel admin

Edita `resources/views/admin/layout.blade.php` y modifica los estilos en la sección `<style>`.

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté corriendo
- Confirma las credenciales en el archivo `.env`
- Asegúrate de que la base de datos `automarket` exista

### Error 404 en las rutas
- Ejecuta `php artisan route:clear`
- Verifica que el servidor esté corriendo

### Las imágenes no se muestran
- Verifica que las URLs de las imágenes sean válidas
- Asegúrate de que las URLs comiencen con `http://` o `https://`

## 📝 Notas Adicionales

- Las imágenes se gestionan mediante URLs externas (no se suben al servidor)
- Se recomienda usar servicios como Unsplash, Imgur o tu propio CDN
- El sistema registra automáticamente las interacciones cuando un usuario hace clic en WhatsApp
- Los reportes se actualizan en tiempo real

## 🚀 Despliegue en Producción

Para desplegar en producción:

1. Configura un servidor con PHP, MySQL y Composer
2. Clona el repositorio en el servidor
3. Configura el archivo `.env` con las credenciales de producción
4. Ejecuta las migraciones: `php artisan migrate --force`
5. Configura el servidor web (Apache/Nginx) para apuntar a la carpeta `public`
6. Habilita HTTPS para mayor seguridad

## 📞 Soporte

Para soporte o consultas sobre el sistema, contacta al desarrollador.

---

**AutoMarket** - Sistema profesional de gestión y venta de automóviles
