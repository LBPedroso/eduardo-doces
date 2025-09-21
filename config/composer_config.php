<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Respect\Validation\Validator as v;
use Respect\Validation\Exceptions\NestedValidationException;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

/**
 * Configurações gerais da aplicação
 * Integração com Composer e bibliotecas externas
 */

// Configurar logger
$logger = new Logger('eduardo_doces');
$logger->pushHandler(new StreamHandler(__DIR__ . '/logs/app.log', Logger::DEBUG));

/**
 * Validador de dados para formulários
 * @param array $dados
 * @param array $regras
 * @return array|true
 */
function validarDados($dados, $regras) {
    $erros = [];
    
    foreach ($regras as $campo => $validador) {
        try {
            $validador->setName($campo)->assert($dados[$campo] ?? '');
        } catch (NestedValidationException $exception) {
            $erros[$campo] = $exception->getFullMessage();
        }
    }
    
    return empty($erros) ? true : $erros;
}

/**
 * Regras de validação para produtos
 */
function getValidacaoProduto() {
    return [
        'nome' => v::stringType()->notEmpty()->length(2, 100),
        'descricao' => v::stringType()->notEmpty()->length(10, 255),
        'preco' => v::numericVal()->positive(),
        'categoria_id' => v::intVal()->positive()
    ];
}

/**
 * Regras de validação para contatos
 */
function getValidacaoContato() {
    return [
        'nome' => v::stringType()->notEmpty()->length(2, 100),
        'email' => v::email(),
        'telefone' => v::stringType()->notEmpty()->length(10, 15),
        'mensagem' => v::stringType()->notEmpty()->length(10, 1000)
    ];
}

/**
 * Logger global para registrar ações do sistema
 * @param string $level
 * @param string $message
 * @param array $context
 */
function logSistema($level, $message, $context = []) {
    global $logger;
    $logger->log($level, $message, $context);
}