# ✅ Checklist de Despliegue - analytee.com

Usa esta checklist para verificar que todo funciona correctamente después del despliegue.

---

## **ANTES del Despliegue**

- [ ] Dominio `analytee.com` apunta al IP del VPS
- [ ] Acceso SSH disponible
- [ ] PHP 8.2+ verificado: `php -v`
- [ ] MySQL/MariaDB accesible
- [ ] Hiciste backup local de la configuración actual

---

## **CONFIGURACIÓN EN PLESK**

- [ ] Sitio web creado en Plesk
- [ ] Base de datos creada (`analytee_db`)
- [ ] Usuario de BD creado (`analytee_user`) con contraseña fuerte
- [ ] PHP 8.2 FPM habilitado
- [ ] Extensiones habilitadas: `pdo_mysql`, `json`, `mbstring`, `curl`
- [ ] Memoria PHP ≥ 256M
- [ ] SSL/TLS con Let's Encrypt activo
- [ ] Redirección HTTP → HTTPS configurada

---

## **ARCHIVOS Y PERMISOS**

```bash
cd /var/www/vhosts/analytee.com/httpdocs
```

- [ ] `dashboard/.env` existe y contiene credenciales correctas
- [ ] `dashboard/logs/` es escribible: `ls -la dashboard/logs/`
- [ ] `dashboard/uploads/` es escribible
- [ ] `.htaccess` presente en raíz
- [ ] Permisos correctos: archivos `644`, directorios `755`
- [ ] Propietario es `nobody:nobody`

---

## **BASE DE DATOS**

```bash
ssh admin@analytee.com
cd /var/www/vhosts/analytee.com/httpdocs
php dashboard/SETUP_DATABASE.php
```

**Salida esperada:**
```
✓ Tabla 'users' creada/verificada
✓ Tabla 'posts' creada/verificada
✓ Tabla 'faqs' creada/verificada
✓ Tabla 'categories' creada/verificada
✓ Tabla 'tags' creada/verificada
Base de datos inicializada exitosamente
```

- [ ] Script ejecutado sin errores
- [ ] Tablas creadas correctamente
- [ ] Usuario admin disponible

---

## **USUARIO ADMIN**

```bash
php dashboard/SETUP_ADMIN_USER.php
```

O acceder a la BD directamente:
```sql
SELECT * FROM users WHERE role='admin';
```

- [ ] Usuario admin existe
- [ ] Contraseña es fuerte (12+ caracteres)
- [ ] Email es válido

---

## **ACCESO WEB**

### Landing Page
```bash
curl -I https://analytee.com
```
- [ ] Código HTTP 200
- [ ] HTTPS (certificado válido)
- [ ] Home page carga correctamente

### Blog
```
https://analytee.com/dashboard/blog
```
- [ ] Requiere login
- [ ] Puedes crear un post de prueba
- [ ] Puedes editar/eliminar posts

### FAQs
```
https://analytee.com/dashboard/faq
```
- [ ] Puedes crear preguntas frecuentes
- [ ] Aparecen en la landing page (`/index.html`)

### Dashboard
```
https://analytee.com/dashboard
```
- [ ] Login funciona con admin/contraseña
- [ ] Panel muestra datos
- [ ] Todos los módulos accesibles

---

## **CARACTERÍSTICAS FUNCIONALES**

- [ ] Landing page responsive en mobile/tablet/desktop
- [ ] Blog muestra posts publicados
- [ ] FAQs se despliegan con acordeón
- [ ] Links internos funcionan (sin errores 404)
- [ ] Imágenes cargan correctamente
- [ ] Formularios de contacto envían (si SMTP está configurado)

---

## **RENDIMIENTO Y SEGURIDAD**

```bash
# Verificar uso de recursos
top -b -n 1 | head -20

# Verificar espacio disco
df -h /var/www/vhosts/analytee.com/

# Verificar errores PHP
tail -50 /var/log/plesk-php82-fpm/analytee.com.error.log
```

- [ ] CPU < 50%
- [ ] Memoria < 70%
- [ ] Espacio disco > 20% libre
- [ ] No hay errores PHP críticos
- [ ] Logs de seguridad sin alertas

---

## **LOGS Y MONITOREO**

```bash
# Ver logs de aplicación
tail -f /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/security.log

# Filtrar errores
grep -i "error\|failed" /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/*.log
```

- [ ] No hay errores de conexión a BD
- [ ] No hay excepciones sin manejar
- [ ] Logs rotan correctamente (no crecen indefinidamente)

---

## **BACKUP Y RECUPERACIÓN**

En Plesk: **analytee.com** → **Copias de seguridad**

- [ ] Backup automático configurado (diario o semanal)
- [ ] Último backup completado exitosamente
- [ ] Destino de backup verificado (FTP externo o local)

---

## **POST-DESPLIEGUE**

### Si todo funciona:
- [ ] Documenta los detalles de acceso en un lugar seguro
- [ ] Comunica a usuarios que el sitio está activo
- [ ] Activa monitoreo (uptime, backups automáticos)

### Si hay problemas:

| Error | Solución |
|-------|----------|
| **Error 500** | Revisa `dashboard/logs/security.log` |
| **Error 403 (Forbidden)** | Verifica permisos: `chmod 755 dashboard/logs/` |
| **Error 404** | Revisa `.htaccess` en raíz |
| **Conectar BD rechazada** | Verifica `.env` y usuario en Plesk |
| **FAQs no aparecen** | Ejecuta `php dashboard/SETUP_DATABASE.php` |
| **Imágenes no cargan** | Verifica ruta: `/var/www/vhosts/analytee.com/httpdocs/images/` |

---

## **OPTIMIZACIONES (Opcional)**

```bash
# Habilitar caché
# Editar .htaccess para agregar:
# <IfModule mod_expires.c>
#   ExpiresByType text/html "access plus 1 day"
#   ExpiresByType image/jpeg "access plus 30 days"
# </IfModule>

# Habilitar compresión gzip en Plesk
# Performance → Apache modules: Habilitar mod_deflate
```

- [ ] Caché HTTP habilitado
- [ ] Compresión gzip activa
- [ ] CDN configurado (opcional)

---

## **Contacto**

- 📧 Email: contacto@analytee.com
- 📱 Soporte Plesk: https://plesk.com/support
- 🔧 Repo: https://github.com/[tu-usuario]/analytee-landingv2

---

**Checklist completado**: _________  
**Fecha**: _________  
**Responsable**: _________  
**Notas**: ________________________________________

