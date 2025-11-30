# 📦 Guía de Despliegue en Plesk - analytee.com

Instrucciones paso a paso para desplegar el proyecto Analytee en tu VPS con Plesk.

---

## **Requisitos Previos**

- ✅ VPS con Plesk instalado
- ✅ Acceso SSH al servidor
- ✅ Dominio: `analytee.com` apuntando al VPS
- ✅ PHP 8.2+ instalado
- ✅ MySQL/MariaDB disponible
- ✅ Editor de texto (nano, vi) o FTP/SFTP

---

## **FASE 1: Preparación en Plesk (GUI)**

### **1.1 Crear el Sitio Web**

1. Inicia sesión en Plesk: `https://ip-vps:8443`
2. Ve a **Sitios web** → **Añadir sitio web**
3. Configura:
   - **Nombre de dominio**: `analytee.com`
   - **Sitio web**: Habilitar
   - **Correo electrónico**: Tu email administrativo
   - **Directorio raíz**: `/var/www/vhosts/analytee.com/httpdocs/`
4. Haz clic en **Crear**

### **1.2 Crear la Base de Datos**

1. En Plesk: **Bases de datos** → **Crear base de datos**
2. Configura:
   - **Nombre**: `analytee_db`
   - **Tipo**: MySQL
   - **Usuario**: `analytee_user`
   - **Contraseña**: Genera una segura (guárdala)
3. Anota las credenciales:
   ```
   HOST: localhost
   DB: analytee_db
   USER: analytee_user
   PASS: [tu_contraseña]
   ```

### **1.3 Configurar PHP**

1. En Plesk: **analytee.com** → **PHP Settings**
2. Configura:
   - **Versión PHP**: 8.2 (o superior)
   - **Handler**: FPM (recomendado)
   - **Memoria**: 256M mínimo
   - **Max upload**: 50M
3. Habilita extensiones necesarias:
   - `pdo_mysql`
   - `json`
   - `mbstring`
   - `curl`

---

## **FASE 2: Despliegue por SSH**

### **2.1 Conectar por SSH**

```bash
ssh root@[IP_VPS] -p 22
# O: ssh admin@analytee.com
```

### **2.2 Navegar al Directorio Raíz**

```bash
cd /var/www/vhosts/analytee.com/httpdocs/
```

### **2.3 Clonar o Subir el Proyecto**

#### **Opción A: Clonar desde Git**
```bash
rm -rf /var/www/vhosts/analytee.com/httpdocs/*
cd /var/www/vhosts/analytee.com/
git clone https://github.com/[tu-usuario]/analytee-landingv2.git .
cd httpdocs
```

#### **Opción B: Subir por SFTP**
```bash
# Desde tu máquina local:
scp -r /ruta/local/analytee-landingv2/* root@[IP_VPS]:/var/www/vhosts/analytee.com/httpdocs/
```

### **2.4 Configurar Permisos**

```bash
cd /var/www/vhosts/analytee.com/httpdocs/

# Permisos generales
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Permisos especiales para logs y uploads
chmod 755 dashboard/logs/
chmod 755 dashboard/uploads/
chmod 644 dashboard/logs/security.log

# Propietario
chown -R nobody:nobody /var/www/vhosts/analytee.com/
```

### **2.5 Crear Archivo .env**

```bash
nano dashboard/.env
```

Inserta:
```env
DB_HOST=localhost
DB_NAME=analytee_db
DB_USER=analytee_user
DB_PASS=[tu_contraseña]
DB_PORT=3306

APP_ENV=production
APP_DEBUG=false
APP_URL=https://analytee.com

# SMTP (opcional, para formularios)
SMTP_HOST=smtp.tu-proveedor.com
SMTP_PORT=587
SMTP_USER=tu@email.com
SMTP_PASS=tu_contraseña
SMTP_FROM=noreply@analytee.com
```

Guarda con `Ctrl+O` → Enter → `Ctrl+X`

### **2.6 Inicializar Base de Datos**

```bash
# Navega a la carpeta del proyecto
cd /var/www/vhosts/analytee.com/httpdocs

# Ejecuta el script de setup
php dashboard/SETUP_DATABASE.php
```

