#!/bin/bash
# QUICK_DEPLOYMENT.sh - Script de referencia para despliegue en Plesk
# Uso: ssh admin@analytee.com && bash QUICK_DEPLOYMENT.sh

set -e

DOMAIN="analytee.com"
ROOT="/var/www/vhosts/$DOMAIN/httpdocs"
DB_NAME="analytee_db"
DB_USER="analytee_user"

echo "🚀 Iniciando despliegue en $DOMAIN..."

# 1. Navegar al directorio
cd $ROOT
echo "✓ Directorio: $ROOT"

# 2. Actualizando código (si tienes git)
if [ -d .git ]; then
    echo "📥 Actualizando desde git..."
    git pull origin main
else
    echo "⚠️ No es repo git. Sube archivos por SFTP."
fi

# 3. Configurar permisos
echo "🔒 Configurando permisos..."
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 755 dashboard/logs
chmod 755 dashboard/uploads
chown -R nobody:nobody .

# 4. Verificar .env existe
if [ ! -f dashboard/.env ]; then
    echo "❌ ERROR: dashboard/.env no existe"
    echo "✏️  Crea el archivo con: nano dashboard/.env"
    exit 1
fi
echo "✓ .env configurado"

# 5. Verificar PHP
php -v | head -1
echo "✓ PHP listo"

# 6. Verificar base de datos
echo "🗄️  Verificando base de datos..."
php dashboard/SETUP_DATABASE.php

# 7. Limpiar logs antiguos (opcional)
echo "🧹 Limpiando logs viejos..."
find dashboard/logs -name "*.log" -mtime +30 -delete 2>/dev/null || true

echo ""
echo "✅ DESPLIEGUE COMPLETADO"
echo ""
echo "📍 URLs:"
echo "   - Landing: https://$DOMAIN"
echo "   - Dashboard: https://$DOMAIN/dashboard"
echo "   - Blog: https://$DOMAIN/dashboard/blog"
echo ""
echo "📊 Logs:"
echo "   tail -f $ROOT/dashboard/logs/security.log"
