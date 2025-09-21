<?php
require_once '../classes/Produto.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

try {
    $produto = new Produto();
    
    // Parâmetros de busca
    $termo = trim($_GET['busca'] ?? '');
    $categoria = (int)($_GET['categoria'] ?? 0);
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 12; // Produtos por página
    
    // Realizar busca
    if (!empty($termo)) {
        // Busca por termo
        $produtos = $produto->buscarPorTermo($termo, $limit, ($page - 1) * $limit);
    } elseif ($categoria > 0) {
        // Busca por categoria
        $produtos = $produto->buscarPorCategoria($categoria, $limit, ($page - 1) * $limit);
    } else {
        // Buscar todos
        $produtos = $produto->buscarTodos($limit, ($page - 1) * $limit);
    }
    
    // Formatar produtos para resposta
    $produtosFormatados = array_map(function($p) {
        return [
            'id' => (int)$p['id'],
            'nome' => $p['nome'],
            'descricao' => $p['descricao'],
            'descricao_resumida' => strlen($p['descricao']) > 100 ? 
                substr($p['descricao'], 0, 100) . '...' : $p['descricao'],
            'preco' => (float)$p['preco'],
            'preco_formatado' => number_format($p['preco'], 2, ',', '.'),
            'categoria_id' => (int)$p['categoria_id'],
            'categoria_nome' => $p['categoria_nome'] ?? 'Sem categoria',
            'categoria_slug' => strtolower(str_replace(' ', '-', $p['categoria_nome'] ?? 'sem-categoria')),
            'ativo' => (bool)$p['ativo'],
            'destaque' => (bool)$p['destaque'],
            'data_criacao' => $p['data_criacao'],
            'imagem_url' => null // Para futuras implementações
        ];
    }, $produtos);
    
    // Resposta de sucesso
    echo json_encode([
        'sucesso' => true,
        'produtos' => $produtosFormatados,
        'total' => count($produtosFormatados),
        'pagina' => $page,
        'parametros' => [
            'termo' => $termo,
            'categoria' => $categoria
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Log do erro (em produção, usar sistema de log adequado)
    error_log("Erro na busca de produtos: " . $e->getMessage());
    
    // Resposta de erro
    http_response_code(500);
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Erro interno do servidor',
        'mensagem' => 'Não foi possível realizar a busca. Tente novamente.'
    ], JSON_UNESCAPED_UNICODE);
}
?>