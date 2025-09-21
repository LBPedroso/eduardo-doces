# 🍰 Eduardo Doces - Sistema de Gestão de Produtos

## 📋 Sobre o Projeto

Sistema web completo desenvolvido em **PHP Orientado a Objetos** para gerenciar e exibir produtos de uma doceria artesanal. Projeto criado para atender requisitos acadêmicos com funcionalidades avançadas de CRUD, autenticação e interface responsiva.

## 🎓 Critérios Acadêmicos Atendidos

| Critério | Status | Implementação |
|----------|--------|---------------|
| **PHP OO** | ✅ | 5 classes com encapsulamento |
| **MySQL** | ✅ | 4 tabelas + 1 view + constraints |
| **Chaves PK/FK** | ✅ | PKs auto_increment + FK produtos→categorias |
| **Enumeração** | ✅ | Campos boolean (TINYINT) |
| **MVC** | ✅ | Model (classes/), View (*.php), Controller (api/) |
| **CRUD** | ✅ | Operações completas para produtos |
| **Composer** | ✅ | Respect/Validation + Monolog |
| **Documentação** | ✅ | README completo + PHPDoc |

## 🏗️ Modelagem do Banco de Dados

### Estrutura das Tabelas:
- **categorias** (id, nome, descricao, ativo) - PK: id
- **produtos** (id, categoria_id, nome, descricao, preco) - PK: id, FK: categoria_id
- **usuarios** (id, nome, email, senha, tipo) - PK: id  
- **contatos** (id, nome, email, telefone, mensagem) - PK: id
- **vw_produtos_completo** - View com join produtos + categorias

## ✨ Funcionalidades

### 🎯 Principais Recursos
- **Sistema de Login** administrativo com sessões seguras
- **CRUD completo** de produtos com validações
- **Página inicial** dinâmica com produtos em destaque
- **Catálogo de produtos** com busca e filtros avançados
- **Modal interativo** para detalhes dos produtos
- **Formulário de contato** funcional com banco de dados
- **Painel administrativo** completo para gestão
- **Design responsivo** moderno e profissional

### 🔧 Funcionalidades Técnicas
- **PHP 7.4+ Orientado a Objetos** com padrões modernos
- **MySQL** com procedures, views e relacionamentos
- **PDO** com prepared statements para segurança
- **AJAX** para interações dinâmicas
- **JavaScript ES6+** com modularização
- **CSS3** com Grid, Flexbox e animações
- **Responsive Design** mobile-first

## 🏗️ Estrutura do Projeto

```
Eduardo Doces/
├── 📁 classes/              # Classes PHP OO
│   ├── Database.php         # Conexão singleton com PDO
│   ├── Produto.php          # Gestão de produtos
│   ├── Categoria.php        # Gestão de categorias
│   ├── Usuario.php          # Autenticação de usuários
│   └── Contato.php          # Gestão de contatos
├── 📁 config/               # Configurações
│   └── funcoes.php          # Funções utilitárias
├── 📁 database/             # Scripts de banco
│   └── eduardo_doces.sql    # Schema completo com dados
├── 📁 api/                  # APIs REST
│   ├── produto-detalhes.php # Detalhes de produto
│   └── buscar-produtos.php  # Busca de produtos
├── 📁 imagens_produtos/     # Imagens dos produtos
├── 📄 index.php             # Página inicial dinâmica
├── 📄 produtos.php          # Catálogo com busca
├── 📄 sobre.php             # Sobre a empresa
├── 📄 contato.php           # Formulário de contato
├── 📄 login.php             # Autenticação administrativa
├── 📄 admin.php             # Painel administrativo
├── 📄 style.css             # Estilos CSS modernos
├── 📄 script.js             # JavaScript interativo
└── 📄 README.md             # Documentação
```

## 🚀 Instalação e Configuração

### 📋 Pré-requisitos
- **PHP 7.4+** com extensões PDO e MySQL
- **MySQL 5.7+** ou **MariaDB 10.3+**
- **Servidor web** (Apache/Nginx)
- **Navegador moderno** com JavaScript habilitado

### 🔧 Passo a Passo

1. **Clone/Download do projeto**
   ```bash
   # Baixe os arquivos para o diretório do servidor web
   # Ex: C:/xampp/htdocs/eduardo-doces/
   ```

2. **Configuração do Banco de Dados**
   ```sql
   -- Criar banco de dados
   CREATE DATABASE eduardo_doces CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   -- Importar estrutura e dados
   -- Execute o arquivo: database/eduardo_doces.sql
   ```

3. **Configuração da Conexão**
   ```php
   // Editar: classes/Database.php
   // Ajustar credenciais do banco:
   private $host = 'localhost';
   private $db_name = 'eduardo_doces';
   private $username = 'root';      // Seu usuário MySQL
   private $password = '';          // Sua senha MySQL
   ```

4. **Permissões (Linux/Mac)**
   ```bash
   # Dar permissões adequadas
   chmod 755 /path/to/eduardo-doces/
   chmod 644 /path/to/eduardo-doces/*.php
   ```

5. **Acesso ao Sistema**
   ```
   🌐 Site: http://localhost/eduardo-doces/
   🔐 Admin: http://localhost/eduardo-doces/login.php
   ```

## 🔐 Credenciais de Acesso

### Administrador Padrão
- **Email:** `admin@eduardodoces.com`
- **Senha:** `admin123`

> ⚠️ **Importante:** Altere as credenciais após o primeiro acesso!

## 💾 Banco de Dados

### 📊 Estrutura das Tabelas

#### `usuarios`
```sql
id, nome, email, senha, ativo, data_criacao
```

#### `categorias`
```sql
id, nome, descricao, ativo, data_criacao
```

