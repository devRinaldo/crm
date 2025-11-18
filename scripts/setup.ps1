Param(
    [string]$DbHost = "localhost",
    [string]$DbPort = "3306",
    [string]$DbName = "crm",
    [string]$DbUser = "root",
    [string]$DbPassword = "",
    [string]$AppBaseUrl = "http://localhost:8000",
    [switch]$ForceConfig,
    [switch]$SkipDbImport,
    [switch]$SkipServer
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

function Write-Step {
    param([string]$Text)
    Write-Host "`n=== $Text ===" -ForegroundColor Cyan
}

function Write-Warn {
    param([string]$Text)
    Write-Host "[Aviso] $Text" -ForegroundColor Yellow
}

function Escape-PhpString {
    param([string]$Value)
    if ($null -eq $Value) { return '' }
    $escaped = $Value -replace '\\','\\\\'
    $escaped = $escaped -replace "'","\\'"
    return $escaped
}

$repoRoot = Split-Path -Parent $PSScriptRoot
Set-Location $repoRoot

if (-not (Test-Path 'composer.json')) {
    throw 'Execute este script a partir do repositório do CRM.'
}

$phpCmd = Get-Command php -ErrorAction SilentlyContinue
if (-not $phpCmd) {
    throw 'PHP não está disponível no PATH. Instale PHP 8.1+ e tente novamente.'
}

$composerCmd = Get-Command composer -ErrorAction SilentlyContinue
$comUsingPhar = $false
$composerPath = $null

if ($composerCmd) {
    $composerPath = $composerCmd.Source
} else {
    $composerPhar = Join-Path $repoRoot 'composer.phar'
    if (-not (Test-Path $composerPhar)) {
        Write-Step 'Baixando composer.phar (composer não encontrado no PATH)'
        Invoke-WebRequest -Uri 'https://getcomposer.org/composer.phar' -OutFile $composerPhar
    }
    $composerPath = $composerPhar
    $comUsingPhar = $true
}

function Invoke-Composer {
    param([string[]]$ComposerArgs)
    if ($script:comUsingPhar) {
        & $script:phpCmd.Source $script:composerPath @ComposerArgs
    } else {
        & $script:composerPath @ComposerArgs
    }
    if ($LASTEXITCODE -ne 0) {
        throw 'Composer falhou.'
    }
}

Write-Step 'Instalando dependências (composer install)'
Invoke-Composer @('install','--no-interaction','--prefer-dist')

$configDir = Join-Path $repoRoot 'config'
$configFile = Join-Path $configDir 'config.php'

if (Test-Path $configFile -and -not $ForceConfig) {
    Write-Warn 'config/config.php já existe. Use -ForceConfig para sobrescrever.'
} else {
    Write-Step 'Gerando config/config.php'
    $phpDbHost = Escape-PhpString $DbHost
    $phpDbName = Escape-PhpString $DbName
    $phpDbUser = Escape-PhpString $DbUser
    $phpDbPassword = Escape-PhpString $DbPassword
    $phpAppBaseUrl = Escape-PhpString $AppBaseUrl
    $configTemplate = @"
<?php

return [
    'db' => [
        'host' => '$phpDbHost',
        'port' => $DbPort,
        'database' => '$phpDbName',
        'username' => '$phpDbUser',
        'password' => '$phpDbPassword',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'CRM Orçamentos',
        'base_url' => '$phpAppBaseUrl',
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
"@
    Set-Content -Path $configFile -Value $configTemplate -Encoding UTF8
}

$storageDir = Join-Path $repoRoot 'public/storage/quotes'
if (-not (Test-Path $storageDir)) {
    Write-Step 'Criando pasta de PDFs'
    New-Item -ItemType Directory -Path $storageDir | Out-Null
}

if (-not $SkipDbImport) {
    $mysqlCmd = Get-Command mysql -ErrorAction SilentlyContinue
    $schemaPath = Join-Path $repoRoot 'database/schema.sql'
    if (-not (Test-Path $schemaPath)) {
        Write-Warn 'Arquivo database/schema.sql não encontrado. Pulando importação.'
    } elseif (-not $mysqlCmd) {
        Write-Warn 'mysql não encontrado no PATH. Instale o cliente MySQL ou rode manualmente a importação (use -SkipDbImport para ocultar este aviso).'
    } else {
        Write-Step "Importando schema em $DbName"
        $mysqlArgs = @('--host=' + $DbHost, '--port=' + $DbPort, '--user=' + $DbUser)
        if ($DbPassword -ne '') {
            $mysqlArgs += '--password=' + $DbPassword
        }
        $mysqlArgs += $DbName
        $importCommand = 'type "' + $schemaPath + '" | "' + $mysqlCmd.Source + '" ' + ($mysqlArgs -join ' ')
        cmd /c $importCommand
        if ($LASTEXITCODE -ne 0) {
            Write-Warn 'Erro ao importar o banco. Verifique as credenciais ou importe manualmente.'
        }
    }
}

if (-not $SkipServer) {
    Write-Step 'Iniciando servidor PHP em http://localhost:8000'
    Start-Process -FilePath $phpCmd.Source -ArgumentList '-S','localhost:8000','-t','public'
    Write-Host 'Servidor iniciado em segundo plano. Pressione Ctrl+C na janela correspondente para parar.'
} else {
    Write-Warn 'Servidor PHP não iniciado (flag -SkipServer).'
}

Write-Host "`nSetup concluído." -ForegroundColor Green
Write-Host "Próximos passos:" -ForegroundColor Green
Write-Host "1. Acesse http://localhost:8000" -ForegroundColor Green
Write-Host "2. Cadastre clientes, produtos e gere um orçamento." -ForegroundColor Green
