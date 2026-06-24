<?php
/**
 * The front page template file
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 * Learn more: https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since Twenty Seventeen 1.0
 * @version 1.0
 */

get_header(); 

// Iniciar sessão se não estiver iniciada
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Detectar e salvar forma de ingresso na sessão
$formas_ingresso_validas = ['enem', 'segunda_graduacao', 'transferencia'];

// Verificar se algum termo está na URL
foreach ($formas_ingresso_validas as $forma) {
    if (isset($_GET[$forma]) || strpos($_SERVER['REQUEST_URI'], $forma) !== false) {
        $_SESSION['forma_ingresso'] = $forma;
        break;
    }
}

// Libera o lock da sessão cedo para evitar fila de requisições paralelas.
if (session_status() === PHP_SESSION_ACTIVE) {
	session_write_close();
}

// Se não encontrou nenhum termo específico na URL atual, manter o que está na sessão
// Isso preserva a escolha quando o usuário navega entre páginas

// Função para adicionar parâmetro da forma de ingresso aos links
function adicionar_forma_ingresso_link($url) {
    if (isset($_SESSION['forma_ingresso']) && !empty($_SESSION['forma_ingresso'])) {
        $forma = $_SESSION['forma_ingresso'];
        
        // Verificar se a URL já tem parâmetros
        if (strpos($url, '?') !== false) {
            // Já tem parâmetros, adicionar com &
            $url .= '&' . $forma;
        } else {
            // Não tem parâmetros, adicionar com ?
            $url .= '?' . $forma;
        }
    }
    return $url;
}
?>

<?php include 'icons.php' ?>

<?php
if (!function_exists('normalizar_modalidade_home')) {
	function normalizar_modalidade_home($rotulo) {
		$base = $rotulo ?? '';
		if (function_exists('remove_accents')) {
			$base = remove_accents($base);
		}
		$base = strtolower(trim($base));
		if ($base === '') return 'presencial';
		if (strpos($base, 'semipresencial') !== false || strpos($base, 'semi presencial') !== false) {
			return 'semipresencial';
		}
		if (strpos($base, 'ead') !== false || strpos($base, 'digital') !== false) {
			return 'digital';
		}
		return 'presencial';
	}
}

// Filtro funcional: se a URL contiver uma modalidade específica, exibe apenas aquela modalidade
$filtrar_modalidade_unica = null;
if (isset($_GET['modalidade'])) {
	$mod = strtolower($_GET['modalidade']);
	if (in_array($mod, array('digital', 'presencial', 'semipresencial'), true)) {
		$filtrar_modalidade_unica = $mod;
	}
}

if (!function_exists('normalizar_nome_curso_selo_temp')) {
	function normalizar_nome_curso_selo_temp($nome) {
		$nome = (string) $nome;
		if (function_exists('remove_accents')) {
			$nome = remove_accents($nome);
		}
		$nome = strtolower(trim($nome));
		$nome = preg_replace('/\s+/', ' ', $nome);
		return $nome;
	}
}

// CURSOS EM DESTAQUE 
$cursos_com_selo_ultimas_vagas = array(
	array('termo' => 'odontologia'),
	array('termo' => 'medicina veterinaria'),
	array('termo' => 'psicologia'),
	array('termo' => 'direito'),
	array('termo' => 'biomedicina'),
	array('termo' => 'engenharia civil'),
	array('termo' => 'arquitetura'),
	array('termo' => 'fisioterapia'),
	array('termo' => 'analise e desenvolvimento de sistemas', 'modalidade' => 'presencial'),
	array('termo' => 'administracao', 'modalidade' => 'presencial'),
	array('termo' => 'bacharelado em educacao fisica', 'modalidade' => 'semipresencial'),
	array('termo' => 'publicidade e propaganda'),
);

$mostrar_opcao_cursos_destaque = !empty($cursos_com_selo_ultimas_vagas);
?>

<script src="<?php echo get_template_directory_uri(); ?>/home.js"></script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/home.css">

<?php $upload_dir = wp_upload_dir(); ?>

<?php
	$tipo_modalidade = get_field('tipo_modalidade', 'option');
	$titulo_da_home = get_field('titulo_da_home', 'option');
	$texto_do_subtitulo = get_field('texto_do_subtitulo', 'option');
	$imagem_de_fundo_header_home = get_field('imagem_de_fundo_header_home', 'option');
?>

<section class="bgHome" style="background: url('<?php echo esc_url($imagem_de_fundo_header_home); ?>');">
	<!-- <div class="breadcrumb"></div> -->
	<div class="wrapInfos">
		<p class="modalidadeTop">PRESENCIAL | SEMIPRESENCIAL | DIGITAL (EaD)</p>
		<!-- <h1 class="titleHome"><?php echo esc_html($titulo_da_home); ?></h1> -->
		<h1 class="titleHome">GRADUAÇÃO <span style="">UNISUAM</span></h1>
		<!-- <p class="subTitleHome"><?php echo esc_html($texto_do_subtitulo); ?></p> -->
		 <p class="subTitleHome">Conheça os cursos de Graduação da UNISUAM e transforme sua carreira com uma formação prática, voltada para o mercado de trabalho.</p>
	</div>
</section>

<style>
	@media(max-width:1131px) {
		.wrapInfos {
			margin-top: 40px;
		}
	}
</style>

<!-- area de busca  -->
	<div class="findBar" id="findBar"><img class="findInterBar" src="<?php echo $upload_dir['baseurl']; ?>/2025/06/find.png" alt="">
		<input type="text" id="findCurso" class="findCurso" placeholder="PESQUISE UM CURSO">
		<div class="btnFindCurso btn" id="btnFindCurso">PESQUISAR</div>

        <div class="mobFiltros" id="mobFiltros">
            <span style="display: flex; align-items: center;"><?php echo $mobFiltros; ?></span>
            <span style="display: flex; align-items: center;">FILTROS</span>
        </div>
	</div>

	<div class="filtrosBar">
		<div class="innerFiltros">
			<div class="lineOne">
				<p class="filtrarPor">FILTRAR POR:</p>
                <p class="limparFiltros btn" id="limparFiltros" style="display: flex; align-items: center;">
                    LIMPAR FILTROS 
					<span class="icon-borracha" style="display: flex; align-items: center; margin-left: 6px;"><?php echo $iconBorracha; ?></span>
					<style>
						.limparFiltros:hover .icon-borracha svg *,
						.limparFiltros:hover .icon-borracha svg path {
							stroke: #57606F !important;
							transition: all .4s;
						}
					</style>
                </p>
				
			</div>
			<div class="lineTwo">
				<form action="#" id="filtrarCursos" class="filtrarCursos">

					<div class="innerSelect">
						<label for="areaInteresse" class="interesse">Área de Interesse</label>
						<?php
							// Busca todas as categorias da taxonomia 'category'
							$categorias = get_categories(array(
								'taxonomy'   => 'category',
								'hide_empty' => false,
							));

							// Define categorias a serem ignoradas (case-insensitive)
							$ignorar = array('presencial', 'digital (ead)', 'sem categoria', '100digital', 'semipresencial');

						?>
						<select name="areaInteresse" id="areaInteresse">
							<?php if ($mostrar_opcao_cursos_destaque): ?>
								<option class="option-cursos-destaque" value="cursos-destaque">Cursos em Destaque</option>
							<?php endif; ?>
							<option value="">Todas</option>
							<?php foreach ($categorias as $categoria): ?>
								<?php
									$nome_cat = trim($categoria->name);
									$nome_cat_normalizado = strtolower($nome_cat);
									if (in_array($nome_cat_normalizado, $ignorar, true)) continue;
								?>
								<option class="optCat" value="<?php echo esc_attr($categoria->term_id); ?>">
									<?php echo esc_html($nome_cat); ?>
								</option>
							<?php endforeach; ?>
						</select>

						<style>
							#areaInteresse.areaInteresseDestaqueSelecionado {
								background-image:
									url('https://cursos.unisuam.edu.br/wp-content/uploads/2026/04/star-icon-destaque.png'),
									url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath d='M4 6l4 4 4-4' fill='none' stroke='%2357606F' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
								background-repeat: no-repeat;
								background-size: 16px 16px, 16px 16px;
								background-position: 10px center, calc(100% - 12px) center;
								padding-left: 34px;
								padding-right: 36px;
							}
						</style>

						<script>
						(function() {
							var BLOQUEADAS = ['presencial', 'digital (ead)', 'sem categoria', '100digital', 'semipresencial'];
							var VALOR_DESTAQUE = 'cursos-destaque';
							var CLASSE_SELECT_DESTAQUE = 'areaInteresseDestaqueSelecionado';
							var normalizar = function(valor) {
								return (valor || '')
									.toString()
									.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
									.toLowerCase()
									.trim();
							};
							var atualizarVisualDestaque = function(select) {
								if (!select) return;
								if (String(select.value || '') === VALOR_DESTAQUE) {
									select.classList.add(CLASSE_SELECT_DESTAQUE);
								} else {
									select.classList.remove(CLASSE_SELECT_DESTAQUE);
								}
							};
							var removerOpcoesBloqueadas = function(select) {
								if (!select) return;
								Array.from(select.options).forEach(function(opt) {
									if (BLOQUEADAS.indexOf(normalizar(opt.textContent)) !== -1) {
										opt.remove();
									}
								});
							};

							document.addEventListener('DOMContentLoaded', function() {
								var selectArea = document.getElementById('areaInteresse');
								if (!selectArea) {
									return;
								}

								var observer = new MutationObserver(function() {
									removerOpcoesBloqueadas(selectArea);
									atualizarVisualDestaque(selectArea);
								});
								observer.observe(selectArea, { childList: true });
								removerOpcoesBloqueadas(selectArea);
								atualizarVisualDestaque(selectArea);

								selectArea.addEventListener('change', function() {
									atualizarVisualDestaque(selectArea);
								});
							});
						})();
						</script>

					</div>

					<div class="innerSelect">
						<label for="modalidade" class="modalidade">Modalidade de Ensino</label>
						<select name="modalidade" id="modalidade">
							<option value="">Todas</option>
						</select>
					</div>

					<div class="innerSelect selectUnidade">
						<label for="unidade" class="unidade">Unidade</label>
						<select name="unidade" id="unidade">
							<option value="">Todas</option>
						</select>
					</div>

				</form>

                <div class="btnRedcolher">
                    RECOLHER 
                    <span style="display:inline-block; vertical-align:middle;">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-left:4px;" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 10L8 6L12 10" stroke="#333333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
			</div>
		</div>
	</div>


