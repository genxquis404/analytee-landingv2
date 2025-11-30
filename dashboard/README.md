# Dashboard Privado - AdminPanel

## Estructura del Directorio

```
/dashboard/
├── index.php          # Dashboard principal protegido
├── login.php           # Formulario de autenticación
├── logout.php          # Cierre de sesión seguro
├── dashboard.html      # Versión original (backup)
├── .env.example        # Plantilla de variables de entorno
├── .env               # Variables de entorno (crear manualmente)
├── .htaccess          # Configuración de seguridad y rutas
└── README.md          # Este archivo
```

## Configuración Inicial

### 1. Crear Archivo .env

Copiar la plantilla `.env.example` a `.env`:

```bash
cp .env.example .env
```

### 2. Configurar Credenciales

Editar el archivo `.env` con tus credenciales:

```env
DASHBOARD_USER=tu_usuario
DASHBOARD_PASSWORD=tu_contraseña_segura
SESSION_LIFETIME=3600
ENCRYPTION_KEY=tu_clave_de_32_caracteres
APP_NAME=AdminPanel
APP_URL=https://tu-dominio.com/dashboard/
```

### 3. Permisos de Archivos

Asegurar permisos compatibles con Plesk:

```bash
# Permisos estándar para Plesk
chmod 644 *.php
chmod 600 .env
chmod 644 .htaccess
```

## Acceso al Dashboard

- **URL Principal**: `https://tu-dominio.com/dashboard/`
- **Login Directo**: `https://tu-dominio.com/dashboard/login.php`
- **Logout**: `https://tu-dominio.com/dashboard/logout.php`

## Características de Seguridad

### 🔐 Autenticación Basada en Sesiones

- Sistema de login con variables de entorno
- Sesiones seguras con configuración estricta
- Tiempo de expiración configurable

### 🛡️ Protección de Archivos Sensibles

- Acceso denegado a `.env*` vía `.htaccess`
- Prevenir listado de directorios
- Headers de seguridad configurados

### 🔒 Configuración de Servidor

- Compatible con Plesk y Apache
- Compresión Gzip activada
- Caché optimizado para assets estáticos
- Headers de seguridad anti-XSS, anti-clickjacking

## Flujo de Autenticación

1. **Acceso No Autenticado**: Redirección automática a `login.php`
2. **Verificación de Credenciales**: Comparación con variables `.env`
3. **Sesión Iniciada**: Creación de variables de sesión seguras
4. **Acceso Concedido**: Visualización del dashboard completo
5. **Logout**: Destrucción completa de sesión y cookies

## Personalización

### Cambiar Diseño

El diseño mantiene la estructura original de `dashboard.html` con:

- TailwindCSS para estilos
- Font Awesome para iconos
- Plotly.js para gráficos
- Interfaz responsive y moderna

### Modificar Funcionalidades

- **Usuarios**: Editar variables en `.env`
- **Sesión**: Ajustar `SESSION_LIFETIME`
- **Seguridad**: Modificar `.htaccess` según necesidades

## Requisitos del Servidor

### Mínimos (Compatible con Plesk)

- PHP 7.4+ (recomendado PHP 8.0+)
- Apache con mod_rewrite
- Extensiones PHP: session, hash

### Opcionales

- SSL/TLS (recomendado para producción)
- HTTP/2 para mejor rendimiento

## Troubleshooting

### Problemas Comunes

1. **Error 403**: Verificar permisos de archivos
2. **Redirección infinita**: Limpiar cookies de sesión
3. **Variables .env no cargan**: Verificar ruta y permisos del archivo

### Logs y Debug

- Logs de PHP: `/var/log/php_errors.log` (configuración Plesk)
- Logs de Apache: `/var/log/apache2/error.log`

## Mantenimiento

### Actualizaciones Recomendadas

1. **Rotar credenciales** periódicamente
2. **Actualizar PHP** a versiones recientes
3. **Monitorear logs** de acceso sospechoso
4. **Backup** de configuración `.env`

### Seguridad Adicional

- Implementar 2FA si es necesario
- Limitar accesos por IP en `.htaccess`
- Configurar monitoreo de intentos fallidos

## Soporte Plesk

### Configuración en Panel Plesk

1. **Dominios → tu-dominio.com → Configuración de Hosting**
2. **Versión PHP**: 8.0+ recomendado
3. **Opciones adicionales**: Activar `mod_rewrite`
4. **Seguridad**: Configurar SSL/TLS

### Rutas en Plesk

- **Document Root**: `/httpdocs/dashboard/`
- **Logs**: `/var/www/vhosts/tu-dominio.com/logs/`

---

**Nota**: Esta implementación es autocontenida y no requiere dependencias externas más allá de los CDN para CSS/JS.