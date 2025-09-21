<?php
session_start();
require_once 'classes/Produto.php';
require_once 'classes/Categoria.php';
require_once 'config/funcoes.php';

// Instanciar classes
$produto = new Produto();
$categoria = new Categoria();

// Parâmetros de busca e filtros
$termoBusca = $_GET['busca'] ?? '';
$categoriaId = $_GET['categoria'] ?? null;
$paginaAtual = max(1, $_GET['pagina'] ?? 1);
$produtosPorPagina = PRODUTOS_POR_PAGINA;
$offset = ($paginaAtual - 1) * $produtosPorPagina;

// Buscar produtos baseado nos filtros
if (!empty($termoBusca)) {
    $produtos = $produto->buscarPorTermo($termoBusca, $categoriaId, $produtosPorPagina, $offset);
    $totalProdutos = count($produto->buscarPorTermo($termoBusca, $categoriaId));
    $tituloPagina = "Resultados para: " . htmlspecialchars($termoBusca);
} elseif ($categoriaId) {
    $produtos = $produto->buscarPorCategoria($categoriaId, $produtosPorPagina, $offset);
    $totalProdutos = count($produto->buscarPorCategoria($categoriaId));
    $categoriaInfo = $categoria->buscarPorId($categoriaId);
    $tituloPagina = $categoriaInfo ? "Categoria: " . $categoriaInfo['nome'] : "Produtos";
} else {
    $produtos = $produto->buscarTodos($produtosPorPagina, $offset);
    $totalProdutos = $produto->contarTodos();
    $tituloPagina = "Nosso Portfólio de Doces Artesanais";
}

// Calcular paginação
$totalPaginas = ceil($totalProdutos / $produtosPorPagina);
$paginacao = gerarPaginacao($paginaAtual, $totalPaginas);

