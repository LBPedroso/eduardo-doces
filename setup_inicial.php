<?php
/**
 * Script para configurar dados iniciais do Eduardo Doces
 */

echo "<h2>🚀 Configuração Inicial - Eduardo Doces</h2>";

try {
    // Conectar ao banco
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'eduardo_doces';
    
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Conectado ao banco eduardo_doces</p>";
    
    // Ler e executar o arquivo SQL
    $sqlFile = 'database/eduardo_doces.sql';
    
    if (file_exists($sqlFile)) {
        echo "<p>📄 Lendo arquivo SQL: $sqlFile</p>";
        
        $sql = file_get_contents($sqlFile);
        
        // Remover USE database pois já estamos conectados
        $sql = preg_replace('/USE\s+eduardo_doces\s*;/i', '', $sql);
        
        // Dividir em comandos individuais
        $commands = array_filter(array_map('trim', explode(';', $sql)));
        
        $executed = 0;
        foreach ($commands as $command) {
            if (!empty($command) && !preg_match('/^\s*--/', $command)) {
                try {
                    $pdo->exec($command);
                    $executed++;
                } catch (Exception $e) {
                    // Ignorar erros de tabela já existe
                    if (!strpos($e->getMessage(), 'already exists')) {
                        echo "<p>⚠️ Aviso: " . $e->getMessage() . "</p>";
                    }
                }
            }
        }
        
        echo "<p>✅ Executados $executed comandos SQL</p>";
        
        // Verificar se as tabelas foram criadas
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>📋 Tabelas criadas:</h3>";
        foreach ($tables as $table) {
            echo "<p>✅ $table</p>";
        }
        
        // Verificar dados
        echo "<h3>📊 Dados inseridos:</h3>";
        
        $tabelas_dados = ['categorias', 'produtos', 'usuarios'];
        foreach ($tabelas_dados as $tabela) {
            if (in_array($tabela, $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabela");
                $count = $stmt->fetch();
                echo "<p>• <strong>$tabela</strong>: {$count['total']} registros</p>";
            }
        }
        
        echo "<h3>🎉 Configuração Concluída!</h3>";
        echo "<p>✅ Banco de dados configurado com sucesso</p>";
        echo "<p>✅ Dados iniciais inseridos</p>";
        echo "<p>✅ Sistema pronto para uso</p>";
        
        echo '<div style="margin-top: 20px;">';
        echo '<a href="index.php" style="background: #48bb78; color: white; padding: 15px 25px; text-decoration: none; border-radius: 8px; margin-right: 10px; font-weight: bold;">🏠 Ir para o Site</a>';
        echo '<a href="login.php" style="background: #d69e2e; color: white; padding: 15px 25px; text-decoration: none; border-radius: 8px; font-weight: bold;">🔐 Fazer Login</a>';
        echo '</div>';
        
        echo '<p style="margin-top: 20px; padding: 15px; background: #f7fafc; border-left: 4px solid #48bb78; color: #2d3748;">';
        echo '<strong>Credenciais de Login:</strong><br>';
        echo 'Usuário: <strong>admin</strong><br>';
        echo 'Senha: <strong>123456</strong>';
        echo '</p>';
        
    } else {
        echo "<p>❌ Arquivo SQL não encontrado: $sqlFile</p>";
        echo "<p>💡 Verifique se o arquivo existe no diretório database/</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>