<section class="encontreCurso">

    <div class="center"> 
        <!-- BOXES -->
        
		<?php
			$timezone_string = '';
			if (function_exists('wp_timezone_string')) {
				$timezone_string = (string) wp_timezone_string();
			}
			if ($timezone_string === '' && function_exists('get_option')) {
				$timezone_string = (string) get_option('timezone_string');
			}
			if ($timezone_string === '') {
				$timezone_string = 'America/Sao_Paulo';
			}

			try {
				$timezone = new DateTimeZone($timezone_string);
			} catch (Exception $e) {
				$timezone = new DateTimeZone('UTC');
			}
			$now = new DateTime('now', $timezone);

			/* ===== INICIO BLOCO TEMPORARIO: FONTE DOS CARDS HOME (ROLLBACK FACIL) =====
			 * Objetivo:
			 * - Permitir alternar rapidamente entre fonte local (dadosHome.json) e API remota.
			 *
			 * Modo atual:
			 * - json_local (recomendado para estabilidade e testes locais)
			 *
			 * Rollback rapido:
			 * - Para voltar API: alterar $cards_source_mode para 'api'.
			 * - Para voltar JSON local: alterar $cards_source_mode para 'json_local'.
			 *
			 * Busca por este marcador para rollback:
			 * - INICIO BLOCO TEMPORARIO: FONTE DOS CARDS HOME (ROLLBACK FACIL)
			 * - FIM BLOCO TEMPORARIO: FONTE DOS CARDS HOME (ROLLBACK FACIL)
			 */
			$cursos_data = array();
			$cards_source_mode = 'json_local'; // Opcoes: 'json_local' | 'api'

			if ($cards_source_mode === 'api') {
				$cards_api_cache_key = 'front_page_cards_api_v1';
				$cached_cards = get_transient($cards_api_cache_key);

				if (is_array($cached_cards)) {
					$cursos_data = $cached_cards;
				} else {
					$api_cards_base_url = 'https://apimatricula.unisuam.edu.br';
					$api_cards_login = 'frog';
					$api_cards_senha = 'coSB5yJ7+t4+veJ6FE5S2ziL3EjrJ5IkEk+YiL9B/LA=';
					$api_cards_token = (string) get_transient('front_page_cards_api_token_v1');

					if ($api_cards_token === '') {
						$token_response = wp_remote_post(
							trailingslashit($api_cards_base_url) . 'api/v1/token',
							array(
								'timeout' => 6,
								'headers' => array(
									'accept' => 'application/json',
									'Content-Type' => 'application/json',
								),
								'body' => wp_json_encode(array(
									'login' => $api_cards_login,
									'senha' => $api_cards_senha,
								)),
							)
						);

						if (!is_wp_error($token_response) && (int) wp_remote_retrieve_response_code($token_response) >= 200 && (int) wp_remote_retrieve_response_code($token_response) < 300) {
							$token_body = json_decode((string) wp_remote_retrieve_body($token_response), true);
							if (is_array($token_body) && !empty($token_body['token'])) {
								$api_cards_token = (string) $token_body['token'];
								set_transient('front_page_cards_api_token_v1', $api_cards_token, 50 * MINUTE_IN_SECONDS);
							}
						}
					}

					if ($api_cards_token !== '') {
						$cards_response = wp_remote_get(
							trailingslashit($api_cards_base_url) . 'api/v1/cards/graduacao',
							array(
								'timeout' => 8,
								'headers' => array(
									'Authorization' => 'Bearer ' . $api_cards_token,
									'Content-Type' => 'application/json',
								),
							)
						);

						if (!is_wp_error($cards_response) && (int) wp_remote_retrieve_response_code($cards_response) >= 200 && (int) wp_remote_retrieve_response_code($cards_response) < 300) {
							$cards_body = json_decode((string) wp_remote_retrieve_body($cards_response), true);

							if (is_array($cards_body)) {
								$cards_payload = (isset($cards_body['data']) && is_array($cards_body['data'])) ? $cards_body['data'] : $cards_body;
								$is_list_payload = empty($cards_payload) || array_keys($cards_payload) === range(0, count($cards_payload) - 1);

								if (isset($cards_payload['graduacao']) && is_array($cards_payload['graduacao'])) {
									$cursos_data = $cards_payload['graduacao'];
								} elseif (isset($cards_payload['cursos']) && is_array($cards_payload['cursos'])) {
									$cursos_data = $cards_payload['cursos'];
								} elseif ($is_list_payload) {
									$cursos_data = $cards_payload;
								}
							}
						}
					}

					if (!empty($cursos_data) && is_array($cursos_data)) {
						set_transient($cards_api_cache_key, $cursos_data, 5 * MINUTE_IN_SECONDS);
					}
				}
			} else {
				$dados_home_path = trailingslashit(get_template_directory()) . 'dadosHome.json';

				if (is_readable($dados_home_path)) {
					$dados_home_raw = (string) file_get_contents($dados_home_path);

					if ($dados_home_raw !== '') {
						// Remove comentario final de timestamp: /* Atualizado em: ... */
						$dados_home_limpos = preg_replace('/\/\*\s*Atualizado em:\s*.*?\*\/\s*$/s', '', $dados_home_raw);
						$cards_body = json_decode(trim((string) $dados_home_limpos), true);

						if (is_array($cards_body)) {
							$cards_payload = (isset($cards_body['data']) && is_array($cards_body['data'])) ? $cards_body['data'] : $cards_body;
							$is_list_payload = empty($cards_payload) || array_keys($cards_payload) === range(0, count($cards_payload) - 1);

							if (isset($cards_payload['graduacao']) && is_array($cards_payload['graduacao'])) {
								$cursos_data = $cards_payload['graduacao'];
							} elseif (isset($cards_payload['cursos']) && is_array($cards_payload['cursos'])) {
								$cursos_data = $cards_payload['cursos'];
							} elseif ($is_list_payload) {
								$cursos_data = $cards_payload;
							}
						}
					}
				}
			}
			/* ===== FIM BLOCO TEMPORARIO: FONTE DOS CARDS HOME (ROLLBACK FACIL) ===== */

			if (empty($cursos_data) || !is_array($cursos_data)) {
				$cursos_data = array();
			}

			$cursos = $cursos_data['graduacao'] ?? $cursos_data;
		?>
		<?php
			include 'findCursosWP.php';
			$wp_cursos_map = [];
			$wp_categorias_map = [];
			if (is_array($cursos_data)) {
				foreach ($cursos_data as $item) {
					if (is_array($item)) {
						$key = $item['mnemonico'] ?? $item['mneumonico'] ?? null;
						$perma = $item['permalink'] ?? null;
						if ($key && $perma) $wp_cursos_map[$key] = $perma;
					}
				}
			}

			if (!empty($cursos) && is_array($cursos)) {
				$mnemonicos_cursos = array();
				foreach ($cursos as $curso_item) {
					if (!is_array($curso_item)) {
						continue;
					}
					$mn = $curso_item['mnemonico'] ?? $curso_item['mneumonico'] ?? null;
					if ($mn) {
						$mnemonicos_cursos[] = (string) $mn;
					}
				}

				$mnemonicos_cursos = array_values(array_unique($mnemonicos_cursos));
				if (!empty($mnemonicos_cursos)) {
					$posts_query = new WP_Query(array(
						'post_type' => 'graduacao',
						'posts_per_page' => -1,
						'fields' => 'ids',
						'no_found_rows' => true,
						'update_post_meta_cache' => false,
						'update_post_term_cache' => true,
						'meta_query' => array(
							array(
								'key' => 'mneumonico',
								'value' => $mnemonicos_cursos,
								'compare' => 'IN',
							),
						),
					));

					if (!empty($posts_query->posts)) {
						foreach ($posts_query->posts as $post_id) {
							$mneumonico_post = get_post_meta($post_id, 'mneumonico', true);
							if (!$mneumonico_post) {
								continue;
							}

							$categorias_post = get_the_terms($post_id, 'category');
							if (is_wp_error($categorias_post) || empty($categorias_post)) {
								continue;
							}

							$nomes_categorias = array();
							foreach ($categorias_post as $categoria_post) {
								$nomes_categorias[] = $categoria_post->name;
							}

							if (!empty($nomes_categorias)) {
								$wp_categorias_map[(string) $mneumonico_post] = implode(', ', $nomes_categorias);
							}
						}
					}
					wp_reset_postdata();
				}
			}
		?>

		<div class="box-container">
		<?php if (!empty($cursos) && is_array($cursos)): ?>
			<?php
			/* ===== INICIO BLOCO TEMPORARIO: SELO ULTIMAS VAGAS (ROLLBACK FACIL) =====
			 * Objetivo:
			 * - Exibir selo no canto superior direito dos cards de cursos especificos.
			 * - Regra aplicada apenas aos cursos listados em $cursos_com_selo_ultimas_vagas.
			 *
			 * Rollback:
			 * - Remover tudo entre:
			 *   INICIO BLOCO TEMPORARIO: SELO ULTIMAS VAGAS (ROLLBACK FACIL)
			 *   FIM BLOCO TEMPORARIO: SELO ULTIMAS VAGAS (ROLLBACK FACIL)
			 */

			// Usa a mesma regra global definida no topo do template.

			$selo_ultimas_vagas_url = 'https://cursos.unisuam.edu.br/wp-content/uploads/2026/04/selo-em-destaque.png';
			/*
			 * ACAO TEMPORARIA: ocultar Gastronomia a partir de 13/04/2026 19:10
			 * Mantem oculto indefinidamente ate alteracao manual deste bloco.
			 */
			$ocultar_gastronomia_habilitado = true;
			$ocultar_gastronomia_inicio = DateTime::createFromFormat('Y-m-d H:i:s', '2026-04-13 19:10:00', $timezone);
			$ocultar_gastronomia_ativo = (
				$ocultar_gastronomia_habilitado &&
				($ocultar_gastronomia_inicio instanceof DateTime) &&
				$now >= $ocultar_gastronomia_inicio
			);
			/* ===== FIM BLOCO TEMPORARIO: SELO ULTIMAS VAGAS (ROLLBACK FACIL) ===== */
			?>
			<?php foreach ($cursos as $curso): ?>
				<?php
					// Filtro funcional: exibe apenas a modalidade solicitada pela URL (se houver)
					$modalidade_original = $curso['modalidade'] ?? 'Presencial';
					$modalidade_normalizada = normalizar_modalidade_home($modalidade_original);
					if ($filtrar_modalidade_unica && $modalidade_normalizada !== $filtrar_modalidade_unica) continue;
					$modalidade = ($modalidade_normalizada === 'digital') ? 'Digital (EaD)' : ($modalidade_normalizada === 'semipresencial' ? 'Semipresencial' : 'Presencial');
				?>
				<?php
							// Força "EAD" para "Digital (EaD)" e controla classes
							$modalidade_original = $curso['modalidade'] ?? 'Presencial';
							$modalidade = ($modalidade_normalizada === 'digital') ? 'Digital (EaD)' : ($modalidade_normalizada === 'semipresencial' ? 'Semipresencial' : 'Presencial');
							$is_digital = ($modalidade_normalizada === 'digital');
							$is_semipresencial = ($modalidade_normalizada === 'semipresencial');
							$nome_curso_card = (string) ($curso['curso'] ?? $curso['nome'] ?? '');
							$nome_curso_card_norm = normalizar_nome_curso_selo_temp($nome_curso_card);
							if ($ocultar_gastronomia_ativo && strpos($nome_curso_card_norm, 'gastronomia') !== false) {
								continue;
							}
							$exibir_selo_ultimas_vagas = false;
							$nome_curso_busca = ' ' . $nome_curso_card_norm . ' ';
							foreach ($cursos_com_selo_ultimas_vagas as $regra_selo) {
								if (!is_array($regra_selo) || empty($regra_selo['termo'])) {
									continue;
								}

								$termo_regra = normalizar_nome_curso_selo_temp($regra_selo['termo']);
								if ($termo_regra === '') {
									continue;
								}

								$modalidade_regra = isset($regra_selo['modalidade']) ? normalizar_nome_curso_selo_temp($regra_selo['modalidade']) : '';
								if ($modalidade_regra !== '' && $modalidade_regra !== $modalidade_normalizada) {
									continue;
								}

								if (strpos($nome_curso_busca, ' ' . $termo_regra . ' ') !== false) {
									$exibir_selo_ultimas_vagas = true;
									break;
								}
							}
							$classe_selo_ultimas_vagas = $exibir_selo_ultimas_vagas ? ' tem-selo-ultimas-vagas' : '';
					$colorClass = $is_semipresencial ? 'colorPurple' : ($is_digital ? 'colorRed' : 'colorGreen');
					$bgClass = $is_semipresencial ? 'bgPurple' : ($is_digital ? 'bgRed' : 'bgGreen');
					$innerClass = $is_semipresencial ? 'innerPurple' : ($is_digital ? 'innerRed' : 'innerGreen');
				?>
				<div class="box-item<?php echo esc_attr($classe_selo_ultimas_vagas); ?>" data-mneumonico="<?php echo esc_attr($curso['mnemonico'] ?? ''); ?>" data-modalidade="<?php echo esc_attr($modalidade_normalizada); ?>">
					<?php if ($exibir_selo_ultimas_vagas): ?>
						<img
							class="selo-ultimas-vagas-temp"
							src="<?php echo esc_url($selo_ultimas_vagas_url); ?>"
							alt="Selo ultimas vagas"
							loading="lazy"
							decoding="async"
						/>
					<?php endif; ?>
					<span class="selecionaCategoria" style="opacity:0;position:absolute;z-index:-999">
						<?php
							$mneumonico_box = (string) ($curso['mnemonico'] ?? $curso['mneumonico'] ?? '');
							echo isset($wp_categorias_map[$mneumonico_box]) ? esc_html($wp_categorias_map[$mneumonico_box]) : '';
						?>
					</span>
					<div class="boxColor <?php echo esc_attr($bgClass); ?>"></div>
					<p class="seloType <?php echo esc_attr($colorClass); ?>"><?php echo esc_html($curso['tipo'] ?? 'GRADUAÇÃO'); ?></p>
					<div class="innerMod <?php echo esc_attr($innerClass); ?>">
						<span class="categoria"><?php echo esc_html($modalidade); ?></span>
					</div>
					<h3 class="titleBox" style="font-size: 15px;line-height: 16px;">
						<?php
							$mneumonico_curso = $curso['mnemonico'] ?? '';
							$permalink_curso = '#'; // Default fallback
							if (isset($wp_cursos_map[$mneumonico_curso])) {
								$permalink_curso = $wp_cursos_map[$mneumonico_curso];
								// Adicionar parâmetro da forma de ingresso se houver na sessão
								$permalink_curso = adicionar_forma_ingresso_link($permalink_curso);
							}
						?><a class="nameCurso" href="<?php echo esc_url($permalink_curso); ?>" style="text-decoration: none; color: #333;">
							<?php echo esc_html($curso['curso'] ?? $curso['nome'] ?? ''); ?>
						</a>

					</h3>

					<div class="apiGets">
						<p class="partir <?php echo esc_attr($colorClass); ?>">A partir de:</p>
						<span class="valorSDesconto">
							<?php
							if (isset($curso['precos']) && is_numeric($curso['precos'])) {
								$preco = (float) $curso['precos'];
								$valorIntegral = number_format($preco * 2, 2, ',', '.');
								echo "R$ {$valorIntegral}";
							}
							?>
						</span>
						<span class="dezoitoxSDesconto" style="text-decoration:none">&nbsp;por:</span>
						<div class="pula"></div>
						<span class="dozexCDesconto apenasPresencial <?php echo esc_attr($colorClass); ?>">R$</span>
						<span class="valorCDesconto" style="display: inline;">
							<?php
							$preco = isset($curso['precos']) ? number_format($curso['precos'], 2, ',', '.') : '';
							echo $preco ? "R$ {$preco}" : '';
							?>
						</span>
						<p class="ateFinal">por mês até o final do curso</p>
						<div class="pula"></div>
						<span class="apenasEAD"></span>
						<div class="wrapThings">
							<h6 class="carga <?php echo esc_attr($colorClass); ?>">Duração:</h6>
							<p class="conteudoBox">
								<span class="cargaHoraria"><?php echo esc_html($curso['semestres'] ?? ''); ?></span>
								<span> semestres</span>
							</p>
						</div>
						<?php
						$unidade = $curso['campus'] ?? '';
						$mostrarUnidade = true;

						if (stripos($unidade, 'Polo') !== false) {
							$mostrarUnidade = false;
						}

						if ($mostrarUnidade) {
							if (stripos($unidade, 'Campus') !== false) {
								$unidade = trim(str_ireplace('Campus', '', $unidade));
							}
							$unidade = preg_replace('/\s*\(.*?\)\s*/', '', $unidade);
							?>
							<div class="wrapThings apenasPresencial apenasPresencialUnidade" style="">
								<h6 class="unidades <?php echo esc_attr($colorClass); ?>">Unidades:</h6>
								<div class="unidadeContent"><?php echo esc_html($unidade); ?></div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="innerInscreva">
						<a href="<?php echo esc_url($permalink_curso); ?>" class="cursoPage">
							<div id="btnInscreva" class="btnInscreva btn">SAIBA MAIS</div>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		<?php else: ?>
			<p>Nenhum curso encontrado.</p>
		<?php endif; ?>

		<!-- BOXES -->
		</div>
		<div class="btnVerMaisCursos btn">VER MAIS +</div>
</section>

<script>
	document.addEventListener('DOMContentLoaded', function() {
		var semipresenciais = document.querySelectorAll('.box-item[data-modalidade="semipresencial"]');
		if (!semipresenciais.length) {
			return;
		}

		semipresenciais.forEach(function(box) {
			var partir = box.querySelector('.partir');
			if (partir) {
				partir.textContent = 'De:';
			}

			var valor = box.querySelector('.valorCDesconto');
			if (valor) {
				valor.textContent = 'R$ 399,00';
			}
 
			var ateFinal = box.querySelector('.ateFinal');
			if (ateFinal) {
				ateFinal.style.marginBottom = '0';
				ateFinal.innerHTML = 'por mês até o final do curso';
			}
		});

		// Aplica valor 399 para cursos Semipresencial na seção top10 TEMPORÁRIO!!!!
		setTimeout(function() {
			var topSemipresenciais = $('.innerProcurado');
			topSemipresenciais.each(function() {
				var $box = $(this);
				var $categoriaTop = $box.find('.categoriaTop');
				if ($categoriaTop.text().trim() === 'Semipresencial') {
					var $valorTop = $box.find('.valorCDescontoTop');
					if ($valorTop.length) {
						$valorTop.text('399');
					}
				}
			});
		}, 5400);


	});
</script>





<!-- ===== INICIO BLOCO TEMPORARIO: VIDEO-TEXTO (ROLLBACK FACIL) ===== -->
	<!-- PREÇO FIXO  -->
	<section class="modalidades">
		<div class="center">
			<h2 class="sobre comBarra">PREÇO FIXO DE VERDADE</h2>
			<div class="wrapContent wrapContentPreco">
					<style>
					.video-text-block.video-text-temporary{display:flex;gap:32px;align-items:center;justify-content:space-between;margin:36px 0;font-family:inherit;color:#333;}
					.video-text-block .video-col{display: inline-block;width: 48% !important;}
					.video-text-block .text-col{display: inline-block;width: 48% !important;}
					.video-text-block .responsive-iframe{position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.08);background:#000}
					.video-text-block .responsive-iframe iframe{position:absolute;top:0;left:0;width:100%;height:100%;border:0}
					.video-text-block .video-text-title{position:relative;font-size:30px;margin:0 0 12px;font-weight:400;text-align:left;}
					.video-text-block .text-col p{color:#666;line-height:1.6;margin-bottom:12px;text-align:left;}
					.video-text-block .text-col .btn{margin-top:8px}
					@media (max-width:900px){.video-text-block.video-text-temporary{flex-direction:column}.video-text-block .video-col,.video-text-block .text-col{flex:1 1 100%;width:100%}.video-text-block .video-col{order:1}.video-text-block .text-col{order:2}.video-text-block .video-text-title{font-size:20px;text-align:left}}
					.video-text-title:before {
						position: absolute;
						content: '';
						border-radius: 8px;
						background-color: rgba(239, 125, 0, 1);
						width: 70px;
						height: 4px;
						display: block;
						top: -7px;
						margin: 0 auto;
					}
					.texto-pf-vin {
						color: #414141;
						leading-trim: both;
						text-edge: cap;
						font-family: Ubuntu;
						font-size: 16px;
						font-style: normal;
						font-weight: 400;
						line-height: 32px;
					}
					.wrapContentPreco {
						width: 78%;
						margin: 0 auto;
						padding-top: 20px !important;
					}
					@media(max-width:768px) {
						.wrapContentPreco {
							width: 100%;
							padding-top: 0 !important;
						}
						.video-text-block .text-col {
							width: 100% !important;
						}
						.video-text-block .video-col {
							width: 100% !important;	
						}
					}
					</style>

					<div class="video-text-block video-text-temporary" id="videoTextBlockTemp">
						<div class="text-col">
							<h3 class="video-text-title"><b>PIONEIRISMO EM PREÇO FIXO:</b> TRANSPARÊNCIA TOTAL PARA O SEU BOLSO!</h3>
							<p class="texto-pf-vin">Enquanto tudo sobe, na UNISUAM o valor da sua mensalidade é blindado contra a inflação. Diferente de outras instituições, aqui você não sofre com reajustes semestrais ou anuais. Planeje seu futuro com a segurança de saber exatamente quanto vai pagar até o dia da sua formatura. Sem letras miúdas, sem surpresas.</p>
							<a href="https://hs.unisuam.edu.br/preco-fixo-de-verdade" target="_blank" class="btn btnInscreva" style="float: left; left: 0; background: transparent;">SAIBA MAIS SOBRE O PREÇO FIXO<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="position: relative; top: -1px; display: inline-block; margin-left: 8px; vertical-align: middle;"><mask id="mask0_6434_241" style="mask-type: alpha;" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20"><rect width="20" height="20" fill="#D9D9D9"/></mask><g mask="url(#mask0_6434_241)"><path d="M13.125 10.75H4V9.25H13.125L8.9375 5.0625L10 4L16 10L10 16L8.9375 14.9375L13.125 10.75Z" fill="#EF7D00"/></g></svg></a>
						</div>
						<div class="video-col">
							<div class="responsive-iframe">
								<iframe width="100%" height="250" src="https://www.youtube.com/embed/bStgzWJZCDI?si=L5Xxo4TGlSgG8vzS" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
							</div>
						</div>
					</div>

				</div>
			</section>
		<!-- PREÇO FIXO  -->
<!-- ===== FIM BLOCO TEMPORARIO: VIDEO-TEXTO (ROLLBACK FACIL) ===== -->





<!-- ---- TOP 10 ---- -->

<section class="top10" style="display:none">
	<div class="center">
		<h2 class="top10 comBarra">Top Cursos mais procurados</h2>
		<div class="swiper top10Sw">
		<div class="swiper-wrapper">
		
		<?php
		// Lista dos cursos desejados na ordem específica, com modalidade explícita

		// Busca o array de cursos do ACF (nome_do_curso, modalidade_do_curso, url_do_curso)
		$cursos_get_geral = get_field('top_cursos', 'option');
		$cursos_desejados = array();

		if (!empty($cursos_get_geral) && is_array($cursos_get_geral)) {
			foreach ($cursos_get_geral as $curso) {
				$nome = isset($curso['nome_do_curso']) ? $curso['nome_do_curso'] : '';
				$modalidade = isset($curso['modalidade_do_curso']) ? $curso['modalidade_do_curso'] : '';
				$url = isset($curso['url_do_curso']) ? $curso['url_do_curso'] : null;
				$bloqueio = isset($curso['bloqueio']) ? $curso['bloqueio'] : 'Habilitado';

				// Só adiciona se não estiver bloqueado
				if ($nome && $modalidade && strtolower($bloqueio) === 'habilitado') {
					$item = array('modalidade' => $modalidade);
					if (!empty($url)) {
						$item['vem_ai_url'] = $url;
					}
					$cursos_desejados[$nome] = $item;
				}
			}
		}

		// Busca os cursos na ordem desejada e modalidade correta
		$top10_cache_key = 'front_page_top10_' . md5(wp_json_encode($cursos_desejados));
		$cursos_top = get_transient($top10_cache_key);

		if (!is_array($cursos_top)) {
			$cursos_top = array();
			foreach ($cursos_desejados as $curso_nome => $info) {
				$modalidade_desejada = $info['modalidade'];
				$vem_ai_url = isset($info['vem_ai_url']) ? $info['vem_ai_url'] : null;
				$args = array(
					'post_type'      => 'graduacao',
					'title'          => $curso_nome,
					'posts_per_page' => 1,
					'no_found_rows'  => true,
					'tax_query'      => array(
						array(
							'taxonomy' => 'category',
							'field'    => 'name',
							'terms'    => $modalidade_desejada,
						),
					),
				);
				$query = new WP_Query($args);
				if ($query->have_posts()) {
					$query->the_post();
					$curso_id = get_the_ID();
					$cursos_top[] = array(
						'id' => $curso_id,
						'modalidade' => $modalidade_desejada,
						'nome' => $curso_nome,
						'vem_ai_url' => $vem_ai_url
					);
					wp_reset_postdata();
				} else {
					// Adiciona card "VEM AÍ" se não existir
					$cursos_top[] = array(
						'id' => null,
						'modalidade' => $modalidade_desejada,
						'nome' => $curso_nome,
						'vem_ai_url' => $vem_ai_url
					);
				}
			}

			set_transient($top10_cache_key, $cursos_top, 10 * MINUTE_IN_SECONDS);
		}

			// Exibe os cursos na ordem desejada, com a classe correta na categoriaTop
			if (!empty($cursos_top)) :
				foreach ($cursos_top as $curso) :
						// Filtro funcional: exibe apenas modalidade solicitada
					$modalidade_top_bruta = $curso['modalidade'];
					$modalidade_top_normalizada = normalizar_modalidade_home($modalidade_top_bruta);
					if ($filtrar_modalidade_unica && $modalidade_top_normalizada !== $filtrar_modalidade_unica) continue;
				if ($curso['id']) {
					$post = get_post($curso['id']);
					setup_postdata($post);
					$modalidade = $curso['modalidade'];
					?>
					<div class="swiper-slide innerProcurado" data-mneumonico-top="<?php echo get_post_meta(get_the_ID(), 'mneumonico', true); ?>">
						<?php 
							$permalink_top = get_permalink();
							$permalink_top = adicionar_forma_ingresso_link($permalink_top);
						?>
						<a class="clickTop" href="<?php echo esc_url($permalink_top); ?>">
							<div class="wrapProcurado">
								<p class="seloTypeTop10">GRADUAÇÃO</p>
								<div class="innerModTop10">
									<?php
									if ($modalidade === 'Presencial') {
										echo '<span class="categoriaTop presencial">Presencial</span> ';
									} elseif ($modalidade === 'Digital (EaD)') {
										echo '<span class="categoriaTop">Digital (EaD)</span> ';
									} elseif ($modalidade === 'Semipresencial') {
										echo '<span class="categoriaTop">Semipresencial</span> ';
									}
									?>
								</div>
								<h3 class="titleTop10" style="font-size: 17px;"><?php the_title(); ?></h3>
								<p><?php the_excerpt(); ?></p>
								<?php if (has_post_thumbnail()) : ?>
									<div class="course-thumbnail">
										<?php the_post_thumbnail('full'); ?>
									</div>
								<?php endif; ?>
								<?php
								// Busca a carga horária do curso na API pelo nome
								$carga_horaria = '';
								if (!empty($cursos)) {
									foreach ($cursos as $api_curso) {
										if (
											isset($api_curso['curso']) &&
											strtolower(trim($api_curso['curso'])) === strtolower(trim(get_the_title()))
										) {
											$carga_horaria = $api_curso['semestres'] ?? '';
											break;
										}
									}
								}
								if (empty($carga_horaria)) {
									$carga_horaria = '8';
								}
								?>
								<p class="cargaHorariaTop">Duração: <?php echo esc_html($carga_horaria); ?> semestres</p>
								<p class="course-price">

								<!-- comentado a parte que diferencia entre modalidades A partir de:  -->
									<!-- <?php if ($modalidade === 'Presencial'): ?>
										<span class="apenasPresencialTop" style="font-weight:600;">A partir de: R$</span>
									<?php elseif ($modalidade === 'Digital (EaD)'): ?>
										<span class="apenasEADTop" style="font-weight:600;">A partir de: R$</span>
									<?php elseif ($modalidade === 'Semipresencial'): ?>
										<span class="apenasSemipresencialTop" style="font-weight:600;">A partir de: R$</span>
									<?php endif; ?> -->
								<!-- comentado a parte que diferencia entre modalidades A partir de:  -->

									<span style="font-weight:600;">A partir de: R$</span>
									<span class="valorTop10"></span>
								</p>
							</div>
						</a>
					</div>
					<?php
				} else {
					// Card "VEM AÍ"
					$modalidade = $curso['modalidade'];
					$vem_ai_url = $curso['vem_ai_url'] ?? '#';
					?>
					<div class="swiper-slide innerProcurado vem-ai" data-mneumonico-top="">
						<a class="clickTop" href="<?php echo esc_url($vem_ai_url); ?>" target="_blank">
							<div class="wrapProcurado">
								<p class="seloTypeTop10">GRADUAÇÃO</p>
								<div class="innerModTop10">
									<?php
									if ($modalidade === 'Presencial') {
										echo '<span class="categoriaTop presencial">Presencial</span> ';
									} elseif ($modalidade === 'Digital (EaD)') {
										echo '<span class="categoriaTop">Digital (EaD)</span> ';
									} elseif ($modalidade === 'Semipresencial') {
										echo '<span class="categoriaTop">Semipresencial</span> ';
									}
									?>
								</div>
								<h3 class="titleTop10" style="margin-top:-18px;font-size: 17px;"><?php echo esc_html($curso['nome']); ?></h3>
								<div class="course-thumbnail">
									<img src="https://cursos.unisuam.edu.br/wp-content/uploads/2025/07/imagem_assistente-social-1.png" alt="">
								</div>
								<div class="vemAiText">VEM AÍ</div>
							</div>
						</a>
					</div>
					<?php
				}
			endforeach;
			wp_reset_postdata();
		else :
			echo '<p>Nenhum curso encontrado.</p>';
		endif;
		?>
		</div>
		<div class="swiper-pagination"></div>
	</div>
	</div>
	<div class="button-next buttonsSwiper"><?php echo $arrowRightTop10; ?></div>
	<div class="button-prev buttonsSwiper"><?php echo $arrowLeftTop10; ?></div>
</section>

<!-- ---- TOP 10 ---- -->

<section class="sobrePos" id="sobre">
	<div class="center">
		<h2 class="sobre comBarra"><?php echo get_field('titulo_da_sessao_sobre', 'option'); ?></h2>
		<div class="wrapContent">
			
			<div class="column column1">
				<h4 class="titleColumn"><?php echo get_field('titulo_coluna_1', 'option'); ?></h4>
				<p class="contentColumn">
					<?php echo get_field('conteudo_coluna_1', 'option'); ?>
				</p>
			</div>

			<div class="column column2">
				<div class="wrapIcon"><?php echo $iconEnsino; ?></div>
				<h4 class="titleColumn">Modalidades de Ensino</h4>
				<p class="contentColumn">
				Escolha entre cursos Presenciais, Digitais (EAD) ou Semipresenciais.
				</p><br>

				<div class="wrapIcon"><?php echo $iconFormacao; ?></div>
				<h4 class="titleColumn">Ensino Modular por competências</h4>
				<p class="contentColumn">
				Aprenda por competências e comece desde os primeiros módulos a desenvolver, na prática, as habilidades que fazem diferença no mercado.
				</p><br>

				<div class="wrapIcon"><?php echo $iconConexao; ?></div>
				<h4 class="titleColumn">Experiência na prática</h4>
				<p class="contentColumn">
				Integre teoria e prática por meio de projetos semestrais, ações de extensão e estágios, vivenciando sua carreira ainda durante a graduação.
				</p><br>
			</div>

			<div class="column column3">
				<div class="wrapIcon"><?php echo $iconDiversidade; ?></div>
				<h4 class="titleColumn">Diversidade de Cursos</h4>
				<p class="contentColumn">
				Mais de 48 cursos de Graduação em diversas áreas do conhecimento.
				</p><br>

				<div class="wrapIcon"><?php echo $iconPonta; ?></div>
				<h4 class="titleColumn">Infraestrutura moderna</h4>
				<p class="contentColumn">
				Aprenda na prática em mais de 100 espaços de formação: laboratórios modernos, clínicas-escola, bibliotecas e ambientes virtuais.
				</p><br>

				<div class="wrapIcon"><?php echo $iconDocente; ?></div>
				<h4 class="titleColumn">Corpo docente atuante no mercado</h4>
				<p class="contentColumn">
				Aprenda com profissionais que atuam no mercado e são referência em suas áreas, garantindo um ensino atual, relevante e de qualidade.				</p><br>
			</div>

		</div>
	</div>
</section>

<section class="modalidades">
	<div class="center">
		<h2 class="sobre comBarra">Modalidades de Ensino</h2>
		<div class="wrapContent">
			<div class="boxEnsino boxEnsino1">
				<h4 class="titleBoxEnsino">Graduação<br>Presencial</h4>
				<p class="contentBoxEnsino">
				<!-- <ul> -->
					<li>Ensino prático e multidisciplinar</li>
					<li>Infraestrutura completa e moderna</li>
					<li>Laboratórios de última geração</li>
					<li>Projetos integradores, aplicando a teoria em prática</li>
					<li>Núcleos voltados para o desenvolvimento de projetos e soluções</li>
				<!-- </ul> -->
				</p>
				</p>
			</div>

			<div class="boxEnsino boxEnsino3">
				<h4 class="titleBoxEnsino">Graduação<br>Semipresencial</h4>
				<p class="contentBoxEnsino">
				<!-- <ul> -->
					<li>Flexibilidade</li>
					<li>Aulas práticas presenciais semanais</li>
					<li>Aulas síncronas semanais</li>
					<li>Ambientação Digital</li>
					<li>Acesso a laboratórios, eventos, feiras, biblioteca</li>
				<!-- </ul> -->
				</p>
				</p>
			</div>

			<div class="boxEnsino BoxEnsino2">
				<h4 class="titleBoxEnsino">Graduação<br>Digital (EaD)</h4>
				<p class="contentBoxEnsino">
				<!-- <ul> -->
					<li>Flexibilidade</li>
					<li>Laboratórios Virtuais</li>
					<li>Conteúdo estruturado trimestralmente</li>
					<li>Aulas Ao Vivo</li>
					<li>Ambientação Digital</li>
					<li>Acesso liberado para a estrutura presencial</li>
				<!-- </ul> -->
				</p>
			</div>
		</div>
</section>

<section class="nossasUnidades" id="nossasUnidades">
    <div class="center">
        <h2 class="sobre comBarra">Nossas Unidades e Polos Digital (EaD)</h2>
        <div class="wrapContent">

        <div class="boxUnidade boxUnidade1">
            <div class="iconMapa"><?php echo $iconMap; ?></div>		
            <p class="unidade">UNIDADE</p>
            <h4 class="titleUnidade">Bangu</h4>
            <p class="endUndade">
            Rua Fonseca 240, Bangu Shopping
            </p>
        </div>

        <div class="boxUnidade boxUnidade1">
            <div class="iconMapa"><?php echo $iconMap; ?></div>		
            <p class="unidade">UNIDADE</p>
            <h4 class="titleUnidade">Bonsucesso</h4>
            <p class="endUndade">
            Av. Paris, 84
            </p>
        </div>

        <div class="boxUnidade boxUnidade1">
            <div class="iconMapa"><?php echo $iconMap; ?></div>		
            <p class="unidade">UNIDADE</p>
            <h4 class="titleUnidade">Campo Grande</h4>
            <p class="endUndade">
            Av. Cesário de Melo, 2541 P
            </p>
        </div>		

        <div class="wrapPolosD naoclicado">
            <div class="iconMapa"><?php echo $iconMap; ?></div><h4 class="titleUnidade">Polos Digital (EaD)</h4>
            <div class="wrapPolos"><br><br><br><br>
				<?php include 'polos-lista.php'; ?>
            </div>
            <div class="static">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 7L9 12L14 7" stroke="#333" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>


        </div>
    </div>
</section>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".top10Sw", {
        slidesPerView: 1,
        spaceBetween: 30,
        cssMode: true,
        navigation: {
            nextEl: ".button-next",
            prevEl: ".button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        mousewheel: true,
        keyboard: true,
        breakpoints: {
            600: {
                slidesPerView: 3,
                spaceBetween: 50,
            },
        },
    });
  </script>
  <script>
	// control filtros mobile 
	$(".mobFiltros").click(function(){
		$(".lineTwo").addClass("active");
	});
	$(".btnRedcolher").click(function(){
		$(".lineTwo").removeClass("active");
	});
  </script>

  
<script>
document.addEventListener('DOMContentLoaded', function() {
    const areaInteresse = document.getElementById('areaInteresse');
    const modalidade = document.getElementById('modalidade');
	const boxContainer = document.querySelector('.box-container');
	const VALOR_CURSOS_DESTAQUE = 'cursos-destaque';
	const CLASSE_SELECT_DESTAQUE = 'areaInteresseDestaqueSelecionado';

	if (!areaInteresse || !modalidade) {
		return;
	}

	function atualizarVisualAreaInteresseDestaque() {
		areaInteresse.classList.toggle(
			CLASSE_SELECT_DESTAQUE,
			String(areaInteresse.value || '') === VALOR_CURSOS_DESTAQUE
		);
	}

	function hidratarOrdemOriginal() {
		if (!boxContainer) {
			return;
		}

		Array.from(boxContainer.querySelectorAll('.box-item')).forEach(function(box, index) {
			if (!box.hasAttribute('data-original-order')) {
				box.setAttribute('data-original-order', String(index));
			}
		});
	}

	function ordenarBoxesPorDestaque(ativarDestaque) {
		if (!boxContainer) {
			return;
		}

		hidratarOrdemOriginal();
		var boxes = Array.from(boxContainer.querySelectorAll('.box-item'));
		boxes.sort(function(a, b) {
			var ordemA = parseInt(a.getAttribute('data-original-order') || '0', 10);
			var ordemB = parseInt(b.getAttribute('data-original-order') || '0', 10);

			if (!ativarDestaque) {
				return ordemA - ordemB;
			}

			var aEhDestaque = a.classList.contains('tem-selo-ultimas-vagas');
			var bEhDestaque = b.classList.contains('tem-selo-ultimas-vagas');
			if (aEhDestaque !== bEhDestaque) {
				return aEhDestaque ? -1 : 1;
			}

			return ordemA - ordemB;
		});

		boxes.forEach(function(box) {
			boxContainer.appendChild(box);
		});
	}

    function atualizarModalidades() {
        const modalidadesSet = new Set();
        document.querySelectorAll('.box-item.selecionados').forEach(function(box) {
            const cat = box.querySelector('.categoria');
            if (cat) {
                modalidadesSet.add(cat.textContent.trim());
            }
        });
        modalidade.innerHTML = '<option value="">Todas</option>';
        modalidadesSet.forEach(function(mod) {
            const opt = document.createElement('option');
            opt.value = mod;
            opt.textContent = mod;
            modalidade.appendChild(opt);
        });
    }

    // Filtro de área de interesse
    areaInteresse.addEventListener('change', function() {
        const selectedOption = areaInteresse.options[areaInteresse.selectedIndex];
		const selectedText = selectedOption ? selectedOption.text.trim() : '';
		const selectedValue = selectedOption ? String(selectedOption.value || '') : '';
		const isCursosDestaque = selectedValue === VALOR_CURSOS_DESTAQUE;
        const boxes = document.querySelectorAll('.box-item');
        boxes.forEach(function(box) {
			const catTextEl = box.querySelector('.selecionaCategoria');
			const catText = catTextEl ? catTextEl.textContent : '';
            box.classList.remove('selecionados');
            box.style.display = 'none';

			if (isCursosDestaque || selectedText === 'Todas' || selectedValue === '' || catText.includes(selectedText)) {
                box.classList.add('selecionados');
            } else {
                box.classList.remove('selecionados');
            }
        });

		atualizarVisualAreaInteresseDestaque();
        atualizarModalidades();
        filtrarModalidade();
		ordenarBoxesPorDestaque(isCursosDestaque);
    });

    // Filtro de modalidade
    function filtrarModalidade() {
        const selectedModalidade = modalidade.value;
        document.querySelectorAll('.box-item').forEach(function(box) {
            if (!box.classList.contains('selecionados')) {
                box.style.display = 'none';
                return;
            }
            const cat = box.querySelector('.categoria');
            if (!selectedModalidade || (cat && cat.textContent.trim() === selectedModalidade)) {
                box.style.display = '';
            } else {
                box.style.display = 'none';
            }
        });
    }

	modalidade.addEventListener('change', function() {
		filtrarModalidade();
		ordenarBoxesPorDestaque(areaInteresse.value === VALOR_CURSOS_DESTAQUE);
	});

    // Inicializa ao carregar a página
	hidratarOrdemOriginal();
	atualizarVisualAreaInteresseDestaque();
    areaInteresse.dispatchEvent(new Event('change'));
});
</script>

<!-- ===== INICIO BLOCO TEMPORARIO: MOVER VET PARA PRIMEIRO (ROLLBACK FACIL) ===== -->
<script>
	document.addEventListener('DOMContentLoaded', function() {
		(function(){
			var boxContainer = document.querySelector('.box-container');
			if (!boxContainer) return;

			function normalizar(str) {
				try {
					return (str || '').normalize ? str.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim() : (str || '').toString().toLowerCase().trim();
				} catch (e) {
					return (str || '').toString().toLowerCase().trim();
				}
			}

			function moverVeterinariaParaPrimeiro() {
				var boxes = boxContainer.querySelectorAll('.box-item');
				if (!boxes || boxes.length === 0) return;
				for (var i = 0; i < boxes.length; i++) {
					var box = boxes[i];
					var titleEl = box.querySelector('.nameCurso');
					var name = titleEl ? titleEl.textContent : box.textContent || '';
					var norm = normalizar(name);
					if (norm.indexOf('veterinaria') !== -1 || norm.indexOf('medicina veterinaria') !== -1) {
						// já é o primeiro?
						if (boxContainer.firstElementChild === box) return;
						boxContainer.prepend(box);
						box.setAttribute('data-vet-first-temp', '1');
						return;
					}
				}
			}

			// Executa inicialmente e também após ações que reordenam/filtram os boxes
			moverVeterinariaParaPrimeiro();
			setTimeout(moverVeterinariaParaPrimeiro, 300);

			var area = document.getElementById('areaInteresse');
			if (area) area.addEventListener('change', function() { setTimeout(moverVeterinariaParaPrimeiro, 60); });
			var modal = document.getElementById('modalidade');
			if (modal) modal.addEventListener('change', function() { setTimeout(moverVeterinariaParaPrimeiro, 60); });
			var btnVerMais = document.querySelector('.btnVerMaisCursos');
			if (btnVerMais) btnVerMais.addEventListener('click', function() { setTimeout(moverVeterinariaParaPrimeiro, 600); });
		})();
	});
</script>
<!-- ===== FIM BLOCO TEMPORARIO: MOVER VET PARA PRIMEIRO (ROLLBACK FACIL) ===== -->


<!-- elimina o card, caso a página não exista ou esteja desativada de alguma forma -->
<script>
	$(document).ready(function(){
		// $(".box-item .cursoPage").each(function(){
		// 	if($(this).attr("href") === "#"){
		// 		$(this).closest('.box-item').remove();
		// 	}
		// });

		// muda o nome do curso de letras na home
		const namesCurso = document.querySelectorAll(".nameCurso");
		for(let nameCurso of namesCurso) {
			if(nameCurso.textContent.trim() === "Português/Literatura") {
				nameCurso.textContent = "Letras - Português/Literatura";
			};
			if(nameCurso.textContent.trim() === "Gestão de Cooperativas") {
				nameCurso.textContent = "Empreendedorismo Cooperativo";
			};
		};
		// muda o nome do curso de letras na home
		
	});
</script>
<!-- elimina o card, caso a página não exista ou esteja desativada de alguma forma -->

<style>
	.vemAiText {
		margin-top: 20px;
		position: relative;
		top: 20px;
		float: left;
	}

	/* ===== INICIO BLOCO TEMPORARIO: CSS SELO ULTIMAS VAGAS (ROLLBACK FACIL) ===== */
	.box-item.tem-selo-ultimas-vagas {
		position: relative;
		overflow: visible;
	}

	.box-item.tem-selo-ultimas-vagas .selo-ultimas-vagas-temp {
		position: absolute;
		display: block;
		top: 5px;
		right: 1px;
		width: 92px;
		max-width: 34%;
		height: auto;
		z-index: 6;
		pointer-events: none;
		transform: translate(8px, -8px);
	}

	@media (max-width: 768px) {
		.box-item.tem-selo-ultimas-vagas .selo-ultimas-vagas-temp {
			top: 3px;
			right: 0px;
			width: 92px;
			max-width: 38%;
			transform: translate(6px, -6px);
		}
	}
	/* ===== FIM BLOCO TEMPORARIO: CSS SELO ULTIMAS VAGAS (ROLLBACK FACIL) ===== */
</style>

<script>
	const clicksTop = document.querySelectorAll(".clickTop");
	clicksTop.forEach(click => {
		if(click.getAttribute("href") === "#"){
			click.addEventListener("click", function(e){
				e.preventDefault();
			});
			click.style.cursor = "not-allowed";
		};
	});

	// Função para adicionar parâmetro da forma de ingresso aos links de cursos
	function adicionarFormaIngressoLinks() {
		<?php if (isset($_SESSION['forma_ingresso']) && !empty($_SESSION['forma_ingresso'])): ?>
			const formaIngresso = '<?php echo $_SESSION['forma_ingresso']; ?>';
			
			// Selecionar todos os links que levam para páginas de cursos
			const linksCursos = document.querySelectorAll('a[href*="/graduacao/"], a.cursoPage, a.nameCurso, a.clickTop');
			
			linksCursos.forEach(link => {
				let href = link.getAttribute('href');
				
				// Verificar se não é um link externo ou vazio
				if (href && href !== '#' && !href.startsWith('http') && !href.includes(formaIngresso)) {
					// Adicionar parâmetro se ainda não existir
					if (href.includes('?')) {
						// Já tem parâmetros
						href += '&' + formaIngresso;
					} else {
						// Não tem parâmetros
						href += '?' + formaIngresso;
					}
					
					link.setAttribute('href', href);
				}
			});
		<?php endif; ?>
	}

	// Executar quando a página carregar
	document.addEventListener('DOMContentLoaded', adicionarFormaIngressoLinks);
	
	// Executar novamente após 1 segundo para pegar elementos carregados dinamicamente
	setTimeout(adicionarFormaIngressoLinks, 1000);

	// Modal da Calculadora - Aparece quando URL contém &calculadora (apenas uma vez por sessão)
	function verificarCalculadoraURL() {
		// Verificar se modal já foi exibido nesta sessão
		if (sessionStorage.getItem('modalCalculadoraExibido')) {
			return; // Não exibir novamente
		}

		const urlParams = new URLSearchParams(window.location.search);
		if (urlParams.has('calculadora') || window.location.href.includes('&calculadora')) {
			document.getElementById('modalCalculadora').style.display = 'flex';
			// Marcar que modal foi exibido nesta sessão
			sessionStorage.setItem('modalCalculadoraExibido', 'true');
		}
	}

	// Fechar modal
	function fecharModalCalculadora() {
		document.getElementById('modalCalculadora').style.display = 'none';
	}

	// Executar verificação quando página carregar
	document.addEventListener('DOMContentLoaded', verificarCalculadoraURL);
</script>

<!-- Modal da Calculadora -->
<div id="modalCalculadora" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
	<div style="background: white; border-radius: 15px; padding: 40px; max-width: 700px; width: 90%; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
		
		<!-- Botão X para fechar -->
		<button onclick="fecharModalCalculadora()" style="position: absolute; top: 0px; right: -20px; background: none; border: none; color: #333; font-size: 24px; cursor: pointer; font-weight: bold; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: background-color 0.3s;">
			×
		</button>


		<!-- CONTEÚDO DO MODAL ENEM -->
		<div style="text-align: center; color: #333;" id="conteudoEnemModal">
			<!-- Título Principal -->
			<h1 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; line-height: 1.2; color: #2196f3;">
				UTILIZE A SUA NOTA DO <strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">ENEM</strong> PARA GARANTIR ATÉ 85% DE DESCONTO!*<br>
			</h1>
			
			<!-- Subtitle com destaque -->
			<h2 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; color: #e91e63; line-height: 1.2;">
				<strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">Escolha o seu curso e calcule o seu desconto agora!</strong>
			</h2><br><br>
		
			
			<!-- Botão principal -->
			<button onclick="fecharModalCalculadora()" class="btn btnInscreva" style="background-color: #2196f3; color: white; border: none; padding: 15px 40px; font-size: 16px; font-weight: bold; border-radius: 5px; cursor: pointer; transition: all 0.3s; text-transform: uppercase;line-height: 19px;max-width: 300px;left:0;">
				ESCOLHER CURSO
			</button><br><br>

			<p style="font-size:12px;margin-bottom:0;">*Exceto Odontologia</p>
		</div>
		<!-- CONTEÚDO DO MODAL ENEM -->

		<!-- CONTEÚDO DO MODAL TRANSFERÊNCIA -->
		<div style="text-align: center; color: #333; display:none;" id="conteudoTransferenciaModal">
			<!-- Título Principal -->
			<h1 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; line-height: 1.2; color: #2196f3;">
				UTILIZE SEU <strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">CR</strong> DE OUTRA INSTITUIÇÃO PARA GARANTIR ATÉ 65% DE DESCONTO!*<br>
			</h1>
			
			<!-- Subtitle com destaque -->
			<h2 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; color: #e91e63; line-height: 1.2;">
				<strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">Escolha o seu curso e calcule o seu desconto agora!</strong>
			</h2><br><br>
		
			
			<!-- Botão principal -->
			<button onclick="fecharModalCalculadora()" class="btn btnInscreva" style="background-color: #2196f3; color: white; border: none; padding: 15px 40px; font-size: 16px; font-weight: bold; border-radius: 5px; cursor: pointer; transition: all 0.3s; text-transform: uppercase;line-height: 19px;max-width: 300px;left:0;">
				ESCOLHER CURSO
			</button><br><br>

			<p style="font-size:12px;margin-bottom:0;">*Exceto Odontologia</p>
		</div>
		<!-- CONTEÚDO DO MODAL TRANSFERÊNCIA -->

		<!-- CONTEÚDO DO MODAL SEGUNDA GRADUAÇÃO -->
		<div style="text-align: center; color: #333; display:none;" id="conteudoSegundaGraduacaoModal">
			<!-- Título Principal -->
			<h1 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; line-height: 1.2; color: #2196f3;">
				UTILIZE O <strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">CR</strong> DE OUTRA GRADUAÇÃO PARA GARANTIR ATÉ 65% DE DESCONTO*<br>
			</h1>
			
			<!-- Subtitle com destaque -->
			<h2 style="font-size: 32px; font-weight: bold; margin: 0 0 5px 0; color: #e91e63; line-height: 1.2;">
				<strong style="color: #e91e63; background-color: rgba(30, 111, 233, 0.3); padding: 2px 6px; border-radius: 4px;">Escolha o seu curso e calcule o seu desconto agora!</strong>
			</h2><br><br>
		
			
			<!-- Botão principal -->
			<button onclick="fecharModalCalculadora()" class="btn btnInscreva" style="background-color: #2196f3; color: white; border: none; padding: 15px 40px; font-size: 16px; font-weight: bold; border-radius: 5px; cursor: pointer; transition: all 0.3s; text-transform: uppercase;line-height: 19px;max-width: 300px;left:0;">
				ESCOLHER CURSO
			</button><br><br>

			<p style="font-size:12px;margin-bottom:0;">*Exceto Odontologia</p>
		</div>
		<!-- CONTEÚDO DO MODAL SEGUNDA GRADUAÇÃO -->

		<script>
		// Mostra apenas o conteúdo correspondente ao parâmetro da URL:
		// ?enem, ?transferencia, ?segundagraduacao ou ?segunda_graduacao
		document.addEventListener('DOMContentLoaded', function() {
			const params = new URLSearchParams(window.location.search);
			const hasEnem = params.has('enem');
			const hasTransfer = params.has('transferencia');
			const hasSegunda = params.has('segundagraduacao') || params.has('segunda_graduacao');

			// Se algum dos parâmetros específicos estiver presente, exibimos apenas o conteúdo correspondente
			if (hasEnem || hasTransfer || hasSegunda) {
				// ENEM (conteudoEnemModal já existe acima)
				const enemEl = document.getElementById('conteudoEnemModal');
				const transferEl = document.getElementById('conteudoTransferenciaModal');
				const segundaEl = document.getElementById('conteudoSegundaGraduacaoModal');

				if (enemEl) enemEl.style.display = hasEnem ? 'block' : 'none';
				if (transferEl) transferEl.style.display = hasTransfer ? 'block' : 'none';
				if (segundaEl) segundaEl.style.display = hasSegunda ? 'block' : 'none';
			}
		});
		</script>




	</div>
</div>

<style>
/* Efeitos hover para os botões do modal */
#modalCalculadora button:hover {
	transform: translateY(-2px);
	/* box-shadow: 0 6px 20px rgba(0,0,0,0.3); */
}

#modalCalculadora button:first-of-type:hover {
	background-color: rgba(0,0,0,0.1);
}

#modalCalculadora .btn:hover {
	background-color: #1976d2 !important;
}

