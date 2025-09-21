<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../classes/Produto.php';
require_once '../config/funcoes.php';

try {
    // Verificar se foi passado o ID do produto
    $produtoId = $_GET['id'] ?? null;
    
    if (!$produtoId || !is_numeric($produtoId)) {
        enviarJSON([
            'success' => false,
            'message' => 'ID do produto inválido'
        ], 400);
    }
    
    // Buscar produto no banco
    $produto = new Produto();
    $dadosProduto = $produto->buscarPorId($produtoId);
    
    if (!$dadosProduto) {
        enviarJSON([
            'success' => false,
            'message' => 'Produto não encontrado'
        ], 404);
    }
    
    // Preparar dados para retorno
    $produtoFormatado = [
        'id' => $dadosProduto['id'],
        'nome' => $dadosProduto['nome'],
        'descricao' => $dadosProduto['descricao'],
        'preco' => formatarPreco($dadosProduto['preco']),
        'preco_numerico' => $dadosProduto['preco'],
        'imagem' => $dadosProduto['imagem'],
        'categoria_nome' => $dadosProduto['categoria_nome'],
        'categoria_id' => $dadosProduto['categoria_id'],
        'destaque' => $dadosProduto['destaque'],
        'data_criacao' => $dadosProduto['data_criacao']
    ];
    
    enviarJSON([
        'success' => true,
        'produto' => $produtoFormatado
    ]);
    
} catch (Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ], 500);
}
?>