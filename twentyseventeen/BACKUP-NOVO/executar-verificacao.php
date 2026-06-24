<?php
/**
 * Executor temporário para verificação de posts órfãos
 * 
 * Este arquivo será executado para identificar e alterar posts órfãos
 */

// Configurar para exibir no navegador
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Carregar WordPress
require_once('../../../wp-load.php');

// Incluir o script de verificação
require_once('verificar-posts-orfaos.php');

echo "<pre>";
echo "=== VERIFICAÇÃO DE POSTS DE GRADUAÇÃO ÓRFÃOS ===\n\n";

// Primeiro, exibir relatório
exibir_relatorio_posts_graduacao();

echo "\n" . str_repeat("=", 60) . "\n";
echo "EXECUTANDO ALTERAÇÃO PARA RASCUNHO...\n";
echo str_repeat("=", 60) . "\n\n";

// Executar a alteração
$resultado = alterar_posts_orfaos_para_rascunho(true);

echo "Total de posts órfãos encontrados: " . $resultado['total_orfaos'] . "\n";
echo "Posts alterados para rascunho: " . count($resultado['posts_alterados']) . "\n\n";

if (!empty($resultado['posts_alterados'])) {
    echo "Posts que foram alterados para rascunho:\n";
    foreach ($resultado['posts_alterados'] as $post) {
        echo "- ID: {$post['ID']} | Título: {$post['title']} | Mneumonico: {$post['mneumonico']}\n";
    }
} else {
    echo "Nenhum post foi alterado (todos os posts já estavam corretos ou houve erro).\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "VERIFICAÇÃO CONCLUÍDA!\n";
echo str_repeat("=", 60) . "\n";

echo "</pre>";
?>