// Buscar todas as categorias para o filtro
$categorias = $categoria->buscarTodas();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conheça o portfólio completo de doces artesanais da Eduardo Doces - tradicionais, gourmet e personalizados">
    <meta name="keywords" content="doces artesanais, brigadeiro, beijinho, doces tradicionais, festas, eventos">
    <title><?= htmlspecialchars($tituloPagina) ?> | Eduardo Doces</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <h1>Eduardo Doces</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="sobre.php">Sobre</a></li>
                <li><a href="produtos.php" class="active">Portfólio</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="login.php" style="background: rgba(255,255,255,0.2); border-radius: 6px;">🔐 Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <h2><?= htmlspecialchars($tituloPagina) ?></h2>
            
            <!-- Seção de Busca Melhorada -->
            <div class="search-section">
                <h3 class="search-title">🔍 Encontre seus doces favoritos</h3>
                <form method="GET" action="produtos.php" class="search-form">
                    <div class="search-input-group">
                        <label for="busca" class="search-label">
                            🍬 Buscar produtos:
                        </label>
                        <input type="text" 
                               id="busca" 
                               name="busca" 
                               value="<?= htmlspecialchars($termoBusca) ?>"
                               placeholder="Digite o nome do doce..."
                               class="search-input">
                    </div>
                    
                    <div class="search-input-group">
                        <label for="categoria" class="search-label">
                            📂 Categoria:
                        </label>
                        <select id="categoria" 
                                name="categoria"
                                class="search-select">
                            <option value="">Todas as categorias</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $categoriaId == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; flex-direction: column; align-items: center; justify-content: end;">
                        <button type="submit" class="search-button">
                            🔍 Buscar
                        </button>
                        <?php if (!empty($termoBusca) || $categoriaId): ?>
                            <a href="produtos.php" class="clear-button" style="text-align: center;">
                                ✨ Limpar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Informações da busca -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
                <p style="color: #4a5568; margin: 0;">
                    <strong><?= $totalProdutos ?></strong> produto(s) encontrado(s)
                    <?php if (!empty($termoBusca)): ?>
                        para "<em><?= htmlspecialchars($termoBusca) ?></em>"
                    <?php endif; ?>
                    <?php if ($categoriaId && isset($categoriaInfo)): ?>
                        na categoria "<em><?= htmlspecialchars($categoriaInfo['nome']) ?></em>"
                    <?php endif; ?>
                </p>
                
                <!-- Filtros rápidos por categoria -->
                <div class="filtros-rapidos" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="produtos.php" 
                       class="filtro-btn <?= !$categoriaId ? 'active' : '' ?>"
                       style="padding: 0.4rem 1rem; border: 2px solid #e2e8f0; border-radius: 20px; text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: all 0.3s ease; <?= !$categoriaId ? 'background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border-color: #d69e2e;' : 'color: #4a5568;' ?>">
                        Todos
                    </a>
                    <?php foreach ($categorias as $cat): ?>
                        <a href="produtos.php?categoria=<?= $cat['id'] ?>" 
                           class="filtro-btn <?= $categoriaId == $cat['id'] ? 'active' : '' ?>"
                           style="padding: 0.4rem 1rem; border: 2px solid #e2e8f0; border-radius: 20px; text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: all 0.3s ease; <?= $categoriaId == $cat['id'] ? 'background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border-color: #d69e2e;' : 'color: #4a5568;' ?>">
                            <?= htmlspecialchars($cat['nome']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Lista de Produtos -->
            <?php if (!empty($produtos)): ?>
                <div class="produtos-lista">
                    <?php foreach ($produtos as $produtoItem): ?>
                    <article class="produto-card" data-id="<?= $produtoItem['id'] ?>">
                        <img src="<?= htmlspecialchars($produtoItem['imagem']) ?>" 
                             alt="<?= htmlspecialchars($produtoItem['nome']) ?>" 
                             loading="lazy">
                        <div class="produto-info">
                            <h3><?= htmlspecialchars($produtoItem['nome']) ?></h3>
                            <p><?= htmlspecialchars(truncarTexto($produtoItem['descricao'], 80)) ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin: 1rem 0;">
                                <span class="categoria"><?= htmlspecialchars($produtoItem['categoria_nome']) ?></span>
                                <strong style="color: #d69e2e; font-size: 1.1rem;">
                                    <?= formatarPreco($produtoItem['preco']) ?>
                                </strong>
                            </div>
                            <button class="btn-detalhes" onclick="abrirDetalhes(<?= $produtoItem['id'] ?>)" 
                                    style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                Ver Detalhes
                            </button>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>

                <!-- Paginação -->
                <?php if ($totalPaginas > 1): ?>
                <div style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 3rem; flex-wrap: wrap;">
                    <?php if ($paginaAtual > 1): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['pagina' => $paginaAtual - 1])) ?>" 
                           style="padding: 0.5rem 1rem; background: #e2e8f0; color: #4a5568; text-decoration: none; border-radius: 6px; font-weight: 500;">
                            ← Anterior
                        </a>
                    <?php endif; ?>
                    
                    <?php foreach ($paginacao as $pagina): ?>
                        <?php if ($pagina === '...'): ?>
                            <span style="padding: 0.5rem;">...</span>
                        <?php elseif ($pagina == $paginaAtual): ?>
                            <span style="padding: 0.5rem 1rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border-radius: 6px; font-weight: 600;">
                                <?= $pagina ?>
                            </span>
                        <?php else: ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['pagina' => $pagina])) ?>" 
                               style="padding: 0.5rem 1rem; background: #f7fafc; color: #4a5568; text-decoration: none; border-radius: 6px; font-weight: 500; transition: all 0.3s ease;">
                                <?= $pagina ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <?php if ($paginaAtual < $totalPaginas): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['pagina' => $paginaAtual + 1])) ?>" 
                           style="padding: 0.5rem 1rem; background: #e2e8f0; color: #4a5568; text-decoration: none; border-radius: 6px; font-weight: 500;">
                            Próxima →
                        </a>
                    <?php endif; ?>
                </div>
                
                <p style="text-align: center; color: #4a5568; margin-top: 1rem; font-size: 0.9rem;">
                    Página <?= $paginaAtual ?> de <?= $totalPaginas ?> 
                    (<?= $totalProdutos ?> produto<?= $totalProdutos != 1 ? 's' : '' ?> no total)
                </p>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Nenhum produto encontrado -->
                <div style="text-align: center; padding: 4rem 2rem; background: #f7fafc; border-radius: 12px;">
                    <h3 style="color: #4a5568; margin-bottom: 1rem;">🔍 Nenhum produto encontrado</h3>
                    <p style="color: #4a5568; margin-bottom: 2rem;">
                        <?php if (!empty($termoBusca)): ?>
                            Não encontramos produtos com o termo "<strong><?= htmlspecialchars($termoBusca) ?></strong>".
                        <?php elseif ($categoriaId): ?>
                            Não há produtos cadastrados nesta categoria no momento.
                        <?php else: ?>
                            Não há produtos cadastrados no momento.
                        <?php endif; ?>
                    </p>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <?php if (!empty($termoBusca) || $categoriaId): ?>
                            <a href="produtos.php" 
                               style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                                Ver Todos os Produtos
                            </a>
                        <?php endif; ?>
                        <a href="contato.php" 
                           style="padding: 0.75rem 1.5rem; background: #48bb78; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                            Entrar em Contato
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Eduardo Doces. Todos os direitos reservados.</p>
    </footer>

    <!-- Modal de Detalhes do Produto -->
    <div id="modalDetalhes" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center;">
        <div style="background: white; max-width: 600px; width: 90%; max-height: 90%; border-radius: 16px; overflow: hidden; position: relative;">
            <button onclick="fecharDetalhes()" style="position: absolute; top: 1rem; right: 1rem; background: rgba(0,0,0,0.5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 1.2rem; z-index: 1001;">×</button>
            <div id="conteudoModal">
                <!-- Conteúdo será carregado via JavaScript -->
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Função para abrir detalhes do produto
        function abrirDetalhes(produtoId) {
            fetch(`api/produto-detalhes.php?id=${produtoId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const produto = data.produto;
                        document.getElementById('conteudoModal').innerHTML = `
                            <img src="${produto.imagem}" alt="${produto.nome}" style="width: 100%; height: 300px; object-fit: cover;">
                            <div style="padding: 2rem;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                    <h2 style="color: #d69e2e; margin: 0;">${produto.nome}</h2>
                                    <span style="background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">${produto.categoria_nome}</span>
                                </div>
                                <p style="color: #4a5568; margin-bottom: 1.5rem; line-height: 1.6;">${produto.descricao_completa || produto.descricao}</p>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f7fafc; border-radius: 8px;">
                                    <span style="color: #2d3748; font-weight: 500;">Preço:</span>
                                    <strong style="color: #d69e2e; font-size: 1.5rem;">${produto.preco}</strong>
                                </div>
                                <div style="margin-top: 1.5rem; text-align: center;">
                                    <a href="contato.php?produto=${encodeURIComponent(produto.nome)}" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                                        💬 Fazer Pedido
                                    </a>
                                </div>
                            </div>
                        `;
                        document.getElementById('modalDetalhes').style.display = 'flex';
                    } else {
                        alert('Erro ao carregar detalhes do produto');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao carregar detalhes do produto');
                });
        }

        // Função para fechar modal
        function fecharDetalhes() {
            document.getElementById('modalDetalhes').style.display = 'none';
        }

        // Fechar modal ao clicar fora
        document.getElementById('modalDetalhes').addEventListener('click', function(e) {
            if (e.target === this) {
                fecharDetalhes();
            }
        });

        // Fechar modal com ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharDetalhes();
            }
        });

        // Hover effects para filtros
        document.querySelectorAll('.filtro-btn:not(.active)').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.borderColor = '#d69e2e';
                this.style.color = '#d69e2e';
                this.style.transform = 'translateY(-2px)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.borderColor = '#e2e8f0';
                this.style.color = '#4a5568';
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>