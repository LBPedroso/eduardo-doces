<?php
require_once 'Database.php';

/**
 * Classe Produto - Modelo para gerenciar produtos
 * Implementa padrões CRUD (Create, Read, Update, Delete)
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

class Produto {
    private $db;
    
    // Propriedades da classe
    public $id;
    public $nome;
    public $descricao;
    public $descricao_completa;
    public $preco;
    public $imagem;
    public $categoria_id;
    public $estoque;
    public $destaque;
    public $ativo;
    public $data_criacao;
    
    // Propriedades da categoria (para exibição)
    public $categoria_nome;

    /**
     * Construtor
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Busca todos os produtos ativos
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function buscarTodos($limite = null, $offset = 0) {
        $sql = "SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.descricao_completa,
                    p.preco,
                    p.imagem,
                    p.estoque,
                    p.destaque,
                    p.ativo,
                    c.nome AS categoria_nome,
                    c.id AS categoria_id,
                    p.data_criacao,
                    p.data_atualizacao
                FROM produtos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.ativo = TRUE AND c.ativo = TRUE
                ORDER BY p.destaque DESC, p.nome ASC";
        
        if ($limite !== null) {
            $sql .= " LIMIT " . (int)$limite . " OFFSET " . (int)$offset;
            $params = [];
        } else {
            $params = [];
        }
        
        return $this->db->select($sql, $params);
    }

    /**
     * Busca produtos por categoria
     * @param int $categoria_id
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function buscarPorCategoria($categoria_id, $limite = null, $offset = 0) {
        $sql = "SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.descricao_completa,
                    p.preco,
                    p.imagem,
                    p.estoque,
                    p.destaque,
                    p.ativo,
                    c.nome AS categoria_nome,
                    c.id AS categoria_id,
                    p.data_criacao,
                    p.data_atualizacao
                FROM produtos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.ativo = TRUE AND c.ativo = TRUE AND c.id = :categoria_id
                ORDER BY p.destaque DESC, p.nome ASC";
        
        if ($limite !== null) {
            $sql .= " LIMIT " . (int)$limite . " OFFSET " . (int)$offset;
            $params = [
                ':categoria_id' => $categoria_id
            ];
        } else {
            $params = [':categoria_id' => $categoria_id];
        }
        
        return $this->db->select($sql, $params);
    }

    /**
     * Busca produtos por termo (nome ou descrição)
     * @param string $termo
     * @param int $categoria_id
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function buscarPorTermo($termo, $categoria_id = null, $limite = null, $offset = 0) {
        $sql = "SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.descricao_completa,
                    p.preco,
                    p.imagem,
                    p.estoque,
                    p.destaque,
                    p.ativo,
                    c.nome AS categoria_nome,
                    c.id AS categoria_id,
                    p.data_criacao,
                    p.data_atualizacao
                FROM produtos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.ativo = TRUE AND c.ativo = TRUE
                AND (p.nome LIKE :termo OR p.descricao LIKE :termo)";
        
        $params = [':termo' => "%{$termo}%"];
        
        if ($categoria_id !== null && $categoria_id > 0) {
            $sql .= " AND c.id = :categoria_id";
            $params[':categoria_id'] = $categoria_id;
        }
        
        $sql .= " ORDER BY p.destaque DESC, p.nome ASC";
        
        if ($limite !== null) {
            $sql .= " LIMIT " . (int)$limite . " OFFSET " . (int)$offset;
        }
        
        return $this->db->select($sql, $params);
    }

    /**
     * Busca produto por ID
     * @param int $id
     * @return array|null
     */
    public function buscarPorId($id) {
        $sql = "SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.descricao_completa,
                    p.preco,
                    p.imagem,
                    p.estoque,
                    p.destaque,
                    p.ativo,
                    c.nome AS categoria_nome,
                    c.id AS categoria_id,
                    p.data_criacao,
                    p.data_atualizacao
                FROM produtos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.ativo = TRUE AND c.ativo = TRUE AND p.id = :id";
        $resultado = $this->db->select($sql, [':id' => $id]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca produtos em destaque
     * @param int $limite
     * @return array
     */
    public function buscarDestaques($limite = 6) {
        $sql = "SELECT
                    p.id,
                    p.nome,
                    p.descricao,
                    p.descricao_completa,
                    p.preco,
                    p.imagem,
                    p.estoque,
                    p.destaque,
                    p.ativo,
                    c.nome AS categoria_nome,
                    c.id AS categoria_id,
                    p.data_criacao,
                    p.data_atualizacao
                FROM produtos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.ativo = TRUE AND c.ativo = TRUE AND p.destaque = TRUE
                ORDER BY p.data_criacao DESC
                LIMIT " . (int)$limite;
        
        return $this->db->select($sql);
    }

    /**
     * Cria um novo produto
     * @return int ID do produto criado
     */
    public function criar() {
        $sql = "INSERT INTO produtos 
                (nome, descricao, descricao_completa, preco, imagem, categoria_id, estoque, destaque, ativo)
                VALUES 
                (:nome, :descricao, :descricao_completa, :preco, :imagem, :categoria_id, :estoque, :destaque, :ativo)";
        
        $params = [
            ':nome' => $this->nome,
            ':descricao' => $this->descricao,
            ':descricao_completa' => $this->descricao_completa,
            ':preco' => $this->preco,
            ':imagem' => $this->imagem,
            ':categoria_id' => $this->categoria_id,
            ':estoque' => $this->estoque ?? 0,
            ':destaque' => $this->destaque ?? false,
            ':ativo' => $this->ativo ?? true
        ];
        
        return $this->db->insert($sql, $params);
    }

    /**
     * Cria um novo produto com dados específicos
     * @param array $dados
     * @return int ID do produto criado
     */
    public function criarComDados($dados) {
        $sql = "INSERT INTO produtos 
                (nome, descricao, descricao_completa, preco, imagem, categoria_id, estoque, destaque, ativo)
                VALUES 
                (:nome, :descricao, :descricao_completa, :preco, :imagem, :categoria_id, :estoque, :destaque, :ativo)";
        
        $params = [
            ':nome' => $dados['nome'],
            ':descricao' => $dados['descricao'],
            ':descricao_completa' => $dados['descricao_completa'] ?? null,
            ':preco' => $dados['preco'],
            ':imagem' => $dados['imagem'] ?? 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80',
            ':categoria_id' => $dados['categoria_id'],
            ':estoque' => $dados['estoque'] ?? 0,
            ':destaque' => $dados['destaque'] ?? 0,
            ':ativo' => $dados['ativo'] ?? 1
        ];
        
        return $this->db->insert($sql, $params);
    }

    /**
     * Atualiza um produto existente
     * @return int Número de linhas afetadas
     */
    public function atualizar() {
        $sql = "UPDATE produtos SET
                nome = :nome,
                descricao = :descricao,
                descricao_completa = :descricao_completa,
                preco = :preco,
                imagem = :imagem,
                categoria_id = :categoria_id,
                estoque = :estoque,
                destaque = :destaque,
                ativo = :ativo
                WHERE id = :id";
        
        $params = [
            ':id' => $this->id,
            ':nome' => $this->nome,
            ':descricao' => $this->descricao,
            ':descricao_completa' => $this->descricao_completa,
            ':preco' => $this->preco,
            ':imagem' => $this->imagem,
            ':categoria_id' => $this->categoria_id,
            ':estoque' => $this->estoque,
            ':destaque' => $this->destaque,
            ':ativo' => $this->ativo
        ];
        
        return $this->db->update($sql, $params);
    }

    /**
     * Atualiza um produto com dados específicos
     * @param int $id
     * @param array $dados
     * @return int Número de linhas afetadas
     */
    public function atualizarPorDados($id, $dados) {
        // Construir SQL dinamicamente baseado nos campos fornecidos
        $setClauses = [];
        $params = [':id' => $id];
        
        $campos = ['nome', 'descricao', 'descricao_completa', 'preco', 'categoria_id', 'estoque', 'destaque', 'ativo'];
        
        foreach ($campos as $campo) {
            if (array_key_exists($campo, $dados)) {
                $setClauses[] = "$campo = :$campo";
                $params[":$campo"] = $dados[$campo];
            }
        }
        
        // Incluir imagem apenas se fornecida
        if (array_key_exists('imagem', $dados) && !empty($dados['imagem'])) {
            $setClauses[] = "imagem = :imagem";
            $params[':imagem'] = $dados['imagem'];
        }
        
        if (empty($setClauses)) {
            return 0; // Nenhum campo para atualizar
        }
        
        $sql = "UPDATE produtos SET " . implode(', ', $setClauses) . " WHERE id = :id";
        
        return $this->db->update($sql, $params);
    }

    /**
     * Remove um produto (soft delete)
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function remover($id) {
        $sql = "UPDATE produtos SET ativo = FALSE WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Conta total de produtos ativos
     * @return int
     */
    public function contarTodos() {
        $sql = "SELECT COUNT(*) as total FROM produtos WHERE ativo = TRUE";
        $resultado = $this->db->select($sql);
        return $resultado[0]['total'];
    }

    /**
     * Validações de entrada
     * @return array Array com erros encontrados
     */
    public function validar() {
        $erros = [];
        
        if (empty($this->nome) || strlen($this->nome) < 2) {
            $erros[] = "Nome deve ter pelo menos 2 caracteres";
        }
        
        if (empty($this->descricao) || strlen($this->descricao) < 10) {
            $erros[] = "Descrição deve ter pelo menos 10 caracteres";
        }
        
        if (!is_numeric($this->preco) || $this->preco <= 0) {
            $erros[] = "Preço deve ser um valor numérico positivo";
        }
        
        if (empty($this->categoria_id) || !is_numeric($this->categoria_id)) {
            $erros[] = "Categoria é obrigatória";
        }
        
        return $erros;
    }

    /**
     * Converte array em objeto Produto
     * @param array $dados
     */
    public function preencherDoArray($dados) {
        $this->id = $dados['id'] ?? null;
        $this->nome = $dados['nome'] ?? '';
        $this->descricao = $dados['descricao'] ?? '';
        $this->descricao_completa = $dados['descricao_completa'] ?? '';
        $this->preco = $dados['preco'] ?? 0;
        $this->imagem = $dados['imagem'] ?? '';
        $this->categoria_id = $dados['categoria_id'] ?? null;
        $this->estoque = $dados['estoque'] ?? 0;
        $this->destaque = $dados['destaque'] ?? false;
        $this->ativo = $dados['ativo'] ?? true;
        $this->data_criacao = $dados['data_criacao'] ?? null;
        $this->categoria_nome = $dados['categoria_nome'] ?? '';
    }

    /**
     * Retorna array com dados para JSON
     * @return array
     */
    public function paraArray() {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'descricao_completa' => $this->descricao_completa,
            'preco' => number_format($this->preco, 2, ',', '.'),
            'preco_numerico' => $this->preco,
            'imagem' => $this->imagem,
            'categoria_id' => $this->categoria_id,
            'categoria_nome' => $this->categoria_nome,
            'estoque' => $this->estoque,
            'destaque' => $this->destaque,
            'ativo' => $this->ativo
        ];
    }
}
?>