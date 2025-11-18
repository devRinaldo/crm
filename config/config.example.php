<?php

return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'crm',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'CRM Orçamentos',
        'base_url' => 'https://seu-dominio.com',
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
