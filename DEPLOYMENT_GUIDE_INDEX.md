# 📚 Guía de Despliegue - Índice de Documentación

Documentación completa para desplegar **analytee.com** en Plesk. Comienza por aquí.

---

## **📋 Archivos Creados**

### **1. DEPLOYMENT_PLESK.md** ← **COMIENZA AQUÍ**
**Guía completa paso a paso (15 min lectura)**

Contenido:
- Requisitos previos
- Fase 1: Configuración en Plesk GUI
- Fase 2: Despliegue por SSH
- Fase 3: Configuración avanzada
- Fase 4: Pruebas finales
- Fase 5: Mantenimiento

**Cuándo leer:** Antes de empezar el despliegue

---

### **2. QUICK_DEPLOYMENT.sh**
**Script automatizado de referencia (bash)**

Contenido:
- Script que actualiza código desde git
- Configura permisos automáticamente
- Verifica base de datos
- Resumen de URLs finales

**Cuándo usar:**
```bash
ssh admin@analytee.com
cd /var/www/vhosts/analytee.com/httpdocs
bash QUICK_DEPLOYMENT.sh
```

---

### **3. DEPLOYMENT_CHECKLIST.md**
**Checklist de validación (15 min)**

Contenido:
- ✅ Antes del despliegue
- ✅ Configuración Plesk
- ✅ Archivos y permisos
- ✅ Base de datos
- ✅ Acceso web
- ✅ Características funcionales
- ✅ Rendimiento y seguridad

**Cuándo usar:** Después de completar DEPLOYMENT_PLESK.md

---

### **4. DEPLOYMENT_TROUBLESHOOTING.md**
**Soluciones a problemas comunes (30 min referencia)**

Secciones:
- Conectividad SSH/DNS
- PHP (versión, extensiones, errores 500)
- Base de datos (conexión, tablas, usuarios)
- Permisos (logs, uploads, archivos)
- SSL/TLS (certificados, mixed content)
- Redirección (.htaccess)
- Dashboard/Blog/FAQs
- SMTP/Correo
- Rendimiento
- Recuperación de desastres

**Cuándo usar:** Si algo no funciona ❌

---

### **5. VALIDATE_DEPLOYMENT.php**
**Validador interactivo en web**

Contenido:
- Verificación de PHP 8.2+
- Extensiones requeridas
- Archivos presentes
- Directorios escribibles
- Conexión a BD
- Tablas existentes
- Usuario admin
- Seguridad SSL/HTTPS

**Cuándo usar:**
1. Sube a raíz: `/var/www/vhosts/analytee.com/httpdocs/`
2. Accede: `https://analytee.com/VALIDATE_DEPLOYMENT.php`
3. Revisa estado verde/amarillo/rojo
4. **Elimina el archivo después** (botón en la interfaz)

---

## **🚀 Flujo de Despliegue Recomendado**

### **Paso 1: Preparación (5 min)**
```
LEE: DEPLOYMENT_PLESK.md - FASE 1 (GUI de Plesk)
```
- Crea sitio web en Plesk
- Crea base de datos
- Configura PHP 8.2
- Configura SSL

### **Paso 2: Despliegue (10 min)**
```
LEE: DEPLOYMENT_PLESK.md - FASE 2 (SSH)
EJECUTA: Comandos de configuración de .env, permisos
EJECUTA: php dashboard/SETUP_DATABASE.php
```

### **Paso 3: Configuración Avanzada (5 min)**
```
LEE: DEPLOYMENT_PLESK.md - FASES 3-4
CONFIGURA: Redirección HTTP→HTTPS, .htaccess
```

### **Paso 4: Validación (10 min)**
```
USA: VALIDATE_DEPLOYMENT.php
USA: DEPLOYMENT_CHECKLIST.md
```
- Verifica todos los items en verde
- Crea post de prueba en blog
- Crea FAQ de prueba

### **Paso 5: Resolución de Problemas (Según sea necesario)**
```
CONSULTA: DEPLOYMENT_TROUBLESHOOTING.md
EJECUTA: Soluciones específicas
```

