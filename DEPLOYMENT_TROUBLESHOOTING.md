# 🔧 Troubleshooting - Despliegue en Plesk

Soluciones a problemas comunes durante y después del despliegue.

---

## **Problemas de Conectividad**

### ❌ No puedo acceder al VPS por SSH
```bash
# Verificar puerto SSH (por defecto 22)
ssh -v admin@analytee.com
```
**Soluciones:**
- Plesk suele cambiar SSH a puerto 22, 2222, o similar
- En Plesk GUI: **Tools & Settings** → **SSH Access** (verifica puerto)
- Si no está habilitado: **Tools & Settings** → **SSH Access** → Habilitar
- Firewall: Asegúrate que el puerto SSH esté abierto

```bash
# Si el puerto no es 22:
ssh -p 2222 admin@analytee.com
```

### ❌ Error: `Permission denied (publickey)`
```bash
# Usar contraseña en lugar de clave
ssh -o PubkeyAuthentication=no admin@analytee.com
```
- En Plesk: Resetea la contraseña del usuario

### ❌ No puedo acceder a analytee.com
**Causas:**
1. DNS no propaga aún (espera 24h)
2. Dominio no apunta al VPS
3. Firewall bloquea

```bash
# Verificar DNS
nslookup analytee.com
dig analytee.com

# Verificar si servidor responde
ping analytee.com
curl -I https://analytee.com
```

---

## **Problemas de PHP**

### ❌ Error 500 - Internal Server Error
```bash
# Acceder por SSH
ssh admin@analytee.com
cd /var/www/vhosts/analytee.com/httpdocs

# Ver logs PHP-FPM
tail -100 /var/log/plesk-php82-fpm/analytee.com.error.log

# Ver logs de aplicación
tail -100 dashboard/logs/security.log
```

**Soluciones comunes:**
```php
// Error: Undefined variable
// → Revisa dashboard/.env existe y tiene DB_HOST, DB_NAME, etc.

// Error: Call to undefined function
// → Verifica que la extensión PHP está habilitada en Plesk

// Fatal error: Allowed memory exhausted
// → En Plesk: PHP Settings → Memory limit → aumentar a 512M
```

### ❌ Versión PHP incorrecta
```bash
# Verificar versión actual
php -v

# Debería ser 8.2+
# Si no:
# 1. En Plesk: analytee.com → PHP Settings
# 2. Cambia a PHP 8.2 o superior
# 3. Reinicia PHP-FPM
```

### ❌ Extensión PHP no cargada (pdo_mysql, json, etc.)
```bash
# Verificar extensiones
php -m | grep pdo

# Si no aparece pdo_mysql:
# 1. En Plesk: PHP Settings
# 2. Scroll a "Extensions"
# 3. Marca: pdo_mysql, json, mbstring, curl, openssl
# 4. Apply
```

---

## **Problemas de Base de Datos**

### ❌ Error: `SQLSTATE[HY000]: General error: 1030 Got error...`
```bash
# Verificar que BD existe
mysql -u analytee_user -p -e "USE analytee_db; SHOW TABLES;"
```

**Soluciones:**
1. **En Plesk:** Verifica que la BD fue creada
2. Ejecuta `php dashboard/SETUP_DATABASE.php` nuevamente
3. Reinicia MySQL: `systemctl restart mysql`

### ❌ Error: `Access denied for user 'analytee_user'@'localhost'`
```bash
# Verificar credenciales en .env
cat dashboard/.env | grep DB_

# Credenciales deben coincidir con lo que creaste en Plesk
```

**Soluciones:**
1. En Plesk: **Bases de datos** → Verifica usuario y contraseña
2. Resetea la contraseña si la olvidaste
3. Actualiza `dashboard/.env` con credenciales correctas

### ❌ Tables no existen
```bash
# Verificar tablas
mysql -u analytee_user -p analytee_db -e "SHOW TABLES;"

# Si está vacío, ejecutar setup
php dashboard/SETUP_DATABASE.php
```

