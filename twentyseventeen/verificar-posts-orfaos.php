<?php
/**
 * Script para verificar posts de graduação órfãos
 * 
 * Este script identifica posts do tipo 'graduacao' que não aparecem como .box-item
 * na front-page e altera seu status para 'draft' (rascunho).
 * 
 * Um post é considerado órfão se:
 * - Não existe um curso correspondente na API com o mesmo mneumonico
 * - OU se não tem um mneumonico válido
 */

// Evita execução direta se não for o WordPress
if (!defined('ABSPATH')) {
    die('Acesso negado');
}

function verificar_posts_graduacao_orfaos() {
    // 1. Carregar dados da API (mesmo processo da front-page.php)
    $json_path = get_template_directory() . '/dadosHome.json';
    
    $cursos_api = [];
    if (file_exists($json_path)) {
        $json_content = file_get_contents($json_path);
        
        // Remove comentários do JSON
        $lines = preg_split('/\r\n|\r|\n/', $json_content);
        $json_clean_lines = [];
        foreach ($lines as $line) {
            if (preg_match('/^\s*(\/\/|\/\*)/', $line)) break;
            $json_clean_lines[] = $line;
        }
        $json_clean = implode("\n", $json_clean_lines);
        
        $cursos_data = json_decode($json_clean, true);
        $cursos_api = $cursos_data['graduacao'] ?? $cursos_data ?? [];
    }
    
    // 2. Criar lista de mnemonicos da API
    $mnemonicos_api = [];
    foreach ($cursos_api as $curso) {
        if (!empty($curso['mnemonico'])) {
            $mnemonicos_api[] = $curso['mnemonico'];
        }
    }
    
    // 3. Buscar todos os posts de graduação no WordPress
    $args = array(
        'post_type' => 'graduacao',
        'post_status' => array('publish', 'private'), // Só posts publicados
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => 'mneumonico',
                'compare' => 'EXISTS'
            )
        )
    );
    
    $query = new WP_Query($args);
    $posts_orfaos = [];
    $posts_validos = [];
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $mneumonico = get_post_meta($post_id, 'mneumonico', true);
            $titulo = get_the_title();
            
            // Verificar se o mneumonico existe na API
            if (empty($mneumonico) || !in_array($mneumonico, $mnemonicos_api)) {
                $posts_orfaos[] = array(
                    'ID' => $post_id,
                    'title' => $titulo,
                    'mneumonico' => $mneumonico ?: 'VAZIO',
                    'status' => get_post_status($post_id)
                );
            } else {
                $posts_validos[] = array(
                    'ID' => $post_id,
                    'title' => $titulo,
                    'mneumonico' => $mneumonico,
                    'status' => get_post_status($post_id)
                );
            }
        }
        wp_reset_postdata();
    }
    
    // 4. Também verificar posts SEM mneumonico
    $args_sem_meta = array(
        'post_type' => 'graduacao',
        'post_status' => array('publish', 'private'),
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => 'mneumonico',
                'compare' => 'NOT EXISTS'
            )
        )
    );
    
    $query_sem_meta = new WP_Query($args_sem_meta);
    
    if ($query_sem_meta->have_posts()) {
        while ($query_sem_meta->have_posts()) {
            $query_sem_meta->the_post();
            $post_id = get_the_ID();
            $titulo = get_the_title();
            
            $posts_orfaos[] = array(
                'ID' => $post_id,
                'title' => $titulo,
                'mneumonico' => 'SEM MNEUMONICO',
                'status' => get_post_status($post_id)
            );
        }
        wp_reset_postdata();
    }
    
    return array(
        'orfaos' => $posts_orfaos,
        'validos' => $posts_validos,
        'mnemonicos_api' => $mnemonicos_api
    );
}

function alterar_posts_orfaos_para_rascunho($executar = false) {
    $resultado = verificar_posts_graduacao_orfaos();
    $posts_orfaos = $resultado['orfaos'];
    $posts_alterados = [];
    
    foreach ($posts_orfaos as $post_data) {
        if ($executar) {
            // Alterar status para draft
            $update_result = wp_update_post(array(
                'ID' => $post_data['ID'],
                'post_status' => 'draft'
            ));
            
            if (!is_wp_error($update_result)) {
                $posts_alterados[] = $post_data;
            }
        }
    }
    
    return array(
        'total_orfaos' => count($posts_orfaos),
        'posts_orfaos' => $posts_orfaos,
        'posts_alterados' => $posts_alterados,
        'executado' => $executar
    );
}

// Função para exibir relatório
function exibir_relatorio_posts_graduacao() {
    $resultado = verificar_posts_graduacao_orfaos();
    
    echo "<h2>Relatório de Posts de Graduação</h2>\n";
    echo "<h3>Total de mnemonicos na API: " . count($resultado['mnemonicos_api']) . "</h3>\n";
    echo "<h3>Posts válidos (aparecem como .box-item): " . count($resultado['validos']) . "</h3>\n";
    echo "<h3>Posts órfãos (NÃO aparecem como .box-item): " . count($resultado['orfaos']) . "</h3>\n\n";
    
    if (!empty($resultado['orfaos'])) {
        echo "<h4>Posts órfãos que serão alterados para rascunho:</h4>\n";
        foreach ($resultado['orfaos'] as $post) {
            echo "- ID: {$post['ID']} | Título: {$post['title']} | Mneumonico: {$post['mneumonico']} | Status: {$post['status']}\n";
        }
        echo "\n";
    }
    
    if (!empty($resultado['validos'])) {
        echo "<h4>Posts válidos (que continuarão publicados):</h4>\n";
        foreach ($resultado['validos'] as $post) {
            echo "- ID: {$post['ID']} | Título: {$post['title']} | Mneumonico: {$post['mneumonico']} | Status: {$post['status']}\n";
        }
    }
}
?>