#### `produtos`
```sql
id, nome, descricao, preco, categoria_id, ativo, destaque, data_criacao
```

#### `contatos`
```sql
id, nome, email, telefone, assunto, mensagem, data_criacao
```

### 🔍 Views e Procedures
- **`view_produtos_completos`**: Produtos com dados de categoria
- **`sp_buscar_produtos`**: Busca avançada com filtros
- **`sp_estatisticas_admin`**: Relatórios administrativos

## 🎨 Design e Interface

### 🌈 Paleta de Cores
- **Primária:** `#d69e2e` (Dourado)
- **Secundária:** `#b7791f` (Dourado escuro)
- **Texto:** `#2d3748` (Cinza escuro)
- **Fundo:** `#f7fafc` (Cinza claro)

### 📱 Responsividade
- **Mobile First** design approach
- **Breakpoints:** 768px, 1024px, 1200px
- **Grid flexível** para todos os dispositivos
- **Touch-friendly** interface

## 🔧 Funcionalidades Detalhadas

### 🏠 Página Inicial (`index.php`)
- Hero banner com call-to-action
- Produtos em destaque do banco
- Categorias principais
- Seção "Por que escolher"
- Depoimentos de clientes

### 📦 Catálogo (`produtos.php`)
- Lista completa de produtos ativos
- Busca em tempo real por nome/descrição
- Filtros por categoria
- Modal com detalhes completos
- Paginação automática
- Links para WhatsApp e contato

### 📞 Contato (`contato.php`)
- Formulário completo com validações
- Campos: nome, email, telefone, assunto, mensagem
- Validações client-side e server-side
- Proteção CSRF
- Sanitização de dados
- Confirmação de envio

### 🔐 Painel Admin (`admin.php`)
- Dashboard com estatísticas
- Gestão completa de produtos (CRUD)
- Visualização de mensagens recebidas
- Interface moderna com tabs
- Validações em tempo real
- Confirmações de ações críticas

## 🛡️ Segurança Implementada

### 🔒 Medidas de Proteção
- **Prepared Statements** para prevenir SQL Injection
- **Validação e sanitização** de todos os inputs
- **Proteção CSRF** em formulários
- **Senhas hasheadas** com password_hash()
- **Sessões seguras** com regeneração de ID
- **Escape de output** para prevenir XSS
- **Validação server-side** obrigatória

### 🚫 Prevenções
- SQL Injection ✅
- XSS (Cross-Site Scripting) ✅
- CSRF (Cross-Site Request Forgery) ✅
- Session Hijacking ✅
- Directory Traversal ✅

## 📚 Tecnologias Utilizadas

### 🖥️ Backend
- **PHP 7.4+** - Linguagem principal
- **MySQL** - Banco de dados relacional
- **PDO** - Camada de acesso a dados
- **Sessions** - Gerenciamento de estado

### 🎨 Frontend
- **HTML5** - Estrutura semântica
- **CSS3** - Estilos modernos com Grid/Flexbox
- **JavaScript ES6+** - Interatividade e AJAX
- **Responsive Design** - Mobile-first

### 🏗️ Arquitetura
- **MVC Pattern** - Separação de responsabilidades
- **OOP** - Programação orientada a objetos
- **Singleton Pattern** - Conexão de banco
- **RESTful APIs** - Comunicação AJAX

## 🎯 Casos de Uso

### 👥 Para Visitantes
1. **Navegar produtos** - Ver catálogo completo
2. **Buscar produtos** - Usar filtros e busca
3. **Ver detalhes** - Modal com informações completas
4. **Entrar em contato** - Formulário ou WhatsApp
5. **Conhecer empresa** - Página sobre

### 👨‍💼 Para Administradores
1. **Fazer login** - Acesso seguro ao painel
2. **Gerenciar produtos** - Criar, editar, excluir
3. **Visualizar contatos** - Ver mensagens recebidas
4. **Controlar destaque** - Definir produtos principais
5. **Monitorar estatísticas** - Dashboard com métricas

## 🔄 Fluxo de Trabalho

### 📈 Processo de Desenvolvimento
1. **Análise de requisitos** ✅
2. **Modelagem do banco** ✅
3. **Desenvolvimento backend** ✅
4. **Interface do usuário** ✅
5. **Integração e testes** ✅
6. **Documentação** ✅

### 🚀 Deploy
1. Configurar servidor web
2. Importar banco de dados
3. Ajustar credenciais
4. Testar funcionalidades
5. Configurar backups

## 📊 Estatísticas do Projeto

- **Arquivos PHP:** 12
- **Classes OO:** 5
- **Tabelas MySQL:** 4
- **Views/Procedures:** 3
- **APIs REST:** 2
- **Páginas web:** 6
- **Linhas de código:** ~2.500
- **Funcionalidades:** 20+

## 🤝 Contribuições

Este projeto foi desenvolvido para fins acadêmicos. Sugestões e melhorias são bem-vindas:

1. Fork do projeto
2. Criar branch para feature
3. Commit das mudanças
4. Push para o branch
5. Abrir Pull Request

## 📝 Licença

Projeto acadêmico desenvolvido para demonstração de conhecimentos em:
- PHP Orientado a Objetos
- MySQL com procedures e views
- Desenvolvimento web moderno
- Segurança em aplicações web
- Interface responsiva e acessível

## 📞 Suporte

Para dúvidas sobre implementação ou configuração:
- 📧 **Email técnico:** suporte@eduardodoces.com
- 💬 **WhatsApp:** (11) 99999-9999
- 📚 **Documentação:** Consulte este README

---

**🍰 Eduardo Doces** - Transformando momentos especiais em sabores inesquecíveis!

*Desenvolvido com ❤️ e muito PHP orientado a objetos*