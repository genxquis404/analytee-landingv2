<?php
/**
 * Lector nativo de variables de entorno .env
 * Compatible con PHP 8.2+
 * 
 * Funcionalidades:
 * - Abre el archivo .env
 * - Lee línea por línea
 * - Ignora líneas vacías y comentarios
 * - Establece valores en $_ENV['VARIABLE']
 * - Compatible con PHP 8.2
 */

/**
 * Carga el archivo .env y establece las variables de entorno
 * @param string $filePath Ruta al archivo .env
 * @return bool True si se cargó correctamente, false si hubo error
 */
function loadEnvFile(string $filePath = ''): bool
{
    // Si no se proporciona ruta, usar ubicación por defecto (raíz del proyecto)
    if (empty($filePath)) {
        $filePath = dirname(__DIR__) . '/.env';
    }
    
    // Verificar si existe el archivo
    if (!file_exists($filePath)) {
        error_log("env-loader: Archivo .env no encontrado en: {$filePath}");
        return false;
    }
    
    // Verificar si es legible
    if (!is_readable($filePath)) {
        error_log("env-loader: Archivo .env no es legible: {$filePath}");
        return false;
    }
    
    // Leer el archivo línea por línea
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($lines === false) {
        error_log("env-loader: Error al leer el archivo .env: {$filePath}");
        return false;
    }
    
    foreach ($lines as $lineNumber => $line) {
        // Ignorar comentarios (líneas que comienzan con #)
        if (str_starts_with(trim($line), '#')) {
            continue;
        }
        
        // Procesar líneas con formato VARIABLE=valor
        if (str_contains($line, '=')) {
            [$variableName, $variableValue] = explode('=', $line, 2);
            $variableName = trim($variableName);
            $variableValue = trim($variableValue);
            
            // Validar que el nombre de la variable no esté vacío
            if (empty($variableName)) {
                $lineNum = $lineNumber + 1;
                error_log("env-loader: Línea {$lineNum}: Nombre de variable vacío");
                continue;
            }
            
            // Eliminar comillas simples o dobles si existen
            $variableValue = removeQuotes($variableValue);
            
            // Establecer la variable en $_ENV, $_SERVER y putenv()
            $_ENV[$variableName] = $variableValue;
            $_SERVER[$variableName] = $variableValue;
            putenv("{$variableName}={$variableValue}");
        } else {
            $lineNum = $lineNumber + 1;
            error_log("env-loader: Línea {$lineNum}: Formato inválido - '{$line}'");
        }
    }
    
    return true;
}

/**
 * Elimina comillas simples o dobles de un valor
 * @param string $value Valor con posibles comillas
 * @return string Valor sin comillas
 */
function removeQuotes(string $value): string
{
    // Verificar si el valor tiene comillas al inicio y al final
    $length = strlen($value);
    
    if ($length >= 2) {
        $firstChar = $value[0];
        $lastChar = $value[$length - 1];
        
        // Comillas dobles
        if ($firstChar === '"' && $lastChar === '"') {
            return substr($value, 1, -1);
        }
        
        // Comillas simples
        if ($firstChar === "'" && $lastChar === "'") {
            return substr($value, 1, -1);
        }
    }
    
    return $value;
}

/**
 * Obtiene una variable de entorno con valor por defecto
 * @param string $key Nombre de la variable
 * @param mixed $default Valor por defecto si no existe
 * @return mixed Valor de la variable o el default
 */
function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? $default;
}

/**
 * Verifica si existe una variable de entorno
 * @param string $key Nombre de la variable
 * @return bool True si existe, false si no
 */
function envHas(string $key): bool
{
    return array_key_exists($key, $_ENV);
}

// Cargar automáticamente el archivo .env al incluir este archivo
// Busca en la raíz del proyecto por defecto
loadEnvFile(dirname(__DIR__) . '/.env');

?>