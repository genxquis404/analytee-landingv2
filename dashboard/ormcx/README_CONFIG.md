# Módulo ORM+CX - Configuración y Gestión

## Overview

Este módulo proporciona una interfaz completa para configurar y gestionar los parámetros del sistema de análisis de reputación online (ORM) y experiencia de cliente (CX), incluyendo un avanzado sistema de gestión de prompts para análisis con IA.

## Archivos del Módulo

### Archivos Principales
- `index.php` - Dashboard principal del módulo ORM+CX
- `config.php` - Página de configuración del sistema
- `save_config.php` - Procesamiento y guardado de configuración
- `test_config.php` - Pruebas del sistema de configuración
- `prompt.php` - Gestión del prompt maestro para análisis con IA
- `save_prompt.php` - Procesamiento y guardado del prompt maestro
- `test_prompt.php` - Pruebas del sistema de gestión de prompts

### Archivos de Datos
- `data/settings.json` - Almacenamiento de configuración del sistema
- `data/prompt.json` - Almacenamiento del prompt maestro para análisis

## Funcionalidades

### 1. Dashboard Principal (`index.php`)
- Visualización de métricas de análisis ORM+CX
- Interfaz para subir archivos de reseñas
- Gráficos interactivos de análisis de sentimiento
- Recomendaciones generadas por IA
- Exportación de reportes en múltiples formatos

### 2. Sistema de Configuración (`config.php`)
- Configuración de parámetros del sistema
- Gestión de APIs y servicios externos
- Personalización de análisis
- Validación de configuración en tiempo real

### 3. Sistema de Gestión de Prompt (`prompt.php`)
- **Editor Avanzado**: Textarea grande con sintaxis highlighting para prompts largos
- **Contadores en Tiempo Real**: Caracteres, palabras y líneas
- **Plantillas Predefinidas**: 
  - Análisis Básico
  - Análisis de Sentimiento
  - Análisis Detallado
  - Análisis Competitivo
- **Vista Previa**: Visualización formateada del prompt antes de guardar
- **Validación CSRF**: Protección completa contra ataques
- **Estadísticas**: Información detallada del prompt y métricas de uso
- **Consejos Integrados**: Guías para crear prompts efectivos

## Características de Seguridad

El módulo implementa medidas de seguridad robustas:
- Autenticación requerida via `auth.php`
- Protección CSRF en todos los formularios
- Validación y sanitización completa de entradas
- Logging detallado de eventos de seguridad
- Headers de seguridad configurados
- Límites de tamaño para prompts (50,000 caracteres)
- Verificación de métodos HTTP

## Flujo de Trabajo

1. **Configuración Inicial**:
   - Acceder al dashboard principal: `/dashboard/ormcx/`
   - Configurar parámetros del sistema en "Configuración"
   - Establecer APIs y servicios externos

2. **Gestión de Prompt**:
   - Acceder a "Prompt" en el submenú
   - Seleccionar una plantilla predefinida o crear uno personalizado
   - Utilizar el editor con contadores en tiempo real
   - Previsualizar el prompt antes de guardar
   - Guardar con protección CSRF

3. **Análisis**:
   - Subir archivos de reseñas (CSV, TXT)
   - El sistema utiliza el prompt maestro para análisis con IA
   - Visualizar resultados en el dashboard
   - Exportar reportes en múltiples formatos

## Estructura de Datos

### settings.json
```json
{
    "google_places_api": "AIzaSy...",
    "google_business_api": "AIzaSy...",
    "openai_api": "sk-...",
    "updated_at": "2024-01-01 12:00:00",
    "updated_by": "admin"
}
```

### prompt.json
```json
{
    "prompt": "Analiza las siguientes reseñas de clientes y proporciona un análisis completo de ORM+CX que incluya:\n\n1. MÉTRICAS CUANTITATIVAS:\n   - Calificación promedio y distribución de estrellas\n   - Volumen total de reseñas analizadas\n   - Tendencias temporales de calificaciones\n   - Porcentajes de sentimiento (positivo, neutral, negativo)\n\n2. ANÁLISIS CUALITATIVO:\n   - Temas y palabras clave más mencionados\n   - Puntos fuertes destacados por los clientes\n   - Áreas de mejora identificadas\n   - Patrones en los comentarios\n\n3. INSIGHTS DE CLIENTE:\n   - Perfil del cliente tipo\n   - Factores que impulsan la satisfacción\n   - Causas de insatisfacción\n   - Expectativas vs. realidad\n\n4. RECOMENDACIONES ESTRATÉGICAS:\n   - Acciones inmediatas para mejorar experiencia\n   - Iniciativas de mediano plazo\n   - Estrategias de gestión de reputación\n   - Oportunidades de crecimiento\n\nPresenta los resultados en formato estructurado con métricas claras, gráficos descriptivos y recomendaciones accionables.",
    "updated_at": "2024-11-25 21:53:00",
    "updated_by": "system"
}
```

## Plantillas de Prompt Disponibles

### 1. Análisis Básico
- Resumen ejecutivo con métricas principales
- Temas más mencionados
- Sentimiento general
- Puntos fuertes y áreas de mejora
- Recomendaciones clave

### 2. Análisis de Sentimiento
- Identificación de emociones principales
- Patrones emocionales por tipo de comentario
- Intensidad de sentimientos
- Insights psicológicos
- Recomendaciones para gestión emocional