### **Paso 6: Limpieza**
```
ELIMINA: VALIDATE_DEPLOYMENT.php
ARCHIVA: Documentación en lugar seguro
```

---

## **📝 Información Rápida de Referencia**

### **Credenciales (Guardadas seguras)**
```
Dominio:     analytee.com
BD:          analytee_db
Usuario BD:  analytee_user
Contraseña:  [guardada en .env del servidor]
```

### **Ubicaciones Importantes**
```
Raíz web:           /var/www/vhosts/analytee.com/httpdocs/
Configuración:      /var/www/vhosts/analytee.com/httpdocs/dashboard/.env
Logs app:           /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/
Logs PHP-FPM:       /var/log/plesk-php82-fpm/analytee.com.error.log
```

### **URLs de Acceso**
```
Landing:    https://analytee.com
Blog:       https://analytee.com/blog
Dashboard:  https://analytee.com/dashboard
Login:      https://analytee.com/dashboard/login.php
Panel Plesk: https://[IP]:8443
```

### **Comandos SSH Útiles**
```bash
# Ver logs en tiempo real
tail -f /var/www/vhosts/analytee.com/httpdocs/dashboard/logs/security.log

# Ver errores PHP
tail -f /var/log/plesk-php82-fpm/analytee.com.error.log

# Verificar tablas BD
mysql -u analytee_user -p analytee_db -e "SHOW TABLES;"

# Verificar usuario admin
mysql -u analytee_user -p analytee_db -e "SELECT username, role FROM users WHERE role='admin';"

# Resetear permisos
chown -R nobody:nobody /var/www/vhosts/analytee.com/
chmod -R 755 /var/www/vhosts/analytee.com/

# Re-ejecutar setup DB
php /var/www/vhosts/analytee.com/httpdocs/dashboard/SETUP_DATABASE.php
```

---

## **⚠️ Checklist de Seguridad**

- [ ] `.env` tiene permisos restrictivos (`644`)
- [ ] `VALIDATE_DEPLOYMENT.php` fue eliminado tras validación
- [ ] SSL/HTTPS activo y forzado
- [ ] Contraseña admin es fuerte (12+ caracteres)
- [ ] Backups automáticos configurados en Plesk
- [ ] No hay archivos de prueba (test_db.php, etc.) en producción
- [ ] Logs no contienen información sensible

---

## **📞 Contacto y Soporte**

| Tema | Contacto |
|------|----------|
| **Problemas Plesk** | support@plesk.com o tu proveedor VPS |
| **Base de Datos** | phpMyAdmin en panel Plesk |
| **PHP/Servidor** | SSH a `admin@analytee.com` |
| **Proyecto** | Ver README.md en raíz |
| **Emergencias** | Consulta DEPLOYMENT_TROUBLESHOOTING.md |

---

## **📊 Estado del Despliegue**

Usa este cuadro para registrar tu progreso:

```
Fecha:           _____________
Responsable:     _____________
IP del VPS:      _____________
Dominio:         analytee.com
PHP Version:     _____________
MySQL Version:   _____________

FASES COMPLETADAS:
☐ Fase 1: Preparación en Plesk
☐ Fase 2: Despliegue SSH
☐ Fase 3: Configuración avanzada
☐ Fase 4: Pruebas finales
☐ Fase 5: Validación

VALIDACIONES:
☐ Landing page carga
☐ Blog funciona
☐ Dashboard accesible
☐ FAQs visibles
☐ HTTPS funciona
☐ Logs normales (sin errores)

NOTAS:
_________________________________________________________________
_________________________________________________________________
```

---

## **📖 Documentación Adicional del Proyecto**

Estos archivos ya existían en el proyecto:

- **README.md** - Descripción general del proyecto
- **QUICK_START.md** - Inicio rápido local
- **IMPLEMENTATION_REPORT.md** - Cambios recientes
- **CAMBIOS_BLOG_PREVIEW_PUBLISH.md** - Features del blog

---

**Última actualización:** 30 de Noviembre de 2025  
**Versión:** 1.0  
**Estado:** Production-ready
