<?php
/**
 * Arquivo de configuração e funções auxiliares
 * Projeto: Eduardo Doces - Sistema de Gerenciamento
 */

// Configurações do sistema
define('SITE_NAME', 'Eduardo Doces');
define('SITE_DESCRIPTION', 'Doces artesanais tradicionais brasileiros');
define('ADMIN_EMAIL', 'admin@eduardodoces.com');

// Configurações de paginação
define('PRODUTOS_POR_PAGINA', 12);
define('CONTATOS_POR_PAGINA', 20);

// Configurações de upload
define('UPLOAD_DIR', 'uploads/produtos/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

/**
 * Verifica se o usuário está logado
 * @return bool
 */
function estaLogado() {
    return isset($_SESSION['logado']) && $_SESSION['logado'] === true;
}

/**
 * Verifica se o usuário é administrador
 * @return bool
 */
function isAdmin() {
    return estaLogado() && isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

/**
 * Redireciona para o login se não estiver logado
 */
function verificarLogin() {
    if (!estaLogado()) {
        header('Location: ../login.php');
        exit;
    }
}

/**
 * Sanitiza dados de entrada
 * @param mixed $data
 * @return mixed
 */
function sanitizar($data) {
    if (is_array($data)) {
        return array_map('sanitizar', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Formata preço para exibição
 * @param float $preco
 * @return string
 */
function formatarPreco($preco) {
    return 'R$ ' . number_format($preco, 2, ',', '.');
}

/**
 * Formata data para exibição brasileira
 * @param string $data
 * @return string
 */
function formatarData($data) {
    if (empty($data)) return '';
    return date('d/m/Y H:i', strtotime($data));
}

/**
 * Formata data apenas (sem hora)
 * @param string $data
 * @return string
 */
function formatarDataSimples($data) {
    if (empty($data)) return '';
    return date('d/m/Y', strtotime($data));
}

/**
 * Gera um slug amigável para URLs
 * @param string $text
 * @return string
 */
function gerarSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[áàâãä]/u', 'a', $text);
    $text = preg_replace('/[éèêë]/u', 'e', $text);
    $text = preg_replace('/[íìîï]/u', 'i', $text);
    $text = preg_replace('/[óòôõö]/u', 'o', $text);
    $text = preg_replace('/[úùûü]/u', 'u', $text);
    $text = preg_replace('/[ç]/u', 'c', $text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Valida upload de imagem
 * @param array $file $_FILES array
 * @return array [success => bool, message => string, filename => string]
 */
function validarUploadImagem($file) {
    $resultado = ['success' => false, 'message' => '', 'filename' => ''];
    
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        $resultado['message'] = 'Nenhum arquivo enviado';
        return $resultado;
    }
    
    // Verificar se houve erro no upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $resultado['message'] = 'Erro no upload do arquivo';
        return $resultado;
    }
    
    // Verificar tamanho
    if ($file['size'] > MAX_FILE_SIZE) {
        $resultado['message'] = 'Arquivo muito grande. Máximo: ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB';
        return $resultado;
    }
    
    // Verificar extensão
    $extensao = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extensao, ALLOWED_EXTENSIONS)) {
        $resultado['message'] = 'Extensão não permitida. Use: ' . implode(', ', ALLOWED_EXTENSIONS);
        return $resultado;
    }
    
    // Verificar se é realmente uma imagem
    $info = getimagesize($file['tmp_name']);
    if ($info === false) {
        $resultado['message'] = 'Arquivo não é uma imagem válida';
        return $resultado;
    }
    
    // Gerar nome único
    $nomeArquivo = uniqid() . '_' . time() . '.' . $extensao;
    $caminhoCompleto = UPLOAD_DIR . $nomeArquivo;
    
    // Criar diretório se não existir
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Mover arquivo
    if (move_uploaded_file($file['tmp_name'], $caminhoCompleto)) {
        $resultado['success'] = true;
        $resultado['filename'] = $nomeArquivo;
        $resultado['message'] = 'Upload realizado com sucesso';
    } else {
        $resultado['message'] = 'Erro ao salvar arquivo';
    }
    
    return $resultado;
}

/**
 * Remove caracteres especiais para pesquisa
 * @param string $texto
 * @return string
 */
function normalizarTexto($texto) {
    $texto = mb_strtolower($texto, 'UTF-8');
    $texto = preg_replace('/[áàâãä]/u', 'a', $texto);
    $texto = preg_replace('/[éèêë]/u', 'e', $texto);
    $texto = preg_replace('/[íìîï]/u', 'i', $texto);
    $texto = preg_replace('/[óòôõö]/u', 'o', $texto);
    $texto = preg_replace('/[úùûü]/u', 'u', $texto);
    $texto = preg_replace('/[ç]/u', 'c', $texto);
    return $texto;
}

/**
 * Trunca texto para exibição
 * @param string $texto
 * @param int $limite
 * @return string
 */
function truncarTexto($texto, $limite = 100) {
    if (strlen($texto) <= $limite) {
        return $texto;
    }
    return substr($texto, 0, $limite) . '...';
}

/**
 * Gera array de paginação
 * @param int $paginaAtual
 * @param int $totalPaginas
 * @param int $range
 * @return array
 */
function gerarPaginacao($paginaAtual, $totalPaginas, $range = 2) {
    $paginas = [];
    
    $inicio = max(1, $paginaAtual - $range);
    $fim = min($totalPaginas, $paginaAtual + $range);
    
    // Primeira página
    if ($inicio > 1) {
        $paginas[] = 1;
        if ($inicio > 2) {
            $paginas[] = '...';
        }
    }
    
    // Páginas do range
    for ($i = $inicio; $i <= $fim; $i++) {
        $paginas[] = $i;
    }
    
    // Última página
    if ($fim < $totalPaginas) {
        if ($fim < $totalPaginas - 1) {
            $paginas[] = '...';
        }
        $paginas[] = $totalPaginas;
    }
    
    return $paginas;
}

/**
 * Log de atividades do sistema
 * @param string $acao
 * @param string $detalhes
 */
function logarAtividade($acao, $detalhes = '') {
    $arquivo = 'logs/atividades_' . date('Y-m') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $usuario = $_SESSION['usuario_nome'] ?? 'Sistema';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconhecido';
    
    $linha = "[{$timestamp}] {$usuario} ({$ip}) - {$acao}";
    if (!empty($detalhes)) {
        $linha .= " - {$detalhes}";
    }
    $linha .= PHP_EOL;
    
    // Criar diretório se não existir
    $dir = dirname($arquivo);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX);
}

/**
 * Envia resposta JSON
 * @param array $data
 * @param int $httpCode
 */
function enviarJSON($data, $httpCode = 200) {
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Valida token CSRF
 * @param string $token
 * @return bool
 */
function validarCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Gera token CSRF
 * @return string
 */
function gerarCSRF() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>