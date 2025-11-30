# Cambios Realizados - Módulo Blog + Sistema de Logs

## Archivos Nuevos Creados

### 1. `/dashboard/core/logger.php`
- Sistema de logs global con 4 niveles: INFO, ERROR, DEBUG, WARNING
- Escritura en `/dashboard/logs/app.log`
- Métodos: `Logger::info()`, `Logger::error()`, `Logger::debug()`, `Logger::warning()`
- Cada log incluye timestamp, archivo, línea y contexto JSON

### 2. `/dashboard/core/init.php`
- Inicialización de directorios requeridos
- Crea `/dashboard/logs/` si no existe
- Crea `/dashboard/blog/uploads/` si no existe
- Ejecutado al inicio de bootstrap.php

### 3. `/dashboard/core/README_LOGGER.md`
- Documentación del sistema de logs

### 4. `/dashboard/blog/sql/validate_and_fix.sql`
- Script SQL para validar y ajustar estructura de tablas
- Garantiza campos NULLABLE correctos

## Archivos Modificados

### 1. `/dashboard/bootstrap.php`
**Cambios:**
- Corrección del warning "Undefined array key APP_ENV"
- Agregado: carga de `core/init.php` para crear directorios
- Agregado: carga de `core/logger.php`
- Logger::info() al inicio

### 2. `/dashboard/db.php`
**Cambios:**
- Agregado: carga segura de logger.php
- Logger::info() en conexión exitosa
- Logger::error() en caso de error de conexión

### 3. `/dashboard/blog/create.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::info() al cargar
- Logger::debug() para categorías cargadas
- Logger::error() en excepciones

### 4. `/dashboard/blog/edit.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::info() y Logger::debug() para carga de post, categorías, tags
- Logger::warning() para post no encontrado
- Logger::error() en excepciones

### 5. `/dashboard/blog/store.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::info() para POST recibido
- Logger::debug() para datos sanitizados
- Logger::warning() para validaciones fallidas
- Logger::info() para slug generado
- Logger::debug() para INSERT preparado
- Logger::info() para INSERT exitoso
- Logger::debug() para procesamiento de tags
- Logger::error() y Logger::warning() para excepciones

### 6. `/dashboard/blog/update.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Corregido: strip_tags innecesarios (content y excerpt ahora sin strip_tags destructivo)
- Agregado: mb_convert_encoding para content
- Logger::info() para POST recibido
- Logger::debug() para datos recibidos
- Logger::warning() para validaciones fallidas
- Logger::debug() para UPDATE preparado
- Logger::info() para UPDATE exitoso
- Logger::error() para excepciones

### 7. `/dashboard/blog/index.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::info() con parámetros de búsqueda
- Logger::debug() para búsqueda y filtros
- Logger::info() para posts listados
- Logger::error() en excepciones

### 8. `/dashboard/blog/delete.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::warning() para ID inválido
- Logger::info() para eliminación iniciada
- Logger::debug() para eliminación de tags y posts
- Logger::error() en excepciones

### 9. `/dashboard/blog/view.php`
**Cambios:**
- Agregado: require_once bootstrap.php
- Logger::warning() para ID no especificado
- Logger::info() para post siendo visto
- Logger::debug() para post cargado
- Logger::error() para excepciones

## Correcciones de Errores

### 1. Error 500 en POST /dashboard/blog/store.php
**Causa:** Múltiples posibles causas identificadas y corregidas:
- Validación incorrecta de campos
- Sanitización destructiva (strip_tags innecesarios)
- Slug duplicado no manejado
- Falta de manejo de tags correctamente
- Content truncado o no guardado

**Solución:**
- Manejo robusto de INSERT con validaciones claras
- Conservación de HTML en content
- Slug único garantizado
- Tags procesados correctamente
- Logging detallado de cada paso

### 2. Warning "Undefined array key APP_ENV"
**Causa:** Acceso directo a $_ENV sin verificar existencia
**Solución:** `$app_env = getenv('APP_ENV') ?: ($_ENV['APP_ENV'] ?? 'development');`

### 3. Inconsistencia en sanitización
**Antes:** update.php usaba strip_tags en content (destruye HTML)
**Después:** content se preserva como HTML, excerpt se trata como texto

### 4. Directorios faltantes
**Solución:** core/init.php crea automáticamente /logs/ y /uploads/

## Base de Datos

### Estructura de Tablas Validada
```sql
posts:
- id (INT PRIMARY KEY AUTO_INCREMENT)
- title (VARCHAR 255 NOT NULL)
- slug (VARCHAR 255 NOT NULL UNIQUE)
- excerpt (TEXT NULL)
- content (LONGTEXT)
- image (VARCHAR 255 NULL)
- status (ENUM 'draft','published' DEFAULT 'draft')
- category_id (INT NULL)
- created_at (DATETIME DEFAULT CURRENT_TIMESTAMP)
- updated_at (DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE)

tags:
- id (INT PRIMARY KEY AUTO_INCREMENT)
- name (VARCHAR 255 NOT NULL)
- slug (VARCHAR 255 NOT NULL UNIQUE)

categories:
- id (INT PRIMARY KEY AUTO_INCREMENT)
- name (VARCHAR 255 NOT NULL)
- slug (VARCHAR 255 NOT NULL UNIQUE)
- created_at (DATETIME DEFAULT CURRENT_TIMESTAMP)

posts_tags:
- post_id (INT NOT NULL)
- tag_id (INT NOT NULL)
- PRIMARY KEY (post_id, tag_id)
```

## Testing Manual

### 1. Crear Post
1. Ir a `/dashboard/blog/create.php`
2. Llenar: título, excerpt, contenido (con HTML)
3. Seleccionar categoría y tags
4. Subir imagen (opcional)
5. Guardar/Publicar
6. Verificar logs en `/dashboard/logs/app.log`

### 2. Editar Post
1. Ir a `/dashboard/blog/index.php`
2. Seleccionar post
3. Modificar campos
4. Actualizar
5. Verificar logs

### 3. Ver Logs
```bash
tail -f /dashboard/logs/app.log
```

Formato esperado:
```
[2025-11-29 14:00:00] [INFO] [store.php:92] POST recibido en store.php | {"keys":["title","excerpt","content",...]}
[2025-11-29 14:00:01] [DEBUG] [store.php:103] Datos sanitizados | {"title_len":45,"description_len":120,...}
[2025-11-29 14:00:02] [INFO] [store.php:177] INSERT posts exitoso | {}
```

## Integración Confirmada en Archivos

✅ bootstrap.php - Logger cargado y logger::info() inicializado
✅ db.php - Logs de conexión MySQL
✅ blog/create.php - Logs de carga de categorías/tags
✅ blog/edit.php - Logs de carga de post
✅ blog/store.php - Logs completos de creación
✅ blog/update.php - Logs completos de actualización
✅ blog/index.php - Logs de listado
✅ blog/delete.php - Logs de eliminación
✅ blog/view.php - Logs de visualización

## Próximos Pasos (Opcional)

1. Implementar rotación de logs (por tamaño o fecha)
2. Agregar logs en FAQs, categorías, tags
3. Dashboard de logs en admin
4. Alertas por errores críticos
5. Análisis de rendimiento por logs
