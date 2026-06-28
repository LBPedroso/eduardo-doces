<?php
/**
 * Script para verificar e configurar o banco de dados
 */

echo "<h2>🔧 Configuração do Banco Eduardo Doces</h2>";

try {
    // Conectar ao MySQL (sem especificar database)
    $host = 'localhost';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Conexão com MySQL estabelecida</p>";
    
    // Verificar se o banco existe
    $stmt = $pdo->prepare("SHOW DATABASES LIKE 'eduardo_doces'");
    $stmt->execute();
    $database_exists = $stmt->fetch();
    
    if ($database_exists) {
        echo "<p>✅ Banco de dados 'eduardo_doces' já existe</p>";
        
        // Conectar ao banco específico
        $pdo = new PDO("mysql:host=$host;dbname=eduardo_doces;charset=utf8mb4", $username, $password);
        
        // Verificar tabelas
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<p>📋 Tabelas encontradas: " . count($tables) . "</p>";
        foreach ($tables as $table) {
            echo "<p>&nbsp;&nbsp;• $table</p>";
        }
        
        // Verificar se há dados
        if (in_array('produtos', $tables)) {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM produtos");
            $count = $stmt->fetch();
            echo "<p>🍰 Produtos no banco: <strong>{$count['total']}</strong></p>";
            
            if ($count['total'] == 0) {
                echo "<p>⚠️ Banco vazio - precisa inserir dados iniciais</p>";
                echo '<p><a href="setup_inicial.php" style="background: #d69e2e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">🚀 Configurar Dados Iniciais</a></p>';
            }
        }
        
    } else {
        echo "<p>❌ Banco de dados 'eduardo_doces' NÃO existe</p>";
        echo "<p>💡 Executando criação do banco...</p>";
        
        // Criar banco
        $pdo->exec("CREATE DATABASE eduardo_doces CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<p>✅ Banco 'eduardo_doces' criado com sucesso</p>";
        
        echo '<p><a href="setup_inicial.php" style="background: #d69e2e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">🚀 Configurar Tabelas e Dados</a></p>';
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>

<p><a href="index.php" style="background: #48bb78; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">🏠 Voltar ao Site</a></p>