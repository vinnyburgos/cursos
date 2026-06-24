<?php
$cursosSelecaoInterno = defined('CURSOS_SELECAO_INTERNO') && CURSOS_SELECAO_INTERNO;

if (!defined('ABSPATH')) {
    exit;
}

if (!$cursosSelecaoInterno) {
    $nonce = isset($_GET['nonce']) ? sanitize_text_field(wp_unslash($_GET['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'unisuam_api_cards')) {
        http_response_code(403);
        echo json_encode(['error' => 'Acesso não autorizado.']);
        exit;
    }
    header('Content-Type: application/json');
}

function persistirDadosHomeJson($payload) {
    $jsonPath = __DIR__ . '/dadosHome.json';
    $jsonBase = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($jsonBase === false) {
        return false;
    }

    $jsonComComentario = rtrim($jsonBase);
    $jsonComComentario .= "\n/* Atualizado em: " . date('Y-m-d H:i:s') . " */\n";

    return file_put_contents($jsonPath, $jsonComComentario, LOCK_EX) !== false;
}


// Função para obter o token de autenticação
function getToken($url, $login, $password) {
    $tokenCacheKey = 'unisuam_api_cards_token_v2';
    $cachedToken = get_transient($tokenCacheKey);
    if (!empty($cachedToken)) {
        return $cachedToken;
    }

    $data = json_encode(['login' => 'frog', 'senha' => $password]);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, rtrim($url, '/') . '/api/v1/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        error_log('Erro ao obter o token: ' . curl_error($ch));
        return false;
    }
    curl_close($ch);
    
    $responseData = json_decode($response, true);
    $token = $responseData['token'] ?? false;
    if (!empty($token)) {
        set_transient($tokenCacheKey, $token, 300);
    }
    return $token;
}

// Função para buscar todos os cursos de um tipo
function getTodosCursos($url, $token, $tipo) {
    $cardsCacheKey = 'unisuam_api_cards_payload_' . md5((string) $tipo);
    if (!(isset($_GET['no_cache']) && $_GET['no_cache'] !== '')) {
        $cachedPayload = get_transient($cardsCacheKey);
        if (is_array($cachedPayload)) {
            return $cachedPayload;
        }
    }

    $urlRequisicao = rtrim($url, '/') . '/api/v1/cards/' . $tipo;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $urlRequisicao);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        error_log('Erro ao obter os cursos: ' . curl_error($ch));
        return false;
    }
    curl_close($ch);

    $decoded = json_decode($response, true);
    if (is_array($decoded)) {
        set_transient($cardsCacheKey, $decoded, 600);
    }
    return $decoded;
}

// Configurações de autenticação da API
$apiUrl = 'https://apimatricula.unisuam.edu.br';
$login = 'frog';
$password = 'coSB5yJ7+t4+veJ6FE5S2ziL3EjrJ5IkEk+YiL9B/LA=';

// Obtendo o token de autenticação
$token = getToken($apiUrl, $login, $password);
$persistirCacheLocal = isset($_GET['persist']) && $_GET['persist'] === '1';

if ($token) {
    // Tipo do curso para requisitar (pode ser passado via GET, ex: ?tipo=graduacao)
    $tipoCurso = $_GET['tipo'] ?? 'graduacao';

    // Obtendo todos os cursos do tipo
    $cursosData = getTodosCursos($apiUrl, $token, $tipoCurso);

    if ($cursosData === false) {
        if (!$cursosSelecaoInterno) {
            http_response_code(500);
        }
        echo json_encode(['error' => 'Falha ao obter dados dos cursos.']);
        if (!$cursosSelecaoInterno) {
            exit;
        }
        return;
    }

    if (!empty($cursosData['data'])) {
        $payload = $cursosData['data'];

        if ($persistirCacheLocal && !persistirDadosHomeJson($payload)) {
            error_log('Falha ao persistir dadosHome.json via getAPICards.php');
        }

        echo json_encode($payload);
    } else {
        if (!$cursosSelecaoInterno) {
            http_response_code(404);
        }
        echo json_encode(['error' => 'Nenhum curso encontrado.']);
        if (!$cursosSelecaoInterno) {
            exit;
        }
        return;
    }
} else {
    if (!$cursosSelecaoInterno) {
        http_response_code(500);
    }
    echo json_encode(['error' => 'Falha na autenticação.']);
    if (!$cursosSelecaoInterno) {
        exit;
    }
    return;
}
?>