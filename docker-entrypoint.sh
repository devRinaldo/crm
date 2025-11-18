#!/bin/bash
set -e

echo "=== CRM Entrypoint ==="

# Instalar dependências do Composer
if [ ! -d "vendor" ]; then
    echo "Instalando dependências do Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Gerar config.php se não existir
CONFIG_FILE="/var/www/html/config/config.php"
if [ ! -f "$CONFIG_FILE" ]; then
    echo "Gerando config/config.php..."
    cat > "$CONFIG_FILE" <<EOF
<?php

return [
    'db' => [
        'host' => '${DB_HOST:-localhost}',
        'port' => ${DB_PORT:-3306},
        'database' => '${DB_NAME:-crm}',
        'username' => '${DB_USER:-root}',
        'password' => '${DB_PASSWORD:-}',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'CRM Orçamentos',
        'base_url' => '${APP_BASE_URL:-http://localhost:8000}',
        'public_storage_path' => '/storage/quotes',
        'company' => [
            'name' => 'Sua Empresa Ltda',
            'document' => '00.000.000/0000-00',
            'address' => 'Rua Exemplo, 123 - Cidade/UF',
            'phone' => '(00) 0000-0000',
            'email' => 'contato@suaempresa.com',
        ],
        'whatsapp' => [
            'country_code' => '55',
            'default_area_code' => '11'
        ],
    ],
];
EOF
fi

# Aguardar MySQL ficar disponível (healthcheck já faz isso, mas garantimos)
echo "Aguardando MySQL..."
until mysql -h"${DB_HOST}" -u"${DB_USER}" -p"${DB_PASSWORD}" -e "SELECT 1" >/dev/null 2>&1; do
    echo "MySQL não disponível ainda, aguardando..."
    sleep 2
done

echo "MySQL pronto!"

# Ajustar permissões
chown -R www-data:www-data /var/www/html/public/storage
chmod -R 775 /var/www/html/public/storage

echo "=== Iniciando Apache ==="
exec "$@"
