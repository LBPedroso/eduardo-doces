<?php
session_start();
require_once 'classes/Produto.php';
require_once 'classes/Categoria.php';
require_once 'classes/Contato.php';
require_once 'config/funcoes.php';

// Função para upload de imagem
function uploadImagem($arquivo, $nomeOriginal = null) {
    $uploadDir = 'imagens_produtos/';
    
    // Criar diretório se não existir
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Validar arquivo
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
    $tamanhoMaximo = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($arquivo['type'], $tiposPermitidos)) {
        throw new Exception('Tipo de arquivo não permitido. Use JPG, PNG ou WEBP.');
    }
    
    if ($arquivo['size'] > $tamanhoMaximo) {
        throw new Exception('Arquivo muito grande. Tamanho máximo: 5MB.');
    }
    
    // Gerar nome único para o arquivo
    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nomeArquivo = ($nomeOriginal ? sanitizeFileName($nomeOriginal) : 'produto_' . time()) . '.' . strtolower($extensao);
    $caminhoCompleto = $uploadDir . $nomeArquivo;
    
    // Mover arquivo
    if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        return $caminhoCompleto;
    } else {
        throw new Exception('Erro ao fazer upload da imagem.');
    }
}

// Função para sanitizar nome de arquivo
function sanitizeFileName($string) {
    // Remove acentos e caracteres especiais
    $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
    $string = preg_replace('/[^a-zA-Z0-9\-_]/', '_', $string);
    $string = preg_replace('/_+/', '_', $string);
    return trim($string, '_');
}

// Verificar se o usuário está logado
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: login.php');
    exit;
}

// Instanciar classes
$produto = new Produto();
$categoria = new Categoria();
$contato = new Contato();

// Processar ações
$acao = $_GET['acao'] ?? '';
$mensagem = '';
$tipo_mensagem = '';

// Ação: Excluir produto
if ($acao === 'excluir' && isset($_GET['id'])) {
    try {
        $id = (int)$_GET['id'];
        if ($produto->excluir($id)) {
            $mensagem = 'Produto excluído com sucesso!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao excluir produto.';
            $tipo_mensagem = 'erro';
        }
    } catch (Exception $e) {
        $mensagem = 'Erro: ' . $e->getMessage();
        $tipo_mensagem = 'erro';
    }
}

// Ação: Criar/Editar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    try {
        if ($_POST['acao'] === 'criar' || $_POST['acao'] === 'editar') {
            // Validar dados
            $dados = [
                'nome' => trim($_POST['nome'] ?? ''),
                'descricao' => trim($_POST['descricao'] ?? ''),
                'descricao_completa' => trim($_POST['descricao_completa'] ?? ''),
                'preco' => (float)($_POST['preco'] ?? 0),
                'estoque' => (int)($_POST['estoque'] ?? 0),
                'categoria_id' => (int)($_POST['categoria_id'] ?? 0),
                'ativo' => isset($_POST['ativo']) ? 1 : 0,
                'destaque' => isset($_POST['destaque']) ? 1 : 0
            ];
            
            // Validações básicas
            $erros = [];
            if (empty($dados['nome'])) $erros[] = 'Nome é obrigatório';
            if (empty($dados['descricao'])) $erros[] = 'Descrição é obrigatória';
            if ($dados['preco'] <= 0) $erros[] = 'Preço deve ser maior que zero';
            if ($dados['categoria_id'] <= 0) $erros[] = 'Categoria é obrigatória';
            
            // Processar upload de imagem
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                try {
                    $dados['imagem'] = uploadImagem($_FILES['imagem'], $dados['nome']);
                } catch (Exception $e) {
                    $erros[] = 'Erro no upload da imagem: ' . $e->getMessage();
                }
            } elseif ($_POST['acao'] === 'criar') {
                // Para novos produtos, definir imagem padrão se não foi enviada
                $dados['imagem'] = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80';
            }
            // Para edição, se não há nova imagem, manter a atual (não adicionar ao array $dados)
            
            if (empty($erros)) {
                if ($_POST['acao'] === 'criar') {
                    $id = $produto->criarComDados($dados);
                    if ($id > 0) {
                        $mensagem = 'Produto criado com sucesso!';
                        $tipo_mensagem = 'sucesso';
                    }
                } else {
                    $id = (int)$_POST['id'];
                    if ($produto->atualizarPorDados($id, $dados)) {
                        $mensagem = 'Produto atualizado com sucesso!';
                        $tipo_mensagem = 'sucesso';
                    }
                }
            } else {
                $mensagem = 'Erros encontrados:<br>• ' . implode('<br>• ', $erros);
                $tipo_mensagem = 'erro';
            }
        }
    } catch (Exception $e) {
        $mensagem = 'Erro: ' . $e->getMessage();
        $tipo_mensagem = 'erro';
    }
}

