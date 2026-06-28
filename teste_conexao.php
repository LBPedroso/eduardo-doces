<?php
/**
 * Teste de conexão com banco de dados
 */
try {
    // Incluir classe Database
    require_once 'classes/Database.php';
    
    echo "<h2>🔍 Teste de Conexão - Eduardo Doces</h2>";
    
    // Testar conexão
    $db = Database::getInstance();
    echo "<p>✅ <strong>Conexão com banco estabelecida com sucesso!</strong></p>";
    
    // Testar se as tabelas existem
    $conn = $db->getConnection();
    
    $tabelas = ['categorias', 'produtos', 'usuarios', 'contatos'];
    echo "<h3>📋 Verificando tabelas:</h3>";
    
    foreach ($tabelas as $tabela) {
        $stmt = $conn->prepare("SHOW TABLES LIKE '$tabela'");
        $stmt->execute();
        $existe = $stmt->fetch();
        
        if ($existe) {
            echo "<p>✅ Tabela <strong>$tabela</strong> existe</p>";
            
            // Contar registros
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM $tabela");
            $stmt->execute();
            $count = $stmt->fetch();
            echo "<p>&nbsp;&nbsp;&nbsp;📊 Registros: <strong>{$count['total']}</strong></p>";
        } else {
            echo "<p>❌ Tabela <strong>$tabela</strong> NÃO existe</p>";
        }
    }
    
    echo "<h3>🎯 Teste de busca de produtos:</h3>";
    require_once 'classes/Produto.php';
    $produto = new Produto();
    $produtos = $produto->buscarTodos();
    echo "<p>✅ Encontrados <strong>" . count($produtos) . "</strong> produtos</p>";
    
    if (count($produtos) > 0) {
        echo "<h4>🍰 Primeiros produtos:</h4>";
        foreach (array_slice($produtos, 0, 3) as $prod) {
            echo "<p>• {$prod['nome']} - R$ {$prod['preco']}</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ <strong>Erro na conexão:</strong> " . $e->getMessage() . "</p>";
    echo "<p>💡 <strong>Solução:</strong> Verifique se o XAMPP está rodando e se o banco 'eduardo_doces' foi criado.</p>";
}
?>