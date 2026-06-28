<?php
/**
 * Configuração inteligente de dependências
 * Detecta se o Composer está disponível e adapta automaticamente
 */

// Verificar se o autoload do Composer existe
$composer_disponivel = file_exists(__DIR__ . '/../vendor/autoload.php');

if ($composer_disponivel) {
    try {
        // Tentar carregar Composer
        require_once __DIR__ . '/../vendor/autoload.php';
        
        // Verificar se Respect\Validation está disponível
        if (class_exists('Respect\Validation\Validator')) {
            define('USAR_RESPECT_VALIDATION', true);
        } else {
            define('USAR_RESPECT_VALIDATION', false);
        }
        
    } catch (Exception $e) {
        // Se houver erro, usar validação simples
        define('USAR_RESPECT_VALIDATION', false);
        require_once __DIR__ . '/../classes/ValidacaoSimples.php';
    }
} else {
    // Composer não disponível, usar validação simples
    define('USAR_RESPECT_VALIDATION', false);
    require_once __DIR__ . '/../classes/ValidacaoSimples.php';
}

/**
 * Função para validar dados de contato de forma adaptativa
 */
function validarDadosContato($dados) {
    if (USAR_RESPECT_VALIDATION) {
        // Usar Respect\Validation (versão completa)
        $erros = [];
        
        // Validação com Respect\Validation
        try {
            \Respect\Validation\Validator::notEmpty()->length(2, 100)->validate($dados['nome'] ?? '');
        } catch (Exception $e) {
            $erros[] = 'Nome deve ter entre 2 e 100 caracteres';
        }
        
        try {
            \Respect\Validation\Validator::notEmpty()->email()->validate($dados['email'] ?? '');
        } catch (Exception $e) {
            $erros[] = 'Email deve ter formato válido';
        }
        
        try {
            \Respect\Validation\Validator::notEmpty()->length(3, 150)->validate($dados['assunto'] ?? '');
        } catch (Exception $e) {
            $erros[] = 'Assunto deve ter entre 3 e 150 caracteres';
        }
        
        try {
            \Respect\Validation\Validator::notEmpty()->length(10, 1000)->validate($dados['mensagem'] ?? '');
        } catch (Exception $e) {
            $erros[] = 'Mensagem deve ter entre 10 e 1000 caracteres';
        }
        
        // Telefone opcional
        if (!empty($dados['telefone'])) {
            try {
                \Respect\Validation\Validator::length(10, 15)->validate(preg_replace('/[^0-9]/', '', $dados['telefone']));
            } catch (Exception $e) {
                $erros[] = 'Telefone deve ter formato válido';
            }
        }
        
        return $erros;
        
    } else {
        // Usar ValidacaoSimples (versão sem dependências)
        $validador = new ValidacaoSimples();
        $validador->validarContato($dados);
        return $validador->getErros();
    }
}

/**
 * Função para sanitizar dados
 */
function sanitizarDados($valor) {
    if (USAR_RESPECT_VALIDATION) {
        // Usar filtros mais avançados se disponível
        return filter_var(trim($valor), FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES);
    } else {
        // Sanitização básica
        return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Status da configuração para debug
 */
function getStatusDependencias() {
    return [
        'composer_disponivel' => file_exists(__DIR__ . '/../vendor/autoload.php'),
        'respect_validation' => USAR_RESPECT_VALIDATION,
        'validacao_usada' => USAR_RESPECT_VALIDATION ? 'Respect\\Validation' : 'ValidacaoSimples',
        'ambiente' => USAR_RESPECT_VALIDATION ? 'Desenvolvimento/Produção' : 'Hospedagem Limitada'
    ];
}
?>