Param(
    [string]$Message = "Atualização: implementar mudanças do CRM",
    [string]$Remote = "origin",
    [string]$Branch = "main",
    [switch]$Force
)

Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

Write-Host "Iniciando rotina de git push" -ForegroundColor Cyan

# Verifica se estamos em um repositório git
if (-not (Test-Path .git)) {
    Write-Host "Pasta .git não encontrada. Execute este script na raiz do repositório." -ForegroundColor Red
    exit 1
}

# Verifica mudanças
$changes = git status --porcelain
if (-not $changes) {
    Write-Host "Nenhuma alteração para commitar." -ForegroundColor Yellow
    exit 0
}

try {
    Write-Host "Adicionando arquivos..." -ForegroundColor Green
    git add .

    Write-Host "Executando commit..." -ForegroundColor Green
    git commit -m "$Message"
} catch {
    Write-Host "Erro ao commitar: $_" -ForegroundColor Red
    exit 1
}

# Verifica remoto
$hasRemote = git remote get-url $Remote 2>$null
if (-not $hasRemote) {
    Write-Host "Remoto '$Remote' não configurado. Informe a URL do remoto (ou pressione Enter para cancelar):" -NoNewline
    $url = Read-Host
    if ([string]::IsNullOrWhiteSpace($url)) {
        Write-Host "Operação cancelada." -ForegroundColor Yellow
        exit 1
    }
    git remote add $Remote $url
}

try {
    Write-Host "Dando push para $Remote/$Branch..." -ForegroundColor Green
    if ($Force) {
        git push $Remote $Branch --force
    } else {
        git push $Remote $Branch
    }
    Write-Host "Push concluído com sucesso." -ForegroundColor Green
} catch {
    Write-Host "Falha ao dar push: $_" -ForegroundColor Red
    Write-Host "Tente executar 'git pull --rebase $Remote $Branch' e resolver conflitos, então rode este script novamente." -ForegroundColor Yellow
    exit 1
}
