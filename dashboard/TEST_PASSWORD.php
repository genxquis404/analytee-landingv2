<?php
/**
 * Verificar hash de contraseña
 */

$adminPass = 'xX6056622d.@';
$adminHash = '$2y$12$NiVN3rK0YIyUm3I68cWPFehq3lpnDQ62J0YfeXDoGSrXJJQQGNzdO';

echo "=== VERIFICACIÓN DE CONTRASEÑA ===\n\n";

echo "1. Contraseña en texto: ***\n";
echo "   (No se muestra por seguridad)\n\n";

echo "2. Hash en .env:\n";
echo "   " . $adminHash . "\n\n";

echo "3. Verificando...\n";

if (password_verify($adminPass, $adminHash)) {
    echo "   ✓ CONTRASEÑA CORRECTA - Hash válido\n\n";
} else {
    echo "   ✗ CONTRASEÑA INCORRECTA - Hash no coincide\n\n";
}

echo "4. Generando nuevo hash...\n";
$newHash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => 12]);
echo "   Nuevo hash: " . $newHash . "\n";
echo "   Coincide con .env: " . ($newHash === $adminHash ? 'SÍ' : 'NO') . "\n\n";

echo "5. Rehashing con costo 12...\n";
for ($i = 10; $i <= 14; $i++) {
    $hash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => $i]);
    $match = password_verify($adminPass, $hash);
    echo "   Costo $i: " . ($match ? '✓ OK' : '✗ FAIL') . "\n";
}

echo "\n6. SQL para insertar/actualizar usuario:\n";
echo "   UPDATE usuarios SET password_hash = '" . $newHash . "' WHERE email = 'contacto@analytee.com';\n";
echo "   \n";
echo "   O INSERT si no existe:\n";
echo "   INSERT INTO users (name, email, password_hash, role, status) VALUES\n";
echo "   ('Admin', 'contacto@analytee.com', '" . $newHash . "', 'superadmin', 'active');\n";

?>
