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
if (!session_id()) {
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
						.limparFiltros:hover .icon-borracha svg,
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

						<script>
						(function() {
							var BLOQUEADAS = ['presencial', 'digital (ead)', 'sem categoria', '100digital', 'semipresencial'];
							var normalizar = function(valor) {
								return (valor || '').toLowerCase().trim();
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
								});
								observer.observe(selectArea, { childList: true });
								removerOpcoesBloqueadas(selectArea);

								selectArea.addEventListener('change', function() {
									var selectedOption = this.options[this.selectedIndex];
									var selectedText = selectedOption ? selectedOption.text.trim() : '';
									var selectedValue = selectedOption ? (selectedOption.value || '') : '';
									var boxes = document.querySelectorAll('.box-item');
									boxes.forEach(function(box) {
										box.classList.add('selecionados');
										var catSpan = box.querySelector('.selecionaCategoria');
										var catText = catSpan ? catSpan.textContent : '';
										// Se "Todas" (value vazio) ou texto vazio, mostra tudo
										if (selectedValue === '' || selectedText === '' || catText.includes(selectedText)) {
											box.style.display = '';
										} else {
											box.style.display = 'none';
										}
									});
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
			if (!function_exists('dadoshome_get_timezone_helper')) {
				function dadoshome_get_timezone_helper() {
					if (function_exists('wp_timezone')) {
						return wp_timezone();
					}
					$tz_string = get_option('timezone_string');
					if (!empty($tz_string)) {
						return new DateTimeZone($tz_string);
					}
					$offset = (float) get_option('gmt_offset', 0);
					$hours = (int) $offset;
					$minutes = (int) round(abs($offset - $hours) * 60);
					$sign = $offset >= 0 ? '+' : '-';
					$tz_fallback = sprintf('%s%02d:%02d', $sign, abs($hours), $minutes);
					return new DateTimeZone($tz_fallback);
				}
			}

			if (!function_exists('dadoshome_payload_has_courses')) {
				function dadoshome_payload_has_courses($payload) {
					if (!is_array($payload)) {
						return false;
					}
					$lista = $payload['graduacao'] ?? $payload;
					if (!is_array($lista) || empty($lista)) {
						return false;
					}
					foreach ($lista as $item) {
						if (
							is_array($item) &&
							(!empty($item['curso']) || !empty($item['nome']) || !empty($item['mnemonico']) || !empty($item['mneumonico']))
						) {
							return true;
						}
					}
					return false;
				}
			}

			$api_url = get_template_directory_uri() . '/getAPICards.php';
			$json_path = __DIR__ . '/dadosHome.json';
			$option_key = 'dadoshome_last_refresh_hour';
			$cursos_json = '';
			$cursos_data = array();

			$timezone = dadoshome_get_timezone_helper();
			$now = new DateTime('now', $timezone);
			$today_hour_key = $now->format('Y-m-d-H');
			$last_refresh_hour = get_option($option_key);
			$should_refresh = !file_exists($json_path);

			if (!$should_refresh && file_exists($json_path)) {
				$cached_size = filesize($json_path);
				if ($cached_size === 0) {
					$should_refresh = true;
				} else {
					$cached_contents = file_get_contents($json_path);
					if ($cached_contents === false || trim($cached_contents) === '') {
						$should_refresh = true;
					}
				}
			}

			if (!$should_refresh && $last_refresh_hour !== $today_hour_key) {
				$should_refresh = true;
			}

			if ($should_refresh) {
				$ch = curl_init($api_url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				$cursos_json = curl_exec($ch);
				$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				$curl_error = curl_error($ch);
				curl_close($ch);

				$decoded = json_decode($cursos_json, true);
				$has_valid_courses = dadoshome_payload_has_courses($decoded);

				if ($http_code === 200 && $has_valid_courses) {
					$json_with_comment = rtrim($cursos_json);
					$json_with_comment .= "\n/* Atualizado em: " . $now->format('Y-m-d H:i:s') . " */\n";
					if (file_put_contents($json_path, $json_with_comment) !== false) {
						update_option($option_key, $today_hour_key);
						$cursos_data = $decoded;
					}
				} else {
					error_log(
						sprintf(
							'[dadosHome] Falha ao atualizar cache: HTTP %s, curl_error: %s, payload_válido: %s',
							$http_code ?? 'n/a',
							$curl_error ?: 'none',
							$has_valid_courses ? 'sim' : 'não'
						)
					);
				}
			}

			if (empty($cursos_data) && file_exists($json_path)) {
				$cursos_json = file_get_contents($json_path);
				$cursos_json = preg_replace('/\n?\/\*.*?\*\/\s*$/s', '', $cursos_json);
				$cursos_data = json_decode($cursos_json, true);
			}

			if (empty($cursos_data) || !is_array($cursos_data)) {
				$cursos_data = array();
			}

			$cursos = $cursos_data['graduacao'] ?? $cursos_data;
		?>
		<?php
			include 'findCursosWP.php';
			$wp_cursos_map = [];
			if (is_array($cursos_data)) {
				foreach ($cursos_data as $item) {
					if (is_array($item)) {
						$key = $item['mnemonico'] ?? $item['mneumonico'] ?? null;
						$perma = $item['permalink'] ?? null;
						if ($key && $perma) $wp_cursos_map[$key] = $perma;
					}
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

			$cursos_com_selo_ultimas_vagas = array(
				'administracao',
				'analise e desenvolvimento de sistemas',
				'arquitetura e urbanismo',
				'biomedicina',
				'ciencias contabeis',
				'direito',
				'educacao fisica (bacharelado)',
				'educacao fisica bacharelado',
				'enfermagem',
				'engenharia civil',
				'engenharia da computacao',
				'engenharia eletrica',
				'engenharia mecanica',
				'estetica e cosmetica',
				'farmacia',
				'fisioterapia',
				'fonoaudiologia',
				'gastronomia',
				'gestao de recursos humanos',
				'jornalismo',
				'logistica',
				'medicina veterinaria',
				'nutricao',
				'odontologia',
				'psicologia',
				'publicidade e propaganda',
				'terapia ocupacional',
			);

			$selo_ultimas_vagas_url = 'https://poscursos.unisuam.edu.br/wp-content/uploads/2026/03/selo-ultimas-vagas.png';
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
							$exibir_selo_ultimas_vagas = (
								$modalidade_normalizada === 'presencial' &&
								in_array($nome_curso_card_norm, $cursos_com_selo_ultimas_vagas, true)
							);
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
							// Exibe as categorias do curso dentro de cada box-item
							if (!empty($curso['mnemonico'])) {
								// Busca o post pelo mnemonico
								$args = array(
									'post_type'  => 'graduacao',
									'meta_key'   => 'mneumonico',
									'meta_value' => $curso['mnemonico'],
									'posts_per_page' => 1
								);
								$query = new WP_Query($args);

								if ($query->have_posts()) {
									$query->the_post();
									$categorias = get_the_terms(get_the_ID(), 'category');
									$nomes_categorias = array();

									if (!is_wp_error($categorias) && !empty($categorias)) {
										foreach ($categorias as $categoria) {
											$nomes_categorias[] = $categoria->name;
										}
										echo implode(', ', $nomes_categorias);
									} else {
										echo '';
									}
									wp_reset_postdata();
								} else {
									echo '';
								}
							}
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
						<p class="ateFinal">até o final do curso</p>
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
				ateFinal.innerHTML = 'até o fim do curso mediante aplicação do cupom: <span style=""><i>PRIMEIROS</i></span>';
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

<!-- ---- TOP 10 ---- -->

<section class="top10">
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
		$cursos_top = array();
		foreach ($cursos_desejados as $curso_nome => $info) {
			$modalidade_desejada = $info['modalidade'];
			$vem_ai_url = isset($info['vem_ai_url']) ? $info['vem_ai_url'] : null;
			$args = array(
				'post_type'      => 'graduacao',
				'title'          => $curso_nome,
				'posts_per_page' => 1,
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
        const selectedText = selectedOption.text.trim();
        const boxes = document.querySelectorAll('.box-item');
        boxes.forEach(function(box) {
            const catText = box.querySelector('.selecionaCategoria').textContent;
            box.classList.remove('selecionados');
            box.style.display = 'none';
            if (selectedText === "Todas" || selectedOption.value === "" || catText.includes(selectedText)) {
                // box.style.display = '';
                box.classList.add('selecionados');
            } else {
                // box.style.display = 'none';
                box.classList.remove('selecionados');
            }
        });
        atualizarModalidades();
        filtrarModalidade();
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

    modalidade.addEventListener('change', filtrarModalidade);

    // Inicializa ao carregar a página
    areaInteresse.dispatchEvent(new Event('change'));
});
</script>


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
		top: 8px;
		right: 8px;
		width: 92px;
		max-width: 34%;
		height: auto;
		z-index: 6;
		pointer-events: none;
		transform: translate(8px, -8px);
	}

	@media (max-width: 768px) {
		.box-item.tem-selo-ultimas-vagas .selo-ultimas-vagas-temp {
			top: 6px;
			right: 5px;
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
        if (opt.value === '' || txt.toLowerCase() === 'todas') return;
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