### 3. Análisis Detallado
- Análisis cuantitativo completo
- Análisis cualitativo profundo
- Análisis competitivo implícito
- Análisis predictivo
- Recomendaciones estratégicas por plazo

### 4. Análisis Competitivo
- Posicionamiento competitivo
- Análisis de mercado
- Inteligencia competitiva
- Recomendaciones estratégicas competitivas

## Sistema de Pruebas

### Pruebas de Configuración (`test_config.php`)
- Verificación de lectura/escritura de settings
- Validación de estructura JSON
- Comprobación de permisos del sistema
- Información detallada del entorno

### Pruebas de Prompt (`test_prompt.php`)
- Verificación de lectura/escritura de prompts
- Análisis de métricas del prompt actual
- Validación de plantillas predefinidas
- Comprobación de funcionalidades del editor

## Dependencias Técnicas

- **Backend**: PHP 8.0+
- **Extensiones**: JSON, file system
- **Frontend**: Tailwind CSS, Font Awesome 6.4.0
- **Gráficos**: Plotly.js 3.1.1
- **Fuentes**: Google Fonts (Inter)
- **Seguridad**: Sistema de seguridad propio del dashboard

## Mejoras Implementadas

### Interfaz de Usuario
- Diseño responsive y consistente con el dashboard principal
- Editor de texto profesional con contadores en tiempo real
- Sistema de plantillas interactivas
- Vista previa formateada del prompt
- Estadísticas detalladas y consejos integrados

### Funcionalidades
- Gestión completa del ciclo de vida del prompt
- Validación CSRF robusta
- Logging completo de eventos
- Sistema de plantillas extensible
- Métricas y análisis en tiempo real

### Seguridad
- Protección contra ataques CSRF
- Validación completa de entradas
- Límites de tamaño y estructura
- Logging de eventos de seguridad
- Verificación de métodos HTTP

## Notas de Implementación

- El módulo sigue estrictamente la estructura de seguridad del dashboard principal
- Todos los archivos de datos se almacenan en formato JSON con bloqueo de archivo
- Se implementa logging completo de eventos para auditoría
- La interfaz es totalmente responsive y accesible
- Se incluyen validaciones tanto cliente como servidor
- El sistema de prompts es extensible y permite futuras plantillas personalizadas

## Configuración de APIs

### Google Places API Key (Requerido)
- **Propósito**: Obtener información de lugares y reseñas de Google Maps
- **Formato**: Alfanumérico
- **Validación**: Requerido, formato alfanumérico
- **Obtención**: [Google Cloud Console](https://console.cloud.google.com/)

### Google Business Info API Key (Opcional)
- **Propósito**: Información adicional de Google Business Profile
- **Formato**: Alfanumérico
- **Validación**: Opcional, formato alfanumérico
- **Obtención**: [Google Cloud Console](https://console.cloud.google.com/)

### OpenAI API Key (Requerido)
- **Propósito**: Análisis de sentimiento y generación de insights
- **Formato**: Debe comenzar con "sk-"
- **Validación**: Requerido, formato específico
- **Obtención**: [OpenAI Platform](https://platform.openai.com/api-keys)

## Validaciones

### Google Places API
- Campo requerido
- Formato alfanumérico
- Longitud mínima: 10 caracteres

### Google Business API
- Campo opcional
- Formato alfanumérico (si se proporciona)
- Longitud mínima: 10 caracteres (si se proporciona)

### OpenAI API
- Campo requerido
- Debe comenzar con "sk-"
- Longitud mínima: 20 caracteres

### Prompt
- Campo opcional (puede estar vacío)
- Longitud máxima: 50,000 caracteres
- Formato: texto libre con saltos de línea

## Eventos de Seguridad Registrados

### Configuración
- `CONFIG_UPDATED` - Configuración actualizada exitosamente
- `CONFIG_VALIDATION_ERROR` - Error de validación
- `CONFIG_SYSTEM_ERROR` - Error del sistema
- `CONFIG_UNEXPECTED_ERROR` - Error inesperado
- `CSRF_INVALID` - Token CSRF inválido

### Prompt
- `PROMPT_UPDATED` - Prompt maestro actualizado exitosamente
- `PROMPT_VALIDATION_ERROR` - Error de validación de prompt
- `PROMPT_SYSTEM_ERROR` - Error del sistema de prompt
- `CSRF_TOKEN_INVALID` - Token CSRF inválido en save_prompt.php
- `INVALID_INPUT` - Entrada inválida en save_prompt.php
- `FILE_WRITE_FAILED` - No se pudo guardar el archivo de prompt
- `DIRECTORY_CREATE_FAILED` - No se pudo crear el directorio de datos

## Integración

### Dependencias del Sistema
- `../auth.php` - Sistema de autenticación
- `../security.php` - Funciones de seguridad
- `../security-config.php` - Configuración de seguridad

### Extensiones de Tailwind CSS
```javascript
colors: {
    primary: '#2563eb',
    secondary: '#1e40af',
    accent: '#3b82f6',
}
```

## Mantenimiento

### Backups Automáticos
- Creación automática de backups al guardar configuración
- Versionado de prompts para recuperación
- Limpieza periódica de archivos temporales

### Monitoreo
- Logging completo de eventos para auditoría
- Métricas de uso del sistema
- Alertas de errores críticos

### Actualizaciones
- Sistema extensible para nuevas plantillas
- Actualizaciones de seguridad automáticas
- Compatibilidad con versiones futuras