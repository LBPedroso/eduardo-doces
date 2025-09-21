<?php
session_start();
require_once 'classes/Usuario.php';

echo "<h2>Teste de Login</h2>";

// Dados de login
$email = 'admin@eduardodoces.com';
$senha = 'admin123';

echo "Tentando login com:<br>";
echo "Email: $email<br>";
echo "Senha: $senha<br><br>";

$usuario = new Usuario();
$dadosUsuario = $usuario->autenticar($email, $senha);

if ($dadosUsuario) {
    echo "✅ LOGIN SUCESSO!<br>";
    echo "ID: " . $dadosUsuario['id'] . "<br>";
    echo "Nome: " . $dadosUsuario['nome'] . "<br>";
    echo "Email: " . $dadosUsuario['email'] . "<br>";
    
    // Definir sessões
    $_SESSION['usuario_id'] = $dadosUsuario['id'];
    $_SESSION['usuario_nome'] = $dadosUsuario['nome'];
    $_SESSION['usuario_email'] = $dadosUsuario['email'];
    $_SESSION['admin_logado'] = true;
    
    echo "<br>✅ Sessões definidas!<br>";
    echo "<a href='admin.php'>Ir para Admin</a>";
    
} else {
    echo "❌ FALHA NO LOGIN<br>";
    
    // Verificar se usuário existe
    $usuarioExiste = $usuario->buscarPorEmail($email);
    if ($usuarioExiste) {
        echo "✅ Usuário existe no banco<br>";
        echo "Hash no banco: " . $usuarioExiste['senha'] . "<br>";
        echo "MD5 da senha: " . md5($senha) . "<br>";
    } else {
        echo "❌ Usuário não encontrado<br>";
    }
}
?>