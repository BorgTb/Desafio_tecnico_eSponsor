# eSponsor - Plataforma de Apoyo para Creadores

eSponsor es una plataforma que permite a los creadores de contenido recibir apoyo de su comunidad mediante una página personalizada con enlaces y mensajes de apoyo.

## Requisitos Previos

- PHP >= 8.2
- Composer
- Node.js y npm
- MySQL >= 5.7
- Git

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd eSponsor
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Instalar dependencias de Node.js

```bash
npm install
```

### 4. Configurar el archivo .env

Copia el archivo de ejemplo y configúralo:

```bash
cp .env.example .env
```

Edita el archivo `.env` con tu configuración:

```env
APP_NAME=eSponsor
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=esponsor_db
DB_USERNAME=root
DB_PASSWORD=tu_password

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=log
```

### 5. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 6. Crear la base de datos

Antes de ejecutar las migraciones, crea la base de datos en MySQL:

```sql
CREATE DATABASE esponsor_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

O desde la línea de comandos:

```bash
mysql -u root -p -e "CREATE DATABASE esponsor_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Ejecutar las migraciones

```bash
php artisan migrate
```

### 8. (Opcional) Cargar datos de demostración

Si deseas cargar datos de ejemplo para probar la aplicación:

```bash
php artisan db:seed --class=DemoSeeder
```

Esto creará:
- Usuario: `demo@esponsor.com`
- Contraseña: `password`
- Página pública: `http://localhost:8000/@demo`

## Ejecutar la Aplicación

### Opción 1: Usar el servidor de desarrollo de Laravel

```bash
php artisan serve
```

En otra terminal, compila los assets:

```bash
npm run dev
```

La aplicación estará disponible en: `http://localhost:8000`

### Opción 2: Ejecutar todo con un solo comando

```bash
composer run dev
```

Este comando ejecuta simultáneamente:
- Servidor de Laravel
- Cola de trabajos
- Logs en tiempo real
- Compilación de assets con Vite

## Rutas Principales

- `/` - Página de inicio
- `/register` - Registro de usuarios
- `/login` - Inicio de sesión
- `/creador/dashboard` - Panel del creador (requiere autenticación)
- `/@{slug}` - Página pública del creador (ejemplo: `/@demo`)

## Funcionalidades

### Para Creadores

1. **Perfil Personalizado**: Crea tu página con nombre, slug único, biografía y avatar
2. **Gestión de Enlaces**: Agrega, edita y elimina enlaces a tus redes sociales y contenido
3. **Recepción de Apoyos**: Visualiza los mensajes de apoyo que recibas de tu comunidad
4. **Dashboard**: Administra toda tu información desde un panel simple

### Para Seguidores

1. **Página Pública**: Accede a la página del creador mediante su slug (ejemplo: `/@demo`)
2. **Enlaces del Creador**: Ve todos los enlaces importantes del creador
3. **Enviar Apoyo**: Envía mensajes de apoyo con un monto simbólico

## Estructura del Proyecto

```
eSponsor/
├── app/
│   ├── Http/Controllers/
│   │   ├── ApoyoController.php
│   │   ├── CreadorController.php
│   │   └── LinkController.php
│   └── Models/
│       ├── User.php
│       ├── Creador.php
│       ├── Link.php
│       └── Apoyo.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DemoSeeder.php
├── resources/
│   ├── js/
│   │   └── Pages/
│   │       ├── Creador/
│   │       │   ├── Create.vue
│   │       │   ├── Dashboard.vue
│   │       │   └── Edit.vue
│   │       ├── Public/
│   │       │   └── CreadorPublic.vue
│   │       └── Welcome.vue
│   └── views/
│       └── app.blade.php
└── routes/
    └── web.php
```

## Testing

Para ejecutar las pruebas:

```bash
php artisan test
```

## Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Revertir todas las migraciones y volver a ejecutarlas
php artisan migrate:fresh

# Revertir y ejecutar migraciones con seeders
php artisan migrate:fresh --seed

# Ver rutas disponibles
php artisan route:list

# Formatear código con Laravel Pint
./vendor/bin/pint
```

## Tecnologías Utilizadas

- **Backend**: Laravel 12
- **Frontend**: Vue 3 + Inertia.js
- **Estilos**: Tailwind CSS
- **Base de Datos**: MySQL
- **Autenticación**: Laravel Breeze
- **Build Tool**: Vite

## Solución de Problemas

### Error de conexión a la base de datos

Verifica que MySQL esté ejecutándose y que las credenciales en `.env` sean correctas.

### Error "No application encryption key has been specified"

Ejecuta: `php artisan key:generate`

### Assets no se cargan

Asegúrate de que Vite esté ejecutándose: `npm run dev`

### Errores de permisos

```bash
chmod -R 775 storage bootstrap/cache
```

## Licencia

MIT

## Soporte

Para reportar problemas o solicitar funcionalidades, por favor crea un issue en el repositorio.
