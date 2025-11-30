-- ==================================================================================
-- SETUP DE USUARIO ADMIN - DASHBOARD ANALYTEE
-- ==================================================================================
-- Ejecutar en: phpMyAdmin / MySQL Workbench / Línea de comandos MySQL
-- Base de datos: analytee_db
-- ==================================================================================

-- 1. VERIFICAR ESTRUCTURA DE LA TABLA USERS
-- ==================================================================================
DESCRIBE users;


-- 2. OPCIÓN A: ACTUALIZAR USUARIO EXISTENTE
-- ==================================================================================
-- Si el usuario leox433 ya existe en la tabla, ejecuta esto para actualizarlo:

UPDATE users 
SET 
    password_hash = '$2y$12$NiVN3rK0YIyUm3I68cWPFehq3lpnDQ62J0YfeXDoGSrXJJQQGNzdO',
    role = 'superadmin',
    status = 'active',
    updated_at = NOW()
WHERE 
    email = 'contacto@analytee.com' 
    OR name = 'leox433';


-- 3. OPCIÓN B: CREAR USUARIO NUEVO
-- ==================================================================================
-- Si el usuario no existe, ejecuta esto para crearlo:

INSERT INTO users (name, email, password_hash, role, status)
VALUES (
    'Admin',
    'contacto@analytee.com',
    '$2y$12$NiVN3rK0YIyUm3I68cWPFehq3lpnDQ62J0YfeXDoGSrXJJQQGNzdO',
    'superadmin',
    'active'
);


-- 4. VERIFICACIÓN FINAL
-- ==================================================================================

SELECT id, name, email, role, status, password_hash 
FROM users 
WHERE email = 'contacto@analytee.com' OR name = 'leox433';


-- 5. INFORMACIÓN SOBRE EL HASH
-- ==================================================================================
-- Contraseña: xX6056622d.@
-- Hash bcrypt: $2y$12$NiVN3rK0YIyUm3I68cWPFehq3lpnDQ62J0YfeXDoGSrXJJQQGNzdO
-- Algoritmo: bcrypt con cost 12 (110 iteraciones)
-- Verificación: password_verify('xX6056622d.@', hash) => TRUE
-- Método: Time-safe comparison en PHP (resistente a timing attacks)
