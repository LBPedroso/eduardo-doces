<?php
/**
 * Validação Simplificada - Versão sem dependências externas
 * Para uso em hospedagens que não suportam Composer
 */

class ValidacaoSimples {
    
    private $erros = [];
    
    /**
     * Valida se o campo não está vazio
     */
    public function obrigatorio($valor, $campo) {
        if (empty(trim($valor))) {
            $this->erros[] = "O campo $campo é obrigatório";
            return false;
        }
        return true;
    }
    
    /**
     * Valida formato de email
     */
    public function email($valor, $campo = 'Email') {
        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->erros[] = "O campo $campo deve ter um formato válido";
            return false;
        }
        return true;
    }
    
    /**
     * Valida tamanho mínimo
     */
    public function tamanhoMinimo($valor, $tamanho, $campo) {
        if (strlen(trim($valor)) < $tamanho) {
            $this->erros[] = "O campo $campo deve ter pelo menos $tamanho caracteres";
            return false;
        }
        return true;
    }
    
    /**
     * Valida tamanho máximo
     */
    public function tamanhoMaximo($valor, $tamanho, $campo) {
        if (strlen(trim($valor)) > $tamanho) {
            $this->erros[] = "O campo $campo deve ter no máximo $tamanho caracteres";
            return false;
        }
        return true;
    }
    
    /**
     * Valida apenas números
     */
    public function numerico($valor, $campo) {
        if (!is_numeric($valor)) {
            $this->erros[] = "O campo $campo deve conter apenas números";
            return false;
        }
        return true;
    }
    
    /**
     * Valida valor decimal/float
     */
    public function decimal($valor, $campo) {
        if (!is_numeric($valor) || floatval($valor) < 0) {
            $this->erros[] = "O campo $campo deve ser um valor decimal válido";
            return false;
        }
        return true;
    }
    
    /**
     * Valida telefone brasileiro básico
     */
    public function telefone($valor, $campo = 'Telefone') {
        $telefone = preg_replace('/[^0-9]/', '', $valor);
        if (strlen($telefone) < 10 || strlen($telefone) > 11) {
            $this->erros[] = "O campo $campo deve ter formato válido (DDD + número)";
            return false;
        }
        return true;
    }
    
    /**
     * Valida URL
     */
    public function url($valor, $campo = 'URL') {
        if (!filter_var($valor, FILTER_VALIDATE_URL)) {
            $this->erros[] = "O campo $campo deve ser uma URL válida";
            return false;
        }
        return true;
    }
    
    /**
     * Valida se é inteiro positivo
     */
    public function inteiroPositivo($valor, $campo) {
        if (!is_numeric($valor) || intval($valor) <= 0 || intval($valor) != floatval($valor)) {
            $this->erros[] = "O campo $campo deve ser um número inteiro positivo";
            return false;
        }
        return true;
    }
    
    /**
     * Sanitiza string removendo tags HTML e caracteres especiais
     */
    public function sanitizar($valor) {
        return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Retorna todos os erros
     */
    public function getErros() {
        return $this->erros;
    }
    
    /**
     * Verifica se há erros
     */
    public function temErros() {
        return !empty($this->erros);
    }
    
    /**
     * Limpa todos os erros
     */
    public function limparErros() {
        $this->erros = [];
    }
    
    /**
     * Valida dados de contato completo
     */
    public function validarContato($dados) {
        $this->limparErros();
        
        // Nome
        if (!$this->obrigatorio($dados['nome'] ?? '', 'Nome')) {
            return false;
        }
        $this->tamanhoMinimo($dados['nome'] ?? '', 2, 'Nome');
        $this->tamanhoMaximo($dados['nome'] ?? '', 100, 'Nome');
        
        // Email
        if (!$this->obrigatorio($dados['email'] ?? '', 'Email')) {
            return false;
        }
        $this->email($dados['email'] ?? '');
        
        // Telefone (opcional, mas se preenchido, deve ser válido)
        if (!empty($dados['telefone'])) {
            $this->telefone($dados['telefone']);
        }
        
        // Assunto
        if (!$this->obrigatorio($dados['assunto'] ?? '', 'Assunto')) {
            return false;
        }
        $this->tamanhoMaximo($dados['assunto'] ?? '', 150, 'Assunto');
        
        // Mensagem
        if (!$this->obrigatorio($dados['mensagem'] ?? '', 'Mensagem')) {
            return false;
        }
        $this->tamanhoMinimo($dados['mensagem'] ?? '', 10, 'Mensagem');
        $this->tamanhoMaximo($dados['mensagem'] ?? '', 1000, 'Mensagem');
        
        return !$this->temErros();
    }
    
    /**
     * Valida dados de produto
     */
    public function validarProduto($dados) {
        $this->limparErros();
        
        // Nome
        if (!$this->obrigatorio($dados['nome'] ?? '', 'Nome')) {
            return false;
        }
        $this->tamanhoMinimo($dados['nome'] ?? '', 2, 'Nome');
        $this->tamanhoMaximo($dados['nome'] ?? '', 150, 'Nome');
        
        // Descrição
        if (!$this->obrigatorio($dados['descricao'] ?? '', 'Descrição')) {
            return false;
        }
        $this->tamanhoMinimo($dados['descricao'] ?? '', 10, 'Descrição');
        
        // Preço
        if (!$this->obrigatorio($dados['preco'] ?? '', 'Preço')) {
            return false;
        }
        $this->decimal($dados['preco'] ?? '', 'Preço');
        
        // Categoria (se fornecida)
        if (!empty($dados['categoria_id'])) {
            $this->inteiroPositivo($dados['categoria_id'], 'Categoria');
        }
        
        // Estoque (se fornecido)
        if (isset($dados['estoque']) && $dados['estoque'] !== '') {
            $this->numerico($dados['estoque'], 'Estoque');
        }
        
        return !$this->temErros();
    }
}
?>