**Esperado:** Verás mensajes como:
```
✓ Tabla 'users' creada/verificada
✓ Tabla 'posts' creada/verificada
✓ Tabla 'faqs' creada/verificada
✓ Base de datos configurada
```

### **2.7 Crear Usuario Admin**

```bash
php dashboard/SETUP_ADMIN_USER.php
```

Sigue las instrucciones e ingresa:
- **Usuario**: admin
- **Contraseña**: [segura, 12+ caracteres]
- **Email**: tu@email.com

---

## **FASE 3: Configuración en Plesk**

### **3.1 Configurar SSL/TLS**

1. En Plesk: **analytee.com** → **SSL/TLS Certificates**
2. Selecciona: **Let's Encrypt** (gratis)
3. Marca: `analytee.com` y `www.analytee.com`
4. Haz clic en **Install**

### **3.2 Redirigir HTTP → HTTPS**

1. **analytee.com** → **Hosting Settings**
2. En **Redirection**: 
   - Origen: `http://analytee.com`
   - Destino: `https://analytee.com`
   - Activar checkbox

### **3.3 Configurar .htaccess**

Plesk debería respetar el `.htaccess` existente. Verifica:

```bash
# En SSH:
cat /var/www/vhosts/analytee.com/httpdocs/.htaccess
```

Si no existe, crea uno:
```bash
cat > /var/www/vhosts/analytee.com/httpdocs/.htaccess << 'EOF'
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Excepciones
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    
    # Redirigir todo a index.php
    RewriteRule ^(.*)$ index.php [L]
</IfModule>
EOF
```

---

## **FASE 4: Pruebas Finales**

### **4.1 Verificar Acceso Web**

```bash
curl -I https://analytee.com
# Esperado: HTTP/2 200
```

### **4.2 Acceder al Dashboard**

1. Abre: `https://analytee.com/dashboard/login.php`
2. Inicia sesión con: 
   - Usuario: `admin`
   - Contraseña: [la que configuraste]

### **4.3 Probar Funcionalidades**

- ✅ Blog: Crea un post de prueba
- ✅ FAQ: Verifica que aparece en la landing
- ✅ Página principal: `https://analytee.com`
- ✅ Formularios: Envía un mensaje de prueba

---

## **FASE 5: Mantenimiento y Monitoreo**

### **5.1 Revisar Logs**

```bash
# Logs de aplicación
tail -f /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/security.log

# Logs de PHP-FPM (en Plesk)
tail -f /var/log/plesk-php81-fpm/analytee.com.error.log
```

### **5.2 Copias de Seguridad**

En Plesk: **analytee.com** → **Copias de seguridad**
- Configurar backups automáticos cada 7 días
- Almacenamiento: FTP externo o servidor local

### **5.3 Monitoreo de Rendimiento**

En Plesk: **Herramientas y utilidades** → **Estadísticas de recursos**
- CPU: < 50%
- Memoria: < 70%
- Espacio disco: > 20% libre

---

## **Troubleshooting Común**

| Problema | Solución |
|----------|----------|
| **Error 500** | Revisa `php error.log` en dashboard/logs/ |
| **Base de datos no conecta** | Verifica credenciales en `.env` |
| **Permisos denegados** | `chmod 755 dashboard/logs/` |
| **SSL no funciona** | Regenera certificado Let's Encrypt en Plesk |
| **Email no se envía** | Configura SMTP en `.env` |
| **FAQs no aparecen** | Ejecuta `php dashboard/SETUP_DATABASE.php` nuevamente |

---

## **Cambios Posteriores**

Cuando actualices código:

```bash
cd /var/www/vhosts/analytee.com/httpdocs

# Opción 1: Git
git pull origin main

# Opción 2: SFTP
# Sube cambios vía SFTP

# Verifica permisos
chmod 755 dashboard/logs/
chown -R nobody:nobody .
```

---

## **Contacto y Soporte**

- **Documentación del proyecto**: Ver `README.md` en la raíz
- **Panel Plesk**: `https://ip-vps:8443`
- **SSH**: `ssh admin@analytee.com`
- **Base de datos**: Accesible desde phpMyAdmin en Plesk

---

**Fecha de creación**: 30 Nov 2025  
**Versión del proyecto**: Production-ready