### ❌ Conexión a BD rechazada desde PHP
```bash
# Crear archivo de prueba
cat > /var/www/vhosts/analytee.com/httpdocs/test_db.php << 'EOF'
<?php
$env = parse_ini_file('dashboard/.env');
$pdo = new PDO(
    "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']}",
    $env['DB_USER'],
    $env['DB_PASS']
);
echo "✓ Conexión OK";
?>
EOF

# Acceder a https://analytee.com/test_db.php
# Eliminar después:
rm test_db.php
```

---

## **Problemas de Permisos**

### ❌ Error: `Permission denied` al escribir logs
```bash
# Verificar permisos
ls -la /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/

# Deben ser: drwxr-xr-x (755) propiedad de nobody
# Corregir:
chmod 755 /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/
chown nobody:nobody /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/
```

### ❌ No puedo subir archivos al blog
```bash
# Verificar directorio uploads
ls -la /var/www/vhosts/analytee.com/httpdocs/dashboard/uploads/

# Si no existe:
mkdir -p /var/www/vhosts/analytee.com/httpdocs/dashboard/uploads/
chmod 755 /var/www/vhosts/analytee.com/httpdocs/dashboard/uploads/
chown nobody:nobody /var/www/vhosts/analytee.com/httpdocs/dashboard/uploads/
```

### ❌ `Warning: [function] expects parameter...`
```bash
# Problema: archivo .env no se puede leer
# Verificar propiedad:
chown nobody:nobody /var/www/vhosts/analytee.com/httpdocs/dashboard/.env
chmod 644 /var/www/vhosts/analytee.com/httpdocs/dashboard/.env
```

---

## **Problemas de SSL/TLS**

### ❌ `ERR_SSL_PROTOCOL_ERROR` o `NET::ERR_CERT_INVALID`
```bash
# Verificar certificado
openssl s_client -connect analytee.com:443 -showcerts
```

**Soluciones:**
1. En Plesk: analytee.com → **SSL/TLS Certificates**
2. Si Let's Encrypt falló: Regenerar o crear manual
3. Asegurate que tanto `analytee.com` como `www.analytee.com` estén cubiertos

### ❌ Mixed Content - Recursos inseguros
Si ves "Not Secure" aunque tengas SSL:

```bash
# Editar index.html - cambiar http:// a https://
cd /var/www/vhosts/analytee.com/httpdocs
grep -n "http://" index.html
nano index.html
# Busca: <script src="http://...
# Reemplaza con: <script src="https://...
```

---

## **Problemas de Redirección**

### ❌ Error 404 - Página no encontrada
```bash
# Verificar .htaccess
cat /var/www/vhosts/analytee.com/httpdocs/.htaccess

# Si no existe:
cat > /var/www/vhosts/analytee.com/httpdocs/.htaccess << 'EOF'
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php [L]
</IfModule>
EOF

# Si existe pero no funciona, verificar que mod_rewrite está habilitado
a2enmod rewrite
systemctl restart apache2
```

### ❌ Redirección HTTP → HTTPS no funciona
1. En Plesk: analytee.com → **Hosting Settings**
2. Busca: **Redirection**
3. Configurar:
   - Origen: `http://analytee.com`
   - Destino: `https://analytee.com`
   - Código: 301

---

## **Problemas de Dashboard/Blog**

### ❌ FAQs no aparecen en landing page
```bash
# Verificar que tabla faqs existe
mysql -u analytee_user -p analytee_db -e "SELECT * FROM faqs LIMIT 1;"

# Si está vacía, insertar un FAQ de prueba
mysql -u analytee_user -p analytee_db -e "
  INSERT INTO faqs (question, answer, status, order_num) 
  VALUES ('¿Qué es Analytee?', 'Analytee es un dashboard...', 'published', 1);
"

# Recargar landing
curl https://analytee.com/faq_feed.php | jq .
```

### ❌ Blog no muestra posts
```bash
# Verificar tabla posts
mysql -u analytee_user -p analytee_db -e "SELECT id, title, status FROM posts LIMIT 5;"

# Si faltan posts:
# 1. Ir a https://analytee.com/dashboard/blog
# 2. Crear un nuevo post
# 3. Marcar como "Publicado"
# 4. Guardar/Publicar
```

