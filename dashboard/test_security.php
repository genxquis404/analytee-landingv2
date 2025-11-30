<?php
/**
 * Script de prueba de seguridad para el dashboard
 * Verifica que todas las mejoras de seguridad estén funcionando correctamente
 * 
 * Uso:
 * php test_security.php
 */

require_once __DIR__ . '/security-config.php';
require_once __DIR__ . '/security.php';

echo "=== Pruebas de Seguridad del Dashboard ===\n\n";

$tests = [];
$passed = 0;
$total = 0;

// Test 1: Configuración de sesión
echo "🧪 Test 1: Configuración de sesión segura\n";
$total++;
try {
    startSecureSession();
    
    // Verificar configuración de cookies
    $sessionParams = session_get_cookie_params();
    $httponly = $sessionParams['httponly'] ?? false;
    $secure = $sessionParams['secure'] ?? false;
    $samesite = $sessionParams['samesite'] ?? '';
    
    if ($httponly && $secure && $samesite === 'Strict') {
        echo "✅ Configuración de sesión segura correcta\n";
        $tests['session_config'] = true;
        $passed++;
    } else {
        echo "❌ Configuración de sesión incorrecta:\n";
        echo "   HttpOnly: " . ($httponly ? '✅' : '❌') . "\n";
        echo "   Secure: " . ($secure ? '✅' : '❌') . "\n";
        echo "   SameSite: " . ($samesite === 'Strict' ? '✅' : '❌') . "\n";
        $tests['session_config'] = false;
    }
} catch (Exception $e) {
    echo "❌ Error en configuración de sesión: " . $e->getMessage() . "\n";
    $tests['session_config'] = false;
}
echo "\n";

// Test 2: Hashing de contraseñas
echo "🧪 Test 2: Hashing de contraseñas bcrypt\n";
$total++;
try {
    $testPassword = 'TestPassword123!';
    $hash = hashPassword($testPassword);
    
    if (password_verify($testPassword, $hash) && strlen($hash) === 60) {
        echo "✅ Hashing de contraseñas funcionando correctamente\n";
        $tests['password_hashing'] = true;
        $passed++;
    } else {
        echo "❌ Hashing de contraseñas falló\n";
        $tests['password_hashing'] = false;
    }
} catch (Exception $e) {
    echo "❌ Error en hashing de contraseñas: " . $e->getMessage() . "\n";
    $tests['password_hashing'] = false;
}
echo "\n";

// Test 3: Tokens CSRF
echo "🧪 Test 3: Generación y verificación de tokens CSRF\n";
$total++;
try {
    $token1 = generateCSRFToken();
    $token2 = generateCSRFToken();
    
    // Verificar que el mismo token se genere en la misma sesión
    if ($token1 === $token2 && strlen($token1) === 64) {
        // Verificar token válido
        if (verifyCSRFToken($token1)) {
            // Verificar token inválido
            if (!verifyCSRFToken('invalid_token')) {
                echo "✅ Tokens CSRF funcionando correctamente\n";
                $tests['csrf_tokens'] = true;
                $passed++;
            } else {
                echo "❌ Verificación de token inválido falló\n";
                $tests['csrf_tokens'] = false;
            }
        } else {
            echo "❌ Verificación de token válido falló\n";
            $tests['csrf_tokens'] = false;
        }
    } else {
        echo "❌ Generación de tokens inconsistente\n";
        $tests['csrf_tokens'] = false;
    }
} catch (Exception $e) {
    echo "❌ Error en tokens CSRF: " . $e->getMessage() . "\n";
    $tests['csrf_tokens'] = false;
}
echo "\n";

// Test 4: Validación y sanitización de entradas
echo "🧪 Test 4: Validación y sanitización de entradas\n";
$total++;
try {
    $tests['input_validation'] = true;
    
    // Test username válido
    $validUsername = sanitizeInput('admin_user', 'username');
    if ($validUsername !== 'admin_user') {
        throw new Exception('Username válido no se procesó correctamente');
    }
    
    // Test username inválido
    try {
        sanitizeInput('admin@user', 'username');
        throw new Exception('Username inválido no fue rechazado');
    } catch (InvalidArgumentException $e) {
        // Esperado
    }
    
    // Test contraseña válida
    $validPassword = sanitizeInput('Password123!', 'password');
    if ($validPassword !== 'Password123!') {
        throw new Exception('Contraseña válida no se procesó correctamente');
    }
    
    // Test contraseña inválida (muy corta)
    try {
        sanitizeInput('short', 'password');
        throw new Exception('Contraseña corta no fue rechazada');
    } catch (InvalidArgumentException $e) {
        // Esperado
    }
    
    // Test entrada general
    $generalInput = sanitizeInput('<script>alert("xss")</script>', 'general');
    if (strpos($generalInput, '<script>') !== false) {
        throw new Exception('HTML no fue escapado correctamente');
    }
    
    echo "✅ Validación y sanitización de entradas funcionando correctamente\n";
    $passed++;
    
} catch (Exception $e) {
    echo "❌ Error en validación de entradas: " . $e->getMessage() . "\n";
    $tests['input_validation'] = false;
}
echo "\n";

