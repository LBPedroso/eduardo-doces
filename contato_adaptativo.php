<?php
session_start();
require_once 'classes/Contato.php';
require_once 'config/funcoes.php';
require_once 'config/validacao_config.php';

$mensagem = '';
$tipo_mensagem = '';
$mostrarFormulario = true;

// Verificar se há um produto pré-selecionado via URL
$produtoSelecionado = $_GET['produto'] ?? '';

// Processar envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar token CSRF
    if (!isset($_POST['csrf_token']) || !validarCSRF($_POST['csrf_token'])) {
        $mensagem = 'Token de segurança inválido. Tente novamente.';
        $tipo_mensagem = 'erro';
    } else {
        // Sanitizar dados
        $dadosLimpos = [
            'nome' => sanitizarDados($_POST['nome'] ?? ''),
            'email' => sanitizarDados($_POST['email'] ?? ''),
            'telefone' => sanitizarDados($_POST['telefone'] ?? ''),
            'assunto' => sanitizarDados($_POST['assunto'] ?? ''),
            'mensagem' => sanitizarDados($_POST['mensagem'] ?? '')
        ];
        
        // Validar dados usando sistema adaptativo
        $erros = validarDadosContato($dadosLimpos);
        
        if (empty($erros)) {
            try {
                // Criar instância do contato
                $contato = new Contato();
                
                // Inserir no banco
                $sucesso = $contato->inserir([
                    'nome' => $dadosLimpos['nome'],
                    'email' => $dadosLimpos['email'],
                    'telefone' => $dadosLimpos['telefone'],
                    'assunto' => $dadosLimpos['assunto'],
                    'mensagem' => $dadosLimpos['mensagem'],
                    'data_envio' => date('Y-m-d H:i:s'),
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'N/A'
                ]);
                
                if ($sucesso) {
                    $mensagem = 'Mensagem enviada com sucesso! Entraremos em contato em breve.';
                    $tipo_mensagem = 'sucesso';
                    $mostrarFormulario = false;
                    
                    // Limpar dados do formulário
                    unset($_POST);
                } else {
                    $mensagem = 'Erro ao enviar mensagem. Tente novamente.';
                    $tipo_mensagem = 'erro';
                }
            } catch (Exception $e) {
                $mensagem = 'Erro interno. Tente novamente mais tarde.';
                $tipo_mensagem = 'erro';
            }
        } else {
            $mensagem = 'Por favor, corrija os seguintes erros:<br>• ' . implode('<br>• ', $erros);
            $tipo_mensagem = 'erro';
        }
    }
}

// Gerar token CSRF
$csrfToken = gerarCSRF();

