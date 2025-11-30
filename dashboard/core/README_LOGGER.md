# Sistema de Logs Global

## Ubicación
- Logger: `/dashboard/core/logger.php`
- Logs: `/dashboard/logs/app.log`

## Uso

```php
// En cualquier archivo PHP del dashboard, después de bootstrap.php:
Logger::info('Mensaje informativo', ['clave' => 'valor']);
Logger::error('Mensaje de error', ['error' => $e->getMessage()]);
Logger::debug('Mensaje de depuración', ['variable' => $value]);
Logger::warning('Mensaje de advertencia', ['dato' => 'valor']);
```

## Formato de Logs
```
[YYYY-MM-DD HH:MM:SS] [NIVEL] [archivo:línea] mensaje | {"contexto":"json"}
```

## Carpetas Requeridas
```
/dashboard/logs/          (debe existir y ser escribible)
/dashboard/core/          (contiene logger.php)
/dashboard/blog/uploads/  (para imágenes destacadas)
```

## Integración en Archivos
- bootstrap.php: Carga del logger e inicio
- db.php: Conexión a MySQL
- blog/create.php: Carga de categorías/tags
- blog/edit.php: Carga de posts
- blog/store.php: Inserción de posts
- blog/update.php: Actualización de posts
- blog/delete.php: Eliminación de posts

## Niveles de Log
- INFO: Eventos normales (inicio, éxito)
- ERROR: Errores y excepciones
- DEBUG: Detalles internos
- WARNING: Advertencias
