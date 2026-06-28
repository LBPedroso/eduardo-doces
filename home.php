<?php
/**
 * HOME.PHP - Página principal alternativa para evitar conflito com index.php
 * Eduardo Doces - Sistema de Gerenciamento
 */

session_start();
require_once 'classes/Produto.php';
require_once 'classes/Categoria.php';
require_once 'config/funcoes.php';

// Buscar produtos em destaque
$produto = new Produto();
$produtosDestaque = $produto->buscarDestaques(6);

// Buscar categorias principais
$categoria = new Categoria();
$categorias = $categoria->buscarPrincipais(4);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Eduardo Doces - Doces artesanais tradicionais brasileiros. Brigadeiros, bolos, doces de festa e muito mais!">
    <meta name="keywords" content="doces, brigadeiro, bolo, festa, artesanal, Eduardo Doces">
    <title>Eduardo Doces - Doces Artesanais Tradicionais</title>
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
                <li><a href="home.php" class="active">Home</a></li>
                <li><a href="sobre.php">Sobre</a></li>
                <li><a href="produtos.php">Portfólio</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="login.php" style="background: rgba(255,255,255,0.2); border-radius: 6px;">🔐 Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Banner Principal -->
        <div class="banner">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80" alt="Eduardo Doces - Doces Artesanais">
            <div class="banner-texto">
                <h2>🍰 Eduardo Doces</h2>
                <p>Tradição, sabor e carinho em cada doce!</p>
                <a href="produtos.php" style="display: inline-block; margin-top: 1rem; padding: 1rem 2rem; background: rgba(255,255,255,0.9); color: #d69e2e; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    Ver Nossos Produtos
                </a>
            </div>
        </div>

        <!-- Aviso sobre hospedagem alternativa -->
        <div style="background: #fef5e7; border: 2px solid #f6ad55; padding: 1rem; margin: 2rem 0; border-radius: 8px; text-align: center;">
            <h3 style="color: #d69e2e; margin: 0 0 0.5rem 0;">🌐 Acesso via home.php</h3>
            <p style="color: #744210; margin: 0; font-size: 0.9rem;">
                Esta é a página inicial alternativa para evitar conflitos no servidor.
                <br>Marque este link nos favoritos: <strong><?= $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ?></strong>
            </p>
        </div>

        <!-- Produtos em Destaque -->
        <?php if (!empty($produtosDestaque)): ?>
        <section>
            <h2>🌟 Produtos em Destaque</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                <?php foreach ($produtosDestaque as $prod): ?>
                <article style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                    <div style="position: relative; height: 200px; overflow: hidden;">
                        <?php if ($prod['imagem']): ?>
                            <img src="<?= htmlspecialchars($prod['imagem']) ?>" 
                                 alt="<?= htmlspecialchars($prod['nome']) ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #fbd38d 0%, #f6ad55 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                🍰
                            </div>
                        <?php endif; ?>
                        
                        <div style="position: absolute; top: 10px; right: 10px; background: #d69e2e; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                            Destaque
                        </div>
                    </div>
                    
                    <div style="padding: 1.5rem;">
                        <h3 style="color: #2d3748; margin: 0 0 0.5rem 0; font-size: 1.2rem;">
                            <?= htmlspecialchars($prod['nome']) ?>
                        </h3>
                        <p style="color: #4a5568; margin: 0 0 1rem 0; font-size: 0.9rem; line-height: 1.4;">
                            <?= htmlspecialchars(substr($prod['descricao'], 0, 100)) ?>...
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong style="color: #d69e2e; font-size: 1.2rem;">
                                <?= formatarPreco($prod['preco']) ?>
                            </strong>
                            <a href="https://wa.me/5544999699102?text=Olá! Gostaria de saber mais sobre: <?= urlencode($prod['nome']) ?>" 
                               style="padding: 0.5rem 1rem; background: #48bb78; color: white; text-decoration: none; border-radius: 6px; font-size: 0.9rem; font-weight: 600;">
                                📱 WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center;">
                <a href="produtos.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    Ver Todos os Produtos
                </a>
            </div>
        </section>
        <?php endif; ?>

        <!-- Categorias Principais -->
        <?php if (!empty($categorias)): ?>
        <section>
            <h2>🏷️ Nossas Especialidades</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
                <?php foreach ($categorias as $cat): ?>
                <a href="produtos.php?categoria=<?= $cat['id'] ?>" 
                   style="text-decoration: none; background: white; padding: 2rem 1.5rem; border-radius: 12px; text-align: center; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">🍰</div>
                    <h3 style="color: #d69e2e; margin-bottom: 0.5rem; text-align: center;">
                        <?= htmlspecialchars($cat['nome']) ?>
                    </h3>
                    <p style="color: #4a5568; font-size: 0.9rem; text-align: center; margin: 0;">
                        <?= htmlspecialchars($cat['descricao']) ?>
                    </p>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Seção de Contato -->
        <section>
            <h2>💬 Entre em Contato</h2>
            <p style="text-align: center; color: #4a5568; margin-bottom: 2rem;">
                Tem alguma dúvida ou deseja fazer um pedido especial? Estamos aqui para ajudar!
            </p>
            
            <div style="text-align: center;">
                <a href="contato.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin-right: 1rem; transition: all 0.3s ease;">
                    📧 Enviar Mensagem
                </a>
                <a href="tel:+5544999699102" style="display: inline-block; padding: 1rem 2rem; background: #48bb78; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;">
                    📱 (44) 9 9969-9102
                </a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Eduardo Doces. Todos os direitos reservados.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>