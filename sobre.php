<?php
session_start();
require_once 'classes/Produto.php';
require_once 'config/funcoes.php';

// Buscar alguns produtos para exibir na seção de especialidades
$produto = new Produto();
$produtosEspeciais = $produto->buscarDestaques(3);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conheça a história da Eduardo Doces, nossa paixão pelos doces artesanais e tradição familiar">
    <meta name="keywords" content="Eduardo Doces, história, tradição, doces artesanais, família">
    <title>Sobre Nós | Eduardo Doces - Nossa História e Tradição</title>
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
                <li><a href="sobre.php" class="active">Sobre</a></li>
                <li><a href="produtos.php">Portfólio</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="login.php" style="background: rgba(255,255,255,0.2); border-radius: 6px;">🔐 Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Banner da página Sobre -->
        <div class="banner">
            <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1200&q=80" alt="Cozinha artesanal Eduardo Doces">
            <div class="banner-texto">
                <h2>Nossa História</h2>
                <p>Tradição, qualidade e amor em cada doce</p>
            </div>
        </div>

        <!-- Nossa História -->
        <section>
            <h2>👨‍👩‍👧‍👦 A História da Eduardo Doces</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; margin-bottom: 3rem;">
                <div>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #4a5568; margin-bottom: 1.5rem;">
                        A <strong>Eduardo Doces</strong> nasceu há mais de uma década do sonho de uma família apaixonada 
                        pela tradição da doçaria brasileira. Tudo começou na cozinha de casa, onde receitas passadas 
                        de geração em geração ganharam vida através das mãos habilidosas do Eduardo.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #4a5568; margin-bottom: 1.5rem;">
                        O que era apenas um hobby familiar se transformou em uma paixão que conquistou o paladar 
                        de amigos, vizinhos e, posteriormente, de toda a região. Cada doce produzido carrega não 
                        apenas ingredientes de qualidade, mas também o carinho e a dedicação de quem verdadeiramente 
                        ama o que faz.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #4a5568;">
                        Hoje, mantemos a mesma essência familiar, mas com uma estrutura que nos permite atender 
                        a demanda crescente sem perder a qualidade artesanal que nos caracteriza.
                    </p>
                </div>
                <div style="text-align: center;">
                    <img src="https://images.unsplash.com/photo-1556909045-f23c0c0ca1d8?auto=format&fit=crop&w=500&q=80" 
                         alt="Família trabalhando com doces" 
                         style="width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
                </div>
            </div>
        </section>

        <!-- Nossos Valores -->
        <section>
            <h2>🎯 Nossos Valores</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Qualidade Premium</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Utilizamos apenas ingredientes selecionados e seguimos rigorosos padrões de qualidade 
                        em todo o processo de produção.
                    </p>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🏠</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Tradição Familiar</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Preservamos as receitas tradicionais passadas através de gerações, mantendo vivos 
                        os sabores autênticos da doçaria brasileira.
                    </p>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">❤️</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Feito com Amor</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Cada doce é preparado com dedicação e carinho, como se fosse para nossa própria família. 
                        Esse é o segredo do nosso sabor único.
                    </p>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🌱</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Sustentabilidade</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Buscamos fornecedores locais e práticas sustentáveis, contribuindo para o desenvolvimento 
                        da nossa comunidade.
                    </p>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🤝</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Relacionamento</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Valorizamos o relacionamento próximo com nossos clientes, entendendo suas necessidades 
                        e superando expectativas.
                    </p>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🚀</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Inovação</h3>
                    <p style="color: #4a5568; line-height: 1.6;">
                        Respeitamos a tradição, mas não temos medo de inovar, criando novos sabores e 
                        apresentações para surpreender nossos clientes.
                    </p>
                </div>
            </div>
        </section>

        <!-- Nosso Processo -->
        <section>
            <h2>⚙️ Nosso Processo Artesanal</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
                    <h3 style="color: #d69e2e; margin-bottom: 0.5rem;">Seleção dos Ingredientes</h3>
                    <p style="color: #4a5568; font-size: 0.95rem;">Escolhemos cuidadosamente cada ingrediente, priorizando qualidade e frescor.</p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
                    <h3 style="color: #d69e2e; margin-bottom: 0.5rem;">Preparo Artesanal</h3>
                    <p style="color: #4a5568; font-size: 0.95rem;">Seguimos técnicas tradicionais de preparo, respeitando o tempo de cada receita.</p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
                    <h3 style="color: #d69e2e; margin-bottom: 0.5rem;">Controle de Qualidade</h3>
                    <p style="color: #4a5568; font-size: 0.95rem;">Cada doce passa por rigoroso controle de qualidade antes de chegar até você.</p>
                </div>
                
                <div style="text-align: center; padding: 1.5rem;">
                    <div style="background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
                    <h3 style="color: #d69e2e; margin-bottom: 0.5rem;">Embalagem Cuidadosa</h3>
                    <p style="color: #4a5568; font-size: 0.95rem;">Embalamos com carinho para preservar a qualidade e apresentação dos doces.</p>
                </div>
            </div>
        </section>

        <!-- Especialidades em Destaque -->
        <?php if (!empty($produtosEspeciais)): ?>
        <section>
            <h2>🌟 Nossas Especialidades</h2>
            <p style="text-align: center; color: #4a5568; margin-bottom: 2rem;">
                Alguns dos nossos doces mais especiais que representam nossa tradição e qualidade
            </p>
            
            <div class="produtos-lista" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                <?php foreach ($produtosEspeciais as $produtoItem): ?>
                <article class="produto-card">
                    <img src="<?= htmlspecialchars($produtoItem['imagem']) ?>" 
                         alt="<?= htmlspecialchars($produtoItem['nome']) ?>" 
                         loading="lazy">
                    <div class="produto-info">
                        <h3><?= htmlspecialchars($produtoItem['nome']) ?></h3>
                        <p><?= htmlspecialchars($produtoItem['descricao']) ?></p>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span class="categoria"><?= htmlspecialchars($produtoItem['categoria_nome']) ?></span>
                            <strong style="color: #d69e2e; font-size: 1.1rem;">
                                <?= formatarPreco($produtoItem['preco']) ?>
                            </strong>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="produtos.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    Ver Todos os Produtos
                </a>
            </div>
        </section>
        <?php endif; ?>

        <!-- Depoimentos -->
        <section>
            <h2>💬 O que Nossos Clientes Dizem</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); border-left: 4px solid #d69e2e;">
                    <p style="font-style: italic; color: #4a5568; margin-bottom: 1rem; line-height: 1.6;">
                        "Os doces da Eduardo Doces são simplesmente perfeitos! Sabor autêntico e qualidade incomparável. 
                        Sempre que preciso de doces para uma ocasião especial, sei que posso contar com eles."
                    </p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="background: #d69e2e; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">M</div>
                        <div>
                            <strong style="color: #2d3748;">Maria Silva</strong>
                            <p style="color: #4a5568; font-size: 0.9rem; margin: 0;">Cliente há 3 anos</p>
                        </div>
                    </div>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); border-left: 4px solid #d69e2e;">
                    <p style="font-style: italic; color: #4a5568; margin-bottom: 1rem; line-height: 1.6;">
                        "Tradição e inovação em perfeita harmonia. Os doces me lembram da minha infância, mas com 
                        uma apresentação moderna. Recomendo de olhos fechados!"
                    </p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="background: #d69e2e; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">J</div>
                        <div>
                            <strong style="color: #2d3748;">João Santos</strong>
                            <p style="color: #4a5568; font-size: 0.9rem; margin: 0;">Cliente há 5 anos</p>
                        </div>
                    </div>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); border-left: 4px solid #d69e2e;">
                    <p style="font-style: italic; color: #4a5568; margin-bottom: 1rem; line-height: 1.6;">
                        "Qualidade excepcional e atendimento personalizado. Cada pedido é tratado com carinho especial. 
                        A Eduardo Doces faz parte das nossas celebrações familiares!"
                    </p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="background: #d69e2e; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">A</div>
                        <div>
                            <strong style="color: #2d3748;">Ana Costa</strong>
                            <p style="color: #4a5568; font-size: 0.9rem; margin: 0;">Cliente há 2 anos</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section style="text-align: center; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border-radius: 16px; padding: 3rem 2rem;">
            <h2 style="color: white; margin-bottom: 1rem;">Pronto para Experimentar?</h2>
            <p style="font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.9;">
                Venha conhecer nossos doces artesanais e fazer parte da nossa família de clientes satisfeitos!
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="produtos.php" 
                   style="padding: 1rem 2rem; background: white; color: #d69e2e; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s ease;">
                    Ver Produtos
                </a>
                <a href="contato.php" 
                   style="padding: 1rem 2rem; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid white; transition: all 0.3s ease;">
                    Entre em Contato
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