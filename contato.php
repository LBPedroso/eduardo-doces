<?php
session_start();
require_once 'classes/Contato.php';
require_once 'config/funcoes.php';
require_once 'config/composer_config.php';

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
        // Criar instância do contato
        $contato = new Contato();
        
        // Preencher dados do formulário
        $contato->preencherDoArray($_POST);
        
        // Sanitizar dados
        $contato->sanitizar();
        
        // Validar dados usando Respect\Validation
        $dadosValidacao = [
            'nome' => $contato->nome,
            'email' => $contato->email,
            'telefone' => $contato->telefone,
            'mensagem' => $contato->mensagem
        ];
        
        $resultadoValidacao = validarDados($dadosValidacao, getValidacaoContato());
        
        if ($resultadoValidacao === true) {
            $erros = [];
        } else {
            $erros = $resultadoValidacao;
        }
        
        if (empty($erros)) {
            try {
                // Salvar no banco de dados
                $id = $contato->criar();
                
                if ($id > 0) {
                    $mensagem = 'Mensagem enviada com sucesso! Entraremos em contato em breve.';
                    $tipo_mensagem = 'sucesso';
                    $mostrarFormulario = false;
                    
                    // Log da atividade usando Monolog
                    logSistema('info', 'Novo contato recebido', [
                        'id' => $id,
                        'nome' => $contato->nome,
                        'email' => $contato->email,
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'N/A'
                    ]);
                    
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
                <li><a href="index.php">Home</a></li>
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
                       style="display: inline-block; padding: 0.75rem 1.5rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        contato@eduardodoces.com.br
                    </a>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📍</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Localização</h3>
                    <p style="color: #4a5568; margin-bottom: 1rem;">Venha nos visitar</p>
                    <address style="font-style: normal; color: #4a5568; line-height: 1.6;">
                        Avenida Guilherme de Paula Xavier, 2835<br>
                        Jardim Santa Nilce I - Campo Mourão/PR<br>
                        CEP: 87303-294
                    </address>
                </div>
                
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px; text-align: center;">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">🕒</div>
                    <h3 style="color: #d69e2e; margin-bottom: 1rem;">Horário</h3>
                    <p style="color: #4a5568; margin-bottom: 1rem;">Funcionamento</p>
                    <div style="color: #4a5568; line-height: 1.6;">
                        <strong>Segunda a Sexta:</strong> 8h às 18h<br>
                        <strong>Sábado:</strong> 8h às 16h<br>
                        <strong>Domingo:</strong> Fechado
                    </div>
                </div>
            </div>
        </section>

        <!-- Formulário de Contato -->
        <section>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
                <div>
                    <h2>💬 Envie sua Mensagem</h2>
                    <p style="color: #4a5568; margin-bottom: 2rem; line-height: 1.6;">
                        Preencha o formulário abaixo e entraremos em contato o mais breve possível. 
                        Se preferir, utilize nossos canais diretos de atendimento ao lado.
                    </p>

                    <!-- Exibir mensagens -->
                    <?php if (!empty($mensagem)): ?>
                        <div style="padding: 1rem; border-radius: 8px; margin-bottom: 2rem; <?= $tipo_mensagem === 'sucesso' ? 'background: #c6f6d5; color: #2f855a; border: 1px solid #9ae6b4;' : 'background: #fed7d7; color: #c53030; border: 1px solid #feb2b2;' ?>">
                            <?= $mensagem ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulário -->
                    <?php if ($mostrarFormulario): ?>
                    <form method="POST" action="" id="contatoForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="nome" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #2d3748;">
                                    Nome Completo *
                                </label>
                                <input type="text" 
                                       id="nome" 
                                       name="nome" 
                                       required 
                                       value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                                       style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: all 0.3s ease;">
                            </div>
                            
                            <div>
                                <label for="telefone" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #2d3748;">
                                    Telefone
                                </label>
                                <input type="tel" 
                                       id="telefone" 
                                       name="telefone" 
                                       value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>"
                                       placeholder="(11) 99999-9999"
                                       style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: all 0.3s ease;">
                            </div>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #2d3748;">
                                Email *
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; transition: all 0.3s ease;">
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="assunto" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #2d3748;">
                                Assunto *
                            </label>
                            <select id="assunto" 
                                    name="assunto" 
                                    required
                                    style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; background: white; transition: all 0.3s ease;">
                                <option value="">Selecione o assunto</option>
                                <option value="Pedido de doces" <?= ($_POST['assunto'] ?? '') === 'Pedido de doces' ? 'selected' : '' ?>>
                                    Pedido de doces
                                </option>
                                <option value="Orçamento para evento" <?= ($_POST['assunto'] ?? '') === 'Orçamento para evento' ? 'selected' : '' ?>>
                                    Orçamento para evento
                                </option>
                                <option value="Dúvidas sobre produtos" <?= ($_POST['assunto'] ?? '') === 'Dúvidas sobre produtos' ? 'selected' : '' ?>>
                                    Dúvidas sobre produtos
                                </option>
                                <option value="Sugestões" <?= ($_POST['assunto'] ?? '') === 'Sugestões' ? 'selected' : '' ?>>
                                    Sugestões
                                </option>
                                <option value="Reclamações" <?= ($_POST['assunto'] ?? '') === 'Reclamações' ? 'selected' : '' ?>>
                                    Reclamações
                                </option>
                                <option value="Outros" <?= ($_POST['assunto'] ?? '') === 'Outros' ? 'selected' : '' ?>>
                                    Outros
                                </option>
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="mensagem" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #2d3748;">
                                Mensagem *
                            </label>
                            <textarea id="mensagem" 
                                      name="mensagem" 
                                      required 
                                      rows="6" 
                                      placeholder="<?= !empty($produtoSelecionado) ? 'Gostaria de saber mais sobre: ' . htmlspecialchars($produtoSelecionado) : 'Descreva sua solicitação ou dúvida...' ?>"
                                      style="width: 100%; padding: 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; resize: vertical; font-family: inherit; transition: all 0.3s ease;"><?= htmlspecialchars($_POST['mensagem'] ?? ($produtoSelecionado ? 'Gostaria de saber mais sobre: ' . $produtoSelecionado . "\n\n" : '')) ?></textarea>
                        </div>

                        <button type="submit" 
                                id="btnEnviar"
                                style="width: 100%; padding: 1rem 2rem; background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                            📤 Enviar Mensagem
                        </button>
                    </form>
                    <?php else: ?>
                        <div style="text-align: center; padding: 2rem;">
                            <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                            <h3 style="color: #2f855a; margin-bottom: 1rem;">Mensagem Enviada!</h3>
                            <p style="color: #4a5568; margin-bottom: 2rem;">
                                Obrigado pelo contato. Responderemos em breve!
                            </p>
                            <a href="contato.php" 
                               style="display: inline-block; padding: 0.75rem 1.5rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                                Nova Mensagem
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Informações Adicionais -->
                <div style="background: rgba(214, 158, 46, 0.1); padding: 2rem; border-radius: 12px;">
                    <h3 style="color: #d69e2e; margin-bottom: 1.5rem;">💡 Dicas para seu Contato</h3>
                    
                    <div style="margin-bottom: 2rem;">
                        <h4 style="color: #2d3748; margin-bottom: 0.5rem;">📦 Para Pedidos:</h4>
                        <ul style="color: #4a5568; line-height: 1.6; padding-left: 1.5rem;">
                            <li>Informe a quantidade desejada</li>
                            <li>Data e horário para entrega/retirada</li>
                            <li>Local de entrega (se aplicável)</li>
                            <li>Observações especiais</li>
                        </ul>
                    </div>
                    
                    <div style="margin-bottom: 2rem;">
                        <h4 style="color: #2d3748; margin-bottom: 0.5rem;">🎉 Para Eventos:</h4>
                        <ul style="color: #4a5568; line-height: 1.6; padding-left: 1.5rem;">
                            <li>Tipo e data do evento</li>
                            <li>Número de convidados</li>
                            <li>Preferências de sabores</li>
                            <li>Orçamento disponível</li>
                        </ul>
                    </div>
                    
                    <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #d69e2e;">
                        <h4 style="color: #d69e2e; margin-bottom: 0.5rem;">⏰ Tempo de Resposta</h4>
                        <p style="color: #4a5568; margin: 0; line-height: 1.6;">
                            Respondemos todas as mensagens em até <strong>24 horas</strong>. 
                            Para urgências, utilize nosso WhatsApp.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Localização -->
        <section>
            <h2>📍 Nossa Localização</h2>
            <div style="background: #f7fafc; padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="color: #4a5568; margin-bottom: 2rem;">
                    Visite nossa loja física e conheça de perto nossos produtos artesanais
                </p>
                <div style="background: #e2e8f0; height: 300px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #4a5568;">
                    📍 Mapa - Avenida Guilherme de Paula Xavier, 2835, Jardim Santa Nilce I - Campo Mourão/PR
                    <br><small>(Integração com Google Maps seria implementada aqui)</small>
                </div>
                <div style="margin-top: 2rem;">
                    <a href="https://maps.google.com/maps?q=Avenida+Guilherme+de+Paula+Xavier,+2835,+Campo+Mourão,+PR" 
                       target="_blank"
                       style="display: inline-block; padding: 0.75rem 1.5rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        🗺️ Ver no Google Maps
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Eduardo Doces. Todos os direitos reservados.</p>
    </footer>

    <script src="script.js"></script>
    <script>
        // Validação do formulário
        document.getElementById('contatoForm')?.addEventListener('submit', function(e) {
            const nome = document.getElementById('nome').value.trim();
            const email = document.getElementById('email').value.trim();
            const assunto = document.getElementById('assunto').value;
            const mensagem = document.getElementById('mensagem').value.trim();
            
            if (!nome || !email || !assunto || !mensagem) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios (*)');
                return;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                alert('Por favor, insira um email válido');
                return;
            }
            
            // Desabilitar botão para evitar envio duplo
            const btn = document.getElementById('btnEnviar');
            btn.disabled = true;
            btn.textContent = '📤 Enviando...';
        });

        // Validação de email
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Formatação automática do telefone
        document.getElementById('telefone')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });

        // Focar no primeiro campo
        document.getElementById('nome')?.focus();

        // Animação nos campos ao focar
        document.querySelectorAll('input, select, textarea').forEach(campo => {
            campo.addEventListener('focus', function() {
                this.style.borderColor = '#d69e2e';
                this.style.boxShadow = '0 0 0 3px rgba(214, 158, 46, 0.1)';
            });
            
            campo.addEventListener('blur', function() {
                this.style.borderColor = '#e2e8f0';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>