// Buscar dados para exibição
$produtos = $produto->buscarTodos();
$categorias = $categoria->buscarTodas();
$contatos = $contato->buscarTodos();
$produtoEdicao = null;

// Se está editando, buscar dados do produto
if ($acao === 'editar' && isset($_GET['id'])) {
    $produtoEdicao = $produto->buscarPorId((int)$_GET['id']);
}

// Estatísticas
$totalProdutos = count($produtos);
$produtosAtivos = count(array_filter($produtos, fn($p) => $p['ativo'] == 1));
$produtosDestaque = count(array_filter($produtos, fn($p) => $p['destaque'] == 1));
$totalContatos = count($contatos);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo | Eduardo Doces</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #d69e2e;
        }
        
        .admin-tabs {
            display: flex;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .admin-tab {
            flex: 1;
            padding: 1rem;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .admin-tab.active {
            background: #d69e2e;
            color: white;
        }
        
        .tab-content {
            display: none;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .form-full {
            grid-column: 1 / -1;
        }
        
        .produtos-grid {
            display: grid;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .produto-item {
            display: grid;
            grid-template-columns: 80px 1fr auto;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            align-items: center;
        }
        
        .produto-imagem {
            width: 80px;
            height: 80px;
            background: #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        
        .produto-info h4 {
            margin: 0 0 0.5rem 0;
            color: #2d3748;
        }
        
        .produto-info p {
            margin: 0;
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .produto-acoes {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #d69e2e;
            color: white;
        }
        
        .btn-secondary {
            background: #4a5568;
            color: white;
        }
        
        .btn-danger {
            background: #e53e3e;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #2d3748;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .checkbox-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .checkbox-group input {
            width: auto;
            margin-right: 0.5rem;
        }
        
        .contatos-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .contato-item {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .contato-item:last-child {
            border-bottom: none;
        }
        
        .contato-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .contato-nome {
            font-weight: 600;
            color: #2d3748;
        }
        
        .contato-data {
            font-size: 0.8rem;
            color: #4a5568;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .alert-sucesso {
            background: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }
        
        .alert-erro {
            background: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Cabeçalho Admin -->
        <div class="admin-header">
            <div>
                <h1>🍰 Painel Administrativo</h1>
                <p>Bem-vindo(a), <?= htmlspecialchars($_SESSION['admin_nome'] ?? 'Administrador') ?>!</p>
            </div>
            <div>
                <a href="index.php" class="btn btn-secondary" style="margin-right: 1rem;">🏠 Ver Site</a>
                <a href="login.php?logout=1" class="btn btn-danger">🚪 Sair</a>
            </div>
        </div>

        <!-- Estatísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $totalProdutos ?></div>
                <div>Total de Produtos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $produtosAtivos ?></div>
                <div>Produtos Ativos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $produtosDestaque ?></div>
                <div>Em Destaque</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalContatos ?></div>
                <div>Mensagens Recebidas</div>
            </div>
        </div>

        <!-- Mensagens -->
        <?php if (!empty($mensagem)): ?>
            <div class="alert <?= $tipo_mensagem === 'sucesso' ? 'alert-sucesso' : 'alert-erro' ?>">
                <?= $mensagem ?>
            </div>
        <?php endif; ?>

        <!-- Abas -->
        <div class="admin-tabs">
            <button class="admin-tab active" data-tab="produtos">📦 Gerenciar Produtos</button>
            <button class="admin-tab" data-tab="novo-produto">➕ Novo Produto</button>
            <button class="admin-tab" data-tab="contatos">📧 Mensagens</button>
        </div>

        <!-- Conteúdo das Abas -->
        
        <!-- Aba: Produtos -->
        <div id="produtos" class="tab-content active">
            <h2>📦 Produtos Cadastrados</h2>
            
            <?php if (empty($produtos)): ?>
                <p style="text-align: center; color: #4a5568; padding: 2rem;">
                    Nenhum produto cadastrado ainda. <a href="#" onclick="ativarAba('novo-produto')">Cadastre o primeiro produto</a>!
                </p>
            <?php else: ?>
                <div class="produtos-grid">
                    <?php foreach ($produtos as $prod): ?>
                        <div class="produto-item">
                            <div class="produto-imagem">🍰</div>
                            <div class="produto-info">
                                <h4><?= htmlspecialchars($prod['nome']) ?></h4>
                                <p><strong>R$ <?= number_format($prod['preco'], 2, ',', '.') ?></strong></p>
                                <p><?= htmlspecialchars(substr($prod['descricao'], 0, 100)) ?>...</p>
                                <p>
                                    <span style="color: <?= $prod['ativo'] ? '#2f855a' : '#c53030' ?>;">
                                        <?= $prod['ativo'] ? '✅ Ativo' : '❌ Inativo' ?>
                                    </span>
                                    <?php if ($prod['destaque']): ?>
                                        <span style="color: #d69e2e;">⭐ Destaque</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="produto-acoes">
                                <a href="?acao=editar&id=<?= $prod['id'] ?>" class="btn btn-primary" onclick="ativarAba('novo-produto')">✏️ Editar</a>
                                <a href="?acao=excluir&id=<?= $prod['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                    🗑️ Excluir
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Aba: Novo/Editar Produto -->
        <div id="novo-produto" class="tab-content">
            <h2><?= $produtoEdicao ? '✏️ Editar Produto' : '➕ Novo Produto' ?></h2>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="<?= $produtoEdicao ? 'editar' : 'criar' ?>">
                <?php if ($produtoEdicao): ?>
                    <input type="hidden" name="id" value="<?= $produtoEdicao['id'] ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nome">Nome do Produto *</label>
                        <input type="text" 
                               id="nome" 
                               name="nome" 
                               required 
                               value="<?= htmlspecialchars($produtoEdicao['nome'] ?? '') ?>"
                               placeholder="Ex: Brigadeiro Gourmet">
                    </div>
                    
                    <div class="form-group">
                        <label for="preco">Preço (R$) *</label>
                        <input type="number" 
                               id="preco" 
                               name="preco" 
                               step="0.01" 
                               min="0" 
                               required 
                               value="<?= $produtoEdicao['preco'] ?? '' ?>"
                               placeholder="0,00">
                    </div>
                    
                    <div class="form-group">
                        <label for="estoque">Estoque</label>
                        <input type="number" 
                               id="estoque" 
                               name="estoque" 
                               min="0" 
                               value="<?= $produtoEdicao['estoque'] ?? '0' ?>"
                               placeholder="Quantidade disponível">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="categoria_id">Categoria *</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Selecione uma categoria</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($produtoEdicao['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="imagem">Imagem do Produto</label>
                    <?php if ($produtoEdicao && !empty($produtoEdicao['imagem'])): ?>
                        <div style="margin-bottom: 0.5rem;">
                            <img src="<?= htmlspecialchars($produtoEdicao['imagem']) ?>" 
                                 alt="Imagem atual" 
                                 style="max-width: 150px; max-height: 150px; border-radius: 8px; object-fit: cover;">
                            <p style="font-size: 0.9rem; color: #4a5568; margin: 0.5rem 0;">Imagem atual</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" 
                           id="imagem" 
                           name="imagem" 
                           accept="image/jpeg,image/jpg,image/png,image/webp"
                           style="margin-bottom: 0.5rem;">
                    <p style="font-size: 0.8rem; color: #4a5568; margin: 0;">
                        📁 Formatos aceitos: JPG, PNG, WEBP | Tamanho máximo: 5MB
                        <?php if (!$produtoEdicao): ?>| Campo obrigatório para novos produtos<?php endif; ?>
                    </p>
                </div>
                
                <div class="form-group form-full">
                    <label for="descricao">Descrição *</label>
                    <textarea id="descricao" 
                              name="descricao" 
                              required 
                              placeholder="Descreva o produto, ingredientes, sabores..."><?= htmlspecialchars($produtoEdicao['descricao'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group form-full">
                    <label for="descricao_completa">Descrição Completa</label>
                    <textarea id="descricao_completa" 
                              name="descricao_completa" 
                              rows="4"
                              placeholder="Descrição detalhada do produto, história, ingredientes especiais, modo de preparo..."><?= htmlspecialchars($produtoEdicao['descricao_completa'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group form-full">
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" 
                                   name="ativo" 
                                   <?= ($produtoEdicao['ativo'] ?? 1) ? 'checked' : '' ?>>
                            Produto ativo (visível no site)
                        </label>
                        
                        <label>
                            <input type="checkbox" 
                                   name="destaque" 
                                   <?= ($produtoEdicao['destaque'] ?? 0) ? 'checked' : '' ?>>
                            Produto em destaque (aparece na página inicial)
                        </label>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <?php if ($produtoEdicao): ?>
                        <a href="admin.php" class="btn btn-secondary">❌ Cancelar</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary">
                        <?= $produtoEdicao ? '💾 Atualizar Produto' : '➕ Criar Produto' ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Aba: Contatos -->
        <div id="contatos" class="tab-content">
            <h2>📧 Mensagens Recebidas</h2>
            
            <?php if (empty($contatos)): ?>
                <p style="text-align: center; color: #4a5568; padding: 2rem;">
                    Nenhuma mensagem recebida ainda.
                </p>
            <?php else: ?>
                <div class="contatos-list">
                    <?php foreach ($contatos as $msg): ?>
                        <div class="contato-item">
                            <div class="contato-header">
                                <div class="contato-nome">
                                    <?= htmlspecialchars($msg['nome']) ?>
                                    <span style="color: #4a5568; font-weight: normal;">
                                        (<?= htmlspecialchars($msg['email']) ?>)
                                    </span>
                                </div>
                                <div class="contato-data">
                                    <?= date('d/m/Y H:i', strtotime($msg['data_criacao'])) ?>
                                </div>
                            </div>
                            
                            <div style="margin-bottom: 0.5rem;">
                                <strong>Assunto:</strong> <?= htmlspecialchars($msg['assunto']) ?>
                            </div>
                            
                            <?php if (!empty($msg['telefone'])): ?>
                                <div style="margin-bottom: 0.5rem;">
                                    <strong>Telefone:</strong> <?= htmlspecialchars($msg['telefone']) ?>
                                </div>
                            <?php endif; ?>
                            
                            <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px; border-left: 3px solid #d69e2e;">
                                <?= nl2br(htmlspecialchars($msg['mensagem'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Gerenciamento das abas
        document.querySelectorAll('.admin-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                ativarAba(tabName);
            });
        });

        function ativarAba(tabName) {
            // Remover classe active de todas as abas e conteúdos
            document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Ativar aba e conteúdo específicos
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');
            document.getElementById(tabName).classList.add('active');
            
            // Se está editando, mudar para a aba novo-produto
            if (new URLSearchParams(window.location.search).get('acao') === 'editar') {
                document.querySelector('[data-tab="novo-produto"]').classList.add('active');
                document.getElementById('novo-produto').classList.add('active');
            }
        }

        // Ativar aba de edição se necessário
        if (new URLSearchParams(window.location.search).get('acao') === 'editar') {
            ativarAba('novo-produto');
        }

        // Validação do formulário
        document.querySelector('form').addEventListener('submit', function(e) {
            const nome = document.getElementById('nome').value.trim();
            const preco = parseFloat(document.getElementById('preco').value);
            const categoria = document.getElementById('categoria_id').value;
            const descricao = document.getElementById('descricao').value.trim();
            
            if (!nome || !preco || !categoria || !descricao) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }
            
            if (preco <= 0) {
                e.preventDefault();
                alert('O preço deve ser maior que zero.');
                return;
            }
        });

        // Auto-refresh para mensagens novas (opcional)
        setInterval(() => {
            if (document.getElementById('contatos').classList.contains('active')) {
                // Poderia recarregar apenas a seção de contatos via AJAX
                // Por simplicidade, apenas indicamos que há atualizações
            }
        }, 60000); // Verificar a cada minuto
    </script>
</body>
</html>