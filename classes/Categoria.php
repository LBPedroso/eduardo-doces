<?php
require_once 'Database.php';

/**
 * Classe Categoria - Modelo para gerenciar categorias de produtos
 * Implementa padrões CRUD (Create, Read, Update, Delete)
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

class Categoria {
    private $db;
    
    // Propriedades da classe
    public $id;
    public $nome;
    public $descricao;
    public $ativo;
    public $data_criacao;
    public $data_atualizacao;

    /**
     * Construtor
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Busca todas as categorias ativas
     * @return array
     */
    public function buscarTodas() {
        $sql = "SELECT * FROM categorias WHERE ativo = TRUE ORDER BY nome ASC";
        return $this->db->select($sql);
    }

    /**
     * Busca categoria por ID
     * @param int $id
     * @return array|null
     */
    public function buscarPorId($id) {
        $sql = "SELECT * FROM categorias WHERE id = :id AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':id' => $id]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca categoria por nome
     * @param string $nome
     * @return array|null
     */
    public function buscarPorNome($nome) {
        $sql = "SELECT * FROM categorias WHERE nome = :nome AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':nome' => $nome]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca categorias principais (limitadas por quantidade)
     * @param int $limite Número máximo de categorias a retornar
     * @return array
     */
    public function buscarPrincipais($limite = 4) {
        $sql = "SELECT c.*, COUNT(p.id) as total_produtos 
                FROM categorias c 
                LEFT JOIN produtos p ON c.id = p.categoria_id AND p.ativo = TRUE
                WHERE c.ativo = TRUE 
                GROUP BY c.id 
                ORDER BY total_produtos DESC, c.nome ASC 
                LIMIT :limite";
        
        return $this->db->select($sql, [':limite' => $limite]);
    }

    /**
     * Cria uma nova categoria
     * @return int ID da categoria criada
     */
    public function criar() {
        $sql = "INSERT INTO categorias (nome, descricao, ativo)
                VALUES (:nome, :descricao, :ativo)";
        
        $params = [
            ':nome' => $this->nome,
            ':descricao' => $this->descricao,
            ':ativo' => $this->ativo ?? true
        ];
        
        return $this->db->insert($sql, $params);
    }

    /**
     * Atualiza uma categoria existente
     * @return int Número de linhas afetadas
     */
    public function atualizar() {
        $sql = "UPDATE categorias SET
                nome = :nome,
                descricao = :descricao,
                ativo = :ativo
                WHERE id = :id";
        
        $params = [
            ':id' => $this->id,
            ':nome' => $this->nome,
            ':descricao' => $this->descricao,
            ':ativo' => $this->ativo
        ];
        
        return $this->db->update($sql, $params);
    }

    /**
     * Remove uma categoria (soft delete)
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function remover($id) {
        $sql = "UPDATE categorias SET ativo = FALSE WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Conta produtos por categoria
     * @param int $id
     * @return int
     */
    public function contarProdutos($id) {
        $sql = "SELECT COUNT(*) as total FROM produtos 
                WHERE categoria_id = :id AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':id' => $id]);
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
        
        // Verifica se já existe categoria com o mesmo nome
        if (!empty($this->nome)) {
            $existente = $this->buscarPorNome($this->nome);
            if ($existente && $existente['id'] != $this->id) {
                $erros[] = "Já existe uma categoria com este nome";
            }
        }
        
        return $erros;
    }

    /**
     * Converte array em objeto Categoria
     * @param array $dados
     */
    public function preencherDoArray($dados) {
        $this->id = $dados['id'] ?? null;
        $this->nome = $dados['nome'] ?? '';
        $this->descricao = $dados['descricao'] ?? '';
        $this->ativo = $dados['ativo'] ?? true;
        $this->data_criacao = $dados['data_criacao'] ?? null;
        $this->data_atualizacao = $dados['data_atualizacao'] ?? null;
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
            'ativo' => $this->ativo,
            'total_produtos' => $this->contarProdutos($this->id)
        ];
    }
}
?>