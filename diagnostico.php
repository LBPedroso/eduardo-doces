<?php
// Arquivo de diagnóstico para Eduardo Doces
echo "<h1>🔍 Diagnóstico Eduardo Doces</h1>";

// 1. Testar PHP básico
echo "<h2>1. PHP Funcionando</h2>";
echo "✅ PHP versão: " . phpversion() . "<br>";
echo "✅ Data/Hora: " . date('d/m/Y H:i:s') . "<br><br>";

// 2. Verificar se os arquivos existem
echo "<h2>2. Verificando Arquivos</h2>";
$arquivos = [
    'classes/Database.php',
    'classes/Produto.php', 
    'classes/Categoria.php',
    'config/funcoes.php'
];

foreach ($arquivos as $arquivo) {
    if (file_exists($arquivo)) {
        echo "✅ $arquivo existe<br>";
    } else {
        echo "❌ $arquivo NÃO encontrado<br>";
    }
}

echo "<br>";

// 3. Testar conexão com banco
echo "<h2>3. Testando Conexão com Banco</h2>";
try {
    // Incluir a classe Database
    if (file_exists('classes/Database.php')) {
        require_once 'classes/Database.php';
        
        // Tentar conectar
        $db = Database::getInstance();
        if ($db) {
            echo "✅ Conexão com banco estabelecida<br>";
            
            // Testar se o banco eduardo_doces existe
            $pdo = $db->getConnection();
            $stmt = $pdo->query("SHOW TABLES");
            $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tabelas) > 0) {
                echo "✅ Banco 'eduardo_doces' tem " . count($tabelas) . " tabelas<br>";
                echo "📋 Tabelas: " . implode(', ', $tabelas) . "<br>";
            } else {
                echo "⚠️ Banco 'eduardo_doces' existe mas está vazio<br>";
            }
            
        } else {
            echo "❌ Falha na conexão com banco<br>";
        }
    } else {
        echo "❌ Arquivo Database.php não encontrado<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "<br>";
}

echo "<br>";

// 4. Verificar extensões PHP necessárias
echo "<h2>4. Extensões PHP</h2>";
$extensoes = ['pdo', 'pdo_mysql', 'json', 'session'];
foreach ($extensoes as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext carregada<br>";
    } else {
        echo "❌ $ext NÃO carregada<br>";
    }
}

echo "<br>";

// 5. Testar include das classes
echo "<h2>5. Testando Classes</h2>";
try {
    if (file_exists('classes/Produto.php')) {
        require_once 'classes/Produto.php';
        $produto = new Produto();
        echo "✅ Classe Produto carregada<br>";
    }
    
    if (file_exists('classes/Categoria.php')) {
        require_once 'classes/Categoria.php';
        $categoria = new Categoria();
        echo "✅ Classe Categoria carregada<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erro ao carregar classes: " . $e->getMessage() . "<br>";
}

echo "<br><hr>";
echo "<p><strong>Se todos os itens estão ✅, o problema pode estar no index.php específico.</strong></p>";
echo "<p><a href='index.php'>🔗 Tentar acessar index.php</a></p>";
echo "<p><a href='index.html'>🔗 Tentar acessar index.html (estático)</a></p>";
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    h1, h2 { color: #d69e2e; }
    h1 { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    h2 { background: #fff; padding: 10px; border-radius: 5px; margin-top: 20px; }
</style>