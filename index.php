<?php
session_start();
require_once 'classes/Categoria.php';
require_once 'config/funcoes.php';

// Instanciar classes
$categoria = new Categoria();

// Buscar categorias para exibição
$categorias = $categoria->buscarTodas();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Eduardo Doces - Doces artesanais tradicionais brasileiros feitos com carinho e ingredientes selecionados">
    <meta name="keywords" content="doces artesanais, brigadeiro, beijinho, doces tradicionais, festas, eventos, Eduardo Doces">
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
                <li><a href="index.php">Home</a></li>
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
            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80" alt="Doces artesanais Eduardo Doces">
            <div class="banner-texto">
                <h2>Eduardo Doces</h2>
                <p>Tradição e sabor em cada doce artesanal</p>
            </div>
        </div>

        <!-- Seção de Boas-vindas -->
        <section>
            <h2>🍭 Distribuidor de Doces Tradicionais</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; text-align: center; color: #4a5568; margin-bottom: 2rem;">
                <strong>Eduardo Doces</strong> é o seu parceiro de confiança para doces tradicionais brasileiros! 
                Somos distribuidores especializados em guloseimas de boteco, doces da roça e clássicos que despertam 
                nostalgia. Fornecemos para botecos, padarias, mercearias e eventos com qualidade garantida e preços justos.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 3rem;">
                <div style="text-align: center; padding: 2rem; background: rgba(214, 158, 46, 0.1); border-radius: 12px;">
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">� Distribuição</h3>
                    <p>Fornecemos para botecos, padarias, mercearias e eventos com qualidade garantida e entregas pontuais.</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: rgba(214, 158, 46, 0.1); border-radius: 12px;">
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">� Tradição Autêntica</h3>
                    <p>Doces clássicos de boteco que preservam o sabor da infância e da cultura brasileira genuína.</p>
                </div>
                <div style="text-align: center; padding: 2rem; background: rgba(214, 158, 46, 0.1); border-radius: 12px;">
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">💰 Preço Justo</h3>
                    <p>Valores competitivos para revenda com margem de lucro atrativa para nossos parceiros comerciais.</p>
                </div>
            </div>
        </section>

        <!-- Categorias -->
        <?php if (!empty($categorias)): ?>
        <section>
            <h2>🎯 Nossas Especialidades</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <?php foreach ($categorias as $cat): ?>
                <a href="produtos.php?categoria=<?= $cat['id'] ?>" 
                   style="display: block; padding: 1.5rem; background: white; border-radius: 12px; text-decoration: none; box-shadow: 0 4px 16px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(214, 158, 46, 0.1);"
                   onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(214,158,46,0.2)'"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(0,0,0,0.08)'">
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