<?php
/**
 * Teste direto de redirecionamento
 */

// Carregar WordPress
require_once('../../../wp-load.php');

echo "<pre>";
echo "=== TESTE DIRETO DE REDIRECIONAMENTO ===\n\n";

// Simular o que o WordPress faz para um post específico
$post_id = 648; // ID do post que alteramos para rascunho
$post = get_post($post_id);

if ($post) {
    echo "Post encontrado:\n";
    echo "ID: {$post->ID}\n";
    echo "Título: {$post->post_title}\n";
    echo "Status: {$post->post_status}\n";
    echo "Tipo: {$post->post_type}\n";
    echo "URL: " . get_permalink($post->ID) . "\n\n";
    
    // Verificar condições
    echo "Verificações:\n";
    echo "- É tipo graduacao? " . ($post->post_type === 'graduacao' ? 'SIM' : 'NÃO') . "\n";
    echo "- Status é draft? " . ($post->post_status === 'draft' ? 'SIM' : 'NÃO') . "\n";
    
    // Simular is_singular
    global $wp_query;
    $wp_query->is_singular = true;
    $wp_query->is_single = true;
    $wp_query->queried_object = $post;
    $wp_query->queried_object_id = $post->ID;
    
    echo "- is_singular('graduacao')? " . (is_singular('graduacao') ? 'SIM' : 'NÃO') . "\n\n";
    
    if ($post->post_type === 'graduacao' && $post->post_status === 'draft' && is_singular('graduacao')) {
        echo "✅ TODAS AS CONDIÇÕES ATENDIDAS - DEVERIA REDIRECIONAR\n";
        echo "🏠 Destino: " . home_url('/') . "\n";
        
        // Testar se o hook está registrado
        $hooks = $GLOBALS['wp_filter']['template_redirect'] ?? null;
        if ($hooks) {
            echo "\n🔧 Hooks template_redirect registrados:\n";
            foreach ($hooks->callbacks as $priority => $callbacks) {
                foreach ($callbacks as $callback) {
                    if (isset($callback['function']) && is_string($callback['function'])) {
                        echo "- Prioridade $priority: {$callback['function']}\n";
                    } elseif (isset($callback['function']) && is_array($callback['function']) && isset($callback['function'][1])) {
                        echo "- Prioridade $priority: {$callback['function'][1]}\n";
                    }
                }
            }
        }
        
    } else {
        echo "❌ CONDIÇÕES NÃO ATENDIDAS - NÃO DEVE REDIRECIONAR\n";
    }
    
} else {
    echo "❌ Post não encontrado\n";
}

echo "\n=== FIM DO TESTE ===\n";
echo "</pre>";
?>