/* Responsivo */
@media (max-width: 768px) {
	#modalCalculadora > div {
		padding: 30px 20px;
		margin: 20px;
		max-width: 400px;
	}
	
	#modalCalculadora h1 {
		font-size: 26px !important;
	}
	
	#modalCalculadora h2 {
		font-size: 26px !important;
	}
	
	#modalCalculadora h3 {
		font-size: 22px !important;
	}
	
	#modalCalculadora p {
		font-size: 16px !important;
	}
}

@media (max-width: 480px) {
	#modalCalculadora > div {
		padding: 25px 15px;
		margin: 15px;
	}
	
	#modalCalculadora h1 {
		font-size: 22px !important;
	}
	
	#modalCalculadora h2 {
		font-size: 22px !important;
	}
	
	#modalCalculadora h3 {
		font-size: 18px !important;
	}
	
	#modalCalculadora p {
		font-size: 14px !important;
	}
	
	#modalCalculadora button {
		padding: 12px 30px !important;
		font-size: 14px !important;
	}
}

/* Estilização específica para modal igual aos .box */
#modalCalculadora .btnInscreva:hover {
	background-color: #e91e63 !important;
	transform: translateY(-2px);
	box-shadow: 0 4px 12px rgba(233,30,99,0.1);
}

</style>





