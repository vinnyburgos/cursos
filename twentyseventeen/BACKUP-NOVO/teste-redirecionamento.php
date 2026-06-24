<?php
/**
 * Script de teste para verificar posts de graduação e forçar um para rascunho
 */

// Carregar WordPress
require_once('../../../wp-load.php');

echo "<pre>";
echo "=== TESTE DE REDIRECIONAMENTO ===\n\n";

// Buscar posts de graduação
$args = array(
    'post_type' => 'graduacao',
    'post_status' => array('publish', 'draft'),
    'posts_per_page' => 10
);

$query = new WP_Query($args);

if ($query->have_posts()) {
    echo "Posts de graduação encontrados:\n";
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $titulo = get_the_title();
        $status = get_post_status($post_id);
        $permalink = get_permalink($post_id);
        
        echo "- ID: $post_id | Título: $titulo | Status: $status\n";
        echo "  URL: $permalink\n\n";
    }
    wp_reset_postdata();
    
    // Pegar o primeiro post e alterar para rascunho para teste
    $query->rewind_posts();
    $query->the_post();
    $test_post_id = get_the_ID();
    $test_titulo = get_the_title();
    $test_permalink = get_permalink($test_post_id);
    wp_reset_postdata();
    
    echo "ALTERANDO POST PARA RASCUNHO (TESTE):\n";
    echo "ID: $test_post_id | Título: $test_titulo\n";
    echo "URL: $test_permalink\n\n";
    
    // Alterar para rascunho
    $result = wp_update_post(array(
        'ID' => $test_post_id,
        'post_status' => 'draft'
    ));
    
    if (!is_wp_error($result)) {
        echo "✅ Post alterado para rascunho com sucesso!\n";
        echo "🧪 Agora teste acessar a URL: $test_permalink\n";
        echo "📍 Deve redirecionar para: " . home_url('/') . "\n\n";
        
        echo "Para reverter, acesse o admin do WordPress e republique o post.\n";
    } else {
        echo "❌ Erro ao alterar post: " . $result->get_error_message() . "\n";
    }
    
} else {
    echo "Nenhum post de graduação encontrado.\n";
}

echo "=== FIM DO TESTE ===\n";
echo "</pre>";
?>