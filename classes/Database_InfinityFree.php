<?php
/**
 * Classe Database - Configuração para InfinityFree
 * Versão adaptada para hospedagem gratuita
 */

class Database {
    private static $instance = null;
    private $connection;
    
    // CONFIGURAÇÕES PARA INFINITYFREE
    // ⚠️ ALTERE ESTES DADOS CONFORME SEU PAINEL
    private $host = 'sql123.infinityfree.com'; // Seu host MySQL do InfinityFree
    private $database = 'epiz_XXXXXXX_eduardo_doces'; // Seu banco (formato: epiz_XXXXXXX_nome)
    private $username = 'epiz_XXXXXXX'; // Seu usuário MySQL
    private $password = ''; // Sua senha MySQL do painel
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
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 30 // Timeout maior para hospedagem gratuita
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            // Log do erro para debug
            error_log("Erro de conexão: " . $e->getMessage());
            
            // Mensagem amigável para o usuário
            throw new Exception("Erro de conexão com o banco de dados. Verifique as configurações.");
        }
    }

    /**
     * Retorna a conexão PDO
     * @return PDO
     */
    public function getConnection() {
        if ($this->connection === null) {
            $this->connect();
        }
        return $this->connection;
    }

    /**
     * Executa uma consulta SELECT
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
            error_log("Erro na consulta SELECT: " . $e->getMessage());
            throw new Exception("Erro ao consultar dados.");
        }
    }

    /**
     * Executa uma consulta INSERT
     * @param string $sql
     * @param array $params
     * @return int ID do último registro inserido
     */
    public function insert($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro na consulta INSERT: " . $e->getMessage());
            throw new Exception("Erro ao inserir dados.");
        }
    }

    /**
     * Executa uma consulta UPDATE
     * @param string $sql
     * @param array $params
     * @return int Número de linhas afetadas
     */
    public function update($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Erro na consulta UPDATE: " . $e->getMessage());
            throw new Exception("Erro ao atualizar dados.");
        }
    }

    /**
     * Executa uma consulta DELETE
     * @param string $sql
     * @param array $params
     * @return int Número de linhas afetadas
     */
    public function delete($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Erro na consulta DELETE: " . $e->getMessage());
            throw new Exception("Erro ao excluir dados.");
        }
    }

    /**
     * Impede a clonagem da instância
     */
    private function __clone() {}

    /**
     * Impede a desserialização da instância
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }

    /**
     * Fecha a conexão
     */
    public function __destruct() {
        $this->connection = null;
    }
}
?>