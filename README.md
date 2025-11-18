# CRM de Orçamentos

Aplicação PHP pronta para hospedagem compartilhada (como Hostinger), permitindo cadastrar clientes, produtos/serviços e gerar orçamentos em PDF com envio rápido via WhatsApp.

## Requisitos

### Opção 1: Docker (recomendado)
- Docker Desktop (Windows/Mac) ou Docker Engine (Linux)
- Docker Compose

### Opção 2: Instalação manual
- PHP 8.1+
- MySQL 5.7+ ou MariaDB 10+
- Composer (para instalar dependências)

## Instalação

### Usando Docker (rápido e fácil)

1. Certifique-se de ter Docker Desktop instalado e rodando.
2. Clone ou baixe o repositório:
```bash
git clone <repository-url> crm
cd crm
```
3. Inicie os containers:
```bash
docker compose up -d
```
4. Aguarde o build e a inicialização (primeira vez leva ~2-3 minutos).
5. Acesse: **http://localhost:8000**

O Docker vai automaticamente:
- Instalar dependências PHP (Composer)
- Criar o banco de dados e importar o schema
- Gerar o `config/config.php`
- Iniciar Apache + MySQL

**Comandos úteis:**
```bash
# Ver logs
docker compose logs -f app

# Parar containers
docker compose down

# Reiniciar
docker compose restart

# Acessar bash do container
docker compose exec app bash
```

### Instalação manual

1. Clone ou envie os arquivos para o servidor.
2. (Opcional Windows) Execute `scripts/setup.ps1` em um PowerShell com permissões de execução para automatizar `composer install`, geração do `config.php`, importação do banco e início do servidor local.
3. Manualmente: copie `config/config.example.php` para `config/config.php` e ajuste credenciais e URLs.
4. Execute `composer install` na raiz do projeto para baixar o Dompdf.
5. Importe `database/schema.sql` no MySQL para criar as tabelas.
6. Garanta permissão de escrita na pasta `public/storage/quotes`.
7. Aponte o domínio/subdomínio para a pasta `public/`.

### Script rápido (Windows/PowerShell)

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass
cd 'C:\Users\seu-usuario\caminho\crm'
.\scripts\setup.ps1 -DbName crm -AppBaseUrl http://localhost:8000
```

Parâmetros úteis: `-DbHost`, `-DbPort`, `-DbName`, `-DbUser`, `-DbPassword`, `-AppBaseUrl`, `-SkipDbImport`, `-SkipServer`, `-ForceConfig`.

## Usuário padrão

Não há autenticação inclusa. Recomenda-se proteger o diretório com autenticação HTTP simples ou adicionar um módulo de login antes de publicar.

## Estrutura

- `public/` contém o front controller (`index.php`), assets e PDFs gerados.
- `src/` guarda controladores, repositórios e serviços.
- `templates/` armazena as views PHP.
- `storage/` (dentro de `public/`) recebe os PDFs.

## Fluxo principal

1. Cadastrar clientes e produtos.
2. Criar um orçamento selecionando um cliente, adicionando itens e observações.
3. Gerar o PDF automaticamente (Dompdf) e atualizar o status.
4. Enviar via WhatsApp usando o botão que abre a API oficial com o link público do PDF.

## Customização

- Ajuste o layout em `public/css/styles.css`.
- Edite os logotipos e textos-base em `templates/layout.php` e `templates/quotes/pdf.php`.

## Próximos passos sugeridos

- Implementar autenticação e controle de acesso.
- Adicionar logs de atividade por usuário.
- Criar testes automatizados e um pipeline de deploy.
