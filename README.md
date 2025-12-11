# IAFinanceCRM

Sistema completo de CRM Financeiro em PHP + MySQL + TailwindCSS com suporte a PWA.

## 🚀 Como Instalar

### 1. Banco de Dados
1. Crie um banco de dados MySQL chamado `iafinancecrm`.
2. Importe o arquivo `database.sql` para criar as tabelas.
3. Configure as credenciais no arquivo `src/db.php`.

### 2. Servidor Web
Este projeto requer um servidor PHP (Apache/Nginx).

**Opção A: PHP Built-in Server (Desenvolvimento)**
Na pasta do projeto, execute:
```bash
php -S localhost:8000
```
Acesse `http://localhost:8000` no navegador.

**Opção B: XAMPP / Laragon**
Mova a pasta do projeto para `htdocs` ou `www` e acesse via `http://localhost/CRM%20Financeiro`.

### 3. Login Inicial
1. O usuário **Admin** já foi criado com sucesso.
   - **Email:** `admin@iafinance.com`
   - **Senha:** `admin123`
2. Para rodar o servidor, use o caminho completo do PHP encontrado:
   ```bash
   C:\xampp\php\php.exe -S localhost:8000
   ```
3. Acesse `http://localhost:8000`.

## 📱 PWA (Instalar no Celular)
1. Acesse o sistema pelo navegador do celular (Chrome/Safari).
2. Toque em "Compartilhar" (iOS) ou menu "Três pontos" (Android).
3. Selecione **"Adicionar à Tela de Início"**.

## 🛠 Tecnologias
- **Backend:** PHP 7.4+ (PDO)
- **Frontend:** HTML5, TailwindCSS (CDN)
- **Banco de Dados:** MySQL
- **Mobile:** PWA (Service Worker + Manifest)
