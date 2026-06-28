# 🌐 Guia de Hospedagem - Eduardo Doces no InfinityFree

## 🚨 Problema Identificado
O InfinityFree detectou conflito com arquivo index.php existente.

## ✅ Soluções Recomendadas

### Solução 1: Usar Subpasta (RECOMENDADO)
1. No painel do InfinityFree, acesse File Manager
2. Crie uma pasta chamada `eduardo-doces` dentro de `/htdocs/`
3. Envie todos os arquivos para `/htdocs/eduardo-doces/`
4. Acesse via: `seudominio.com/eduardo-doces/`

### Solução 2: Renomear arquivo principal
1. Renomeie `index.php` para `home.php`
2. Acesse via: `seudominio.com/home.php`

### Solução 3: Usar arquivo .htaccess
Crie um arquivo .htaccess com redirecionamento:

```apache
DirectoryIndex home.php index.php
RewriteEngine On
RewriteRule ^$ home.php [L]
```

## 🔧 Configurações Específicas para InfinityFree

### Banco de Dados
- Host: sql123.infinityfree.com (varia conforme sua conta)
- Nome do banco: epiz_XXXXXXX_eduardo_doces
- Usuário: epiz_XXXXXXX
- Senha: (fornecida pelo painel)

### Ajustes no arquivo Database.php
Alterar as configurações de conexão:

```php
private $host = 'sql123.infinityfree.com'; // Seu host MySQL
private $database = 'epiz_XXXXXXX_eduardo_doces'; // Seu banco
private $username = 'epiz_XXXXXXX'; // Seu usuário
private $password = 'sua_senha_mysql'; // Sua senha
```

## 📁 Estrutura Recomendada no Servidor

```
/htdocs/
├── eduardo-doces/          # Pasta do projeto
│   ├── index.php          # Página inicial
│   ├── produtos.php       # Catálogo
│   ├── contato.php        # Contato
│   ├── admin.php          # Admin
│   ├── classes/           # Classes PHP
│   ├── config/            # Configurações
│   ├── database/          # Scripts SQL
│   └── style.css          # Estilos
└── index.html             # Página padrão do InfinityFree (manter)
```

## 🎯 URLs de Acesso Final
- Site: https://seudominio.infinityfree.net/eduardo-doces/
- Admin: https://seudominio.infinityfree.net/eduardo-doces/admin.php

## ⚠️ Limitações do InfinityFree
- Upload limitado a 10MB por arquivo
- 1GB de espaço total
- Sem suporte a algumas extensões PHP
- Recursos limitados de CPU

## 🚀 Próximos Passos
1. Criar subpasta no File Manager
2. Reenviar arquivos para a subpasta
3. Configurar banco de dados MySQL
4. Testar funcionalidades básicas