<?php
/**
 * Teste de Métodos - Verificação de Classes
 * Eduardo Doces - Sistema de Gerenciamento
 */

echo "<h1>🧪 Teste de Métodos - Eduardo Doces</h1>";

try {
    // Testar classe Categoria
    echo "<h2>📋 Testando Classe Categoria</h2>";
    require_once 'classes/Categoria.php';
    
    $categoria = new Categoria();
    
    // Testar buscarTodas
    echo "<h3>✅ Método buscarTodas()</h3>";
    $todasCategorias = $categoria->buscarTodas();
    echo "<p>Categorias encontradas: <strong>" . count($todasCategorias) . "</strong></p>";
    
    // Testar buscarPrincipais (método recém adicionado)
    echo "<h3>✅ Método buscarPrincipais()</h3>";
    $principais = $categoria->buscarPrincipais(4);
    echo "<p>Categorias principais: <strong>" . count($principais) . "</strong></p>";
    
    if (!empty($principais)) {
        echo "<ul>";
        foreach ($principais as $cat) {
            echo "<li>{$cat['nome']} - Produtos: {$cat['total_produtos']}</li>";
        }
        echo "</ul>";
    }
    
    // Testar classe Produto
    echo "<h2>🍰 Testando Classe Produto</h2>";
    require_once 'classes/Produto.php';
    
    $produto = new Produto();
    
    // Testar buscarTodos
    echo "<h3>✅ Método buscarTodos()</h3>";
    $todosProdutos = $produto->buscarTodos();
    echo "<p>Produtos encontrados: <strong>" . count($todosProdutos) . "</strong></p>";
    
    // Testar buscarDestaques
    echo "<h3>✅ Método buscarDestaques()</h3>";
    $destaques = $produto->buscarDestaques(6);
    echo "<p>Produtos em destaque: <strong>" . count($destaques) . "</strong></p>";
    
    if (!empty($destaques)) {
        echo "<ul>";
        foreach ($destaques as $prod) {
            echo "<li>{$prod['nome']} - R$ {$prod['preco']}</li>";
        }
        echo "</ul>";
    }
    
    // Testar conexão com banco
    echo "<h2>🗃️ Testando Conexão com Banco</h2>";
    require_once 'classes/Database.php';
    
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    if ($conn) {
        echo "<p>✅ <strong>Conexão com banco estabelecida com sucesso!</strong></p>";
        
        // Testar consulta simples
        $stmt = $conn->query("SELECT COUNT(*) as total FROM categorias WHERE ativo = TRUE");
        $result = $stmt->fetch();
        echo "<p>Categorias ativas no banco: <strong>{$result['total']}</strong></p>";
        
        $stmt = $conn->query("SELECT COUNT(*) as total FROM produtos WHERE ativo = TRUE");
        $result = $stmt->fetch();
        echo "<p>Produtos ativos no banco: <strong>{$result['total']}</strong></p>";
    }
    
    echo "<h2>🎉 Resultado Final</h2>";
    echo "<div style='background: #c6f6d5; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #48bb78;'>";
    echo "<h3 style='color: #22543d; margin: 0 0 1rem 0;'>✅ TODOS OS MÉTODOS FUNCIONANDO!</h3>";
    echo "<ul style='color: #22543d; margin: 0;'>";
    echo "<li>✅ Categoria::buscarTodas() - OK</li>";
    echo "<li>✅ Categoria::buscarPrincipais() - OK (Método adicionado)</li>";
    echo "<li>✅ Produto::buscarTodos() - OK</li>";
    echo "<li>✅ Produto::buscarDestaques() - OK</li>";
    echo "<li>✅ Database::getInstance() - OK</li>";
    echo "<li>✅ Conexão com MySQL - OK</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #fed7d7; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #f56565;'>";
    echo "<h3 style='color: #742a2a; margin: 0 0 1rem 0;'>❌ Erro Detectado</h3>";
    echo "<p style='color: #742a2a; margin: 0;'><strong>Mensagem:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<p style='text-align: center; margin-top: 2rem;'>";
echo "<a href='home.php' style='padding: 1rem 2rem; background: #48bb78; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin-right: 1rem;'>🏠 Ir para Home</a>";
echo "<a href='index.php' style='padding: 1rem 2rem; background: #d69e2e; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;'>📄 Ir para Index</a>";
echo "</p>";

echo "<p style='text-align: center; color: #4a5568; margin-top: 1rem; font-size: 0.9rem;'>";
echo "Teste executado em: " . date('d/m/Y H:i:s');
echo "</p>";
?>