<?php
get_footer();
?>

<script>
// PRÉ-SELECIONA #AREAINTERESSE BASEADO EM ?ESCOLA=... E DISPARA O FILTRO
(function() {
    try {
        var params = new URLSearchParams(window.location.search);
        var escolaRaw = params.get('escola');
        if (!escolaRaw) return;

        var select = document.getElementById('areaInteresse');
        if (!select) return;

        // Normaliza removendo acentos, trocando por underscore e deixando minúsculo
        var normalize = function (s) {
            return (s || '')
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // remove acentos
                .replace(/[^A-Za-z0-9]+/g, '_')                   // não-alfanumérico -> _
                .replace(/^_+|_+$/g, '')                          // trim underscores
                .toLowerCase();
        };

        var alvo = normalize(escolaRaw);
        var found = false;

        for (var i = 0; i < select.options.length; i++) {
            var optTextNorm = normalize(select.options[i].text);
            if (optTextNorm === alvo) {
                select.selectedIndex = i;
                found = true;
                break;
            }
        }

        if (found) {
            // Dispara change imediatamente e novamente após pequeno delay
            var fire = function() { select.dispatchEvent(new Event('change', { bubbles: true })); };
            fire();
            setTimeout(fire, 100);
        }
    } catch (e) {
        console.warn('Pré-seleção de #areaInteresse falhou:', e);
    }
})();
</script>

