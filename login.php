<?php
session_start();
require_once 'classes/Usuario.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if (!empty($email) && !empty($senha)) {
        $usuario = new Usuario();
        $dadosUsuario = $usuario->autenticar($email, $senha);
        
        if ($dadosUsuario) {
            // Login bem-sucedido
            $_SESSION['usuario_id'] = $dadosUsuario['id'];
            $_SESSION['usuario_nome'] = $dadosUsuario['nome'];
            $_SESSION['usuario_email'] = $dadosUsuario['email'];
            $_SESSION['admin_logado'] = true;
            
            // Redirecionar para o admin
            header('Location: admin.php');
            exit;
        } else {
            $mensagem = 'Email ou senha incorretos!';
            $tipo_mensagem = 'erro';
        }
    } else {
        $mensagem = 'Por favor, preencha todos os campos!';
        $tipo_mensagem = 'erro';
    }
}

// Se já está logado, redirecionar para admin
if (isset($_SESSION['admin_logado']) && $_SESSION['admin_logado'] === true) {
    header('Location: admin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eduardo Doces Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 5rem auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h1 {
            color: #d69e2e;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }

        .login-header p {
            color: #4a5568;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d69e2e;
            box-shadow: 0 0 0 3px rgba(214, 158, 46, 0.1);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #d69e2e 0%, #b7791f 100%);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(214, 158, 46, 0.3);
        }

        .mensagem {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }

        .mensagem.erro {
            background: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }

        .mensagem.sucesso {
            background: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }

        .voltar-site {
            text-align: center;
            margin-top: 2rem;
        }

        .voltar-site a {
            color: #d69e2e;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .voltar-site a:hover {
            color: #b7791f;
        }

        .demo-info {
            background: #e6fffa;
            border: 1px solid #81e6d9;
            color: #234e52;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .demo-info h4 {
            margin: 0 0 0.5rem 0;
            color: #2c7a7b;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🍭 Admin</h1>
            <p>Painel Administrativo - Eduardo Doces</p>
        </div>

        <!-- Informações de demonstração -->
        <div class="demo-info">
            <h4>📝 Dados para Demonstração:</h4>
            <strong>Email:</strong> admin@eduardodoces.com<br>
            <strong>Senha:</strong> admin123
        </div>

        <!-- Exibir mensagens -->
        <?php if (!empty($mensagem)): ?>
            <div class="mensagem <?= $tipo_mensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <!-- Formulário de login -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email:</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    value="<?= htmlspecialchars($_POST['email'] ?? 'admin@eduardodoces.com') ?>"
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input 
                    type="password" 
                    id="senha" 
                    name="senha" 
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn-login">
                Entrar no Sistema
            </button>
        </form>

        <div class="voltar-site">
            <a href="index.php">← Voltar ao site</a>
        </div>
    </div>

    <script>
        // Foco automático no campo email
        document.getElementById('email').focus();
        
        // Prevenir envio duplo do formulário
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = document.querySelector('.btn-login');
            btn.disabled = true;
            btn.textContent = 'Entrando...';
        });
    </script>
</body>
</html>