# Aplicación MVC en PHP

Una aplicación web completa desarrollada con arquitectura **MVC (Model-View-Controller)** en PHP puro, sin dependencias externas ni Composer.

## Características

- **Arquitectura MVC** organizada y escalable
- **CRUD completo** de usuarios (Crear, Leer, Actualizar, Eliminar)
- **Base de datos MySQL** con PDO y prepared statements
- **Validaciones** de formularios del lado del servidor
- **Contraseñas hasheadas** con `password_hash()`
- **Protección CSRF** en formularios
- **Mensajes flash** para notificaciones
- **Diseño responsive** con CSS puro
- **Sin frameworks** ni dependencias externas

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)

## Instalación

### 1. Clonar o descargar el proyecto

```bash
cd /ruta/a/tu/servidor/web
git clone https://github.com/jolmanasael/usuarios-php-mvc.git php-mvc-app

```

### 2. Configurar la base de datos

1. Crear la base de datos ejecutando el archivo SQL:

```bash
mysql -u root -p < database.sql
```

O importar `database.sql` desde phpMyAdmin.

2. Configurar las credenciales en `app/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'github_mvc_app');
define('DB_USER', 'root');
define('DB_PASS', 'tu_contraseña');
```

### 3. Configurar el servidor web

#### Opción A: Apache con .htaccess (recomendado)

El archivo `.htaccess` ya está incluido en `public/`. Asegúrate de que:

- El módulo `mod_rewrite` esté habilitado
- La directiva `AllowOverride All` esté configurada para el directorio

#### Opción B: Configuración de VirtualHost

```apache
<VirtualHost *:80>
    ServerName mvc-app.local
    DocumentRoot "/ruta/al/proyecto/public"
    
    <Directory "/ruta/al/proyecto/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Opción C: Servidor de desarrollo de PHP

```bash
cd public
php -S localhost:8000
```

Acceder a: `http://localhost:8000`

### 4. Permisos (Linux/Mac)

```bash
chmod -R 755 /ruta/al/proyecto
chmod -R 777 /ruta/al/proyecto/app/views/cache  # Si existe cache
```

## Estructura del Proyecto

```
php-mvc-app/
├── app/
│   ├── config/
│   │   └── database.php          # Configuración de BD
│   ├── controllers/
│   │   ├── Controller.php        # Controlador base
│   │   ├── HomeController.php    # Controlador de inicio
│   │   └── UserController.php    # Controlador de usuarios
│   ├── models/
│   │   ├── Model.php             # Modelo base (CRUD genérico)
│   │   └── User.php              # Modelo de usuarios
│   └── views/
│       ├── layouts/
│       │   └── main.php          # Layout principal
│       ├── users/
│       │   ├── index.php         # Lista de usuarios
│       │   ├── create.php        # Formulario crear
│       │   ├── edit.php          # Formulario editar
│       │   └── show.php          # Ver usuario
│       ├── home.php              # Página de inicio
│       └── errors/
│           └── 404.php           # Página de error
├── public/
│   ├── .htaccess                 # Configuración Apache
│   └── index.php                 # Punto de entrada
├── database.sql                  # Script de base de datos
└── README.md                     # Este archivo
```

## Uso

### URLs de la aplicación

| URL | Descripción |
|-----|-------------|
| `?` o `?controller=home&action=index` | Página de inicio |
| `?controller=user&action=index` | Listar usuarios |
| `?controller=user&action=create` | Formulario crear usuario |
| `?controller=user&action=store` | Guardar usuario (POST) |
| `?controller=user&action=edit&id=1` | Formulario editar |
| `?controller=user&action=update` | Actualizar usuario (POST) |
| `?controller=user&action=delete&id=1` | Eliminar usuario (POST) |
| `?controller=user&action=show&id=1` | Ver detalles de usuario |

### Crear un nuevo controlador

1. Crear archivo en `app/controllers/MiController.php`:

```php
<?php
require_once __DIR__ . '/Controller.php';

class MiController extends Controller {
    public function index() {
        $this->view('mi_vista', ['title' => 'Mi Página']);
    }
}
```

2. Crear vista en `app/views/mi_vista.php`

3. Acceder: `?controller=mi&action=index`

### Crear un nuevo modelo

1. Crear archivo en `app/models/Producto.php`:

```php
<?php
require_once __DIR__ . '/Model.php';

class Producto extends Model {
    protected $table = 'productos';
    
    // Métodos específicos del modelo
}
```

## Seguridad

- ✅ **SQL Injection**: Protegido con prepared statements (PDO)
- ✅ **XSS**: Protegido con `htmlspecialchars()` en vistas
- ✅ **CSRF**: Tokens en todos los formularios
- ✅ **Contraseñas**: Hasheadas con `password_hash()` (bcrypt)
- ✅ **Headers de seguridad**: Configurables en `.htaccess`

## Personalización

### Cambiar el tema/colores

Editar las variables CSS en `app/views/layouts/main.php`:

```css
.navbar {
    background: linear-gradient(135deg, #tu-color 0%, #tu-color2 100%);
}
```

### Agregar nuevos campos al usuario

1. Modificar la tabla en `database.sql`
2. Actualizar validaciones en `app/models/User.php`
3. Agregar campos en vistas `create.php` y `edit.php`

## Licencia

Este proyecto es de código abierto. Puedes usarlo, modificarlo y distribuirlo libremente.

## Soporte

Si encuentras algún problema o tienes sugerencias, por favor crea un issue en el repositorio.

---

**Desarrollado con ❤️ usando PHP puro**