// Debug de dependências (só no ambiente de desenvolvimento)
$statusDep = getStatusDependencias();
$isLocal = $_SERVER['HTTP_HOST'] === 'localhost:8080' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entre em contato com a Eduardo Doces para pedidos, dúvidas ou informações sobre nossos doces artesanais">
    <meta name="keywords" content="contato, Eduardo Doces, pedidos, informações, doces artesanais">
    <title>Contato | Eduardo Doces - Fale Conosco</title>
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
                <li><a href="home.php">Home</a></li>
                <li><a href="sobre.php">Sobre</a></li>
                <li><a href="produtos.php">Portfólio</a></li>
                <li><a href="contato.php" class="active">Contato</a></li>
                <li><a href="login.php" style="background: rgba(255,255,255,0.2); border-radius: 6px;">🔐 Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Banner da página Contato -->
        <div class="banner">
            <img src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=1200&q=80" alt="Entre em contato com Eduardo Doces">
            <div class="banner-texto">
                <h2>Fale Conosco</h2>
                <p>Estamos aqui para atender você</p>
            </div>
        </div>

        <!-- Debug de dependências (apenas ambiente local) -->
        <?php if ($isLocal): ?>
        <div style="background: #f0f4f8; border: 2px solid #4299e1; padding: 1rem; margin: 1rem 0; border-radius: 8px;">
            <details>
                <summary style="cursor: pointer; font-weight: bold; color: #2c5282;">🔧 Debug - Status das Dependências</summary>
                <div style="margin-top: 0.5rem; font-family: monospace; font-size: 0.9rem;">
                    <p><strong>Composer:</strong> <?= $statusDep['composer_disponivel'] ? '✅ Disponível' : '❌ Não disponível' ?></p>
                    <p><strong>Respect/Validation:</strong> <?= $statusDep['respect_validation'] ? '✅ Ativo' : '❌ Usando validação simples' ?></p>
                    <p><strong>Sistema de Validação:</strong> <?= $statusDep['validacao_usada'] ?></p>
                    <p><strong>Ambiente:</strong> <?= $statusDep['ambiente'] ?></p>
                </div>
            </details>
        </div>
        <?php endif; ?>

        <!-- Informações de Contato -->
        <section>
            <h2>📞 Nossos Canais de Atendimento</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📱</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">WhatsApp</h3>
                    <p style="color: #4a5568; margin-bottom: 1rem;">Atendimento rápido e personalizado</p>
                    <a href="https://wa.me/5544999699102" 
                       style="display: inline-block; padding: 0.75rem 1.5rem; background: #25d366; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        (44) 9 9969-9102
                    </a>
                </div>

                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📧</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Email</h3>
                    <p style="color: #4a5568; margin-bottom: 1rem;">Para orçamentos e informações</p>
                    <a href="mailto:contato@eduardodoces.com.br" 
                       style="display: inline-block; padding: 0.75rem 1.5rem; background: #4299e1; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        contato@eduardodoces.com.br
                    </a>
                </div>

                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📞</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Telefone Fixo</h3>
                    <p style="color: #4a5568; margin-bottom: 1rem;">Horário comercial</p>
                    <a href="tel:4499896459" 
                       style="display: inline-block; padding: 0.75rem 1.5rem; background: #48bb78; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        (44) 9 9896-6459
                    </a>
                </div>
            </div>
        </section>

        <!-- Mensagem de feedback -->
        <?php if (!empty($mensagem)): ?>
        <div style="background: <?= $tipo_mensagem === 'sucesso' ? '#c6f6d5' : '#fed7d7' ?>; 
                    border: 2px solid <?= $tipo_mensagem === 'sucesso' ? '#48bb78' : '#f56565' ?>; 
                    padding: 1.5rem; margin: 2rem 0; border-radius: 8px; text-align: center;">
            <h3 style="color: <?= $tipo_mensagem === 'sucesso' ? '#22543d' : '#742a2a' ?>; margin: 0 0 0.5rem 0;">
                <?= $tipo_mensagem === 'sucesso' ? '✅ Sucesso!' : '⚠️ Atenção!' ?>
            </h3>
            <p style="color: <?= $tipo_mensagem === 'sucesso' ? '#22543d' : '#742a2a' ?>; margin: 0;">
                <?= $mensagem ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- Formulário de Contato -->
        <?php if ($mostrarFormulario): ?>
        <section>
            <h2>💬 Envie sua Mensagem</h2>
            <p style="text-align: center; color: #4a5568; margin-bottom: 2rem;">
                Preencha o formulário abaixo e entraremos em contato o mais rápido possível.
            </p>

            <form method="POST" style="max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="nome" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">
                        Nome Completo *
                    </label>
                    <input type="text" 
                           id="nome" 
                           name="nome" 
                           required 
                           maxlength="100"
                           value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">
                        Email *
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="telefone" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">
                        Telefone/WhatsApp
                    </label>
                    <input type="tel" 
                           id="telefone" 
                           name="telefone"
                           value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>"
                           placeholder="(44) 9 9999-9999"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="assunto" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">
                        Assunto *
                    </label>
                    <input type="text" 
                           id="assunto" 
                           name="assunto" 
                           required 
                           maxlength="150"
                           value="<?= htmlspecialchars($_POST['assunto'] ?? $produtoSelecionado) ?>"
                           placeholder="Ex: Orçamento para festa, Dúvida sobre produto..."
                           style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label for="mensagem" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">
                        Mensagem *
                    </label>
                    <textarea id="mensagem" 
                              name="mensagem" 
                              required 
                              rows="5" 
                              maxlength="1000"
                              placeholder="Descreva sua necessidade, quantidades, data do evento, etc..."
                              style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical;"><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
                </div>

                <button type="submit" 
                        style="width: 100%; padding: 1rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    📤 Enviar Mensagem
                </button>

                <p style="text-align: center; color: #4a5568; font-size: 0.9rem; margin-top: 1rem;">
                    * Campos obrigatórios
                </p>
            </form>
        </section>
        <?php else: ?>
        <!-- Mensagem de sucesso com opções -->
        <section style="text-align: center; padding: 3rem 0;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
            <h2 style="color: #d69e2e; margin-bottom: 1rem;">Obrigado pelo contato!</h2>
            <p style="color: #4a5568; margin-bottom: 2rem; font-size: 1.1rem;">
                Sua mensagem foi enviada com sucesso. Retornaremos em breve!
            </p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="home.php" 
                   style="padding: 1rem 2rem; background: #48bb78; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    🏠 Voltar ao Início
                </a>
                <a href="produtos.php" 
                   style="padding: 1rem 2rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    🍰 Ver Produtos
                </a>
                <a href="https://wa.me/5544999699102" 
                   style="padding: 1rem 2rem; background: #25d366; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    📱 WhatsApp
                </a>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Eduardo Doces. Todos os direitos reservados.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>