### ❌ Login no funciona
```bash
# Verificar usuario admin
mysql -u analytee_user -p analytee_db -e "SELECT id, username, role FROM users;"

# Si no hay usuario admin:
php dashboard/SETUP_ADMIN_USER.php
```

### ❌ `Warning: session_start()...`
```bash
# Problema: sesión no se puede iniciar
# Verificar directorio temporal
php -i | grep "session.save_path"

# Crear directorio si no existe
mkdir -p /tmp/php_sessions
chmod 1777 /tmp/php_sessions
```

---

## **Problemas de Correo/SMTP**

### ❌ Los formularios no envían correos
```bash
# Verificar configuración SMTP en .env
cat dashboard/.env | grep SMTP

# Si está vacío, el correo probablemente no está configurado
# Soluciones:
# 1. Configura un proveedor SMTP (Gmail, SendGrid, etc.)
# 2. O desactiva emails hasta que tengas SMTP
```

### ❌ `Failed to connect to SMTP server`
```bash
# Verificar credenciales SMTP
# Host, Puerto, Usuario, Contraseña deben ser correctos

# Prueba conexión:
telnet smtp.gmail.com 587
# O: openssl s_client -connect smtp.gmail.com:587 -starttls smtp
```

---

## **Problemas de Rendimiento**

### ❌ Sitio muy lento
```bash
# Verificar uso de CPU/memoria
top -b -n 1 | head -20

# Ver procesos PHP pesados
ps aux | grep php

# Ver logs de queries lentas (si MySQL log está habilitado)
tail -50 /var/log/mysql/slow.log
```

**Optimizaciones:**
1. En Plesk: **Performance** → Caché, compresión gzip
2. Limitar uploads a 50MB en lugar de infinito
3. Aumentar timeout PHP a 60s si es necesario

### ❌ Espacio disco lleno
```bash
# Ver uso disco
df -h

# Encontrar archivos grandes
du -sh /var/www/vhosts/analytee.com/*

# Limpiar logs viejos
find /var/www/vhosts/analytee.com/httpdocs/dashboard/logs -name "*.log" -mtime +30 -delete
```

---

## **Recuperación de Desastres**

### 🆘 Restablecimiento rápido
```bash
# 1. Respaldar estado actual
tar -czf /tmp/analytee-backup.tar.gz /var/www/vhosts/analytee.com/

# 2. Re-ejecutar setup
php /var/www/vhosts/analytee.com/httpdocs/dashboard/SETUP_DATABASE.php

# 3. Resetear permisos
chown -R nobody:nobody /var/www/vhosts/analytee.com/
find /var/www/vhosts/analytee.com -type f -exec chmod 644 {} \;
find /var/www/vhosts/analytee.com -type d -exec chmod 755 {} \;
```

### 🆘 Restaurar desde backup
```bash
# En Plesk: analytee.com → Copias de seguridad
# Seleccionar backup → Restaurar

# O manualmente:
cd /tmp
wget [url-del-backup]
cd /var/www/vhosts
tar -xzf /tmp/analytee-backup.tar.gz
chown -R nobody:nobody analytee.com/
```

---

## **Cuando todo falla**

1. **Revisar logs:**
   ```bash
   tail -100 /var/log/plesk-php82-fpm/analytee.com.error.log
   tail -100 /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/security.log
   ```

2. **Reiniciar servicios:**
   ```bash
   systemctl restart php-fpm
   systemctl restart mysql
   systemctl restart apache2
   ```

3. **Verificar que no haya cambios recientes que rompieron algo:**
   ```bash
   cd /var/www/vhosts/analytee.com/httpdocs
   git status  # Si usas git
   git log --oneline -5  # Ver cambios recientes
   ```

4. **Contactar soporte:**
   - Plesk Support: support@plesk.com
   - Tu proveedor VPS
   - Incluye: logs, versiones, pasos reproducidos

---

**Última actualización**: 30 Nov 2025
