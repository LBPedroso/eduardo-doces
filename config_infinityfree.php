<?php
/**
 * Configuração Automática para InfinityFree
 * Script para preparar o sistema Eduardo Doces para hospedagem gratuita
 */

echo "<h1>🚀 Configuração Eduardo Doces - InfinityFree</h1>";

// Verificar se estamos no InfinityFree
$isInfinityFree = strpos($_SERVER['HTTP_HOST'], '.infinityfree.net') !== false || 
                  strpos($_SERVER['HTTP_HOST'], '.000webhostapp.com') !== false ||
                  strpos($_SERVER['HTTP_HOST'], '.rf.gd') !== false;

echo "<div style='background: " . ($isInfinityFree ? '#c6f6d5' : '#fef5e7') . "; padding: 1rem; border-radius: 8px; margin: 1rem 0;'>";
echo "<strong>Detecção de Hospedagem:</strong> " . ($isInfinityFree ? "✅ InfinityFree detectado" : "⚠️ Ambiente local ou outro servidor");
echo "</div>";

// Verificar arquivos essenciais
$arquivos_essenciais = [
    'home.php' => 'Página inicial alternativa',
    'produtos.php' => 'Catálogo de produtos',
    'contato.php' => 'Formulário de contato',
    'login.php' => 'Sistema de login',
    'admin.php' => 'Painel administrativo',
    'classes/Database.php' => 'Classe de banco original',
    'classes/Database_InfinityFree.php' => 'Classe adaptada para InfinityFree',
    '.htaccess' => 'Configurações do servidor'
];

echo "<h2>📁 Verificação de Arquivos</h2>";
foreach ($arquivos_essenciais as $arquivo => $descricao) {
    $existe = file_exists($arquivo);
    echo "<p>" . ($existe ? "✅" : "❌") . " <strong>$arquivo</strong> - $descricao</p>";
}

// Instruções específicas
echo "<h2>🔧 Instruções de Configuração</h2>";

if ($isInfinityFree) {
    echo "<div style='background: #bee3f8; padding: 1.5rem; border-radius: 8px; margin: 1rem 0;'>";
    echo "<h3>✅ Configuração para InfinityFree</h3>";
    echo "<ol>";
    echo "<li><strong>Banco de Dados:</strong> Configure as credenciais no arquivo <code>classes/Database.php</code></li>";
    echo "<li><strong>Upload de Arquivos:</strong> Limite de 10MB por arquivo no InfinityFree</li>";
    echo "<li><strong>Acesso:</strong> Use <code>home.php</code> como página inicial</li>";
    echo "<li><strong>URLs:</strong> Atualize links internos se necessário</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #fef5e7; padding: 1.5rem; border-radius: 8px; margin: 1rem 0;'>";
    echo "<h3>💡 Para Hospedar no InfinityFree:</h3>";
    echo "<ol>";
    echo "<li>Acesse o painel do InfinityFree</li>";
    echo "<li>Crie um banco MySQL e anote as credenciais</li>";
    echo "<li>Faça upload de todos os arquivos para <code>/htdocs/</code></li>";
    echo "<li>Configure o banco de dados</li>";
    echo "<li>Acesse via <code>seudominio.com/home.php</code></li>";
    echo "</ol>";
    echo "</div>";
}

// Links de navegação
echo "<h2>🌐 Navegação do Sistema</h2>";
echo "<div style='display: flex; gap: 1rem; flex-wrap: wrap; margin: 1rem 0;'>";

$links = [
    'home.php' => '🏠 Página Inicial',
    'produtos.php' => '🍰 Produtos',
    'contato.php' => '📞 Contato',
    'sobre.php' => 'ℹ️ Sobre',
    'login.php' => '🔐 Login Admin'
];

foreach ($links as $arquivo => $label) {
    if (file_exists($arquivo)) {
        echo "<a href='$arquivo' style='padding: 0.75rem 1.5rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;'>$label</a>";
    }
}
echo "</div>";

// Configurações do banco
echo "<h2>🗃️ Configuração do Banco de Dados</h2>";
echo "<div style='background: #f7fafc; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #4299e1;'>";
echo "<h3>Passos para configurar no InfinityFree:</h3>";
echo "<ol>";
echo "<li>No painel do InfinityFree, vá em <strong>MySQL Databases</strong></li>";
echo "<li>Crie um novo banco com nome: <code>eduardo_doces</code></li>";
echo "<li>Anote as credenciais fornecidas</li>";
echo "<li>Edite o arquivo <code>classes/Database.php</code> com os dados:</li>";
echo "</ol>";

echo "<pre style='background: #2d3748; color: #e2e8f0; padding: 1rem; border-radius: 6px; overflow-x: auto;'>";
echo "private \$host = 'sql123.infinityfree.com';  // Seu host MySQL\n";
echo "private \$database = 'epiz_XXXXXXX_eduardo_doces';  // Seu banco\n";
echo "private \$username = 'epiz_XXXXXXX';  // Seu usuário\n";
echo "private \$password = 'sua_senha_aqui';  // Sua senha";
echo "</pre>";

echo "<p><strong>5.</strong> Execute o arquivo SQL no phpMyAdmin do InfinityFree para criar as tabelas</p>";
echo "</div>";

// Status final
echo "<h2>🎯 Status Final</h2>";
$status_ok = file_exists('home.php') && file_exists('classes/Database.php') && file_exists('.htaccess');

echo "<div style='background: " . ($status_ok ? '#c6f6d5' : '#fed7d7') . "; padding: 1.5rem; border-radius: 8px; text-align: center;'>";
echo "<h3>" . ($status_ok ? "✅ Sistema Pronto!" : "⚠️ Configuração Necessária") . "</h3>";
echo "<p>" . ($status_ok ? "Todos os arquivos necessários estão presentes. Configure apenas o banco de dados." : "Alguns arquivos estão faltando. Verifique a instalação.") . "</p>";
echo "</div>";

// Última atualização
echo "<p style='text-align: center; color: #4a5568; margin-top: 2rem; font-size: 0.9rem;'>";
echo "Última verificação: " . date('d/m/Y H:i:s');
echo "</p>";
?>