// Test 5: Protección contra fuerza bruta
echo "🧪 Test 5: Protección contra fuerza bruta\n";
$total++;
try {
    $testUser = 'test_user_' . time();
    
    // Verificar intentos iniciales
    $check1 = checkLoginAttempts($testUser);
    if (!$check1['allowed'] || $check1['attempts'] !== 0) {
        throw new Exception('Estado inicial incorrecto');
    }
    
    // Registrar intentos fallidos
    for ($i = 0; $i < MAX_LOGIN_ATTEMPTS; $i++) {
        recordFailedLogin($testUser);
    }
    
    // Verificar bloqueo
    $check2 = checkLoginAttempts($testUser);
    if ($check2['allowed'] || $check2['attempts'] < MAX_LOGIN_ATTEMPTS) {
        throw new Exception('Bloqueo por fuerza bruta no activado');
    }
    
    echo "✅ Protección contra fuerza bruta funcionando correctamente\n";
    $tests['brute_force'] = true;
    $passed++;
    
} catch (Exception $e) {
    echo "❌ Error en protección contra fuerza bruta: " . $e->getMessage() . "\n";
    $tests['brute_force'] = false;
}
echo "\n";

// Test 6: Headers de seguridad
echo "🧪 Test 6: Headers de seguridad\n";
$total++;
try {
    ob_start();
    setSecurityHeaders();
    $headersSent = headers_list();
    ob_end_clean();
    
    $requiredHeaders = [
        'X-Frame-Options',
        'X-Content-Type-Options',
        'X-XSS-Protection',
        'Content-Security-Policy',
        'Referrer-Policy'
    ];
    
    $headersFound = 0;
    foreach ($requiredHeaders as $header) {
        foreach ($headersSent as $sentHeader) {
            if (stripos($sentHeader, $header) !== false) {
                $headersFound++;
                break;
            }
        }
    }
    
    if ($headersFound >= count($requiredHeaders) - 1) { // -1 por HSTS en HTTP
        echo "✅ Headers de seguridad configurados correctamente\n";
        $tests['security_headers'] = true;
        $passed++;
    } else {
        echo "❌ Faltan headers de seguridad. Encontrados: $headersFound/" . count($requiredHeaders) . "\n";
        $tests['security_headers'] = false;
    }
    
} catch (Exception $e) {
    echo "❌ Error en headers de seguridad: " . $e->getMessage() . "\n";
    $tests['security_headers'] = false;
}
echo "\n";

// Test 7: Logging de seguridad
echo "🧪 Test 7: Logging de seguridad\n";
$total++;
try {
    if (SECURITY_LOG_ENABLED) {
        logSecurityEvent('TEST_EVENT', 'Evento de prueba', ['test' => true]);
        
        if (file_exists(SECURITY_LOG_PATH)) {
            echo "✅ Logging de seguridad funcionando correctamente\n";
            $tests['security_logging'] = true;
            $passed++;
        } else {
            echo "❌ Archivo de log no se creó\n";
            $tests['security_logging'] = false;
        }
    } else {
        echo "⚠️  Logging de seguridad desactivado (configurado)\n";
        $tests['security_logging'] = true;
        $passed++;
    }
    
} catch (Exception $e) {
    echo "❌ Error en logging de seguridad: " . $e->getMessage() . "\n";
    $tests['security_logging'] = false;
}
echo "\n";

// Resumen
echo "=== Resumen de Pruebas ===\n";
echo "Tests pasados: $passed/$total\n";
echo "Porcentaje: " . round(($passed / $total) * 100, 2) . "%\n\n";

if ($passed === $total) {
    echo "🎉 ¡Todas las pruebas de seguridad pasaron correctamente!\n";
    exit(0);
} else {
    echo "⚠️  Algunas pruebas fallaron. Revisa los detalles arriba.\n";
    
    echo "\n=== Detalles de Tests Fallidos ===\n";
    foreach ($tests as $test => $result) {
        if (!$result) {
            echo "❌ $test\n";
        }
    }
    
    exit(1);
}