<?php
// --- URLs para ativar cada opção do #areaInteresse (comentadas no HTML) ---
$categorias = get_categories(array(
    'taxonomy'   => 'category',
    'hide_empty' => false,
));
// Mesma lista de ignore usada na página
$ignorar = array('Presencial', 'Digital (EaD)', 'Digital (ead)', 'digital (ead)', 'Sem categoria', '100digital');

if (!function_exists('normalizar_param_escola')) {
    function normalizar_param_escola($str) {
        // remove acentos e caracteres especiais, mantendo padrão "Palavra_Palavra"
        $s = @iconv('UTF-8', 'ASCII//TRANSLIT', $str);
        if ($s === false) $s = $str; // fallback
        // Mantém maiúsculas/minúsculas originais; troca não-alfanuméricos por underscore
        $s = preg_replace('/[^A-Za-z0-9]+/', '_', $s);
        $s = trim($s, '_');
        return $s;
    }
}

$base_url = home_url('/');
$linhas = array();
foreach ($categorias as $categoria) {
    $nome_cat = trim($categoria->name);
    if (in_array($nome_cat, $ignorar)) continue;
    $param = normalizar_param_escola($nome_cat);
    $linhas[] = " - {$nome_cat}: {$base_url}?escola={$param}";
}

// Imprime como comentário HTML no final da página
if (!empty($linhas)) {
    echo "\n<!-- URLs para ativar cada opção do #areaInteresse:\n";
    echo implode("\n", $linhas);
    echo "\n-->\n";
}
?>

