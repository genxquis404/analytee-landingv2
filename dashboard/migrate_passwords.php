<?php
/**
 * Script de migración de contraseñas a bcrypt
 * Convierte contraseñas en texto plano a hashes seguros
 * 
 * Uso:
 * 1. Ejecutar este script desde CLI: php migrate_passwords.php
 * 2. Seguir las instrucciones para generar el hash
 * 3. Actualizar el archivo .env con el nuevo hash
 */

require_once __DIR__ . '/env-loader.php';
require_once __DIR__ . '/security.php';

// Verificar que se ejecute desde CLI
if (php_sapi_name() !== 'cli') {
    die("Este script solo puede ejecutarse desde la línea de comandos.\n");
}

echo "=== Script de Migración de Contraseñas ===\n\n";

// Verificar si ya existe un hash
if (isset($_ENV['ADMIN_PASS_HASH']) && !empty($_ENV['ADMIN_PASS_HASH'])) {
    echo "⚠️  ADVERTENCIA: Ya existe un hash de contraseña en el archivo .env\n";
    echo "   Hash actual: " . substr($_ENV['ADMIN_PASS_HASH'], 0, 20) . "...\n\n";
    
    $continue = readline("¿Deseas generar un nuevo hash? (s/N): ");
    if (strtolower($continue) !== 's') {
        echo "Operación cancelada.\n";
        exit(0);
    }
}

// Verificar que existe contraseña en texto plano
if (!isset($_ENV['ADMIN_PASS']) || empty($_ENV['ADMIN_PASS'])) {
    echo "❌ ERROR: No se encuentra la contraseña ADMIN_PASS en el archivo .env\n";
    echo "   Asegúrate de que el archivo .env contenga la contraseña actual.\n";
    exit(1);
}

// Obtener la contraseña actual
$currentPassword = $_ENV['ADMIN_PASS'];
echo "📋 Contraseña actual encontrada: " . str_repeat('*', strlen($currentPassword)) . "\n";

// Generar nuevo hash
echo "🔐 Generando hash bcrypt...\n";
$newHash = hashPassword($currentPassword);

echo "✅ Hash generado exitosamente:\n";
echo "   $newHash\n\n";

// Mostrar instrucciones para actualizar .env
echo "📝 Instrucciones para actualizar el archivo .env:\n";
echo "1. Abre el archivo dashboard/.env\n";
echo "2. Reemplaza la línea ADMIN_PASS_HASH=...\n";
echo "3. Agrega o actualiza la siguiente línea:\n";
echo "   ADMIN_PASS_HASH=$newHash\n\n";

// Opción de actualizar automáticamente
$autoUpdate = readline("¿Deseas actualizar automáticamente el archivo .env? (s/N): ");
if (strtolower($autoUpdate) === 's') {
    $envFile = __DIR__ . '/.env';
    
    if (!file_exists($envFile)) {
        echo "❌ ERROR: No se encuentra el archivo .env\n";
        exit(1);
    }
    
    // Leer contenido actual
    $content = file_get_contents($envFile);
    
    // Eliminar línea ADMIN_PASS_HASH si existe
    $content = preg_replace('/^ADMIN_PASS_HASH=.*$/m', '', $content);
    
    // Agregar nuevo hash
    $content = trim($content) . "\nADMIN_PASS_HASH=$newHash\n";
    
    // Escribir archivo
    if (file_put_contents($envFile, $content)) {
        echo "✅ Archivo .env actualizado exitosamente\n";
    } else {
        echo "❌ ERROR: No se pudo actualizar el archivo .env\n";
        exit(1);
    }
}

// Verificar el hash
echo "\n🔍 Verificando el hash generado...\n";
if (verifyPassword($currentPassword, $newHash)) {
    echo "✅ Verificación exitosa: El hash corresponde a la contraseña\n";
} else {
    echo "❌ ERROR: La verificación del hash falló\n";
    exit(1);
}

// Recomendaciones de seguridad
echo "\n🛡️  Recomendaciones de seguridad:\n";
echo "1. Después de verificar que todo funciona correctamente:\n";
echo "   - Elimina la línea ADMIN_PASS del archivo .env\n";
echo "   - Mantén solo ADMIN_PASS_HASH\n";
echo "2. Asegúrate de que el archivo .env tenga permisos restrictivos (600)\n";
echo "3. Realiza una copia de seguridad del archivo .env antes de modificar\n";
echo "4. Prueba el login para verificar que todo funciona correctamente\n\n";

echo "¡Migración completada! 🎉\n";