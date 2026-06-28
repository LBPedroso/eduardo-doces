<?php
/**
 * Classe Database - Gerenciamento de Conexão com MySQL
 * Padrão Singleton para garantir uma única conexão
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

class Database {
    private static $instance = null;
    private $connection;
    
    // Configurações do banco de dados
    private $host = 'sql310.infinityfree.com';
    private $database = 'if0_42289067_eduardo_doces';
    private $username = 'if0_42289067';
    private $password = '6mN9xTaa4mYNaZ';
    private $charset = 'utf8mb4';

    /**
     * Construtor privado para implementar Singleton
     */
    private function __construct() {
        $this->connect();
    }

    /**
     * Método para obter a instância única da classe
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Estabelece conexão com o banco de dados
     * @throws Exception
     */
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset={$this->charset}";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            throw new Exception("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }

    /**
     * Retorna a conexão PDO
     * @return PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Executa uma query SELECT e retorna os resultados
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function select($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erro na consulta SELECT: " . $e->getMessage());
        }
    }

    /**
     * Executa uma query INSERT e retorna o ID inserido
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function insert($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception("Erro na operação INSERT: " . $e->getMessage());
        }
    }

    /**
     * Executa uma query UPDATE e retorna o número de linhas afetadas
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function update($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro na operação UPDATE: " . $e->getMessage());
        }
    }

    /**
     * Executa uma query DELETE e retorna o número de linhas afetadas
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function delete($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro na operação DELETE: " . $e->getMessage());
        }
    }

    /**
     * Inicia uma transação
     */
    public function beginTransaction() {
        $this->connection->beginTransaction();
    }

    /**
     * Confirma uma transação
     */
    public function commit() {
        $this->connection->commit();
    }

    /**
     * Desfaz uma transação
     */
    public function rollback() {
        $this->connection->rollback();
    }

    /**
     * Previne clonagem da instância
     */
    private function __clone() {}

    /**
     * Previne desserialização da instância
     */
    public function __wakeup() {
        throw new Exception("Não é possível desserializar uma instância Singleton.");
    }
}
?>