<script>
/*
  Regra adicional independente:
  - Se a URL tiver ?estilo_vida_saude_bem_estar, remover (element.remove()) todos os .box-item
    que não pertençam à lista abaixo com suas modalidades permitidas.
  - Mantém os cursos listados nas modalidades válidas.
*/
(function() {
  const PARAM = 'estilo_vida_saude_bem_estar';
  if (!new URLSearchParams(location.search).has(PARAM)) return;

  // Cursos permitidos e modalidades aceitas
  const cursosPermitidos = {
    'biomedicina': ['presencial'],
    'enfermagem': ['presencial'],
    'farmacia': ['presencial'],
    'fisioterapia': ['presencial'],
    'medicina veterinaria': ['presencial'],
    'odontologia': ['presencial'],
    'psicologia': ['presencial'],
    'terapia ocupacional': ['presencial'],
    'estetica e cosmetica': ['presencial'],
	'fonoaudiologia': ['presencial'],
    'nutricao': ['presencial'],
    'gastronomia': ['presencial'],
    // Educação Física Bacharelado aceita presencial e digital (EaD)
    'educacao fisica bacharelado': ['presencial', 'digital (ead)']
  };

  // Variações comuns do nome "Educação Física Bacharelado"
  const aliasesEducFisica = new Set([
    'educacao fisica bacharelado',
    'educacao fisica - bacharelado',
    'educacao fisica (bacharelado)'
  ]); 

  function normalizar(str) {
    return (str || '')
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .replace(/\s+/g, ' ')
      .trim();
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.box-item').forEach(function(box) {
      const nomeEl = box.querySelector('.nameCurso');
      const modEl  = box.querySelector('.categoria');

      // Se faltar algum dado essencial, remove
      if (!nomeEl || !modEl) {
        box.remove();
        return;
      }

      let nomeNorm = normalizar(nomeEl.textContent);
      const modNorm = normalizar(modEl.textContent);

      // Normaliza o nome para chave padrão de Educação Física
      if (aliasesEducFisica.has(nomeNorm)) {
        nomeNorm = 'educacao fisica bacharelado';
      }

      const modalidadesAceitas = cursosPermitidos[nomeNorm];

      // Remove se curso não está na lista ou modalidade não permitida
      if (!modalidadesAceitas || !modalidadesAceitas.includes(modNorm)) {
        box.remove();
      }
    });
  });
})();
</script>

