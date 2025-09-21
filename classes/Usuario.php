<?php
require_once 'Database.php';

/**
 * Classe Usuario - Modelo para gerenciar usuários do sistema
 * Implementa autenticação e autorização
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

class Usuario {
    private $db;
    
    // Propriedades da classe
    public $id;
    public $nome;
    public $email;
    public $senha;
    public $tipo;
    public $ativo;
    public $ultimo_acesso;
    public $data_criacao;
    public $data_atualizacao;

    /**
     * Construtor
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Autentica usuário por email e senha
     * @param string $email
     * @param string $senha
     * @return array|null
     */
    public function autenticar($email, $senha) {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':email' => $email]);
        
        if (!empty($resultado)) {
            $usuario = $resultado[0];
            
            // Para demonstração, usando MD5 (em produção usar password_verify)
            if (md5($senha) === $usuario['senha']) {
                // Atualiza último acesso
                $this->atualizarUltimoAcesso($usuario['id']);
                return $usuario;
            }
        }
        
        return null;
    }

    /**
     * Busca usuário por ID
     * @param int $id
     * @return array|null
     */
    public function buscarPorId($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':id' => $id]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca usuário por email
     * @param string $email
     * @return array|null
     */
    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND ativo = TRUE";
        $resultado = $this->db->select($sql, [':email' => $email]);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    /**
     * Busca todos os usuários
     * @return array
     */
    public function buscarTodos() {
        $sql = "SELECT id, nome, email, tipo, ativo, ultimo_acesso, data_criacao 
                FROM usuarios WHERE ativo = TRUE ORDER BY nome ASC";
        return $this->db->select($sql);
    }

    /**
     * Cria um novo usuário
     * @return int ID do usuário criado
     */
    public function criar() {
        $sql = "INSERT INTO usuarios (nome, email, senha, tipo, ativo)
                VALUES (:nome, :email, :senha, :tipo, :ativo)";
        
        $params = [
            ':nome' => $this->nome,
            ':email' => $this->email,
            ':senha' => md5($this->senha), // Em produção usar password_hash()
            ':tipo' => $this->tipo ?? 'funcionario',
            ':ativo' => $this->ativo ?? true
        ];
        
        return $this->db->insert($sql, $params);
    }

    /**
     * Atualiza um usuário existente
     * @return int Número de linhas afetadas
     */
    public function atualizar() {
        $sql = "UPDATE usuarios SET
                nome = :nome,
                email = :email,
                tipo = :tipo,
                ativo = :ativo";
        
        $params = [
            ':id' => $this->id,
            ':nome' => $this->nome,
            ':email' => $this->email,
            ':tipo' => $this->tipo,
            ':ativo' => $this->ativo
        ];
        
        // Se foi fornecida nova senha, inclui na atualização
        if (!empty($this->senha)) {
            $sql .= ", senha = :senha";
            $params[':senha'] = md5($this->senha);
        }
        
        $sql .= " WHERE id = :id";
        
        return $this->db->update($sql, $params);
    }

    /**
     * Atualiza último acesso do usuário
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function atualizarUltimoAcesso($id) {
        $sql = "UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Remove um usuário (soft delete)
     * @param int $id
     * @return int Número de linhas afetadas
     */
    public function remover($id) {
        $sql = "UPDATE usuarios SET ativo = FALSE WHERE id = :id";
        return $this->db->update($sql, [':id' => $id]);
    }

    /**
     * Altera senha do usuário
     * @param int $id
     * @param string $senha_nova
     * @return int Número de linhas afetadas
     */
    public function alterarSenha($id, $senha_nova) {
        $sql = "UPDATE usuarios SET senha = :senha WHERE id = :id";
        return $this->db->update($sql, [
            ':id' => $id,
            ':senha' => md5($senha_nova)
        ]);
    }

    /**
     * Verifica se usuário é administrador
     * @param int $id
     * @return bool
     */
    public function isAdmin($id) {
        $usuario = $this->buscarPorId($id);
        return $usuario && $usuario['tipo'] === 'admin';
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
        
        // Verifica se email já existe
        if (!empty($this->email)) {
            $existente = $this->buscarPorEmail($this->email);
            if ($existente && $existente['id'] != $this->id) {
                $erros[] = "Já existe um usuário com este email";
            }
        }
        
        if (empty($this->senha) && empty($this->id)) {
            $erros[] = "Senha é obrigatória";
        }
        
        if (!empty($this->senha) && strlen($this->senha) < 6) {
            $erros[] = "Senha deve ter pelo menos 6 caracteres";
        }
        
        if (!in_array($this->tipo, ['admin', 'funcionario'])) {
            $erros[] = "Tipo de usuário inválido";
        }
        
        return $erros;
    }

    /**
     * Converte array em objeto Usuario
     * @param array $dados
     */
    public function preencherDoArray($dados) {
        $this->id = $dados['id'] ?? null;
        $this->nome = $dados['nome'] ?? '';
        $this->email = $dados['email'] ?? '';
        $this->senha = $dados['senha'] ?? '';
        $this->tipo = $dados['tipo'] ?? 'funcionario';
        $this->ativo = $dados['ativo'] ?? true;
        $this->ultimo_acesso = $dados['ultimo_acesso'] ?? null;
        $this->data_criacao = $dados['data_criacao'] ?? null;
        $this->data_atualizacao = $dados['data_atualizacao'] ?? null;
    }

    /**
     * Retorna array com dados para JSON (sem senha)
     * @return array
     */
    public function paraArray() {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'tipo' => $this->tipo,
            'ativo' => $this->ativo,
            'ultimo_acesso' => $this->ultimo_acesso,
            'data_criacao' => $this->data_criacao
        ];
    }
}
?>