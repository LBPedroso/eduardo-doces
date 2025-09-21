<?php
require_once 'Database.php';

/**
 * Classe Contato - Modelo para gerenciar contatos do site
 * Implementa padrões CRUD (Create, Read, Update, Delete)
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

class Contato {
    private $db;
    
    // Propriedades da classe
    public $id;
    public $nome;
    public $email;
    public $telefone;
    public $assunto;
    public $mensagem;
    public $respondido;
    public $data_contato;

    /**
     * Construtor
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Busca todos os contatos
     * @param int $limite
     * @param int $offset
     * @param string $filtro 'todos', 'respondidos', 'nao_respondidos'
     * @return array
     */
    public function buscarTodos($limite = null, $offset = 0, $filtro = 'todos') {
        $sql = "SELECT * FROM contatos";
        $params = [];
        
        switch ($filtro) {
            case 'respondidos':
                $sql .= " WHERE respondido = TRUE";
                break;
            case 'nao_respondidos':
                $sql .= " WHERE respondido = FALSE";
                break;
        }
        
        $sql .= " ORDER BY data_contato DESC";
        
        if ($limite !== null) {
            $sql .= " LIMIT :limite OFFSET :offset";
            $params[':limite'] = $limite;
            $params[':offset'] = $offset;
        }
        
        return $this->db->select($sql, $params);
    }

    /**
     * Busca contato por ID
     * @param int $id
     * @return array|null
     */
    public function buscarPorId($id) {
        $sql = "SELECT * FROM contatos WHERE id = :id";
        $resultado = $this->db->select($sql, [':id' => $id]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca contatos por email
     * @param string $email
     * @return array
     */
    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM contatos WHERE email = :email ORDER BY data_contato DESC";
        return $this->db->select($sql, [':email' => $email]);
    }

    /**
     * Busca contatos por período
     * @param string $data_inicio
     * @param string $data_fim
     * @return array
     */
    public function buscarPorPeriodo($data_inicio, $data_fim) {
        $sql = "SELECT * FROM contatos 
                WHERE DATE(data_contato) BETWEEN :data_inicio AND :data_fim
                ORDER BY data_contato DESC";
        
        return $this->db->select($sql, [
            ':data_inicio' => $data_inicio,
            ':data_fim' => $data_fim
        ]);
    }

    /**
     * Cria um novo contato
     * @return int ID do contato criado
     */
    public function criar() {
        $sql = "INSERT INTO contatos (nome, email, telefone, assunto, mensagem, respondido)
                VALUES (:nome, :email, :telefone, :assunto, :mensagem, :respondido)";
        
        $params = [
            ':nome' => $this->nome,
            ':email' => $this->email,
            ':telefone' => $this->telefone,
            ':assunto' => $this->assunto,
            ':mensagem' => $this->mensagem,
            ':respondido' => $this->respondido ?? false
        ];
        
        return $this->db->insert($sql, $params);
    }

    /**
     * Marca contato como respondido
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function marcarRespondido($id) {
        $sql = "UPDATE contatos SET respondido = TRUE WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Marca contato como não respondido
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function marcarNaoRespondido($id) {
        $sql = "UPDATE contatos SET respondido = FALSE WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Remove um contato
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function remover($id) {
        $sql = "DELETE FROM contatos WHERE id = :id";
        return $this->db->delete($sql, [':id' => $id]);
    }

    /**
     * Conta total de contatos
     * @param string $filtro 'todos', 'respondidos', 'nao_respondidos'
     * @return int
     */
    public function contarTodos($filtro = 'todos') {
        $sql = "SELECT COUNT(*) as total FROM contatos";
        
        switch ($filtro) {
            case 'respondidos':
                $sql .= " WHERE respondido = TRUE";
                break;
            case 'nao_respondidos':
                $sql .= " WHERE respondido = FALSE";
                break;
        }
        
        $resultado = $this->db->select($sql);
        return $resultado[0]['total'];
    }

    /**
     * Estatísticas de contatos
     * @return array
     */
    public function obterEstatisticas() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN respondido = TRUE THEN 1 ELSE 0 END) as respondidos,
                    SUM(CASE WHEN respondido = FALSE THEN 1 ELSE 0 END) as nao_respondidos,
                    COUNT(DISTINCT email) as emails_unicos,
                    DATE(MIN(data_contato)) as primeiro_contato,
                    DATE(MAX(data_contato)) as ultimo_contato
                FROM contatos";
        
        $resultado = $this->db->select($sql);
        return $resultado[0];
    }

    /**
     * Contatos recentes (últimos dias)
     * @param int $dias
     * @return array
     */
    public function contatosRecentes($dias = 7) {
        $sql = "SELECT * FROM contatos 
                WHERE data_contato >= DATE_SUB(NOW(), INTERVAL :dias DAY)
                ORDER BY data_contato DESC";
        
        return $this->db->select($sql, [':dias' => $dias]);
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
        
        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = "Email inválido";
        }
        
        if (!empty($this->telefone) && !preg_match('/^[\(\)\d\s\-\+]{10,20}$/', $this->telefone)) {
            $erros[] = "Telefone inválido";
        }
        
        if (empty($this->assunto) || strlen($this->assunto) < 5) {
            $erros[] = "Assunto deve ter pelo menos 5 caracteres";
        }
        
        if (empty($this->mensagem) || strlen($this->mensagem) < 10) {
            $erros[] = "Mensagem deve ter pelo menos 10 caracteres";
        }
        
        return $erros;
    }

    /**
     * Sanitiza dados de entrada
     */
    public function sanitizar() {
        $this->nome = strip_tags(trim($this->nome));
        $this->email = filter_var(trim($this->email), FILTER_SANITIZE_EMAIL);
        $this->telefone = preg_replace('/[^\d\(\)\s\-\+]/', '', $this->telefone);
        $this->assunto = strip_tags(trim($this->assunto));
        $this->mensagem = strip_tags(trim($this->mensagem));
    }

    /**
     * Converte array em objeto Contato
     * @param array $dados
     */
    public function preencherDoArray($dados) {
        $this->id = $dados['id'] ?? null;
        $this->nome = $dados['nome'] ?? '';
        $this->email = $dados['email'] ?? '';
        $this->telefone = $dados['telefone'] ?? '';
        $this->assunto = $dados['assunto'] ?? '';
        $this->mensagem = $dados['mensagem'] ?? '';
        $this->respondido = $dados['respondido'] ?? false;
        $this->data_contato = $dados['data_contato'] ?? null;
    }

    /**
     * Retorna array com dados para JSON
     * @return array
     */
    public function paraArray() {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'telefone' => $this->telefone,
            'assunto' => $this->assunto,
            'mensagem' => $this->mensagem,
            'respondido' => $this->respondido,
            'data_contato' => $this->data_contato,
            'data_contato_formatada' => $this->data_contato ? 
                date('d/m/Y H:i', strtotime($this->data_contato)) : null
        ];
    }
}
?>