<script>
/*
  Ajuste adicional de Área de Interesse quando ?estilo_vida_saude_bem_estar:
  - Após a remoção dos boxes não permitidos, reduz o select #areaInteresse
    somente às categorias dos boxes restantes.
  - Mantém o option "Todas" e os term_id originais (value).
  - Não altera nenhuma outra lógica anterior.
*/
(function() {
  const PARAM = 'estilo_vida_saude_bem_estar';
  if (!new URLSearchParams(location.search).has(PARAM)) return;

  document.addEventListener('DOMContentLoaded', function() {
    try {
      const selArea = document.getElementById('areaInteresse');
      if (!selArea) return;

      // Coleta categorias dos boxes remanescentes
      const categoriasSet = new Set();
      document.querySelectorAll('.box-item').forEach(box => {
        const span = box.querySelector('.selecionaCategoria');
        if (!span) return;
        span.textContent.split(',').forEach(raw => {
          const cat = raw.trim();
          if (cat) categoriasSet.add(cat);
        });
      });

      // Remove opções que não estão presentes nos boxes (preserva term_id dos que ficam)
      Array.from(selArea.options).forEach(opt => {
        const txt = (opt.text || '').trim();
				if (opt.value === '' || txt.toLowerCase() === 'todas' || opt.value === 'cursos-destaque') return;
        if (!categoriasSet.has(txt)) {
          selArea.removeChild(opt);
        }
      });

      // Dispara change para integrar com scripts já existentes
			selArea.dispatchEvent(new Event('change', { bubbles: true }));
		} catch (e) {
			console.warn('Ajuste de #areaInteresse falhou:', e);
		}
	});
})();
</script>










