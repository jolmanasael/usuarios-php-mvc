Sistema de logín usando el modelo MVC.

Características
CRUD completo, validaciones, contraseñas hasheadas, diseño responsive y código organizado.
## Seguridad

- ✅ **SQL Injection**: Protegido con prepared statements (PDO)
- ✅ **XSS**: Protegido con `htmlspecialchars()` en vistas
- ✅ **CSRF**: Tokens en todos los formularios
- ✅ **Contraseñas**: Hasheadas con `password_hash()` (bcrypt)
- ✅ **Headers de seguridad**: Configurables en `.htaccess`

  
Modelo
Capa de acceso a datos con PDO, patrón Singleton para la conexión y operaciones CRUD genéricas.

Vista
Sistema de plantillas con layouts, extracción de variables y soporte para vistas parciales.

Controlador
Gestión de peticiones, validación de datos, mensajes flash y protección CSRF.

-- Las contraseñas de inicio de sesion son:
-- Correo electrónico: jolman@jolman.com
-- Contraseña: jadmin123