<!-- Script temporário: aplicar máscara imagem sobreposta (absolute) nos cards de Veterinária -->
<script>
document.addEventListener('DOMContentLoaded', function() {
	(function(){
		var IMG = 'https://cursos.unisuam.edu.br/wp-content/uploads/2026/05/mascara-card-medvet.png';
		var boxes = document.querySelectorAll('.box-item');
		if (!boxes || !boxes.length) return;
		boxes.forEach(function(box){
			// evita inserir múltiplas vezes
			if (box.querySelector('.medvet-mask-temp')) return;

			var titleEl = box.querySelector('.nameCurso');
			var name = titleEl ? titleEl.textContent : box.textContent || '';
			if (!name) return;
			// Remove acentos e normaliza
			var norm = (name || '').normalize ? name.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase() : name.toLowerCase();
			if (norm.indexOf('veterinaria') !== -1 || norm.indexOf('medicina veterinaria') !== -1) {
				// garante que o container seja posicionamento relativo para a img absoluta
				try {
					var cs = window.getComputedStyle(box);
					if (cs.position === 'static') box.style.position = 'relative';
				} catch (e) {
					box.style.position = 'relative';
				}
				box.style.overflow = 'hidden';

				var img = document.createElement('img');
				img.src = IMG;
				img.alt = '';
				img.loading = 'lazy';
				img.decoding = 'async';
				img.className = 'medvet-mask-temp';
				// estilos inline garantem posicionamento centralizado e largura total
				img.style.position = 'absolute';
				img.style.left = '0';
				img.style.width = '100%';
				img.style.height = 'auto';
				img.style.pointerEvents = 'none';
				img.style.zIndex = '100';

				// Define posição padrão e ajusta para mobile (<=600px)
				var setMaskPosition = function(el) {
					if (window.innerWidth <= 768) {
						el.style.top = '53%';
						el.style.transform = 'translateY(-50%)';
					} else {
						el.style.top = '51%';
						el.style.transform = 'translateY(-50%)';
					}
				};

				setMaskPosition(img);
				// Atualiza em resizes
				window.addEventListener('resize', function() {
					document.querySelectorAll('.medvet-mask-temp').forEach(function(m){ setMaskPosition(m); });
				});

				box.appendChild(img);
			}
		});
	})();
});
</script>

