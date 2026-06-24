<?php
/**
 * The template for displaying graduacao
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since Twenty Seventeen 1.0
 * @version 1.0
 */

get_header(); 

// Iniciar sessão se não estiver iniciada
// if (!session_id()) {
//     session_start();
// }

// Detectar parâmetros de forma de ingresso na URL
$forma_ingresso_detectada = null;
$formas_ingresso_validas = ['enem', 'segunda_graduacao', 'transferencia'];

foreach ($formas_ingresso_validas as $forma) {
    if (isset($_GET[$forma]) || strpos($_SERVER['REQUEST_URI'], $forma) !== false) {
        $forma_ingresso_detectada = $forma;
        $_SESSION['forma_ingresso'] = $forma;
        break;
    }
}

// Se não encontrou na URL mas tem na sessão, usar da sessão
if (!$forma_ingresso_detectada && isset($_SESSION['forma_ingresso'])) {
    $forma_ingresso_detectada = $_SESSION['forma_ingresso'];
}
?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/graduacao.css">
<script src="<?php echo get_template_directory_uri(); ?>/graduacao.js"></script>

<!-- HubSpot Form Script -->
<!-- Formulários customizados HubSpot carregados inline -->

<?php $mneumonico = get_post_meta(get_the_ID(), 'mneumonico', true); ?>

<?php include 'icons.php' ?>

<!-- CDN jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="wrap">
	<div id="primary" class="content-area">
		<main id="main" class="site-main">
			

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php
		if ( is_sticky() && is_home() ) :
			echo twentyseventeen_get_svg( array( 'icon' => 'thumb-tack' ) );
		endif;
		?>
	<header class="entry-header headerCurso">

		<div class="breadcrumb">
            <?php if ( function_exists('yoast_breadcrumb') ) {
                yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
            } ?>
        </div>
		<div class="wrapModalidade">
			<h4>GRADUAÇÃO</h4> 
			<div class="innerMod" id="innerMod">
				
			</div>
		</div>
		<?php
		if ( 'post' === get_post_type() ) {
			echo '<div class="entry-meta">';
				if ( is_single() ) {
					twentyseventeen_posted_on();
				} else {
					echo twentyseventeen_time_link();
					twentyseventeen_edit_link();
				}
				echo '</div><!-- .entry-meta -->';
			}
			if ( is_single() ) {
				the_title( '<h2 class="entry-title">', '</h2>' );
			} elseif ( is_front_page() && is_home() ) {
				the_title( '<h3 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' );
			} else {
				the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			}
			?>

		<div class="ineerDescr">
			<p><?php echo get_post_meta(get_the_ID(), 'sub_titulo', true); ?>
				
			</p>
		</div>

	</header>

	<?php if ( '' !== get_the_post_thumbnail() && ! is_single() ) : ?>
		<div class="post-thumbnail">
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'twentyseventeen-featured-image' ); ?>
			</a>
		</div><!-- .post-thumbnail -->
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content(
			sprintf(
				/* translators: %s: Post title. Only visible to screen readers. */
				__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'twentyseventeen' ),
				get_the_title()
			)
		);

		wp_link_pages(
			array(
				'before'      => '<div class="page-links">' . __( 'Pages:', 'twentyseventeen' ),
				'after'       => '</div>',
				'link_before' => '<span class="page-number">',
				'link_after'  => '</span>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<?php
	if ( is_single() ) {
		twentyseventeen_entry_footer();
	}
	?>

</article><!-- #post-<?php the_ID(); ?> -->

	<!-- dados da API  -->
	<?php include 'getAPI_interna.php' ?>

	<?php
	if (!function_exists('formatar_modalidade_label')) {
		function formatar_modalidade_label($valor) {
			if (!is_string($valor)) {
				return '';
			}
			$limpo = trim($valor);
			if ($limpo === '') {
				return '';
			}
			$normalizado = function_exists('remove_accents') ? remove_accents($limpo) : $limpo;
			$normalizado = strtolower($normalizado);
			if (strpos($normalizado, 'digital') !== false || strpos($normalizado, 'ead') !== false || strpos($normalizado, 'online') !== false) {
				return 'Digital (EaD)';
			}
			if (
				strpos($normalizado, 'asemipres') !== false ||
				strpos($normalizado, 'semipres') !== false ||
				strpos($normalizado, 'semi presencial') !== false ||
				strpos($normalizado, 'webconfer') !== false
			) {
				return 'Semipresencial';
			}
			return 'Presencial';
		}
	}

	if (!function_exists('normalizar_modalidade_slug')) {
		function normalizar_modalidade_slug($valor) {
			if (!is_string($valor)) {
				return 'presencial';
			}
			$normalizado = function_exists('remove_accents') ? remove_accents($valor) : $valor;
			$normalizado = strtolower($normalizado);
			if (strpos($normalizado, 'digital') !== false || strpos($normalizado, 'ead') !== false || strpos($normalizado, 'online') !== false) {
				return 'digital';
			}
			if (
				strpos($normalizado, 'asemipres') !== false ||
				strpos($normalizado, 'semipres') !== false ||
				strpos($normalizado, 'semi presencial') !== false ||
				strpos($normalizado, 'webconfer') !== false
			) {
				return 'semipresencial';
			}
			return 'presencial';
		}
	}

	$modalidade_api_label = '';
	if (!empty($data) && is_array($data)) {
		$modalidade_candidates = [];
		if (!empty($data['modalidade']) && is_string($data['modalidade'])) {
			$modalidade_candidates[] = $data['modalidade'];
		}
		if (!empty($data['resumo']['modalidade']) && is_string($data['resumo']['modalidade'])) {
			$modalidade_candidates[] = $data['resumo']['modalidade'];
		}
		if (!empty($data['curso']['modalidade']) && is_string($data['curso']['modalidade'])) {
			$modalidade_candidates[] = $data['curso']['modalidade'];
		}
		foreach ($modalidade_candidates as $candidate) {
			$formatado = formatar_modalidade_label($candidate);
			if ($formatado !== '') {
				$modalidade_api_label = $formatado;
				break;
			}
		}
		if ($modalidade_api_label === '' && !empty($data['modalidades']) && is_array($data['modalidades'])) {
			foreach ($data['modalidades'] as $modalidade_info) {
				if (is_string($modalidade_info)) {
					$formatado = formatar_modalidade_label($modalidade_info);
					if ($formatado !== '') {
						$modalidade_api_label = $formatado;
						break;
					}
				}
				if (is_array($modalidade_info)) {
					foreach (['nome', 'name', 'label'] as $chave_modalidade) {
						if (!empty($modalidade_info[$chave_modalidade])) {
							$formatado = formatar_modalidade_label($modalidade_info[$chave_modalidade]);
							if ($formatado !== '') {
								$modalidade_api_label = $formatado;
								break 2;
							}
						}
					}
				}
			}
		}
		if ($modalidade_api_label === '' && !empty($data['investimentos']) && is_array($data['investimentos'])) {
			foreach ($data['investimentos'] as $investimento_modalidade) {
				if (is_array($investimento_modalidade) && !empty($investimento_modalidade['modalidade'])) {
					$formatado = formatar_modalidade_label($investimento_modalidade['modalidade']);
					if ($formatado !== '') {
						$modalidade_api_label = $formatado;
						break;
					}
				}
			}
		}
	}

	$course_categories_cache = get_the_category();
	$modalidade_category_label = '';
	if (!empty($course_categories_cache) && !is_wp_error($course_categories_cache)) {
		foreach ($course_categories_cache as $cat) {
			if (empty($cat->name)) {
				continue;
			}
			$formatado = formatar_modalidade_label($cat->name);
			if ($formatado !== '') {
				$modalidade_category_label = $formatado;
				break;
			}
		}
	}

	$modalidade_box_value = $modalidade_category_label ?: $modalidade_api_label;
	if ($modalidade_box_value === '') {
		$modalidade_box_value = 'Presencial';
	}

	$modalidade_para_cor = $modalidade_api_label ?: $modalidade_box_value;
	$page_modalidade_slug = normalizar_modalidade_slug($modalidade_para_cor);
	$page_primary_color = '#0F96AE';
	if ($page_modalidade_slug === 'digital') {
		$page_primary_color = '#E5457A';
	} elseif ($page_modalidade_slug === 'semipresencial') {
		$page_primary_color = '#7D378D';
	}
	$gradient_background = 'linear-gradient(90deg, #0F96AE, #E5457A, #0F96AE)';
	if ($page_modalidade_slug === 'digital') {
		$gradient_background = 'linear-gradient(90deg, #E5457A, #E5457A, #E5457A)';
	} elseif ($page_modalidade_slug === 'semipresencial') {
		$gradient_background = 'linear-gradient(90deg, #7D378D, #B187BB, #7D378D)';
	}
	?>

	<!-- Dados já puxados da API -->
	
		<?php foreach ($data['investimentos'] as $investimento) { 
		// $modalidade2 = get_post_meta(get_the_ID(), 'modalidade_type', true);
		$modalidade = "graduacao";
		if ($modalidade) {
			$valorSemDesconto = ceil($investimento['valor'] * 2);
			
		?>

		<section class="box azul" id="box">

			<!-- menu btn -->
			<?php
				// Define a cor do texto conforme a modalidade
				$corTexto = (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? '#57606F' : '#57606F';
			?>
			<p div="esconde169" style="font-size:16px;text-align:center;margin-top:-22px;margin-bottom: 18px;line-height:18px; color: <?php echo $corTexto; ?>;">
				Calcule o seu desconto<br>de acordo com a forma de ingresso.
			</p>
			
			<!-- Linha animada com degradê -->
			<?php
			// Exibe a linha apenas se NÃO for odontologia
			if (stripos($_SERVER['REQUEST_URI'], 'odontologia') === false) :
			?>
				<div class="gradient-line esconde169" style="
					height: 2px;
					width: 100%;
					margin: -9px auto 11px auto;
					background: <?php echo esc_attr($gradient_background); ?>;
					background-size: 200% 100%;
					animation: gradientShift 3s ease-in-out infinite;
					border-radius: 1px;
				"></div>
			<?php endif; ?>
			
			<style>
				@keyframes gradientShift {
					0% {
						background-position: 0% 50%;
					}
					50% {
						background-position: 100% 50%;
					}
					100% {
						background-position: 0% 50%;
					}
				}
			</style>
			<div class="wrap-modalidade-menu esconde169">

				<div class="btnModalidade btnVestibular active">Vestibular</div>
				<div class="btnModalidade btnEnem">Enem</div>
				<div class="btnModalidade btnSegundaGrad">2ª Graduação</div>
				<div class="btnModalidade btnTransferencia">Transferência</div>

				<!-- Modais -->
				<div id="modalEnem" class="custom-modal">
					<div class="modal-content">
						<button class="close-modal" data-modal="modalEnem">&times;</button>
						<div class="modal-area" id="areaEnem">
							<!-- Área da calculadora (mostrada inicialmente) -->
							<div class="modal-calculator-area" id="modalCalculatorEnem">
								<h3 class="insira">Insira sua média do ENEM e descubra o seu desconto!</h3><br>
							
							<!-- Campos de Unidade/Cidade e Turno -->
							<?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
								<!-- Para cursos digitais: Cidade e Unidade -->
								<div class="innerUnidadeModal">
									<h3>Cidade:</h3>
									<select name="cidadeEnem" id="cidadeEnem" class="unidade">
										<option value="">Escolha a sua cidade</option>
										<?php
										$cidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['cidade'])) {
												$cidades[$item['cidade']] = true;
											}
										}
										foreach (array_keys($cidades) as $cidade) {
											echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>
								
								<div class="innerTurnoModal">
									<h3>Unidade:</h3>
									<select name="unidadeEnem" id="unidadeEnem" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php else: ?>
								<!-- Para cursos presenciais: Unidade e Turno -->
								<div class="innerUnidadeModal">
									<h3>Unidade:</h3>
									<select name="unidadeEnem" id="unidadeEnem" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<?php
										$unidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['unidade'])) {
												$unidades[$item['unidade']] = true;
											}
										}
										foreach (array_keys($unidades) as $unidade) {
											echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>
								
								<div class="innerTurnoModal">
									<h3>Turno:</h3>
									<select name="horarioEnem" id="horarioEnem" class="unidade">
										<option value="">Escolha o turno em que deseja estudar</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php endif; ?>
							<br>

							<script>
							document.addEventListener('DOMContentLoaded', function() {
								const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
								
								function atualizarPrecoCalculado() {
									let localizacao = '';
									let segundoParametro = '';
									
									if (isDigital) {
										localizacao = document.getElementById('cidadeEnem') ? document.getElementById('cidadeEnem').value : '';
										segundoParametro = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
									} else {
										localizacao = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
										segundoParametro = document.getElementById('horarioEnem') ? document.getElementById('horarioEnem').value : '';
									}
									
									const precoCalculadoValor = document.getElementById('precoCalculadoValor');
									const investimentos = <?php echo json_encode($data['investimentos']); ?>;
									let encontrado = null;

									if (localizacao && segundoParametro) {
										if (isDigital) {
											encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
										} else {
											encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
										}
									} else if (localizacao) {
										if (isDigital) {
											encontrado = investimentos.find(item => item.cidade === localizacao);
										} else {
											encontrado = investimentos.find(item => item.unidade === localizacao);
										}
									}

									if (precoCalculadoValor) {
										if (encontrado && encontrado.valor) {
											precoCalculadoValor.textContent = 'R$ ' + Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '/mês';
										} else {
											precoCalculadoValor.textContent = '';
										}
									}
								}

								// Adicionar event listeners dependendo do tipo de curso
								if (isDigital) {
									const cidadeEnem = document.getElementById('cidadeEnem');
									const unidadeEnem = document.getElementById('unidadeEnem');
									if (cidadeEnem) cidadeEnem.addEventListener('change', atualizarPrecoCalculado);
									if (unidadeEnem) unidadeEnem.addEventListener('change', atualizarPrecoCalculado);
								} else {
									const unidadeEnem = document.getElementById('unidadeEnem');
									const horarioEnem = document.getElementById('horarioEnem');
									if (unidadeEnem) unidadeEnem.addEventListener('change', atualizarPrecoCalculado);
									if (horarioEnem) horarioEnem.addEventListener('change', atualizarPrecoCalculado);
								}

								// Atualiza ao carregar
								atualizarPrecoCalculado();
							});
							</script>
							
							<label class="calLabel">Insira aqui a sua nota do ENEM!</label><br>
							<input class="nota" type="number" name="media" placeholder="000" id="media" max="1000" oninput="if(this.value > 1000) { alert('O valor máximo permitido é 1000'); this.value = 1000; }"><br>
							<p class="aviso">Não esqueça, a média do ENEM são as notas das 4 provas objetivas + nota da redação ÷ por 5</p><br><br><br><br><br><br><br><br>

							<div class="btnCalcule active" id="btnCalcule">CLIQUE AQUI E CALCULE!</div>
							</div> <!-- Fim do modal-calculator-area -->
							
							<!-- Área do formulário HubSpot (oculta inicialmente) -->
							<div class="hubspot-form-area" id="hubspotFormEnem" style="display: none;">
								<h3>Preencha seus dados para continuar</h3>
								<div class="hubspot-form-container">
									<form id="hubspotFormEnemCustom" class="custom-hubspot-form">
										<div class="form-row">
											<div class="form-group">
												<h3 for="firstname-enem">Nome*</h3>
												<input type="text" id="firstname-enem" name="firstname" required>
											</div>
											<div class="form-group">
												<h3 for="lastname-enem">Sobrenome*</h3>
												<input type="text" id="lastname-enem" name="lastname" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<h3 for="email-enem">E-mail*</h3>
												<input type="email" id="email-enem" name="email" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<h3 for="phone-enem">Telefone*</h3>
												<input type="tel" id="phone-enem" name="phone" required placeholder="(21) 99999-9999">
												<span class="error-message" id="phone-enem-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
											</div>
										</div>

										
										<!-- Campos padronizados para todos os formulários -->
										<input type="hidden" id="offer-id" name="id_da_oferta" value="">
										<input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
										<input type="hidden" id="graduacao-forma-ingresso-enem" name="forma_de_ingresso" value="ENEM">
										
										<button type="submit">Descobrir meu desconto!</button>
									</form>

									<script>
									// Função para validar telefone brasileiro
									function validarTelefone(telefone) {
										// Remove tudo que não é número
										const numeros = telefone.replace(/\D/g, '');
										
										// Verifica se tem 10 ou 11 dígitos
										if (numeros.length !== 10 && numeros.length !== 11) {
											return false;
										}
										
										// Verifica se é celular (11 dígitos) ou fixo (10 dígitos)
										if (numeros.length === 11) {
											// Celular: deve começar com 9 no terceiro dígito
											return /^[1-9]{2}9[0-9]{8}$/.test(numeros);
										} else {
											// Fixo: não deve começar com 9 no terceiro dígito
											return /^[1-9]{2}[2-8][0-9]{7}$/.test(numeros);
										}
									}

									// Função para formatar telefone
									function formatarTelefone(valor) {
										const numeros = valor.replace(/\D/g, '');
										
										if (numeros.length <= 2) {
											return `(${numeros}`;
										} else if (numeros.length <= 7) {
											return `(${numeros.slice(0, 2)}) ${numeros.slice(2)}`;
										} else if (numeros.length <= 10) {
											return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 6)}-${numeros.slice(6)}`;
										} else {
											return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 7)}-${numeros.slice(7, 11)}`;
										}
									}

									// Aplicar formatação e validação ao campo telefone
									const phoneInputEnem = document.getElementById('phone-enem');
									const phoneErrorEnem = document.getElementById('phone-enem-error');

									phoneInputEnem.addEventListener('input', function(e) {
										const valorFormatado = formatarTelefone(e.target.value);
										e.target.value = valorFormatado;
										
										// Validar em tempo real
										const isValid = validarTelefone(e.target.value);
										if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
											if (isValid) {
												phoneErrorEnem.style.display = 'none';
												e.target.style.borderColor = '#ccc';
											} else {
												phoneErrorEnem.style.display = 'block';
												e.target.style.borderColor = 'red';
											}
										} else {
											phoneErrorEnem.style.display = 'none';
											e.target.style.borderColor = '#ccc';
										}
									});

									let isSubmittingEnem = false; // Flag para prevenir envios múltiplos
									
									document.getElementById("hubspotFormEnemCustom").addEventListener("submit", async function(e) {
										e.preventDefault();
										
										// Validar telefone antes de enviar
										const telefoneInput = document.getElementById("phone-enem");
										if (!validarTelefone(telefoneInput.value)) {
											document.getElementById("phone-enem-error").style.display = 'block';
											telefoneInput.style.borderColor = 'red';
											telefoneInput.focus();
											return;
										}
										
										// Verifica se já está enviando
										if (isSubmittingEnem) {
											return;
										}
										
										isSubmittingEnem = true; // Marca como enviando
										const submitButton = this.querySelector('button[type="submit"]');
										const originalText = submitButton.textContent;
										submitButton.disabled = true;
										submitButton.textContent = 'Enviando...';

										const formData = {
											fields: [
												{ name: "firstname", value: document.getElementById("firstname-enem").value },
												{ name: "lastname", value: document.getElementById("lastname-enem").value },
												{ name: "email", value: document.getElementById("email-enem").value },
												{ name: "mobilephone", value: document.getElementById("phone-enem").value.replace(/\D/g, '') },
												{ name: "id_da_oferta", value: document.getElementById("offer-id").value },
												{ name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
												{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-enem").value },

												// UTM fields (pega da query string, vazio se não existir) Pedro
												{ name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
												{ name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
												{ name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
												{ name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
												{ name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
												{ name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
												{ name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
												{ name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
												{ name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
												{ name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
											],
											context: {
												pageUri: window.location.href,
												pageName: document.title
											}
										};

										try {
											const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
												method: "POST",
												headers: {
													"Content-Type": "application/json",
													"Accept": "application/json"
												},
												body: JSON.stringify(formData)
											});

											const responseData = await response.json();
											
											if (response.ok) {
												// Mantém a lógica original
												document.getElementById('hubspotFormEnem').style.display = 'none';
												document.getElementById('resultadoCalculoEnem').style.display = 'block';
												
												// Adiciona classe para ajustar altura do modal
												document.getElementById('modalEnem').classList.add('showing-result');
												
												// Aplica os valores calculados (código original)
												if (typeof valoresCalculadosEnem !== 'undefined' && valoresCalculadosEnem.percentual !== undefined) {
													// Define o percentual para exibição conforme as regras do ENEM
													let percentualExibicao = valoresCalculadosEnem.percentual;
													if (valoresCalculadosEnem.percentual === 70) percentualExibicao = 85;
													else if (valoresCalculadosEnem.percentual === 40) percentualExibicao = 70;
													else if (valoresCalculadosEnem.percentual === 20) percentualExibicao = 60;
													else if (valoresCalculadosEnem.percentual === 10) percentualExibicao = 55;
													
													document.getElementById('percentual').textContent = percentualExibicao;
													document.getElementById('valorSDesconto').textContent = Math.ceil(valoresCalculadosEnem.valorBase).toLocaleString('pt-BR');
													document.getElementById('valorCDesconto').textContent = Math.ceil(valoresCalculadosEnem.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
													
													// Atualizar valorSDesconto para ser o dobro do valorSaga
													const valorSaga = document.getElementById('valorSaga');
													const valorSDesconto = document.getElementById('valorSDesconto');
													if (valorSaga && valorSDesconto) {
														const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
														const valorSagaNumero = parseFloat(valorSagaText);
														const valorSDescontoNumero = valorSagaNumero * 2;
														valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
													}
												}
												
												// Força a exibição dos elementos de resultado (código original)
												const resultadoCalcule = document.querySelector('#resultadoCalculoEnem .resultadoCalcule');
												const wrapCalcule = document.querySelector('#resultadoCalculoEnem .wrapCalcule');
												
												if (resultadoCalcule) {
													resultadoCalcule.style.display = 'block';
													resultadoCalcule.classList.add('active');
												}
												
												if (wrapCalcule) {
													wrapCalcule.style.display = 'block';
													wrapCalcule.classList.add('active');
												}
												
												// Limpa o formulário
												e.target.reset();
											} else {
												console.error("Erro na resposta do HubSpot (ENEM):", response.status, responseData);
												alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
											}
										} catch (error) {
											console.error("Erro na requisição (ENEM):", error);
											alert("Erro de conexão. Tente novamente.");
										} finally {
											// Reabilita o botão independente do resultado
											isSubmittingEnem = false;
											submitButton.disabled = false;
											submitButton.textContent = originalText;
										}
									});
									</script>

									<div id="hubspotFormEnemContainer">
										<!-- Formulário HubSpot será carregado aqui -->
									</div>
								</div>
								<p class="form-note">Após o envio, você verá o resultado do seu desconto</p>
							</div>
							
							<!-- Área do resultado do cálculo (oculta inicialmente) -->
							<div class="resultado-calculo-area" id="resultadoCalculoEnem" style="display: none;">
								<h3>Resultado do seu cálculo</h3>
								<div class="wrapCalcule">
									<div class="resultadoCalcule">
										<h4>Seu desconto é de <span id="percentual">00</span>%. Você vai pagar:</h4>
										<p class="valorSDesconto">de R$ <span id="valorSDescontoEnem">1.750</span>,00/mês</p><br>
										<p class="valorCDesconto">A partir de R$ <span id="valorCDescontoEnem">800</span><span>,00</span><span class="valorMenor">/mês*</span>
										<p class="fixo">fixo até o final do curso</p>
									</div>
								</div>
								
								<a href="#" class="btnComprar-modal"><div class="btnComprar">
									<span>MATRICULE-SE JÁ!</span>
								</div></a>
							</div> <!-- Fim do resultado-calculo-area -->
						</div>
					</div>
				</div>
				<div id="modalSegundaGrad" class="custom-modal">
					<div class="modal-content">
						<button class="close-modal" data-modal="modalSegundaGrad">&times;</button>
						<div class="modal-area" id="areaSegundaGrad">
							<!-- Área da calculadora (mostrada inicialmente) -->
							<div class="modal-calculator-area" id="modalCalculatorSegunda">
								<h3 class="insiraT">Insira seu CR e descubra o seu desconto!</h3><br>
							
							<!-- Campos de Unidade/Cidade e Turno -->
							<?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
								<!-- Para cursos digitais: Cidade e Unidade -->
								<div class="innerUnidadeModalT">
									<h3>Cidade:</h3>
									<select name="cidadeSegunda" id="cidadeSegunda" class="unidade">
										<option value="">Escolha a sua cidade</option>
										<?php
										$cidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['cidade'])) {
												$cidades[$item['cidade']] = true;
											}
										}
										foreach (array_keys($cidades) as $cidade) {
											echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>

								<div class="innerTurnoModalT">
									<h3>Unidade:</h3>
									<select name="unidadeSegunda" id="unidadeSegunda" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php else: ?>
								<!-- Para cursos presenciais: Unidade e Turno -->
								<div class="innerUnidadeModalT">
									<h3>Unidade:</h3>
									<select name="unidadeSegunda" id="unidadeSegunda" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<?php
										$unidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['unidade'])) {
												$unidades[$item['unidade']] = true;
											}
										}
										foreach (array_keys($unidades) as $unidade) {
											echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>

								<div class="innerTurnoModalT">
									<h3>Turno:</h3>
									<select name="horarioSegunda" id="horarioSegunda" class="unidade">
										<option value="">Escolha o turno em que deseja estudar</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php endif; ?>
							<br>
							
							<label class="calLabelT">Insira aqui o seu <b>C.R.</b>!</label><br>
							<input class="notaT" type="number" name="mediaT" placeholder="0.0" id="mediaT" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
							<p class="avisoT">Não esqueça, seu C.R. é a média das suas notas ao longo de todo curso.</p>

							<div class="btnCalculeT active" id="btnCalculeT">CLIQUE AQUI E CALCULE!</div>
							</div> <!-- Fim do modal-calculator-area -->
							
							<!-- Área do formulário HubSpot (oculta inicialmente) -->
							<div class="hubspot-form-area" id="hubspotFormSegunda" style="display: none;">
								<h3>Preencha seus dados para continuar</h3>
								<div class="hubspot-form-container">
									<form id="hubspotFormSegundaCustom" class="custom-hubspot-form">
										<div class="form-row">
											<div class="form-group">
												<label for="firstname-segunda">Primeiro Nome*</label>
												<input type="text" id="firstname-segunda" name="firstname" required>
											</div>
											<div class="form-group">
												<label for="lastname-segunda">Último Nome*</label>
												<input type="text" id="lastname-segunda" name="lastname" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="email-segunda">Email*</label>
												<input type="email" id="email-segunda" name="email" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="phone-segunda">Número de celular*</label>
												<input type="tel" id="phone-segunda" name="phone" required placeholder="(21) 99999-9999">
												<span class="error-message" id="phone-segunda-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
											</div>
										</div>
										
										<!-- Campos padronizados para todos os formulários -->
										<input type="hidden" id="offer-id" name="id_da_oferta" value="">
										<input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
										<input type="hidden" id="graduacao-forma-ingresso-segunda" name="forma_de_ingresso" value="Segunda Graduação">
										
										<button type="submit">Descobrir meu desconto!</button>
									</form>

									<script>
									// Aplicar formatação e validação ao campo telefone - Segunda Graduação
									const phoneInputSegunda = document.getElementById('phone-segunda');
									const phoneErrorSegunda = document.getElementById('phone-segunda-error');

									phoneInputSegunda.addEventListener('input', function(e) {
										const valorFormatado = formatarTelefone(e.target.value);
										e.target.value = valorFormatado;
										
										// Validar em tempo real
										const isValid = validarTelefone(e.target.value);
										if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
											if (isValid) {
												phoneErrorSegunda.style.display = 'none';
												e.target.style.borderColor = '#ccc';
											} else {
												phoneErrorSegunda.style.display = 'block';
												e.target.style.borderColor = 'red';
											}
										} else {
											phoneErrorSegunda.style.display = 'none';
											e.target.style.borderColor = '#ccc';
										}
									});

									let isSubmittingSegunda = false; // Flag para prevenir envios múltiplos
									
									document.getElementById("hubspotFormSegundaCustom").addEventListener("submit", async function(e) {
										e.preventDefault();
										
										// Validar telefone antes de enviar
										const telefoneInput = document.getElementById("phone-segunda");
										if (!validarTelefone(telefoneInput.value)) {
											document.getElementById("phone-segunda-error").style.display = 'block';
											telefoneInput.style.borderColor = 'red';
											telefoneInput.focus();
											return;
										}
										
										// Verifica se já está enviando
										if (isSubmittingSegunda) {
											return;
										}
										
										isSubmittingSegunda = true; // Marca como enviando
										const submitButton = this.querySelector('button[type="submit"]');
										const originalText = submitButton.textContent;
										submitButton.disabled = true;
										submitButton.textContent = 'Enviando...';

										const formData = {
											fields: [
												{ name: "firstname", value: document.getElementById("firstname-segunda").value },
												{ name: "lastname", value: document.getElementById("lastname-segunda").value },
												{ name: "email", value: document.getElementById("email-segunda").value },
												{ name: "mobilephone", value: document.getElementById("phone-segunda").value.replace(/\D/g, '') },
												{ name: "id_da_oferta", value: document.getElementById("offer-id").value },
												{ name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
												{
													name: "forma_de_ingresso",
													value: (function () {
														const ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
														return ativo ? ativo.textContent.trim() : document.getElementById("graduacao-forma-ingresso-segunda").value;
													})()
												},

												// UTM fields (pega da query string, vazio se não existir) Pedro
												{ name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
												{ name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
												{ name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
												{ name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
												{ name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
												{ name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
												{ name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
												{ name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
												{ name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
												{ name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
											],
											context: {
												pageUri: window.location.href,
												pageName: document.title
											}
										};

										try {
											const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
												method: "POST",
												headers: {
													"Content-Type": "application/json",
													"Accept": "application/json"
												},
												body: JSON.stringify(formData)
											});

											const responseData = await response.json();
											
											if (response.ok) {
												// Mantém a lógica original
												document.getElementById('hubspotFormSegunda').style.display = 'none';
												document.getElementById('resultadoCalculoSegunda').style.display = 'block';
												
												// Adiciona classe para ajustar altura do modal
												document.getElementById('modalSegundaGrad').classList.add('showing-result');
												
												// Aplica os valores calculados (código original)
												if (typeof valoresCalculadosSegunda !== 'undefined' && valoresCalculadosSegunda.percentual !== undefined) {
													// Define o percentual para exibição conforme as regras da Segunda Graduação
													let percentualExibicao = valoresCalculadosSegunda.percentual;
													if (valoresCalculadosSegunda.percentual === 30) percentualExibicao = 65;
													else if (valoresCalculadosSegunda.percentual === 20) percentualExibicao = 60;
													else if (valoresCalculadosSegunda.percentual === 10) percentualExibicao = 55;
													
													document.getElementById('percentualT').textContent = percentualExibicao;
													document.getElementById('valorSDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorBase).toLocaleString('pt-BR');
													document.getElementById('valorCDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
													
													// Atualizar valorSDesconto para ser o dobro do valorSaga
													const valorSaga = document.getElementById('valorSaga');
													const valorSDesconto = document.getElementById('valorSDesconto');
													if (valorSaga && valorSDesconto) {
														const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
														const valorSagaNumero = parseFloat(valorSagaText);
														const valorSDescontoNumero = valorSagaNumero * 2;
														valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
													}
												}
												
												// Força a exibição dos elementos de resultado (código original)
												const resultadoCalculeT = document.querySelector('#resultadoCalculoSegunda .resultadoCalculeT');
												const wrapCalculeT = document.querySelector('#resultadoCalculoSegunda .wrapCalculeT');
												
												if (resultadoCalculeT) {
													resultadoCalculeT.style.display = 'block';
													resultadoCalculeT.classList.add('active');
												}
												if (wrapCalculeT) {
													wrapCalculeT.style.display = 'block';
													wrapCalculeT.classList.add('active');
												}
												
												// Limpa o formulário
												e.target.reset();
											} else {
												console.error("Erro na resposta do HubSpot (Segunda):", response.status, responseData);
												alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
											}
										} catch (error) {
											console.error("Erro na requisição (Segunda):", error);
											alert("Erro de conexão. Tente novamente.");
										} finally {
											// Reabilita o botão independente do resultado
										 isSubmittingSegunda = false;
											submitButton.disabled = false;
											submitButton.textContent = originalText;
										}
									});
									</script>

									<div id="hubspotFormSegundaContainer">
										<!-- Formulário HubSpot será carregado aqui -->
									</div>
								</div>
								<p class="form-note">Após o envio, você verá o resultado do seu desconto</p>
							</div>
							<!-- Área do resultado do cálculo (oculta inicialmente) -->
							<div class="resultado-calculo-area" id="resultadoCalculoSegunda" style="display: none;">
								<h3>Resultado do seu cálculo</h3>
								<div class="wrapCalculeT">
									<div class="resultadoCalculeT">
										<h4>Seu desconto é de <span id="percentualT">00</span>%. Você vai pagar:</h4>
										<p class="valorSDescontoT">de R$ <span id="valorSDescontoT">1.750</span>,00/mês</p><br>
										<p class="valorCDescontoT">Por a partir de R$ <span id="valorCDescontoT">800</span><span>,00</span><span class="valorMenorT">/mês*</span>
										<p class="fixoT">fixo até o final do curso</p>
									</div>
								</div>
								
								<a href="#" class="btnComprar-modal"><div class="btnComprar">
									<span>MATRICULE-SE JÁ!</span>
								</div></a>
							</div> <!-- Fim do resultado-calculo-area -->
						</div>
					</div>
				</div>
				<div id="modalTransferencia" class="custom-modal">
					<div class="modal-content">
						<button class="close-modal" data-modal="modalTransferencia">&times;</button>
						<div class="modal-area" id="areaTransferencia">
							<!-- Área da calculadora (mostrada inicialmente) -->
							<div class="modal-calculator-area" id="modalCalculatorTransf">
								<h3 class="insiraTransf">Insira seu CR e descubra o seu desconto!</h3><br>
							
							<!-- Campos de Unidade/Cidade e Turno -->
							<?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
								<!-- Para cursos digitais: Cidade e Unidade -->
								<div class="innerUnidadeModalTransf">
									<h3>Cidade:</h3>
									<select name="cidadeTransf" id="cidadeTransf" class="unidade">
										<option value="">Escolha a sua cidade</option>
										<?php
										$cidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['cidade'])) {
												$cidades[$item['cidade']] = true;
											}
										}
										foreach (array_keys($cidades) as $cidade) {
											echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>

								<div class="innerTurnoModalTransf">
									<h3>Unidade:</h3>
									<select name="unidadeTransf" id="unidadeTransf" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php else: ?>
								<!-- Para cursos presenciais: Unidade e Turno -->
								<div class="innerUnidadeModalTransf">
									<h3>Unidade:</h3>
									<select name="unidadeTransf" id="unidadeTransf" class="unidade">
										<option value="">Escolha a sua unidade</option>
										<?php
										$unidades = [];
										foreach ($data['investimentos'] as $item) {
											if (!empty($item['unidade'])) {
												$unidades[$item['unidade']] = true;
											}
										}
										foreach (array_keys($unidades) as $unidade) {
											echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
										}
										?>
									</select>
								</div>
								<br>

								<div class="innerTurnoModalTransf">
									<h3>Turno:</h3>
									<select name="horarioTransf" id="horarioTransf" class="unidade">
										<option value="">Escolha o turno em que deseja estudar</option>
										<!-- opções serão preenchidas via JS -->
									</select>
								</div>
							<?php endif; ?>
							<br>
							
							<label class="calLabelTransf">Insira aqui o seu <b>C.R.</b>!</label><br>
							<input class="notaTransf" type="number" name="mediaTR" placeholder="0.0" id="mediaTR" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
							<p class="avisoTransf">Não esqueça, seu C.R. é a média das suas notas ao longo de todo curso.</p>

							<div class="btnCalculeTransf active" id="btnCalculeTransf">CLIQUE AQUI E CALCULE!</div>
							</div> <!-- Fim do modal-calculator-area -->
							
							<!-- Área do formulário HubSpot (oculta inicialmente) -->
							<div class="hubspot-form-area" id="hubspotFormTransf" style="display: none;">
								<h3>Preencha seus dados para continuar</h3>
								<div class="hubspot-form-container">
									<form id="hubspotFormTransfCustom" class="custom-hubspot-form">
										<div class="form-row">
											<div class="form-group">
												<label for="firstname-transf">Primeiro Nome*</label>
												<input type="text" id="firstname-transf" name="firstname" required>
											</div>
											<div class="form-group">
												<label for="lastname-transf">Último Nome*</label>
												<input type="text" id="lastname-transf" name="lastname" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="email-transf">Email*</label>
												<input type="email" id="email-transf" name="email" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="phone-transf">Número de celular*</label>
												<input type="tel" id="phone-transf" name="phone" required placeholder="(21) 99999-9999">
												<span class="error-message" id="phone-transf-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
											</div>
										</div>
										
										<!-- Campos padronizados para todos os formulários -->
										<input type="hidden" id="offer-id" name="id_da_oferta" value="">
										<input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
										<input type="hidden" id="graduacao-forma-ingresso-transf" name="forma_de_ingresso" value="Transferência">
										
										<button type="submit">Descobrir meu desconto!</button>
									</form>

									<script>
									// Aplicar formatação e validação ao campo telefone - Transferência
									const phoneInputTransf = document.getElementById('phone-transf');
									const phoneErrorTransf = document.getElementById('phone-transf-error');

									phoneInputTransf.addEventListener('input', function(e) {
										const valorFormatado = formatarTelefone(e.target.value);
										e.target.value = valorFormatado;
										
										// Validar em tempo real
										const isValid = validarTelefone(e.target.value);
										if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
											if (isValid) {
												phoneErrorTransf.style.display = 'none';
												e.target.style.borderColor = '#ccc';
											} else {
												phoneErrorTransf.style.display = 'block';
												e.target.style.borderColor = 'red';
											}
										} else {
											phoneErrorTransf.style.display = 'none';
											e.target.style.borderColor = '#ccc';
										}
									});

									let isSubmittingTransf = false; // Flag para prevenir envios múltiplos
									
									document.getElementById("hubspotFormTransfCustom").addEventListener("submit", async function(e) {
										e.preventDefault();
										
										// Validar telefone antes de enviar
										const telefoneInput = document.getElementById("phone-transf");
										if (!validarTelefone(telefoneInput.value)) {
											document.getElementById("phone-transf-error").style.display = 'block';
											telefoneInput.style.borderColor = 'red';
											telefoneInput.focus();
											return;
										}
										
										// Verifica se já está enviando
										if (isSubmittingTransf) {
											return;
										}
										
										isSubmittingTransf = true; // Marca como enviando
										const submitButton = this.querySelector('button[type="submit"]');
										const originalText = submitButton.textContent;
										submitButton.disabled = true;
										submitButton.textContent = 'Enviando...';

										const formData = {
											fields: [
												{ name: "firstname", value: document.getElementById("firstname-transf").value },
												{ name: "lastname", value: document.getElementById("lastname-transf").value },
												{ name: "email", value: document.getElementById("email-transf").value },
												{ name: "mobilephone", value: document.getElementById("phone-transf").value.replace(/\D/g, '') },
												{ name: "id_da_oferta", value: document.getElementById("offer-id").value },
												{ name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
												{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-transf").value },

												// UTM fields (pega da query string, vazio se não existir) Pedro
												{ name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
												{ name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
												{ name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
												{ name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
												{ name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
												{ name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
												{ name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
												{ name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
												{ name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
												{ name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
											],
											context: {
												pageUri: window.location.href,
												pageName: document.title
											}
										};

										try {
											const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
												method: "POST",
												headers: {
													"Content-Type": "application/json",
													"Accept": "application/json"
												},
												body: JSON.stringify(formData)
											});

											const responseData = await response.json();
											
											if (response.ok) {
												// Mantém a lógica original: oculta formulário e mostra resultado
												document.getElementById('hubspotFormTransf').style.display = 'none';
												document.getElementById('resultadoCalculoTransf').style.display = 'block';
												
												// Adiciona classe para ajustar altura do modal
												document.getElementById('modalTransferencia').classList.add('showing-result');
												
												// Aplica os valores calculados (código original)
												if (typeof valoresCalculadosTransf !== 'undefined' && valoresCalculadosTransf.percentual !== undefined) {
													// Define o percentual para exibição conforme as regras da Transferência
													let percentualExibicao = valoresCalculadosTransf.percentual;
													if (valoresCalculadosTransf.percentual === 30) percentualExibicao = 65;
													else if (valoresCalculadosTransf.percentual === 20) percentualExibicao = 60;
													else if (valoresCalculadosTransf.percentual === 10) percentualExibicao = 55;
													
													document.getElementById('percentualTR').textContent = percentualExibicao;
													document.getElementById('valorSDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorBase).toLocaleString('pt-BR');
													document.getElementById('valorCDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
													
													// Atualizar valorSDesconto para ser o dobro do valorSaga
													const valorSaga = document.getElementById('valorSaga');
													const valorSDesconto = document.getElementById('valorSDesconto');
													if (valorSaga && valorSDesconto) {
														const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
														const valorSagaNumero = parseFloat(valorSagaText);
														const valorSDescontoNumero = valorSagaNumero * 2;
														valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
													}
												}
												
												// Força a exibição dos elementos de resultado (código original)
												const resultadoCalculeTransf = document.querySelector('#resultadoCalculoTransf .resultadoCalculeT');
												const wrapCalculeTransf = document.querySelector('#resultadoCalculoTransf .wrapCalculeT');
												
												if (resultadoCalculeTransf) {
													resultadoCalculeTransf.style.display = 'block';
													resultadoCalculeTransf.classList.add('active');
												}
												if (wrapCalculeTransf) {
													wrapCalculeTransf.style.display = 'block';
													wrapCalculeTransf.classList.add('active');
												}
												
												// Limpa o formulário
												e.target.reset();
											} else {
												console.error("Erro na resposta do HubSpot (Transferência):", response.status, responseData);
												alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
											}
										} catch (error) {
											console.error("Erro na requisição (Transferência):", error);
											alert("Erro de conexão. Tente novamente.");
										} finally {
											// Reabilita o botão independente do resultado
											isSubmittingTransf = false;
											submitButton.disabled = false;
											submitButton.textContent = originalText;
										}
									});
									</script>
									
									<div id="hubspotFormTransfContainer">
										<!-- Formulário HubSpot será carregado aqui -->
									</div>
								</div>
								<p class="form-note">Após o envio, você verá o valor da mensalidade</p>
							</div>
							
							<!-- Área do resultado do cálculo (oculta inicialmente) -->
							<div class="resultado-calculo-area" id="resultadoCalculoTransf" style="display: none;">
								<h3>Resultado do seu cálculo</h3>
								<div class="wrapCalculeT">
									<div class="resultadoCalculeT">
										<h4>Seu desconto é de <span id="percentualTR">00</span>%. Você vai pagar:</h4>
										<p class="valorSDescontoTR">de R$ <span id="valorSDescontoTR">1.750</span>,00/mês</p><br>
										<p class="valorCDescontoTR">Por a partir de R$ <span id="valorCDescontoTR">800</span><span>,00</span><span class="valorMenorT">/mês*</span>
										<p class="fixoT">fixo até o final do curso</p>
									</div>
								</div>
								
								<a href="#" class="btnComprar-modal"><div class="btnComprar">
									<span>MATRICULE-SE JÁ!</span>
								</div></a>
							</div> <!-- Fim do resultado-calculo-area -->
						</div>
					</div>
				</div>

				<script>
					$("#btnOpenCalEnem").click(function(){
						$(".modalCalculadora").addClass("active");
					});
					$(".closeModalCalc").click(function(){
						$(".modalCalculadora").removeClass("active");
						$(".btnCalcule").addClass("active");
						$(".resultadoCalcule").removeClass("active");
					});
				</script>
				<style>
					/* antigo modal */
					.insiraT {
					width: 90% !important;
					margin: 0 auto;
					font-weight: 600;
					}
					.insira {
					width: 320px;
					margin: 0 auto;
					font-weight: 600;
					}
					.calLabelT {
					font-weight: 100;
					}
					.calLabel {
					font-weight: 100;
					}
					.notaT {
					width: 95%;
					max-width: 430px;
					height: 40px;
					text-align: center;
					font-size: 30px;
					letter-spacing: 5px;
					}
					.nota {
					width: 95%;
					max-width: 430px;
					height: 40px;
					text-align: center;
					font-size: 30px;
					letter-spacing: 5px;
					}
					.avisoT {
					width: 60%;
					max-width: 300px;
					margin: 20px auto px auto;
					line-height: 20px;
					margin-top: 0px !important;
					}
					
					/* Estilos específicos para modal de Transferência (igual ao Segunda Graduação) */
					.notaTransf {
						width: 95%;
						max-width: 430px;
						height: 40px;
						text-align: center;
						font-size: 30px;
						letter-spacing: 5px;
					}
					.avisoTransf {
						width: 60%;
						max-width: 300px;
						margin: 20px auto 10px auto;
						line-height: 20px;
						margin-top: 0px !important;
					}
					.calLabelTransf {
						display: block;
						margin: 15px auto 10px auto;
						color: #333;
						font-weight: 600;
						font-size: 16px;
					}
					.aviso {
					width: 60%;
					max-width: 300px;
					margin: 20px auto -20px auto !important;
					line-height: 20px;
					}
					.wrapCalculeT {
					width: 95%;
					max-width: 430px;
					height: 130px;
					border-radius: 5px;
					border: 1px solid #ccc;
					background-color: #eee;
					margin: 0 auto;
					padding-top: 10px;
					}
					.wrapCalcule {
					width: 95%;
					max-width: 430px;
					height: 130px;
					border-radius: 5px;
					border: 1px solid #ccc;
					background-color: #eee;
					margin: 0 auto;
					}
					.wrapCalculeT.active {
					background-color: #fff;
					}
					.wrapCalcule.active {
					background-color: #fff;
					}
					.btnCalculeT {
					display: none;
					width: 280px;
					height: 50px;
					margin: 0px auto;
					position: relative;
					background-color: #004071;
					cursor: pointer;
					line-height: 50px;
					top: 32%;
					transition: all .4s;
					color: #fff;
					font-size: 20px;
					font-weight: 600;
					border-radius: 5px;
					}
					.btnCalculeTransf {
					display: none;
					width: 280px;
					height: 50px;
					margin: 0px auto;
					position: relative;
					background-color: #004071;
					cursor: pointer;
					line-height: 50px;
					top: 32%;
					transition: all .4s;
					color: #fff;
					font-size: 20px;
					font-weight: 600;
					border-radius: 5px;
					}
					.btnCalcule {
					display: none;
					width: 280px;
					height: 50px;
					margin: 0px auto;
					position: relative;
					background-color: rgb(15, 150, 174);
					cursor: pointer;
					line-height: 50px;
					top: 32%;
					transition: all .4s;
					color: #fff;
					font-size: 20px;
					font-weight: 600;
					border-radius: 5px;
					margin-top: -189px !important;
					top: 100px !important;
					}
					.btnCalculeT.active {
					display: block;
					}
					.btnCalculeTransf.active {
					display: block;
					}
					.btnCalcule.active {
					display: block;
					}
					.btnCalculeT:hover {
					opacity: .8;
					transition: all .4s;
					}
					.btnCalculeTransf:hover {
					opacity: .8;
					transition: all .4s;
					}
					.btnCalcule:hover {
					opacity: .8;
					transition: all .4s;
					}
					.resultadoCalculeT {
					display: none;
					}
					.resultadoCalcule {
					display: none;
					}
					.resultado-calculo-area .resultadoCalcule {
					display: block;
					}
					.resultadoCalcule.active {
					display: block !important;
					visibility: visible !important;
					}
					.wrapCalcule.active {
					display: block !important;
					visibility: visible !important;
					background-color: #fff;
					}
					.resultado-calculo-area .resultadoCalculeT {
					display: block;
					}
					.resultadoCalculeT.active {
					display: block !important;
					visibility: visible !important;
					}
					.wrapCalculeT.active {
					display: block !important;
					visibility: visible !important;
					background-color: #fff;
					}
					.resultado-calculo-area .wrapCalcule {
					background-color: #fff;
					}
					.resultado-calculo-area .wrapCalculeT {
					background-color: #fff;
					}
					.resultado-calculo-area .wrapCalculeTransf {
					background-color: #fff;
					}
					.resultado-calculo-area h4,
					.resultado-calculo-area p {
					display: block !important;
					visibility: visible !important;
					}
					.resultado-calculo-area .valorSDesconto,
					.resultado-calculo-area .valorCDesconto,
					.resultado-calculo-area .fixo {
					display: block !important;
					}
					.resultado-calculo-area .valorSDescontoT,
					.resultado-calculo-area .valorCDescontoT,
					.resultado-calculo-area .fixoT {
					display: block !important;
					}
					.resultado-calculo-area .valorTransf,
					.resultado-calculo-area .fixoTransf,
					.resultado-calculo-area .valorSDescontoTR,
					.resultado-calculo-area .valorCDescontoTR {
					display: block !important;
					}
					.resultado-calculo-area .wrapCalcule,
					.resultado-calculo-area .wrapCalculeT {
					position: relative;
					margin-top: 20px;
					}
					.resultado-calculo-area .btnCalcule,
					.resultado-calculo-area .btnCalculeT,
					.resultado-calculo-area .btnCalculeTransf {
					display: none !important;
					}
					.resultadoCalculeT h4 {
					font-weight: 600;
					font-size: 18px;
					margin-bottom: 25px;
					}
					.resultadoCalcule h4 {
					font-weight: 600;
					font-size: 18px;
					margin-bottom: 25px;
					margin-top: 10px;
					}
					.resultadoCalculeT.active {
					display: block;
					}
					.resultadoCalcule.active {
					display: block;
					}
					/* antigo modal */






					.innerTurnoModalT{
						text-align: center !important;
						margin-top: -8px !important;
					}
					.innerUnidadeModalT {
						text-align: center !important;
						margin-top: -8px !important;
					}
					.innerUnidadeModalTransf{
						text-align: center !important;
						margin-top: -8px !important;
					}
					.innerTurnoModalTransf {
						text-align: center !important;
						margin-top: -8px !important;
					}
					p.valorSDescontoT {
						font-size: 14px;
						margin-top: -21px !important;
						font-weight: 600;
						margin-bottom: -10px;
					}
					p.valorCDescontoT {
						font-size: 21px;
						font-weight: 600;
						margin-bottom: 1px;
					}
					p.valorSDesconto {
						font-size: 14px;
						margin-top: -21px !important;
						font-weight: 600;
						margin-bottom: -10px;
					}
					p.valorCDesconto {
						font-size: 21px;
						font-weight: 600;
						margin-bottom: 1px;
					}
					p.valorSDescontoTR {
						font-size: 14px;
						margin-top: -21px !important;
						font-weight: 600;
						margin-bottom: -10px;
					}
					p.valorCDescontoTR {
						font-size: 21px;
						font-weight: 600;
						margin-bottom: 1px;
					}
					p.fixoTR {
						font-size: 12px;
						color: #666;
						margin: 5px 0 0 0;
					}
					.aviso {
						width: 60%;
						max-width: 300px;
						margin: 20px auto 10px auto;
						line-height: 20px;
						margin-top: -10px !important;
					}
					.precoCalculado {
						font-size: 21px;
						font-weight: 600;
					}
					.innerUnidadeModal, .innerTurnoModal {
						text-align: center !important;
						margin-top: 0px !important;
						margin-bottom: 0px !important;
					}
					.custom-modal {
						display: none;
						position: fixed;
						text-align: center;
						z-index: 99999;
						left: 0;
						top: 0;
						width: 100vw;
						height: 100vh;
						background: rgba(0,0,0,0.8);
						justify-content: center;
						align-items: center;
					}
					.custom-modal.active {
						display: flex;
					}
					.nota, .notaT, .notaTransf {
						margin: 0 auto;
					}
					.modal-content {
						background: #fff;
						width: 600px;
						max-width: 90vw;
						height: 600px;
						/* max-height: 90vh; */
						border-radius: 5px;
						padding: 10px 10px 10px 10px;
						position: relative;
						box-shadow: 0 8px 32px rgba(0,0,0,0.2);
						display: flex;
						flex-direction: column;
						justify-content: flex-start;
						align-items: flex-start;
					}
					
					/* Altura específica quando mostra resultado */
					.custom-modal:has(.resultado-calculo-area[style*="display: block"]) .modal-content,
					.custom-modal:has(.resultado-calculo-area[style*="display:block"]) .modal-content,
					.custom-modal.showing-result .modal-content {
						height: 325px;
					}
					.close-modal {
						position: absolute;
						top: -10px;
						right: -10px;
						background: transparent;
						border: none;
						font-size: 2em;
						color: #888;
						cursor: pointer;
						z-index: 2;
						transition: all 0.3s ease !important;
					}
					.close-modal:hover {
						position: absolute !important;
						top: -10px !important;
						right: -10px !important;
						background: transparent !important;
						border: none !important;
						font-size: 2em !important;
						color: #888 !important;
						cursor: pointer !important;
						z-index: 2 !important;
						opacity: 0.7 !important;
						transition: all 0.3s ease !important;
					}
					.modal-area {
						margin-top: 30px;
						width: 100%;
						height: 100%;
						overflow-y: auto;
					}
					
					/* Estilos para campos de Unidade e Turno nos modais */
					.innerUnidadeModal, .innerUnidadeModalT, .innerUnidadeModalTransf,
				

				
					.innerTurnoModal, .innerTurnoModalT, .innerTurnoModalTransf {
						margin: 15px 0;
						text-align: left;
					}
					
					.innerUnidadeModal h3, .innerUnidadeModalT h3, .innerUnidadeModalTransf h3,
					.innerTurnoModal h3, .innerTurnoModalT h3, .innerTurnoModalTransf h3 {
						margin-bottom: 8px;
						font-size: 16px;
						font-weight: 600;
						color: #333;
					}
					
					.innerUnidadeModal select, .innerUnidadeModalT select, .innerUnidadeModalTransf select,
					.innerTurnoModal select, .innerTurnoModalT select, .innerTurnoModalTransf select {
						width: 100%;
						max-width: 430px;
						height: 40px;
						padding: 0 10px;
						border: 1px solid #ccc;
						border-radius: 5px;
						font-size: 14px;
						background-color: white;
					}
					
					/* Estilos para mostrar/ocultar resultados */
					.resultadoCalcule, .resultadoCalculeT {
						opacity: 0;
						visibility: hidden;
						transition: all 0.3s ease;
						transform: translateY(10px);
					}
					
					.resultadoCalcule.active, .resultadoCalculeT.active {
						opacity: 1;
						visibility: visible;
						transform: translateY(0);
					}
					
					.btnCalcule, .btnCalculeT, .btnCalculeTransf {
						transition: all 0.3s ease;
					}
					
					.btnCalcule:not(.active), .btnCalculeT:not(.active), .btnCalculeTransf:not(.active) {
						opacity: 0.7;
						cursor: not-allowed;
					}
					
					/* Estilos para área do formulário HubSpot */
					.hubspot-form-area {
						text-align: center;
						padding: 20px;
					}
					
					.hubspot-form-area h3 {
						margin-bottom: 20px;
						font-size: 22px;
						color: #333;
						font-weight: 600;
					}
					
					.hubspot-form-container {
						margin: 20px 0;
						min-height: 300px;
						display: flex;
						align-items: center;
						justify-content: center;
					}
					
					.form-note {
						font-size: 14px;
						color: #666;
						margin-top: 15px;
						line-height: 1.4;
					}
					
					/* Estilos para transições */
					.hubspot-form-area, .modal-content-area {
						transition: all 0.3s ease;
					}
					
					.hubspot-form-area.hidden, .modal-content-area.hidden {
						display: none;
					}
					
					/* Media queries para responsividade do formulário HubSpot */
					@media (max-width: 768px) {
						.hubspot-form-container .hs_firstname,
						.hubspot-form-container .hs_lastname,
						.hubspot-form-container .hs_email,
						.hubspot-form-container .hs_phone {
							width: 100% !important;
							margin-right: 0 !important;
							margin-bottom: 15px !important;
						}
					}
					
					/* Ajustes para formulários muito pequenos */
					@media (max-width: 480px) {
						.hubspot-form-container {
							padding: 10px !important;
						}
						
						.hubspot-form-container .hs-input {
							font-size: 16px !important; /* Evita zoom em iOS */
						}
					}
					
					/* Estilos para os botões "MATRICULE-SE JÁ!" dos modais */
					.btnComprar {
						margin-top: auto;
					}
					.btnComprar-modal {
						text-decoration: none;
						display: block;
						margin-top: 20px;
						width: 100%;
						width: 260px !important;
    					margin: 0 auto;
					}
					
					.btnComprar-modal .btnComprar {
						background: linear-gradient(90deg, #ff6b35 0%, #f7931e 100%);
						color: white;
						padding: 15px 30px;
						border-radius: 8px;
						text-align: center;
						font-weight: bold;
						font-size: 16px;
						cursor: pointer;
						transition: all 0.3s ease;
						border: none;
						width: 100%;
						display: block;
					}
					
					.btnComprar-modal .btnComprar:hover {
						background: linear-gradient(90deg, #e55a2e 0%, #d6831a 100%);
						transform: translateY(-2px);
						box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
					}
					
					.btnComprar-modal .btnComprar span {
						display: block;
						font-family: inherit;
					}
				</style>
				<script>
					document.addEventListener('DOMContentLoaded', function() {
						const btns = document.querySelectorAll('.wrap-modalidade-menu .btnModalidade');
						const modals = {
							btnSegundaGrad: document.getElementById('modalSegundaGrad'),
							btnTransferencia: document.getElementById('modalTransferencia'),
							// modalEnem não será mais usado para clique do ENEM
							btnEnem: document.getElementById('modalEnem')
						};

						function mostrarEnem() {
							document.querySelectorAll('.apenasVestibular').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasSegunda').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasTransferencia').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasEnem').forEach(el => el.style.display = '');
							Object.values(modals).forEach(m => m && m.classList.remove('active'));
						}

						function mostrarVestibular() {
							document.querySelectorAll('.apenasEnem').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasSegunda').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasTransferencia').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasVestibular').forEach(el => el.style.display = '');
							Object.values(modals).forEach(m => m && m.classList.remove('active'));
						}

						function mostrarSegundaGraduacao() {
							document.querySelectorAll('.apenasVestibular').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasEnem').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasTransferencia').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasSegunda').forEach(el => el.style.display = '');
							Object.values(modals).forEach(m => m && m.classList.remove('active'));
						}

						function mostrarTransferencia() {
							document.querySelectorAll('.apenasVestibular').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasEnem').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasSegunda').forEach(el => el.style.display = 'none');
							document.querySelectorAll('.apenasTransferencia').forEach(el => el.style.display = '');
							Object.values(modals).forEach(m => m && m.classList.remove('active'));
						}

						btns.forEach(btn => {
							btn.addEventListener('click', function() {
								btns.forEach(b => b.classList.remove('active'));
								this.classList.add('active');

								const isEnem = this.classList.contains('btnEnem');
								const isVestibular = this.classList.contains('btnVestibular');
								const isSegunda = this.classList.contains('btnSegundaGrad');
								const isTransferencia = this.classList.contains('btnTransferencia');

								if (isEnem) {
									mostrarEnem();
									// impedir abertura de modal enem
									return;
								}

								if (isVestibular) {
									mostrarVestibular();
									// lógica original de reset pode continuar se necessário
									// ...existing code de reset de valores (mantido)...
									// interromper antes de lógica de abrir modal
									return;
								}

								if (isSegunda) {
									mostrarSegundaGraduacao();
									return;
								}

								if (isTransferencia) {
									mostrarTransferencia();
									return;
								}

								// Lógica original para modalidades que continuam no modal (fallback)
								const btnClass = isTransferencia ? 'btnTransferencia' : '';
								if (btnClass && modals[btnClass]) {
									Object.values(modals).forEach(m => m && m.classList.remove('active'));
									modals[btnClass].classList.add('active');
									resetModalToHubSpotForm(btnClass);
								} else {
									Object.values(modals).forEach(m => m && m.classList.remove('active'));
								}
							});
						});
						
						// Função para resetar modal para mostrar formulário HubSpot
						function resetModalToHubSpotForm(modalType) {
							let hubspotArea, contentArea, modalElement;
							
							switch(modalType) {
								case 'btnEnem':
									hubspotArea = document.getElementById('hubspotFormEnem');
									contentArea = document.getElementById('modalContentEnem');
									modalElement = document.getElementById('modalEnem');
									break;
								case 'btnSegundaGrad':
									hubspotArea = document.getElementById('hubspotFormSegunda');
									contentArea = document.getElementById('modalContentSegunda');
									modalElement = document.getElementById('modalSegundaGrad');
									break;
								case 'btnTransferencia':
									hubspotArea = document.getElementById('hubspotFormTransf');
									contentArea = document.getElementById('modalContentTransf');
									modalElement = document.getElementById('modalTransferencia');
									break;
							}
							
							if (hubspotArea && contentArea) {
								hubspotArea.style.display = 'block';
								contentArea.style.display = 'none';
							}
							
							// Remove a classe de resultado para voltar altura original
							if (modalElement) {
								modalElement.classList.remove('showing-result');
							}
						}
						
						// Função para mostrar conteúdo após envio do formulário HubSpot
						window.showModalContent = function(modalType) {
							let hubspotArea, contentArea;
							
							switch(modalType) {
								case 'enem':
									hubspotArea = document.getElementById('hubspotFormEnem');
									contentArea = document.getElementById('modalContentEnem');
									break;
								case 'segunda':
									hubspotArea = document.getElementById('hubspotFormSegunda');
									contentArea = document.getElementById('modalContentSegunda');
									break;
								case 'transferencia':
									hubspotArea = document.getElementById('hubspotFormTransf');
									contentArea = document.getElementById('modalContentTransf');
									break;
							}
							
							if (hubspotArea && contentArea) {
								hubspotArea.style.display = 'none';
								contentArea.style.display = 'block';
							}
						};
						
						// Formulários customizados HubSpot já estão implementados inline
						
						// Fechar modal ao clicar no X ou fora da área branca
						document.querySelectorAll('.close-modal').forEach(btn => {
							btn.addEventListener('click', function(e) {
								const modalId = this.getAttribute('data-modal');
								const modal = document.getElementById(modalId);
								modal.classList.remove('active');
								modal.classList.remove('showing-result'); // Remove classe de resultado
								
								// Automaticamente clica no botão Vestibular
								const btnVestibular = document.querySelector('.btnVestibular');
								if (btnVestibular) {
									btnVestibular.click();
								}
							});
						});
						document.querySelectorAll('.custom-modal').forEach(modal => {
							modal.addEventListener('click', function(e) {
								if (e.target === modal) {
									modal.classList.remove('active');
									modal.classList.remove('showing-result'); // Remove classe de resultado
									
									// Automaticamente clica no botão Vestibular
									const btnVestibular = document.querySelector('.btnVestibular');
									if (btnVestibular) {
										btnVestibular.click();
									}
								}
							});
						});
					});
				</script>
			</div>
			<style>
				.wrap-modalidade-menu {
					display: flex;
					width: 100%;
					gap: 2px;
					margin-bottom: 20px;
					max-height: 50px;
				}
				.wrap-modalidade-menu .btnModalidade {
					background: #f5f5f5;
					border: none;
					flex: 1;
					text-align: center;
					padding: 0;
					height: 50px;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 0.70em;
					font-weight: 600;
					color: #222;
					box-sizing: border-box;
					outline: none;
					cursor: pointer;
					transition: opacity 0.2s;
					opacity: 1;
					white-space: nowrap;
					overflow: hidden;
					text-overflow: ellipsis;
					max-height: 20px;
				}
				.wrap-modalidade-menu .btnModalidade.active {
					background: <?php echo esc_attr($page_primary_color); ?>;
					color: #fff;
				}
				.wrap-modalidade-menu .btnModalidade:hover {
					opacity: 0.8;
				}
			</style>
			<!-- menu btn -->



			<div class="innerBox">
				<span id="valorSaga" style="position:absolute;none;opacity:0;z-index:-999999;"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span>

				<div class="apenasRespostaCalculo">
					<p style="color:#6c7684;font-size:20px;margin-bottom:0;">Resultado do seu cálculo</p>
					<p style="font-weight:bold;color:<?php echo esc_attr($page_primary_color); ?>;font-size:28px;margin-top:0;margin-bottom:0;">
						Seu desconto é de <span id="resultadoCalc">percentual</span>%.
					</p>
				</div>
				
				<div class="apenasRespostaCalculo" style="color:#6c7684;font-size:20px;margin-bottom:-30px;">
					<p>Você poderá pagar: *</p>
				</div>

				<div class="apenasRespostaCalculo">
					<p class="dePor">A partir de: <span>
					R$</span> <span id="valorSDesconto"><?php echo number_format($valorSemDesconto, 2, ',', '.'); ?></span></p>

					<p class="valorParcela"><span>R$</span><span id="valorRespostaCalculoBox">valor que vai pagar</span><span class="ateFinal"> até o Final do curso</span></p>
				</div>
				
				<p class="nameCurso">
					<?php
						if ( is_single() ) {
							the_title( '<span class="entry-title">', '</span>' );
						}
					?>
				</p>


				<div class="versaoGlobal">
					<p class="dePor">A partir de: <span>
					R$</span> <span id="valorSDesconto"><?php echo number_format($valorSemDesconto, 2, ',', '.'); ?></span></p>

					<p class="valorParcela"><span>R$</span><span id="valorCDesconto"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span><span class="ateFinal"> até o Final do curso</span></p>
				</div>

				<!-- INICIO PRIMEIRA PARTE FORM -->
				<div class="wrapSides sidesOne" id="sidesOne">
					<div class="left">
						<h3>Modalidade:</h3>
		                <?php if (!empty($modalidade_box_value)) : ?>
		                <p class="conteudoBox">
		                	<span id="modalidadeBox" data-modalidade-normalizada="<?php echo esc_attr($page_modalidade_slug); ?>">
		                		<?php echo esc_html($modalidade_box_value); ?>
		                	</span>
		                </p>
		                <?php endif; ?>
					</div>
					
					<div class="right">
						<h3>Duração:</h3>
						<p class="conteudoBox"><span id="cargaHoraria">
							<?php echo $data['resumo']['semestres']?><span> semestres</span>
						</span></p>
					</div>
					
					<br><br>

					<div class="innerCidade" style="display:none;">
						<h3>Cidade:</h3>
                        <select name="cidade" id="cidade" class="unidade">
                            <option value="">Escolha a sua cidade</option>
                            <?php
                                $cidades = [];
                                foreach ($data['investimentos'] as $item) {
                                    if (!empty($item['cidade'])) {
                                        $cidades[$item['cidade']] = true;
                                    }
                                }
                                foreach (array_keys($cidades) as $cidade) {
                                    echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
                                }
                            ?>
                        </select>
					</div>
					<script>
					document.addEventListener('DOMContentLoaded', function() {
						var modalidadeBox = document.getElementById('modalidadeBox');
						var innerCidade = document.querySelector('.innerCidade');
						var innerTurno = document.querySelector('.innerTurno');
						var modalidadeSlug = '';
						if (modalidadeBox) {
							modalidadeSlug = modalidadeBox.dataset.modalidadeNormalizada || modalidadeBox.textContent.trim().toLowerCase();
						}
						if (modalidadeSlug.indexOf('digital') !== -1) {
							if (innerCidade) innerCidade.style.display = 'block';
							if (innerTurno) innerTurno.style.display = 'none';
						}
					});
					</script>
					<br>
					

					<?php
						// filepath: /opt/lampp/htdocs/novo-graduacao/wp-content/themes/twentyseventeen/single-graduacao.php
						// ...código anterior...

						// Prepara array para JS
						$investimentos_js = [];
						foreach ($data['investimentos'] as $item) {
							$investimentos_js[] = [
								'unidade' => $item['unidade'],
								'horario' => $item['horario'],
								'id'      => $item['id'],
							];
						}
						?>

						<div class="innerUnidade">
							<h3>Unidade:</h3>
							<select name="unidade" id="unidade" class="unidade">
								<option value="">Escolha a sua unidade</option>
								<?php
								$unidades = [];
								foreach ($data['investimentos'] as $item) {
									if (!empty($item['unidade'])) {
										$unidades[$item['unidade']] = true;
									}
								}
								foreach (array_keys($unidades) as $unidade) {
									echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
								}
								?>
							</select>
						</div>
						<br>

						<div class="innerTurno">
							<h3>Turno:</h3>
							<select name="horario" id="horario" class="unidade">
								<option value="">Escolha o turno em que deseja estudar</option>
								<!-- opções serão preenchidas via JS -->
							</select>
						</div>

						<div class="innerTurno apenasEnem" style="margin-top:20px;">
							<h3>Insira a sua nota do ENEM:</h3>
							<input class="nota" type="number" name="media" placeholder="000" id="mediaEnem" max="1000" oninput="if(this.value > 1000) { alert('O valor máximo permitido é 1000'); this.value = 1000; }"><br>
							<p class="aviso" style="width: 100%;text-align:center;">Não esqueça, a média do ENEM são as notas das 4 provas objetivas + nota da redação ÷ por 5.</p>

							<style>#media{font-size:15px;max-height:32px;color:#57606F;}</style>
						</div>



						<div class="innerTurno apenasSegunda" style="margin-top:20px;">
							<h3>Insira o seu CR:</h3>
							<input class="nota" type="number" name="media_segunda" placeholder="0,0" id="mediaSegunda" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
							<p class="aviso" style="width: 100%;text-align:center;">Seu CR é a média das suas notas ao longo de todo o curso.</p>
						</div>

						<div class="innerTurno apenasTransferencia" style="margin-top:20px;">
							<h3>Insira o seu CR:</h3>
							<input class="nota" type="number" name="media_transferencia" placeholder="0,0" id="mediaTransferencia" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
							<p class="aviso" style="width: 100%;text-align:center;">Seu CR é a média das suas notas ao longo de todo o curso.</p>
						</div>



						<div class="idCurso" id="idCurso"></div>

						<script>
						const investimentos = <?php echo json_encode($data['investimentos']); ?>;

						function atualizarValorCDesconto() {
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>; 
							let localizacao = '';
							let segundoParametro = '';
							
							if (isDigital) {
								localizacao = document.getElementById('cidade') ? btnIniciarMatriculadocument.getElementById('cidade').value : '';
								segundoParametro = document.getElementById('unidade') ? document.getElementById('unidade').value : '';
							} else {
								localizacao = document.getElementById('unidade') ? document.getElementById('unidade').value : '';
								segundoParametro = document.getElementById('horario') ? document.getElementById('horario').value : '';
							}
							
							const valorCDesconto = document.getElementById('valorCDesconto');
							let encontrado = null;

							if (localizacao && segundoParametro) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
								}
							} else if (localizacao) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao);
								}
							}

							if (valorCDesconto) {
								valorCDesconto.textContent = '';
								if (encontrado && encontrado.valor) {
									setTimeout(function() {
										valorCDesconto.textContent = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
										
										// Atualizar valorSDesconto para ser o dobro do valorSaga
										const valorSaga = document.getElementById('valorSaga');
										const valorSDesconto = document.getElementById('valorSDesconto');
										if (valorSaga && valorSDesconto) {
											const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
											const valorSagaNumero = parseFloat(valorSagaText);
											const valorSDescontoNumero = valorSagaNumero * 2;
											valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
										}
									}, 100);
								}
							}
						}

						document.getElementById('unidade').addEventListener('change', function() {
							$(".selecioneError").remove();
							const unidadeSelecionada = this.value;
							const idCursoDiv = document.querySelector('.idCurso');
							idCursoDiv.textContent = '';
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;

							if (isDigital) {
								// Para cursos digitais: busca baseado em cidade + unidade
								const cidadeSelecionada = document.getElementById('cidade') ? document.getElementById('cidade').value : '';
								if (cidadeSelecionada && unidadeSelecionada) {
									const encontrado = investimentos.find(item => item.cidade === cidadeSelecionada && item.unidade === unidadeSelecionada);
									if (encontrado && encontrado.id) {
										idCursoDiv.textContent = encontrado.id;
									}
								}
							} else {
								// Para cursos presenciais: mantém lógica original
								const innerCidade = document.querySelector('.innerCidade');
								const horarioSelect = document.getElementById('horario');

								// Verifica se .innerCidade está visível
								const cidadeVisivel = innerCidade && window.getComputedStyle(innerCidade).display !== 'none';

								if (cidadeVisivel) {
									// Cidade visível: popula idCurso com o id da unidade
									const encontrado = investimentos.find(item => item.unidade === unidadeSelecionada);
									if (encontrado && encontrado.id) {
										idCursoDiv.textContent = encontrado.id;
									}
									// Opcional: limpa horários se não quiser mostrar
									horarioSelect.innerHTML = '<option value="">Escolha o turno em que deseja estudar</option>';
								} else {
									// Cidade oculta: popula horários normalmente
									horarioSelect.innerHTML = '<option value="">Escolha o turno em que deseja estudar</option>';
									const horarios = investimentos
										.filter(item => item.unidade === unidadeSelecionada && item.horario)
										.map(item => item.horario);
									const horariosUnicos = [...new Set(horarios)];
									horariosUnicos.forEach(horario => {
										const opt = document.createElement('option');
										opt.value = horario;
										opt.textContent = horario;
										horarioSelect.appendChild(opt);
									});
									// Limpa idCurso até o usuário escolher o horário
									idCursoDiv.textContent = '';
									if (valorCDesconto) valorCDesconto.textContent = '';
								}
							}
							atualizarValorCDesconto();
						});

						// Listener para select de cidade (apenas para cursos digitais)
						if (<?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?> && document.getElementById('cidade')) {
							document.getElementById('cidade').addEventListener('change', function() {
								$(".selecioneError").remove();
								const cidadeSelecionada = this.value;
								const idCursoDiv = document.querySelector('.idCurso');
								idCursoDiv.textContent = '';

								const unidadeSelect = document.getElementById('unidade');
								
								// Para cursos digitais: popula unidades baseado na cidade
								unidadeSelect.innerHTML = '<option value="">Escolha a sua unidade</option>';
								const unidades = investimentos
									.filter(item => item.cidade === cidadeSelecionada && item.unidade)
									.map(item => item.unidade);
								const unidadesUnicas = [...new Set(unidades)];
								unidadesUnicas.forEach(unidade => {
									const opt = document.createElement('option');
									opt.value = unidade;
									opt.textContent = unidade;
									unidadeSelect.appendChild(opt);
								});

								atualizarValorCDesconto();
							});
						}

						document.getElementById('horario').addEventListener('change', function() {
							const unidadeSelecionada = document.getElementById('unidade').value;
							const horarioSelecionado = this.value;
							const idCursoDiv = document.querySelector('.idCurso');
							idCursoDiv.textContent = '';

							// Busca o objeto correspondente à combinação unidade/horário
							const encontrado = investimentos.find(item =>
								item.unidade === unidadeSelecionada && item.horario === horarioSelecionado
							);

							if (encontrado && encontrado.id) {
								idCursoDiv.textContent = encontrado.id;
								const valorCDesconto = document.getElementById('valorCDesconto');
								if (valorCDesconto && encontrado.valor) {
									valorCDesconto.textContent = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
								}
							}
							atualizarValorCDesconto();
						});

						// Função para atualizar os inputs hidden com o ID da oferta
						function atualizarOfferIdInputs() {
							const idCurso = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
							
							// Atualizar todos os inputs hidden de offer_id
							const offerIdEnem = document.getElementById('offer-id');
							const offerIdSegunda = document.getElementById('offer-id');
							const offerIdTransf = document.getElementById('offer-i');
							
							if (offerIdEnem) offerIdEnem.value = idCurso;
							if (offerIdSegunda) offerIdSegunda.value = idCurso;
							if (offerIdTransf) offerIdTransf.value = idCurso;
						}

						// Função para atualizar todos os campos padronizados em todos os formulários
						function atualizarTodosOsCampos() {
							// 1. Atualizar ID da oferta em todos os formulários
							const idCurso = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
							const offerId = document.getElementById('offer-id');
							
							if (offerId) offerId.value = idCurso;

							// 2. Determinar qual modalidade está ativa
							const btnAtivo = document.querySelector('.btnModalidade.active');
							let modalidadeAtiva = 'vestibular'; // padrão
							let notaScore = '';
							
							if (btnAtivo) {
								if (btnAtivo.classList.contains('btnEnem')) {
									modalidadeAtiva = 'enem';
									notaScore = document.getElementById('media') ? document.getElementById('media').value : '';
								} else if (btnAtivo.classList.contains('btnSegundaGrad')) {
									modalidadeAtiva = 'segunda_graduacao';
									const crInline = document.getElementById('mediaSegunda');
									notaScore = crInline ? crInline.value : (document.getElementById('mediaT') ? document.getElementById('mediaT').value : '');
								} else if (btnAtivo.classList.contains('btnTransferencia')) {
									modalidadeAtiva = 'transferencia';
									const crTransferInline = document.getElementById('mediaTransferencia');
									notaScore = crTransferInline ? crTransferInline.value : (document.getElementById('mediaTR') ? document.getElementById('mediaTR').value : '');
								}
							}

							// 3. Atualizar nota/score em todos os formulários
							const notaScoreElement = document.getElementById('nota-score');
							
							if (notaScoreElement) notaScoreElement.value = notaScore;

							// Campos de forma de ingresso agora são fixos em cada formulário
						}

						// Adicionar event listeners para os campos de nota/CR
						const inputMedia = document.getElementById('media');
						const inputMediaT = document.getElementById('mediaT');
						const inputMediaSegundaInline = document.getElementById('mediaSegunda');
						const inputMediaTransferenciaInline = document.getElementById('mediaTransferencia');
						const inputMediaTR = document.getElementById('mediaTR');
						
						if (inputMedia) {
							inputMedia.addEventListener('input', atualizarTodosOsCampos);
							inputMedia.addEventListener('change', atualizarTodosOsCampos);
						}
						
						if (inputMediaT) {
							inputMediaT.addEventListener('input', atualizarTodosOsCampos);
							inputMediaT.addEventListener('change', atualizarTodosOsCampos);
						}

						if (inputMediaSegundaInline) {
							inputMediaSegundaInline.addEventListener('input', atualizarTodosOsCampos);
							inputMediaSegundaInline.addEventListener('change', atualizarTodosOsCampos);
						}

						if (inputMediaTransferenciaInline) {
							inputMediaTransferenciaInline.addEventListener('input', atualizarTodosOsCampos);
							inputMediaTransferenciaInline.addEventListener('change', atualizarTodosOsCampos);
						}
						
						if (inputMediaTR) {
							inputMediaTR.addEventListener('input', atualizarTodosOsCampos);
							inputMediaTR.addEventListener('change', atualizarTodosOsCampos);
						}

						// Adicionar event listeners para mudanças de modalidade
						const btnsModalidade = document.querySelectorAll('.btnModalidade');
						btnsModalidade.forEach(btn => {
							btn.addEventListener('click', function() {
								setTimeout(atualizarTodosOsCampos, 100); // Pequeno delay para garantir que a classe active foi atualizada
							});
						});
						
						// Executar inicialmente para capturar valores já preenchidos
						atualizarTodosOsCampos();

						// Observer para detectar mudanças no idCurso
						const idCursoElement = document.getElementById('idCurso');
						if (idCursoElement) {
							const observer = new MutationObserver(function(mutations) {
								mutations.forEach(function(mutation) {
									if (mutation.type === 'childList' || mutation.type === 'characterData') {
										atualizarTodosOsCampos();
									}
								});
							});
							
							observer.observe(idCursoElement, {
								childList: true,
								characterData: true,
								subtree: true
							});
							
							// Executar inicialmente
							atualizarTodosOsCampos();
						}

						// Atualiza valor ao carregar a página (caso já tenha valor selecionado)
						// document.addEventListener('DOMContentLoaded', atualizarValorCDesconto);

						// FUNÇÕES PARA OS MODAIS
						// Função para atualizar preços no modal ENEM
						function atualizarValorModalEnem() {
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
							let localizacao = '';
							let segundoParametro = '';
							
							if (isDigital) {
								localizacao = document.getElementById('cidadeEnem') ? document.getElementById('cidadeEnem').value : '';
								segundoParametro = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
							} else {
								localizacao = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
								segundoParametro = document.getElementById('horarioEnem') ? document.getElementById('horarioEnem').value : '';
							}
							
							const valorCDescontoEnem = document.getElementById('valorCDescontoEnem');
							const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
							let encontrado = null;

							if (localizacao && segundoParametro) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
								}
							} else if (localizacao) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao);
								}
							}

							if (valorCDescontoEnem) {
								if (encontrado && encontrado.valor) {
									valorCDescontoEnem.textContent = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
								} else {
									valorCDescontoEnem.textContent = '800';
								}
							}

							// Atualiza todos os elementos valorCDesconto da página
							if (todosValorCDesconto.length > 0) {
								if (encontrado && encontrado.valor) {
									const valorFormatado = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
									todosValorCDesconto.forEach((elemento, index) => {
										elemento.textContent = valorFormatado;
									});
								}
							}
						}

						// Função para atualizar preços no modal Segunda Graduação
						function atualizarValorModalSegunda() {
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
							let localizacao = '';
							let segundoParametro = '';
							
							if (isDigital) {
								localizacao = document.getElementById('cidadeSegunda') ? document.getElementById('cidadeSegunda').value : '';
								segundoParametro = document.getElementById('unidadeSegunda') ? document.getElementById('unidadeSegunda').value : '';
							} else {
								localizacao = document.getElementById('unidadeSegunda') ? document.getElementById('unidadeSegunda').value : '';
								segundoParametro = document.getElementById('horarioSegunda') ? document.getElementById('horarioSegunda').value : '';
							}
							
							const valorCDescontoT = document.getElementById('valorCDescontoT');
							const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
							let encontrado = null;

							if (localizacao && segundoParametro) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
								}
							} else if (localizacao) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao);
								}
							}

							if (valorCDescontoT) {
								if (encontrado && encontrado.valor) {
									valorCDescontoT.textContent = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
								} else {
									valorCDescontoT.textContent = '800';
								}
							}

							// Atualiza todos os elementos valorCDesconto da página
							if (todosValorCDesconto.length > 0) {
								if (encontrado && encontrado.valor) {
									const valorFormatado = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
									todosValorCDesconto.forEach((elemento) => {
										elemento.textContent = valorFormatado;
									});
								}
							}
						}

						// Função para atualizar preços no modal Transferência
						function atualizarValorModalTransf() {
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
							let localizacao = '';
							let segundoParametro = '';
							
							if (isDigital) {
								localizacao = document.getElementById('cidadeTransf') ? document.getElementById('cidadeTransf').value : '';
								segundoParametro = document.getElementById('unidadeTransf') ? document.getElementById('unidadeTransf').value : '';
							} else {
								localizacao = document.getElementById('unidadeTransf') ? document.getElementById('unidadeTransf').value : '';
								segundoParametro = document.getElementById('horarioTransf') ? document.getElementById('horarioTransf').value : '';
							}
							
							const valorCDescontoTR = document.getElementById('valorCDescontoTR');
							const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
							let encontrado = null;

							if (localizacao && segundoParametro) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
								}
							} else if (localizacao) {
								if (isDigital) {
									encontrado = investimentos.find(item => item.cidade === localizacao);
								} else {
									encontrado = investimentos.find(item => item.unidade === localizacao);
								}
							}

							if (encontrado && encontrado.valor) {
								const valorBase = Number(encontrado.valor);
								const valorFormatado = valorBase.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
								
								// Armazena os valores calculados globalmente
								valoresCalculadosTransf = {
									valorBase: valorBase,
									valorFormatado: valorFormatado,
									unidade: localizacao,
									horario: segundoParametro
								};
								
								// Atualiza os elementos do resultado imediatamente
								if (valorCDescontoTR) {
									valorCDescontoTR.textContent = Math.ceil(valorBase).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
								}
								
								// Aplica a classe active nos elementos de resultado
								const resultadoCalculeTransf = document.querySelector('#resultadoCalculoTransf .resultadoCalculeT');
								const wrapCalculeTransf = document.querySelector('#resultadoCalculoTransf .wrapCalculeT');
								if (resultadoCalculeTransf) resultadoCalculeTransf.classList.add('active');
								if (wrapCalculeTransf) wrapCalculeTransf.classList.add('active');
								
								// Atualiza todos os elementos valorCDesconto da página principal
								todosValorCDesconto.forEach((elemento) => {
									elemento.textContent = valorFormatado;
								});
							} else {
								if (valorCDescontoTR) {
									valorCDescontoTR.textContent = '---';
								}
							}
						}

						// Event listeners para modal ENEM
						const isDigitalEnem = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
						
						if (isDigitalEnem && document.getElementById('cidadeEnem')) {
							// Para cursos digitais - listener da cidade
							document.getElementById('cidadeEnem').addEventListener('change', function() {
								const cidadeSelecionada = this.value;
								const unidadeSelect = document.getElementById('unidadeEnem');
								
								unidadeSelect.innerHTML = '<option value="">Escolha a sua unidade</option>';
								const unidades = investimentos
									.filter(item => item.cidade === cidadeSelecionada && item.unidade)
									.map(item => item.unidade);
								const unidadesUnicas = [...new Set(unidades)];
								unidadesUnicas.forEach(unidade => {
									const opt = document.createElement('option');
									opt.value = unidade;
									opt.textContent = unidade;
									unidadeSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const cidadePrincipal = document.getElementById('cidade');
								if (cidadePrincipal) {
									cidadePrincipal.value = cidadeSelecionada;
									// Dispara evento change para popular as unidades do select principal
									cidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalcule').classList.remove('active');
								document.getElementById('btnCalcule').classList.add('active');
								
								atualizarValorModalEnem();
							});

							// Listener para o select de unidade em cursos digitais
							document.getElementById('unidadeEnem').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para atualizar valores
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalEnem();
							});
						} else if (document.getElementById('unidadeEnem')) {
							// Para cursos presenciais - listener da unidade
							document.getElementById('unidadeEnem').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								const horarioSelect = document.getElementById('horarioEnem');
								
								horarioSelect.innerHTML = '<option value="">Escolha o turno em que deseja estudar</option>';
								const horarios = investimentos
									.filter(item => item.unidade === unidadeSelecionada && item.horario)
									.map(item => item.horario);
								const horariosUnicos = [...new Set(horarios)];
								horariosUnicos.forEach(horario => {
									const opt = document.createElement('option');
									opt.value = horario;
									opt.textContent = horario;
									horarioSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para popular os horários do select principal
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalcule').classList.remove('active');
								document.getElementById('btnCalcule').classList.add('active');
								
								atualizarValorModalEnem();
							});

							document.getElementById('horarioEnem').addEventListener('change', function() {
								const horarioSelecionado = this.value;
								
								// Sincroniza com o select principal da página
								const horarioPrincipal = document.getElementById('horario');
								if (horarioPrincipal) {
									horarioPrincipal.value = horarioSelecionado;
									// Dispara evento change para atualizar valores
									horarioPrincipal.dispatchEvent(new Event('change'));
								}
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalcule').classList.remove('active');
								document.getElementById('btnCalcule').classList.add('active');
								
								atualizarValorModalEnem();
							});
						}

						// Event listeners para modal Segunda Graduação
						const isDigitalSegunda = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
						
						if (isDigitalSegunda && document.getElementById('cidadeSegunda')) {
							// Para cursos digitais - listener da cidade
							document.getElementById('cidadeSegunda').addEventListener('change', function() {
								const cidadeSelecionada = this.value;
								const unidadeSelect = document.getElementById('unidadeSegunda');
								
								unidadeSelect.innerHTML = '<option value="">Escolha a sua unidade</option>';
								const unidades = investimentos
									.filter(item => item.cidade === cidadeSelecionada && item.unidade)
									.map(item => item.unidade);
								const unidadesUnicas = [...new Set(unidades)];
								unidadesUnicas.forEach(unidade => {
									const opt = document.createElement('option');
									opt.value = unidade;
									opt.textContent = unidade;
									unidadeSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const cidadePrincipal = document.getElementById('cidade');
								if (cidadePrincipal) {
									cidadePrincipal.value = cidadeSelecionada;
									// Dispara evento change para popular as unidades do select principal
									cidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalculeT').classList.remove('active');
								document.getElementById('btnCalculeT').classList.add('active');
								
								atualizarValorModalSegunda();
							});

							// Listener para o select de unidade em cursos digitais
							document.getElementById('unidadeSegunda').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para atualizar valores
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalSegunda();
							});
						} else if (document.getElementById('unidadeSegunda')) {
							// Para cursos presenciais - listener da unidade
							document.getElementById('unidadeSegunda').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								const horarioSelect = document.getElementById('horarioSegunda');
								
								horarioSelect.innerHTML = '<option value="">Escolha o turno em que deseja estudar</option>';
								const horarios = investimentos
									.filter(item => item.unidade === unidadeSelecionada && item.horario)
									.map(item => item.horario);
								const horariosUnicos = [...new Set(horarios)];
								horariosUnicos.forEach(horario => {
									const opt = document.createElement('option');
									opt.value = horario;
									opt.textContent = horario;
									horarioSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para popular os horários do select principal
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalSegunda();
							});

							document.getElementById('horarioSegunda').addEventListener('change', function() {
								const horarioSelecionado = this.value;
								
								// Sincroniza com o select principal da página
								const horarioPrincipal = document.getElementById('horario');
								if (horarioPrincipal) {
									horarioPrincipal.value = horarioSelecionado;
									// Dispara evento change para atualizar valores
									horarioPrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalSegunda();
							});
						}

						// Event listeners para modal Transferência
						const isDigitalTransf = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
						
						if (isDigitalTransf && document.getElementById('cidadeTransf')) {
							// Para cursos digitais - listener da cidade
							document.getElementById('cidadeTransf').addEventListener('change', function() {
								const cidadeSelecionada = this.value;
								const unidadeSelect = document.getElementById('unidadeTransf');
								
								unidadeSelect.innerHTML = '<option value="">Escolha a sua unidade</option>';
								const unidades = investimentos
									.filter(item => item.cidade === cidadeSelecionada && item.unidade)
									.map(item => item.unidade);
								const unidadesUnicas = [...new Set(unidades)];
								unidadesUnicas.forEach(unidade => {
									const opt = document.createElement('option');
									opt.value = unidade;
									opt.textContent = unidade;
									unidadeSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const cidadePrincipal = document.getElementById('cidade');
								if (cidadePrincipal) {
									cidadePrincipal.value = cidadeSelecionada;
									// Dispara evento change para popular as unidades do select principal
									cidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalTransf();
							});

							// Listener para o select de unidade em cursos digitais
							document.getElementById('unidadeTransf').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para atualizar valores
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalTransf();
							});
						} else if (document.getElementById('unidadeTransf')) {
							// Para cursos presenciais - listener da unidade
							document.getElementById('unidadeTransf').addEventListener('change', function() {
								const unidadeSelecionada = this.value;
								const horarioSelect = document.getElementById('horarioTransf');
								
								horarioSelect.innerHTML = '<option value="">Escolha o turno em que deseja estudar</option>';
								const horarios = investimentos
									.filter(item => item.unidade === unidadeSelecionada && item.horario)
									.map(item => item.horario);
								const horariosUnicos = [...new Set(horarios)];
								horariosUnicos.forEach(horario => {
									const opt = document.createElement('option');
									opt.value = horario;
									opt.textContent = horario;
									horarioSelect.appendChild(opt);
								});
								
								// Sincroniza com o select principal da página
								const unidadePrincipal = document.getElementById('unidade');
								if (unidadePrincipal) {
									unidadePrincipal.value = unidadeSelecionada;
									// Dispara evento change para popular os horários do select principal
									unidadePrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalTransf();
							});

							document.getElementById('horarioTransf').addEventListener('change', function() {
								const horarioSelecionado = this.value;
								
								// Sincroniza com o select principal da página
								const horarioPrincipal = document.getElementById('horario');
								if (horarioPrincipal) {
									horarioPrincipal.value = horarioSelecionado;
									// Dispara evento change para atualizar valores
									horarioPrincipal.dispatchEvent(new Event('change'));
								}
								
								atualizarValorModalTransf();
							});
						}
						
						</script>

						<style>
						/* Estilos do botão */
						.btn-iniciar-matricula{display:inline-block;padding:12px 36px;border-radius:6px;border:2px solid #f7931e;background:transparent;color:#f7931e;font-weight:700;letter-spacing:.6px;text-transform:uppercase;cursor:pointer;font-size:14px;text-decoration:none;box-sizing:border-box;margin-top:30px;width:100%;text-align:center}
						.box .innerBox .btn-iniciar-matricula{position:relative;left:50%;transform:translateX(-50%);display:inline-block}
						.btn-iniciar-matricula:hover{background:#f7931e;color:#fff;transition:background .18s ease,color .18s ease}

						/* Controle de visibilidade das seções */
						.sidesOne {
							display: block;
						}

						.sidesTwo {
							display: none;
						}

						.sidesTree {
							display: none;
						}

						.sidesOne.hidden {
							display: none;
						}

						.sidesTree.hidden {
							display: none;
						}

						.sidesTwo.visible {
							display: block;
						}

						.sidesTree.visible {
							display: block;
						}
						</style>

						<script>
						document.addEventListener('DOMContentLoaded', function() {
							const btnIniciarMatricula = document.getElementById('btnIniciarMatricula');
							const btnVoltar = document.getElementById('btnVoltar');
							const sidesOne = document.getElementById('sidesOne');
							const sidesTwo = document.getElementById('sidesTwo');

							if (btnIniciarMatricula && sidesOne && sidesTwo) {
								btnIniciarMatricula.addEventListener('click', function(e) {
									e.preventDefault();
									
									// Esconde a primeira seção
									sidesOne.classList.add('hidden');
									
									// Mostra a segunda seção
									sidesTwo.classList.add('visible');
								});
							}

							if (btnVoltar && sidesOne && sidesTwo) {
								btnVoltar.addEventListener('click', function(e) {
									e.preventDefault();
									
									// Remove a classe hidden da primeira seção (mostra)
									sidesOne.classList.remove('hidden');
									
									// Remove a classe visible da segunda seção (esconde)
									sidesTwo.classList.remove('visible');
								});
							}
						});
						</script>

						<a href="#" id="btnIniciarMatricula" class="btn-iniciar-matricula" role="button" aria-label="Iniciar matrícula">
							<span>INICIAR MATRÍCULA</span>
						</a>
						<script>
						document.addEventListener('DOMContentLoaded', function() {
							const btnIniciarMatricula = document.getElementById('btnIniciarMatricula');

							function getActiveModalidadeButton() {
								return document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
							}

							function calcularPercentualEnem(media) {
								if (!media || media <= 0) return null;
								let percentual = 0;
								if (media >= 800) {
									percentual = 70;
								} else if (media >= 700) {
									percentual = 40;
								} else if (media >= 600) {
									percentual = 20;
								} else if (media >= 400) {
									percentual = 10;
								}
								if (!percentual) return null;
								const display = percentual === 70 ? 85 :
									percentual === 40 ? 70 :
									percentual === 20 ? 60 :
									percentual === 10 ? 55 : percentual;
								return { percentual, display };
							}

							function calcularPercentualSegunda(cr) {
								if (!cr || cr <= 0) return null;
								let percentual = 0;
								if (cr >= 9.1) {
									percentual = 30;
								} else if (cr >= 7.1) {
									percentual = 20;
								} else if (cr <= 7) {
									percentual = 10;
								}
								if (!percentual) return null;
								const display = percentual === 30 ? 65 :
									percentual === 20 ? 60 :
									percentual === 10 ? 55 : percentual;
								return { percentual, display };
							}

							function calcularPercentualTransferencia(cr) {
								return calcularPercentualSegunda(cr);
							}

							function aplicarResultadoResumo(percentual, display, valorBase) {
								const resultadoEl = document.getElementById('resultadoCalc');
								const valorFinalEl = document.getElementById('valorRespostaCalculoBox');
								if (!resultadoEl || !valorFinalEl || !percentual || !valorBase) {
									return;
								}
								const valorFinal = valorBase * (100 - percentual) / 100;
								resultadoEl.textContent = display;
								valorFinalEl.textContent = valorFinal.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
							}

							if (btnIniciarMatricula) {
								btnIniciarMatricula.addEventListener('click', function() {
									const botaoAtivo = getActiveModalidadeButton();
									const isEnem = botaoAtivo && botaoAtivo.classList.contains('btnEnem');
									const isSegunda = botaoAtivo && botaoAtivo.classList.contains('btnSegundaGrad');
									const isTransferencia = botaoAtivo && botaoAtivo.classList.contains('btnTransferencia');

									window.dadosMatricula = {
										modalidade: document.getElementById('modalidadeBox') ? document.getElementById('modalidadeBox').textContent.trim() : '',
										cargaHoraria: document.getElementById('cargaHoraria') ? document.getElementById('cargaHoraria').textContent.trim() : '',
										unidade: document.getElementById('unidade') ? document.getElementById('unidade').value || '' : '',
										horario: document.getElementById('horario') ? document.getElementById('horario').value || '' : '',
										mediaEnem: document.getElementById('mediaEnem') ? document.getElementById('mediaEnem').value || '' : '',
										crSegunda: document.getElementById('mediaSegunda') ? document.getElementById('mediaSegunda').value || '' : '',
										crTransferencia: document.getElementById('mediaTransferencia') ? document.getElementById('mediaTransferencia').value || '' : ''
									};
									// Popula os elementos em sidesTree
									if (window.dadosMatricula) {
										if (document.getElementById('modalidadeEnemBox')) document.getElementById('modalidadeEnemBox').textContent = window.dadosMatricula.modalidade;
										if (document.getElementById('duracaoEnemBox')) document.getElementById('duracaoEnemBox').textContent = window.dadosMatricula.cargaHoraria;
										if (document.getElementById('unidadeEnemBox')) document.getElementById('unidadeEnemBox').textContent = window.dadosMatricula.unidade;
										if (document.getElementById('turnoEnemBox')) document.getElementById('turnoEnemBox').textContent = window.dadosMatricula.horario;
										const valorBaseSpan = document.getElementById('valorCDesconto');
										const valorBase = valorBaseSpan ? parseFloat(valorBaseSpan.textContent.replace(/\./g, '').replace(',', '.')) || 0 : 0;
										if (valorBase > 0) {
											if (isEnem) {
												const notaEnem = parseFloat(window.dadosMatricula.mediaEnem) || 0;
												const resultadoEnem = calcularPercentualEnem(notaEnem);
												if (resultadoEnem) {
													aplicarResultadoResumo(resultadoEnem.percentual, resultadoEnem.display, valorBase);
												}
											} else if (isSegunda) {
												const notaSegunda = parseFloat(window.dadosMatricula.crSegunda) || 0;
												const resultadoSegunda = calcularPercentualSegunda(notaSegunda);
												if (resultadoSegunda) {
													aplicarResultadoResumo(resultadoSegunda.percentual, resultadoSegunda.display, valorBase);
												}
											} else if (isTransferencia) {
												const notaTransferencia = parseFloat(window.dadosMatricula.crTransferencia) || 0;
												const resultadoTransferencia = calcularPercentualTransferencia(notaTransferencia);
												if (resultadoTransferencia) {
													aplicarResultadoResumo(resultadoTransferencia.percentual, resultadoTransferencia.display, valorBase);
												}
											}
										}
										// Se quiser mostrar a média, crie um elemento e popule aqui
										// Exemplo: if (document.getElementById('mediaEnemBox')) document.getElementById('mediaEnemBox').textContent = window.dadosMatricula.media;
									}
								});
							}
						});
						</script>

						<!-- <a href="#" id="btnAvancarEnem" class="btn-iniciar-matricula apenasEnem" role="button" aria-label="Iniciar matrícula">
							<span>AVANÇAR</span>
						</a> -->


				</div>
				<!-- FINAL PRIMEIRA PARTE FORM -->

				<!-- INICIO SEGUNDA PARTE FORMULARIO -->
				<div class="wrapSides sidesTwo" id="sidesTwo">	
					<form id="hubspotFormVestibularCustom" class="custom-hubspot-form">
						<div class="form-row">
							<div class="form-group halfside">
								<h3 for="firstname-vestibular">Nome*</h3>
								<input type="text" id="firstname-vestibular" name="firstname" required>
							</div>
							<div class="form-group  form-group-sobrenome halfside">
								<h3 for="lastname-vestibular">Sobrenome*</h3>
								<input type="text" id="lastname-vestibular" name="lastname" required>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group full-width">
								<h3 for="email-vestibular">E-mail*</h3>
								<input type="email" id="email-vestibular" name="email" required>
							</div>
						</div>
						<div class="form-row">
							<div class="form-group full-width">
								<h3 for="phone-vestibular">Telefone*</h3>
								<input type="tel" id="phone-vestibular" name="phone" required placeholder="(21) 99999-9999" maxlength="15">

								<p class="apenasEnem" style="text-align:center">Após o envio, você verá o resultado do seu desconto</p>
								<p class="apenasSegunda" style="text-align:center">Após informar seus dados, calcule o desconto com o seu CR.</p>
								<p class="apenasTransferencia" style="text-align:center">Após informar seus dados, calcule o desconto usando o seu CR.</p>

								<script>
								// Delegated input handler (persiste mesmo se o formulário for clonado/recriado)
								document.addEventListener('DOMContentLoaded', function() {
									function formatPhoneValue(value) {
										const nums = (value || '').replace(/\D/g, '');
										if (nums.length <= 2) return nums ? `(${nums}` : '';
										if (nums.length <= 6) return `(${nums.slice(0,2)}) ${nums.slice(2)}`;
										if (nums.length <= 10) return `(${nums.slice(0,2)}) ${nums.slice(2,6)}-${nums.slice(6)}`;
										return `(${nums.slice(0,2)}) ${nums.slice(2,7)}-${nums.slice(7,11)}`;
									}

									function isValidPhone(value) {
										const nums = (value || '').replace(/\D/g, '');
										if (nums.length !== 10 && nums.length !== 11) return false;
										if (/^(\d)\1+$/.test(nums)) return false; // evita repetição
										if (nums.length === 11) return /^[1-9]{2}9[0-9]{8}$/.test(nums);
										return /^[1-9]{2}[2-8][0-9]{7}$/.test(nums);
									}

									document.addEventListener('input', function(e) {
										const el = e.target;
										if (!el || el.id !== 'phone-vestibular') return;

										const errorEl = document.getElementById('phone-vestibular-error');

										// Save caret position and raw value
										const selStart = el.selectionStart || 0;
										const rawBefore = el.value;

										// Format value
										const formatted = formatPhoneValue(rawBefore);
										// Update only if changed (avoids infinite loops)
										if (formatted !== rawBefore) {
											// Compute new caret position roughly
											let digitsBeforeCaret = rawBefore.slice(0, selStart).replace(/\D/g, '').length;
											// Place caret after same count of digits in formatted string
											let newPos = 0;
											let digitsSeen = 0;
											for (let i = 0; i < formatted.length; i++) {
												if (/\d/.test(formatted[i])) {
													digitsSeen++;
												}
												newPos++;
												if (digitsSeen >= digitsBeforeCaret) break;
											}
											el.value = formatted;
											try { el.setSelectionRange(newPos, newPos); } catch (err) { /* ignore */ }
										}

										// Real-time validation UI
										if (el.value.length > 4) {
											if (isValidPhone(el.value)) {
												if (errorEl) { errorEl.style.display = 'none'; el.style.borderColor = '#ccc'; }
											} else {
												if (errorEl) { errorEl.style.display = 'block'; el.style.borderColor = 'red'; }
											}
										} else {
											if (errorEl) { errorEl.style.display = 'none'; el.style.borderColor = '#ccc'; }
										}
									});
								});
								</script>
								<span class="error-message" id="phone-vestibular-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
							</div>
						</div>

						<style>
						.lgpd-consent{display:flex;align-items:center;gap:10px;margin:12px 0;font-size:14px;color:#333;line-height:1.2}.lgpd-consent input[type="checkbox"]{position:absolute;opacity:0;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;padding:0;margin:0}.lgpd-consent .checkbox-box{width:20px;height:20px;border:2px solid #cfcfcf;border-radius:4px;display:inline-block;position:relative;flex:0 0 20px;background:#fff;transition:border-color .12s,background .12s}.lgpd-consent input[type="checkbox"]:checked+.checkbox-box{background:#0F96AE;border-color:#0F96AE}.lgpd-consent input[type="checkbox"]:checked+.checkbox-box::after{content:"";position:absolute;left:5px;top:2px;width:6px;height:11px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}.lgpd-consent input[type="checkbox"]:focus+.checkbox-box{box-shadow:0 0 0 3px rgba(15,150,174,0.18)}.lgpd-consent .lgpd-text{display:inline-block;cursor:pointer;font-size:10px;font-weight:400}.lgpd-consent label{display:flex;align-items:center;gap:10px;cursor:pointer;width:100%}.lgpd-consent.error .checkbox-box{border-color:#ff4444;box-shadow:0 0 0 3px rgba(255,68,68,0.18)}
						</style>

						<div class="lgpd-consent" id="lgpd-consent-container" aria-live="polite">
							<label>
								<input type="checkbox" id="lgpd-consent-vestibular" name="lgpd_consent" required aria-required="true" />
								<span class="checkbox-box" aria-hidden="true" style="width:30px"></span>
								<span class="lgpd-text">Autorizo o uso dos meus dados pessoais para contato e matrícula, em conformidade com a LGPD.</span>
							</label>
						</div>
						
						<!-- Campos padronizados para todos os formulários -->
						<input type="hidden" id="offer-id-vestibular" name="id_da_oferta" value="">
						<input type="hidden" id="nota-score-vestibular" name="nota_calculadora_fdi" value="">
						<input type="hidden" id="graduacao-forma-ingresso-vestibular" name="forma_de_ingresso" value="VESTIBULAR">
						<script>
						document.addEventListener('DOMContentLoaded', function () {
							const formaInput = document.getElementById('graduacao-forma-ingresso-vestibular');
							const botoes = document.querySelectorAll('.wrap-modalidade-menu .btnModalidade');

							function atualizarForma() {
								const ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
								if (ativo && formaInput) formaInput.value = ativo.textContent.trim();
							}

							botoes.forEach(btn => btn.addEventListener('click', atualizarForma));
							atualizarForma();
						});
						</script>
						
						<div style="display:flex;gap:12px;margin-top:20px;">
							<button type="button" id="btnVoltar" style="flex:1;padding:12px 16px;border-radius:6px;border:2px solid #f7931e;background:#fff;color:#f7931e;font-weight:700;text-transform:uppercase;cursor:pointer;font-size:12px" aria-label="Voltar">
								VOLTAR
							</button>

							<button type="submit" class="btnComprar apenasVestibular" id="disparaHub" style="flex:1;padding:12px 16px;border-radius:6px;border:2px solid #f7931e;background:#f7931e;color:#fff;font-weight:700;text-transform:uppercase;cursor:pointer;font-size:12px" aria-label="Enviar">
								ENVIAR
							</button>

							<button type="button" class="apenasEnem" id="btnCalcularEnem" style="flex:1;padding:12px 16px;border-radius:6px;border:2px solid #f7931e;background:#f7931e;color:#fff;font-weight:700;text-transform:uppercase;cursor:pointer;font-size:12px" aria-label="Enviar">
								CALCULAR
							</button>

							<button type="button" class="apenasSegunda" id="btnCalcularSegunda" style="flex:1;padding:12px 16px;border-radius:6px;border:2px solid #f7931e;background:#f7931e;color:#fff;font-weight:700;text-transform:uppercase;cursor:pointer;font-size:12px" aria-label="Calcular desconto da segunda graduação">
								CALCULAR
							</button>

							<button type="button" class="apenasTransferencia" id="btnCalcularTransferencia" style="flex:1;padding:12px 16px;border-radius:6px;border:2px solid #f7931e;background:#f7931e;color:#fff;font-weight:700;text-transform:uppercase;cursor:pointer;font-size:12px" aria-label="Calcular desconto da transferência">
								CALCULAR
							</button>

							<a href="#" id="btnComprar" style="opacity:0;position:absolute;z-index:-10"></a>

							<!-- gambiarra para disparo caso o hub dê problemas  -->
							<script>
							document.addEventListener('DOMContentLoaded', function() {

								function avancarParaResumoInline() {
									$("#sidesTwo").removeClass("visible");
									$("#sidesTree").addClass("visible");
									$(".versaoGlobal").hide();
									$(".apenasRespostaCalculo").show();
								}

								var btnCalcularEnem = document.getElementById('btnCalcularEnem');
								if (btnCalcularEnem) {
									btnCalcularEnem.addEventListener('click', avancarParaResumoInline);
								}

								var btnCalcularSegunda = document.getElementById('btnCalcularSegunda');
								if (btnCalcularSegunda) {
									btnCalcularSegunda.addEventListener('click', avancarParaResumoInline);
								}

								var btnCalcularTransferencia = document.getElementById('btnCalcularTransferencia');
								if (btnCalcularTransferencia) {
									btnCalcularTransferencia.addEventListener('click', avancarParaResumoInline);
								}
								
								var disparaHub = document.getElementById('disparaHub');
								if (disparaHub) {
									disparaHub.addEventListener('click', function() {
										
										setTimeout(function() {
											var btnComprar = document.getElementById('btnComprar');
											if (btnComprar) btnComprar.click();
										}, 2000);
									});
								}
							});
							</script>
							<!-- gambiarra para disparo caso o hub dê problemas  -->


						</div>
					</form>

					<script>
					document.addEventListener('DOMContentLoaded', function() {
						// Função para validar telefone (exatamente igual aos modais)
						function validarTelefone(telefone) {
							// Remove tudo que não é número
							const numeros = telefone.replace(/\D/g, '');
							
							// Verifica se tem 10 ou 11 dígitos
							if (numeros.length !== 10 && numeros.length !== 11) {
								return false;
							}
							
							// Verifica se não são todos números iguais
							if (/^(\d)\1{9,10}$/.test(numeros)) {
								return false;
							}
							
							return true;
						}

						// Event listener para remover erro visual do checkbox LGPD
						const lgpdCheckboxVestibular = document.getElementById("lgpd-consent-vestibular");
						const lgpdContainerVestibular = document.getElementById("lgpd-consent-container");
						if (lgpdCheckboxVestibular && lgpdContainerVestibular) {
							lgpdCheckboxVestibular.addEventListener('change', function() {
								if (this.checked) {
									lgpdContainerVestibular.classList.remove('error');
								}
							});
						}

						// Variável global para controlar se já foi inicializado
						if (window.vestibularFormInitialized) {
							return; // Evita múltiplas inicializações
						}
						window.vestibularFormInitialized = true;

						let isSubmittingVestibular = false; // Flag para prevenir envios múltiplos
						let hasSubmittedOnce = false; // Flag adicional para controlar envios únicos
						
						const form = document.getElementById("hubspotFormVestibularCustom");
						if (!form) return; // Sai se o formulário não existe
						
						// Remove event listeners existentes (se houver)
						const newForm = form.cloneNode(true);
						form.parentNode.replaceChild(newForm, form);
						
						newForm.addEventListener("submit", async function(e) {
							e.preventDefault();
							e.stopPropagation(); // Impede propagação do evento
							
							// Dupla verificação contra múltiplos envios
							if (isSubmittingVestibular || hasSubmittedOnce) {
								return false;
							}
							
							// Validar telefone antes de enviar
							const telefoneInput = document.getElementById("phone-vestibular");
							if (!validarTelefone(telefoneInput.value)) {
								document.getElementById("phone-vestibular-error").style.display = 'block';
								telefoneInput.style.borderColor = 'red';
								telefoneInput.focus();
								return false;
							}
							
							// Validar checkbox LGPD antes de enviar
							const lgpdCheckbox = document.getElementById("lgpd-consent-vestibular");
							const lgpdContainer = document.getElementById("lgpd-consent-container");
							if (!lgpdCheckbox.checked) {
								lgpdContainer.classList.add('error');
								alert('Por favor, aceite os termos de uso dos dados pessoais (LGPD) para continuar.');
								lgpdCheckbox.focus();
								
								// Remove erro visual após 3 segundos
								setTimeout(() => {
									lgpdContainer.classList.remove('error');
								}, 3000);
								
								return false;
							}
							
							// Remove erro visual se checkbox estiver marcado
							lgpdContainer.classList.remove('error');
							
							// Marcar como enviando IMEDIATAMENTE
							isSubmittingVestibular = true;
							hasSubmittedOnce = true;
							
							const submitButton = this.querySelector('button[type="submit"]');
							const originalText = submitButton.textContent;
							submitButton.disabled = true;
							submitButton.textContent = 'Enviando...';

							const formData = {
								fields: [
									{ name: "firstname", value: document.getElementById("firstname-vestibular").value },
									{ name: "lastname", value: document.getElementById("lastname-vestibular").value },
									{ name: "email", value: document.getElementById("email-vestibular").value },
									{ name: "mobilephone", value: document.getElementById("phone-vestibular").value.replace(/\D/g, '') },
									{ name: "id_da_oferta", value: document.getElementById("idCurso").textContent || document.getElementById("offer-id-vestibular").value },
									{ name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
									{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-vestibular").value },

									// UTM fields (pega da query string, vazio se não existir) Pedro
									{ name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
									{ name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
									{ name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
									{ name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
									{ name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
									{ name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
									{ name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
									{ name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
									{ name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
									{ name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
								],
								context: {
									pageUri: window.location.href,
									pageName: document.title
								}
							};

							try {
								const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
									method: "POST",
									headers: {
										"Content-Type": "application/json",
										"Accept": "application/json"
									},
									body: JSON.stringify(formData)
								});
								
								console.log('Dados enviados para o Hubspot:', formData);
								
								const responseData = await response.json();
								
								if (response.ok) {
									// Preparar dados extras do formulário vestibular para sendAPI_interna.php
									const firstnameVestibular = document.getElementById("firstname-vestibular").value;
									const lastnameVestibular = document.getElementById("lastname-vestibular").value;
									const emailVestibular = document.getElementById("email-vestibular").value;
									const phoneVestibular = document.getElementById("phone-vestibular").value;
									
									// Armazenar dados extras em variáveis globais para serem usados na sendAPI_interna.php
									window.vestibularExtraData = {
										nome: (firstnameVestibular + ' ' + lastnameVestibular).trim(),
										email: emailVestibular,
										telefone: phoneVestibular.replace(/\D/g, '') // Remove formatação
									};
									
									// Após sucesso no HubSpot, automaticamente clicar no #btnComprar
									const btnComprar = document.getElementById('btnComprar');
									if (btnComprar) {
										btnComprar.click();
									}
									
								} else {
									// Reset em caso de erro para permitir nova tentativa
									hasSubmittedOnce = false;
								}

							} catch (error) {
								// Reset em caso de erro para permitir nova tentativa
								hasSubmittedOnce = false;
							} finally {
								// Resetar estado do botão
								submitButton.disabled = false;
								submitButton.textContent = originalText;
								isSubmittingVestibular = false;
							}
						}, { once: true }); // Adiciona o evento apenas uma vez
					});
					</script>

					<!-- Botão voltar -->

				</div>
				<!-- FINAL SEGUNDA PARTE FORMULARIO -->

				<!-- INICIO TERCEIRA PARTE FORM -->
				<div class="wrapSides sidesTree" id="sidesTree">
					<div class="left">
						<h3>Modalidade:</h3>
                       <span id="modalidadeEnemBox">xxxx</span>

					   <h3>Unidade:</h3>
						<span id="unidadeEnemBox">xxxx</span>
					</div>
					
					<div class="right">
						<h3>Duração:</h3>
						<span id="duracaoEnemBox">xxxx</span>

						<?php if (strpos($_SERVER['REQUEST_URI'], '-digital') === false) : ?>
							<h3>Turno:</h3>
							<span id="turnoEnemBox">xxxx</span>
						<?php endif; ?>
					</div>
					
					<br><br>

					<!-- <div class="innerCidade" style="display:none;">
						<h3>Cidade:</h3>
						<span id="cidadeEnemBox">xxxx</span>
					</div> -->

					
					
					<!-- <div class="innerUnidade">
						<h3>Unidade:</h3>
						<span id="unidadeEnemBox">xxxx</span>
					</div>
					<br> -->

					<!-- <div class="innerTurno">
						<h3>Turno:</h3>
						<span id="turnoEnemBox">xxxx</span>
					</div> -->



					

						<style>
						/* Estilos do botão */
						.btn-iniciar-matricula{display:inline-block;padding:12px 36px;border-radius:6px;border:2px solid #f7931e;background:transparent;color:#f7931e;font-weight:700;letter-spacing:.6px;text-transform:uppercase;cursor:pointer;font-size:14px;text-decoration:none;box-sizing:border-box;margin-top:30px;width:100%;text-align:center}
						.box .innerBox .btn-iniciar-matricula{position:relative;left:50%;transform:translateX(-50%);display:inline-block}
						.btn-iniciar-matricula:hover{background:#f7931e;color:#fff;transition:background .18s ease,color .18s ease}

						/* Controle de visibilidade das seções */
						.sidesOne {
							display: block;
						}

						.sidesTwo {
							display: none;
						}

						.sidesOne.hidden {
							display: none;
						}

						.sidesTwo.visible {
							display: block;
						}
						.apenasRespostaCalculo {
							display: none;
						}
						</style>


						<p style="font-size:10px;text-align:center">*O benefício está condicionado à comprovação dos documentos obrigatórios para validar a elegibilidade.</p>
						<button
							type="button"
							class="btnComprar apenasEnem apenasSegunda apenasTransferencia"
							style="flex: 1 1 0%; padding: 12px 16px; border-radius: 6px; border: 2px solid rgb(247, 147, 30); background: rgb(247, 147, 30); color: #fff; font-weight: 700; text-transform: uppercase; cursor: pointer; font-size: 12px; display: block;"
							aria-label="Enviar"
							onclick="document.getElementById('btnComprar')?.click();"
						>
							MATRICULE-SE JÁ
						</button>

				</div>
				<!-- FINAL TERCEIRA PARTE FORM -->

				
			</div>


		</section>

		<?php 
			} elseif ($investimento['parcelas'] == 12) {
				$valorSemDesconto = ceil($investimento['valor'] * 2);
		?>

		<?php 
	
		} 
	}
		?>
	<!-- Dados já puxados da API -->
	
</main><!-- #main -->
</div><!-- #primary -->
</div><!-- .wrap -->


<div class="clear">

<div class="wrap">
	<div id="primary" class="content-area">
		<main id="main" class="site-main">
		<section class="aprender">
				<div class="center">
					<h2 class="vaiAprender comBarra"><?php echo get_post_meta(get_the_ID(), 'titulo_sobre', true); ?></h2>
					<p class="textoAprender">
						<?php echo get_post_meta(get_the_ID(), 'conteudo_sobre', true); ?>
					</p>

					<div class="wrapParaAll">
						<h2 class="paraVc comBarra"><?php echo get_post_meta(get_the_ID(), 'titulo_para', true); ?></h2>
						<div class="wrapBlocksPara">
							<div class="blockPara">
								<ul>
									<?php
									if (have_rows('conteudo_para')) {
										while (have_rows('conteudo_para')) {
											the_row();
											$point_para = get_sub_field('point_para');
											echo '<li>' . esc_html($point_para) . '</li>';
										}
									}
									?>
								</ul>
							</div>
						</div>
					</div>


				</div>
			</section>
			</main><!-- #main -->
			</div><!-- #primary -->
			</div><!-- .wrap -->

	<div class="clear"></div>

	<?php include 'nossa-infraestrutura.php' ?>

<div class="clear"></div>

<div class="">
	<div class="wrap">
	<div id="" class="content-area">
		<main id="main" class="site-main">
			<section class="cursar">
				<div class="center">
				<h2 class="vaiCursar comBarra">Quais conteúdos você vai cursar</h2>

				<!-- loop de modulos -->
				<?php
				// Copia os módulos para um novo array para ordenação
				$modulos = $data['estrutura']['grupos'];

				// Se for -digital, ordena pelo número extraído do 'descricao'
                // Verifica se há conteúdo útil nos módulos (descrição ou disciplinas)
                $hasContent = false;
                if (!empty($modulos) && is_array($modulos)) {
                    foreach ($modulos as $m) {
                        $descricaoOk = !empty($m['descricao']) && trim($m['descricao']) !== '';
                        $disciplinasOk = !empty($m['disciplinas']) && is_array($m['disciplinas']) && count(array_filter($m['disciplinas'], function($d){
                            return !empty($d['disciplina']) && trim($d['disciplina']) !== '';
                        })) > 0;
                        if ($descricaoOk || $disciplinasOk) {
                            $hasContent = true;
                            break;
                        }
                    }
                }

                // Se não tiver conteúdo, esconde o container .cursar.parent.parent.parent no front-end e evita o loop
                if (!$hasContent) {
                    echo '<script>document.addEventListener("DOMContentLoaded",function(){var c=document.querySelector(".cursar"); if(c && c.parentElement && c.parentElement.parentElement && c.parentElement.parentElement.parentElement){ c.parentElement.parentElement.parentElement.style.display="none"; }});</script>';
                    $modulos = []; // garante que o foreach não execute
                } else {
                    // Se for -digital, ordena pelo número extraído do 'descricao'
                    if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) {
                        usort($modulos, function($a, $b) {
                            preg_match('/\d+/', $a['descricao'], $ma);
                            preg_match('/\d+/', $b['descricao'], $mb);
                            $numA = isset($ma[0]) ? intval($ma[0]) : 0;
                            $numB = isset($mb[0]) ? intval($mb[0]) : 0;
                            return $numA - $numB;
                        });
                    }
                }

				foreach ($modulos as $modulo) {
				?>
					<div class="wrapModulo">
						<div class="ruleModulo"><?php echo $ruleModulo ?></div>
						<?php
						// Verifica se a URL contém '-digital'
						if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) {
							// Exibe o que chega direto pela API
							if (!empty($modulo['descricao'])) {
								echo '<p class="tagModulo">' . esc_html($modulo['descricao']) . '</p>';
							}
							// Não exibe .titleModulo para digital
						} else {
							// Estrutura padrão
							static $modulo_num = 1;
							echo '<p class="titleModulo"><b>Módulo:</b> ' . esc_html($modulo['descricao']) . '</p>';
						}
						?>
						<?php
							foreach ($modulo['disciplinas'] as $disciplina) {
						?>
							<p class="contentModulo"><?php echo esc_html($disciplina['disciplina']); ?></p>
						<?php
							}
						?>
					</div>
				<?php
				}
				?>
				<!-- loop de modulos -->

				</div>
			</section>
		</main><!-- #main -->
	</div><!-- #primary -->
	</div><!-- .wrap -->
</div>


<div class="clear"></div>

<?php include 'certificacoes.php' ?>



<div class="clear"></div>


<div class="wrap">
	<div id="" class="content-area">
		<main id="main" class="site-main">
			<section class="parcerias">
				<div class="center">


<div class="wrap-formas-ingresso">

			  	<h2 class="vaiParcerias comBarra">Formas de ingresso</h2>


					<div class="forma-ingresso enem">
						<div class="innerIcon"><?php echo $enemInterna; ?></div>
						<div class="innerFormas editalForma">
							<h3>ENEM</h3>
							<p>Quero usar a minha nota do ENEM para fazer a matrícula</p>
                            <p class="obsEdital">*Não é possível solicitar aproveitamento de estudos para dispensa nesta forma de ingresso. <a href="https://cursos.unisuam.edu.br/wp-content/uploads/2025/11/EDITAL-DE-PROCESSO-SELETIVO-2026_1.pdf" target="_blank" rel="noopener" style="color:#0073aa;text-decoration:underline;">Consulte edital</a></p>
						</div>
					</div>



					<div class="forma-ingresso vestibular">
						<div class="innerIcon"><?php echo $vestInterna; ?></div>
						<div class="innerFormas editalForma">
							<h3>VESTIBULAR</h3>
							<p>Quero fazer a prova do vestibular UNISUAM</p>
                            <p class="obsEdital">*Não é possível solicitar aproveitamento de estudos para dispensa nesta forma de ingresso. <a href="https://cursos.unisuam.edu.br/wp-content/uploads/2025/11/EDITAL-DE-PROCESSO-SELETIVO-2026_1.pdf" target="_blank" rel="noopener" style="color:#0073aa;text-decoration:underline;">Consulte edital</a></p>
						</div>
					</div>
                    <style>
                        .forma-ingresso {
                            height: 130px !important;
                        }
                        .obsEdital {
                            font-size: 10px !important;
                            color: #555 !important;
                            margin-top: -12px !important;
                            line-height: 10px !important;
                        }
                        .editalForma {
                            height: 130px !important;
                        }
                    </style>


                	<div class="forma-ingresso segunda-graduacao" style="padding-top:20px">
						<div class="innerIcon"><?php echo $segundaInterna; ?></div>
			  			<div class="innerFormas">
							<h3>SEGUNDA GRADUAÇÃO</h3>
							<p>Quero usar o meu diploma em outra Graduação para fazer a matrícula.</p>
						</div>
					</div>



                  	<div class="forma-ingresso transferencia" style="padding-top:20px">
						<div class="innerIcon"><?php echo $transferenciaInterna; ?></div>
						<div class="innerFormas">
							<h3>TRANSFERÊNCIA</h3>
							<p>Quero usar o meu diploma em outra Graduação para fazer a matrícula.</p>
						</div>
               		</div>

                
              
					</div>
				
				</div>
			</section>
		</main><!-- #main -->
	</div><!-- #primary -->
</div><!-- .wrap -->
	
	
	<div class="clear"></div>
	
	<?php include 'coordenacao-graduacao.php' ?>

	<div class="clear"></div>

	<?php include 'quemFazRecomenda.php' ?>

	<div class="clear"></div>

	<?php include 'metodologia.php' ?>

	<div class="clear"></div>

	<?php include 'porqueFazer.php' ?>

    <div class="clear"></div>

	<?php include 'boraFazer.php' ?>

    <div class="clear"></div>

	<?php include 'bolsasEFinanciamento.php' ?>

    <div class="clear"></div>

	<?php include 'parceiros.php' ?>

</div>


<!-- Swiper JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
	var swiper = new Swiper(".parceiros", {
		slidesPerView: 1,
		spaceBetween: 30,
		loop: true,
		breakpoints: {
			460: {
				slidesPerView: 2,
				spaceBetween: 30
			},
			// when window width is >= 640px
			640: {
				slidesPerView: 4,
				spaceBetween: 40
			}
		},
		autoplay: {
			delay: 2500,
			disableOnInteraction: false,
		},
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		navigation: {
			nextEl: ".btnNext",
			prevEl: ".btnPrev",
		},
	});
</script>
<style>
	.blockPara {
	    text-align: left;
	    left: 5%;
	    position: relative;
	    right: 5%;
	}
	.innerIcon {
		position: relative;
		display: inline-block;
		width: 20%;
		vertical-align: middle;
	}
	.innerIcon img {
		position: relative;
		width: 100%;
		float: left;
	}	
	.innerFormas {
		position: relative;
		display: inline-block;
		width: 75%;
		vertical-align: middle;
	}
	.forma-ingresso p {
		width: 100%;
	}


	.swiper {
      width: 100%;
      height: 100%;
	  padding-bottom: 60px;
    }
	.btnNext, .btnPrev {
		position: absolute;
		display: inline-block;
		margin: 0 auto;
		text-align: center;
		width: 100%;
		cursor: pointer;
		bottom: 5px;
		z-index: 99999;
		color: #EF7D00;
	}
	.btnPrev {
		left: -20%
	}
	.btnNext {
		right: -20%
	}
	:root {
		--swiper-theme-color: #EF7D00;
	}
    .swiper-slide {
      text-align: center;
      font-size: 18px;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .swiper-slide img {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
	.barra-rosa:before {
		background-color: #E5457A !important;
	}
	.barra-roxa:before {
		background-color: #7D378D !important;
	}
</style>


<!-- diferencas do Digital -->
<script>
	window.addEventListener('load', function() {
		var modalidadeSlug = "<?php echo esc_js($page_modalidade_slug); ?>";
		var primaryColor = "<?php echo esc_js($page_primary_color); ?>";
		$("#innerMod").css("color", primaryColor);
		$(".box.azul").css("border-top", "8px solid " + primaryColor);
		$(".wrapSides h3").css("color", primaryColor);
		$(".wrapDocentes .left").css("color", primaryColor);
		if(modalidadeSlug === 'digital') {
			$(".comBarra").addClass("barra-rosa");
			$(".certificacoes-intermediarias").remove();
		} else if(modalidadeSlug === 'semipresencial') {
			$(".comBarra").addClass("barra-roxa");
		}
	});
</script>



<script>
// Variáveis globais para armazenar valores calculados
var valoresCalculadosEnem = {};
var valoresCalculadosSegunda = {};
var valoresCalculadosTransf = {};

document.addEventListener('DOMContentLoaded', function() {
  // Gera o array cidadesUnidades no PHP
  var cidadesUnidades = <?php
    $cidadesUnidades = [];
    foreach ($data['investimentos'] as $item) {
      if (!empty($item['cidade']) && !empty($item['unidade'])) {
        $cidadesUnidades[$item['cidade']][] = $item['unidade'];
      }
    }
    // Remove duplicados
    foreach ($cidadesUnidades as $cidade => $unidades) {
      $cidadesUnidades[$cidade] = array_values(array_unique($unidades));
    }
    echo json_encode($cidadesUnidades);
  ?>;

  var cidadeSelect = document.getElementById('cidade');
  var unidadeSelect = document.getElementById('unidade');

  if (cidadeSelect && unidadeSelect) {
    cidadeSelect.addEventListener('change', function() {
      var cidadeSelecionada = this.value;
      unidadeSelect.innerHTML = '<option value="">Escolha a sua unidade</option>';
      if (cidadesUnidades[cidadeSelecionada]) {
        cidadesUnidades[cidadeSelecionada].forEach(function(unidade) {
          var opt = document.createElement('option');
          opt.value = unidade;
          opt.textContent = unidade;
          unidadeSelect.appendChild(opt);
        });
      }
    });
  }
});
</script>

<script>
// Funções de cálculo para os modais
document.addEventListener('DOMContentLoaded', function() {
    // Função de cálculo do ENEM
    document.getElementById('btnCalcule').addEventListener('click', function() {
        const media = parseFloat(document.getElementById('media').value);
        const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
        
        let localizacao = '';
        let segundoParametro = '';
        
        if (isDigital) {
            localizacao = document.getElementById('cidadeEnem').value;
            segundoParametro = document.getElementById('unidadeEnem').value;
        } else {
            localizacao = document.getElementById('unidadeEnem').value;
            segundoParametro = document.getElementById('horarioEnem').value;
        }
        
        if (!media || media <= 0 || media > 1000) {
            alert('Por favor, insira uma nota válida do ENEM (entre 1 e 1000).');
            return;
        }
        
        if (!localizacao || !segundoParametro) {
            if (isDigital) {
                alert('Por favor, selecione a cidade e a unidade.');
            } else {
                alert('Por favor, selecione a unidade e o turno.');
            }
            return;
        }
        
        // Lógica de cálculo do desconto baseado na nota do ENEM
        let percentual = 0;
        if (media >= 800) percentual = 70;
        else if (media >= 700) percentual = 40;
        else if (media >= 600) percentual = 20;
        else if (media >= 400) percentual = 10;
        
        // Pega o valor base do elemento #valorCDesconto
        const valorCDescontoElement = document.getElementById('valorCDesconto');
        if (!valorCDescontoElement) {
            alert('Erro: valor de referência não encontrado.');
            return;
        }
        
        const valorBase = parseFloat(valorCDescontoElement.textContent.replace(/\./g, '').replace(',', '.'));
        const valorComDesconto = valorBase * (100 - percentual) / 100
        
        // Armazena os valores calculados
        valoresCalculadosEnem = {
            percentual: percentual,
            valorBase: valorBase,
            valorComDesconto: valorComDesconto,
            valorComDescontoFormatado: Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})
        };
        
        // Atualiza os elementos do resultado imediatamente
        // Define o percentual para exibição conforme as regras do ENEM
        let percentualExibicao = percentual;
        if (percentual === 70) percentualExibicao = 85;
        else if (percentual === 40) percentualExibicao = 70;
        else if (percentual === 20) percentualExibicao = 60;
        else if (percentual === 10) percentualExibicao = 55;
        
        document.getElementById('percentual').textContent = percentualExibicao;
        document.getElementById('valorSDescontoEnem').textContent = Math.ceil(valorBase).toLocaleString('pt-BR');
        document.getElementById('valorCDescontoEnem').textContent = Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
        
        // Atualizar valorSDesconto para ser o dobro do valorSaga
        const valorSaga = document.getElementById('valorSaga');
        const valorSDesconto = document.getElementById('valorSDesconto');
        if (valorSaga && valorSDesconto) {
            const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
            const valorSagaNumero = parseFloat(valorSagaText);
            const valorSDescontoNumero = valorSagaNumero * 2;
            valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        // Aplica a classe active nos elementos de resultado
        const resultadoCalcule = document.querySelector('.resultadoCalcule');
        const wrapCalcule = document.querySelector('.wrapCalcule');
        if (resultadoCalcule) resultadoCalcule.classList.add('active');
        if (wrapCalcule) wrapCalcule.classList.add('active');
        
        // Atualiza todos os elementos valorCDesconto da página principal
        const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
        todosValorCDesconto.forEach((elemento) => {
            elemento.textContent = valoresCalculadosEnem.valorComDescontoFormatado;
        });
        
        // Esconde a calculadora e mostra o formulário HubSpot
        document.getElementById('modalCalculatorEnem').style.display = 'none';
        document.getElementById('hubspotFormEnem').style.display = 'block';
        
        // Define qual modal está ativo para o sistema de detecção POST
        if (window.hubspotPostDetector) {
            hubspotPostDetector.currentModal = 'enem';
        }
    });
    
    // Função de cálculo da Segunda Graduação
    document.getElementById('btnCalculeT').addEventListener('click', function() {
        const mediaT = parseFloat(document.getElementById('mediaT').value);
        const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
        
        let localizacao = '';
        let segundoParametro = '';
        
        if (isDigital) {
            localizacao = document.getElementById('cidadeSegunda').value;
            segundoParametro = document.getElementById('unidadeSegunda').value;
        } else {
            localizacao = document.getElementById('unidadeSegunda').value;
            segundoParametro = document.getElementById('horarioSegunda').value;
        }
        
        if (!mediaT || mediaT <= 0 || mediaT > 10) {
            alert('Por favor, insira um CR válido entre 0.1 e 10.0.');
            return;
        }
        
        if (!localizacao || !segundoParametro) {
            if (isDigital) {
                alert('Por favor, selecione a cidade e a unidade.');
            } else {
                alert('Por favor, selecione a unidade e o turno.');
            }
            return;
        }
        
        // Lógica de cálculo do desconto baseado no CR
        let percentualT = 0;
        if (mediaT >= 9.1) percentualT = 30;
        else if (mediaT >= 7.1) percentualT = 20;
        else if (mediaT <= 7.0) percentualT = 10;
    
        
        // Pega o valor base do elemento #valorCDesconto
        const valorCDescontoElement = document.getElementById('valorCDesconto');
        if (!valorCDescontoElement) {
            alert('Erro: valor de referência não encontrado.');
            return;
        }
        
        const valorBase = parseFloat(valorCDescontoElement.textContent.replace(/\./g, '').replace(',', '.'));
        const valorComDesconto = valorBase * (100 - percentualT) / 100;
        
        // Armazena os valores calculados
        valoresCalculadosSegunda = {
            percentual: percentualT,
            valorBase: valorBase,
            valorComDesconto: valorComDesconto,
            valorComDescontoFormatado: Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})
        };
        
        
        // Atualiza os elementos do resultado imediatamente
        // Define o percentual para exibição conforme as regras da Segunda Graduação
        let percentualExibicao = percentualT;
        if (percentualT === 30) percentualExibicao = 65;
        else if (percentualT === 20) percentualExibicao = 60;
        else if (percentualT === 10) percentualExibicao = 55;
        
        document.getElementById('percentualT').textContent = percentualExibicao;
        document.getElementById('valorSDescontoT').textContent = Math.ceil(valorBase).toLocaleString('pt-BR');
        document.getElementById('valorCDescontoT').textContent = Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
        
        // Atualizar valorSDesconto para ser o dobro do valorSaga
        const valorSaga = document.getElementById('valorSaga');
        const valorSDesconto = document.getElementById('valorSDesconto');
        if (valorSaga && valorSDesconto) {
            const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
            const valorSagaNumero = parseFloat(valorSagaText);
            const valorSDescontoNumero = valorSagaNumero * 2;
            valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        // Aplica a classe active nos elementos de resultado
        const resultadoCalculeT = document.querySelector('.resultadoCalculeT');
        const wrapCalculeT = document.querySelector('.wrapCalculeT');
        if (resultadoCalculeT) resultadoCalculeT.classList.add('active');
        if (wrapCalculeT) wrapCalculeT.classList.add('active');
        
        // Atualiza todos os elementos valorCDesconto da página principal
        const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
        todosValorCDesconto.forEach((elemento) => {
            elemento.textContent = valoresCalculadosSegunda.valorComDescontoFormatado;
        });
        
        // Esconde a calculadora e mostra o formulário HubSpot
        document.getElementById('modalCalculatorSegunda').style.display = 'none';
        document.getElementById('hubspotFormSegunda').style.display = 'block';
        
        // Define qual modal está ativo para o sistema de detecção POST
        if (window.hubspotPostDetector) {
            hubspotPostDetector.currentModal = 'segunda';
        }
    });
    
    // Função para o modal de Transferência (igual ao Segunda Graduação)
    document.getElementById('btnCalculeTransf').addEventListener('click', function() {
        const mediaTR = parseFloat(document.getElementById('mediaTR').value);
        const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
        
        let localizacao = '';
        let segundoParametro = '';
        
        if (isDigital) {
            localizacao = document.getElementById('cidadeTransf').value;
            segundoParametro = document.getElementById('unidadeTransf').value;
        } else {
            localizacao = document.getElementById('unidadeTransf').value;
            segundoParametro = document.getElementById('horarioTransf').value;
        }
        
        if (!mediaTR || mediaTR <= 0 || mediaTR > 10) {
            alert('Por favor, insira um CR válido entre 0.1 e 10.0.');
            return;
        }
        
        if (!localizacao || !segundoParametro) {
            if (isDigital) {
                alert('Por favor, selecione a cidade e a unidade.');
            } else {
                alert('Por favor, selecione a unidade e o turno.');
            }
            return;
        }
        
        // Lógica de cálculo do desconto baseado no CR (igual ao Segunda Graduação)
         let percentualT = 0;
        if (mediaTR >= 9.1) percentualT = 30;
        else if (mediaTR >= 7.1) percentualT = 20;
        else if (mediaTR <= 7.0) percentualT = 10;
        
        // Pega o valor base do elemento #valorCDesconto
        const valorCDescontoElement = document.getElementById('valorCDesconto');
        if (!valorCDescontoElement) {
            alert('Erro: valor de referência não encontrado.');
            return;
        }
        
        const valorBase = parseFloat(valorCDescontoElement.textContent.replace(/\./g, '').replace(',', '.'));
        const valorComDesconto = valorBase * (100 - percentualT) / 100;
        
        // Armazena os valores calculados
        valoresCalculadosTransf = {
            percentual: percentualT,
            valorBase: valorBase,
            valorComDesconto: valorComDesconto,
            valorComDescontoFormatado: Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})
        };
        
        // Atualiza os elementos do resultado imediatamente
        // Define o percentual para exibição conforme as regras da Transferência
        let percentualExibicao = percentualT;
        if (percentualT === 30) percentualExibicao = 65;
        else if (percentualT === 20) percentualExibicao = 60;
        else if (percentualT === 10) percentualExibicao = 55;
        
        document.getElementById('percentualTR').textContent = percentualExibicao;
        document.getElementById('valorSDescontoTR').textContent = Math.ceil(valorBase).toLocaleString('pt-BR');
        document.getElementById('valorCDescontoTR').textContent = Math.ceil(valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
        
        // Atualizar valorSDesconto para ser o dobro do valorSaga
        const valorSaga = document.getElementById('valorSaga');
        const valorSDesconto = document.getElementById('valorSDesconto');
        if (valorSaga && valorSDesconto) {
            const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
            const valorSagaNumero = parseFloat(valorSagaText);
            const valorSDescontoNumero = valorSagaNumero * 2;
            valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        // Aplica a classe active nos elementos de resultado
        const resultadoCalculeTransf = document.querySelector('.resultadoCalculeT');
        const wrapCalculeTransf = document.querySelector('.wrapCalculeT');
        if (resultadoCalculeTransf) resultadoCalculeTransf.classList.add('active');
        if (wrapCalculeTransf) wrapCalculeTransf.classList.add('active');
        
        // Atualiza todos os elementos valorCDesconto da página principal
        const todosValorCDesconto = document.querySelectorAll('#valorCDesconto');
        todosValorCDesconto.forEach((elemento) => {
            elemento.textContent = valoresCalculadosTransf.valorComDescontoFormatado;
        });
        
        // Esconde a calculadora e mostra o formulário HubSpot
        document.getElementById('modalCalculatorTransf').style.display = 'none';
        document.getElementById('hubspotFormTransf').style.display = 'block';
        
        // Define qual modal está ativo para o sistema de detecção POST
        if (window.hubspotPostDetector) {
            hubspotPostDetector.currentModal = 'transferencia';
        }
    });
    
	// Event listeners para os botões "MATRICULE-SE JÁ!" dos modais
	let hubspotBtnComprarInFlight = null;

	function coletarDadosContatoBtnComprar() {
		const offerFallback = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
		const getInputValue = (id) => {
			const element = document.getElementById(id);
			if (!element) {
				return '';
			}
			return typeof element.value === 'string' ? element.value : '';
		};
		const resolveValue = (source) => {
			try {
				if (typeof source === 'function') {
					return source() || '';
				}
			} catch (err) {
				return '';
			}
			return source || '';
		};
		const formConfigs = [
			{
				firstname: 'firstname-vestibular',
				lastname: 'lastname-vestibular',
				email: 'email-vestibular',
				phone: 'phone-vestibular',
				offerId: () => getInputValue('offer-id-vestibular') || offerFallback,
				nota: () => getInputValue('nota-score-vestibular') || getInputValue('nota-score'),
				forma: () => getInputValue('graduacao-forma-ingresso-vestibular') || 'VESTIBULAR'
			},
			{
				firstname: 'firstname-enem',
				lastname: 'lastname-enem',
				email: 'email-enem',
				phone: 'phone-enem',
				offerId: () => getInputValue('offer-id') || offerFallback,
				nota: () => getInputValue('nota-score'),
				forma: () => getInputValue('graduacao-forma-ingresso-enem') || 'ENEM'
			},
			{
				firstname: 'firstname-segunda',
				lastname: 'lastname-segunda',
				email: 'email-segunda',
				phone: 'phone-segunda',
				offerId: () => getInputValue('offer-id') || offerFallback,
				nota: () => getInputValue('nota-score'),
				forma: () => getInputValue('graduacao-forma-ingresso-segunda') || 'SEGUNDA GRADUAÇÃO'
			},
			{
				firstname: 'firstname-transf',
				lastname: 'lastname-transf',
				email: 'email-transf',
				phone: 'phone-transf',
				offerId: () => getInputValue('offer-i') || getInputValue('offer-id') || offerFallback,
				nota: () => getInputValue('nota-score'),
				forma: () => getInputValue('graduacao-forma-ingresso-transf') || 'TRANSFERÊNCIA'
			}
		];

		for (const config of formConfigs) {
			const firstEl = document.getElementById(config.firstname);
			const lastEl = document.getElementById(config.lastname);
			const emailEl = document.getElementById(config.email);
			const phoneEl = document.getElementById(config.phone);
			if (!firstEl || !lastEl || !emailEl || !phoneEl) {
				continue;
			}

			const firstname = firstEl.value.trim();
			const lastname = lastEl.value.trim();
			const email = emailEl.value.trim();
			const phone = phoneEl.value.trim();
			if (!firstname || !lastname || !email || !phone) {
				continue;
			}

			return {
				firstname,
				lastname,
				email,
				phone,
				oferta: resolveValue(config.offerId) || offerFallback,
				nota: resolveValue(config.nota),
				formaIngresso: resolveValue(config.forma)
			};
		}

		return null;
	}

	function obterDadosContatoSaga() {
		if (window.vestibularExtraData) {
			const dados = Object.assign({}, window.vestibularExtraData);
			delete window.vestibularExtraData;
			return dados;
		}

		const contato = coletarDadosContatoBtnComprar();
		if (!contato) {
			return null;
		}

		const nome = `${contato.firstname || ''} ${contato.lastname || ''}`.trim();
		const email = (contato.email || '').trim();
		const telefone = (contato.phone || '').replace(/\D/g, '');
		const forma = contato.formaIngresso || '';

		if (!nome && !email && !telefone) {
			return null;
		}

		return { nome, email, telefone, forma };
	}

	let sagaRequestInFlight = null;

	function enviarDadosParaSaga(requestData) {
		if (!requestData) {
			return Promise.reject(new Error('Payload inválido para o SAGA.'));
		}

		if (sagaRequestInFlight) {
			return sagaRequestInFlight;
		}

		sagaRequestInFlight = fetch('https://cursos.unisuam.edu.br/wp-content/themes/twentyseventeen/sendAPI_interna.php', {   
			method: "POST",
			headers: {
				"Content-Type": "application/json"
			},
			body: JSON.stringify(requestData)
		})
		.then((response) => {
			if (!response.ok) {
				throw new Error('Falha no envio para o SAGA');
			}
			return response.json();
		})
		.finally(() => {
			sagaRequestInFlight = null;
		});

		return sagaRequestInFlight;
	}

	function gerarCamposUtm() {
		const utmKeys = [
			'utm_source',
			'utm_medium',
			'utm_campaign',
			'utm_content',
			'utm_term',
			'utm_id',
			'utm_source_platform',
			'utm_campaign_id',
			'utm_creative_format',
			'utm_marketing_tactic'
		];
		const params = new URLSearchParams(window.location.search || '');
		return utmKeys.map((key) => ({
			name: key,
			value: params.get(key) || ''
		}));
	}

	async function enviarHubspotBtnComprar() {
		if (window.btnComprarHubspotSent) {
			return;
		}
		if (hubspotBtnComprarInFlight) {
			return hubspotBtnComprarInFlight;
		}

		const contato = coletarDadosContatoBtnComprar();
		if (!contato) {
			return;
		}

		const phoneDigits = contato.phone.replace(/\D/g, '');
		const payload = {
			fields: [
				{ name: 'firstname', value: contato.firstname },
				{ name: 'lastname', value: contato.lastname },
				{ name: 'email', value: contato.email },
				{ name: 'mobilephone', value: phoneDigits },
				{ name: 'id_da_oferta', value: contato.oferta },
				{ name: 'nota_calculadora_fdi', value: contato.nota || '' },
				{ name: 'forma_de_ingresso', value: contato.formaIngresso || '' }
			].concat(gerarCamposUtm()),
			context: {
				pageUri: window.location.href,
				pageName: document.title
			}
		};

		hubspotBtnComprarInFlight = fetch('https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json'
			},
			body: JSON.stringify(payload)
		})
		.then(async (response) => {
			if (!response.ok) {
				const errorText = await response.text();
				throw new Error(errorText || 'HubSpot submission failed');
			}
			window.btnComprarHubspotSent = true;
			if (!window.vestibularExtraData) {
				window.vestibularExtraData = {
					nome: `${contato.firstname} ${contato.lastname}`.trim(),
					email: contato.email,
					telefone: phoneDigits
				};
			}
		})
		.catch((error) => {
			console.error('Falha ao enviar dados para o HubSpot via btnComprar:', error);
		})
		.finally(() => {
			hubspotBtnComprarInFlight = null;
		});

		return hubspotBtnComprarInFlight;
	}

	document.querySelectorAll('#btnComprar').forEach(function(btn) {
		btn.addEventListener('click', async function(e) {
			e.preventDefault();

			await enviarHubspotBtnComprar();
            
			const oferta = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
			const descricao_curso = [...new Set(Array.from(document.querySelectorAll('.entry-title'))
				.map(function(el) { return el.textContent.trim(); }))].join(' ');
            
			// Preparar dados base para sendAPI_interna.php
			const contatoSaga = obterDadosContatoSaga() || {};

			const requestData = {
				oferta: oferta,
				descricao_curso: descricao_curso,
				nome: contatoSaga.nome || '',
				email: contatoSaga.email || '',
				telefone: contatoSaga.telefone || '',
				forma_ingresso: contatoSaga.forma || contatoSaga.forma_ingresso || ''
			};

			enviarDadosParaSaga(requestData)
			.then(data => {
				if(data.data && data.data.redirect_url) {
					window.location.href = data.data.redirect_url;
					// console.log('Dados enviados para a inscrição:', requestData);
				}
			})
			.catch(error => {
				document.querySelectorAll('.selecioneError').forEach(el => el.remove());
				btn.insertAdjacentHTML('afterend', "<p class='selecioneError'>Selecione as opções acima.</p>");
			});
		});
	});

//    DISPARO DIRETO DOS MODALS AtÉ O SAGA 
	document.querySelectorAll('.btnComprar-modal').forEach(function(btn) {
		btn.addEventListener('click', async function(e) {
			e.preventDefault();
			await enviarHubspotBtnComprar();
            
            const oferta = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
            const descricao_curso = [...new Set(Array.from(document.querySelectorAll('.entry-title'))
                .map(function(el) { return el.textContent.trim(); }))].join(' ');
            
            // Preparar dados para sendAPI_interna.php
            const requestData = {
                oferta: oferta,
                descricao_curso: descricao_curso
            };

			const contatoSaga = obterDadosContatoSaga();
			if (contatoSaga) {
				if (contatoSaga.nome) requestData.nome = contatoSaga.nome;
				if (contatoSaga.email) requestData.email = contatoSaga.email;
				if (contatoSaga.telefone) requestData.telefone = contatoSaga.telefone;
				if (contatoSaga.forma) requestData.forma_ingresso = contatoSaga.forma;
			}
            
			// Enviar para API do SAGA
			enviarDadosParaSaga(requestData)
			.then(data => {
                if(data.data && data.data.redirect_url) {
                    window.location.href = data.data.redirect_url;
                } else {
                    // Se não houver URL de redirecionamento, mostrar erro
                    document.querySelectorAll('.selecioneError').forEach(el => el.remove());
                    btn.insertAdjacentHTML('afterend', "<p class='selecioneError'>Erro ao processar. Tente novamente.</p>");
                }
            })
            .catch(error => {
                document.querySelectorAll('.selecioneError').forEach(el => el.remove());
                btn.insertAdjacentHTML('afterend', "<p class='selecioneError'>Selecione as opções acima.</p>");
            });
        });
    });
});
</script>

<script>
 $(window).on('scroll', function() {
        const $box = $('#box');
        const $footer = $('#footer');

        const footerRect = $footer[0].getBoundingClientRect();
        const boxRect = $box[0].getBoundingClientRect();

        // Verifica se o box está tocando o footer
        if (footerRect.top <= boxRect.bottom) {
            $box.css('right', '-200%');
        } else {
            $box.css('right', '10%');
        }
    });
</script>

<script>
// Script global para forçar transição após envio do formulário HubSpot
document.addEventListener('DOMContentLoaded', function() {
    // Função para verificar e fazer a transição para a área de resultado
    function verificarEForcarTransicao() {
        // Verifica ENEM
        const hubspotEnem = document.getElementById('hubspotFormEnem');
        if (hubspotEnem && hubspotEnem.style.display !== 'none') {
            const textoEnem = hubspotEnem.textContent || hubspotEnem.innerText;
            if (textoEnem.includes('Formulário enviado') || textoEnem.includes('Obrigado') || textoEnem.includes('sucesso')) {
                setTimeout(function() {
                    hubspotEnem.style.display = 'none';
                    const resultadoEnem = document.getElementById('resultadoCalculoEnem');
                    if (resultadoEnem) {
                        resultadoEnem.style.display = 'block';
                        
                        // Aplica valores se existirem
                        if (typeof valoresCalculadosEnem !== 'undefined' && valoresCalculadosEnem.percentual !== undefined) {
                            document.getElementById('percentual').textContent = valoresCalculadosEnem.percentual;
                            document.getElementById('valorSDescontoEnem').textContent = Math.ceil(valoresCalculadosEnem.valorBase).toLocaleString('pt-BR');
                            document.getElementById('valorCDescontoEnem').textContent = Math.ceil(valoresCalculadosEnem.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                        }
                        
                        const elementos = resultadoEnem.querySelectorAll('.resultadoCalcule, .wrapCalcule');
                        elementos.forEach(el => {
                            el.style.display = 'block';
                            el.classList.add('active');
                        });
                    }
                }, 17000);
            }
        }
        
        // Verifica Segunda Graduação
        const hubspotSegunda = document.getElementById('hubspotFormSegunda');
        if (hubspotSegunda && hubspotSegunda.style.display !== 'none') {
            const textoSegunda = hubspotSegunda.textContent || hubspotSegunda.innerText;
            if (textoSegunda.includes('Formulário enviado') || textoSegunda.includes('Obrigado') || textoSegunda.includes('sucesso')) {
                setTimeout(function() {
                    hubspotSegunda.style.display = 'none';
                    const resultadoSegunda = document.getElementById('resultadoCalculoSegunda');
                    if (resultadoSegunda) {
                        resultadoSegunda.style.display = 'block';
                        
                        // Aplica valores se existirem
                        if (typeof valoresCalculadosSegunda !== 'undefined' && valoresCalculadosSegunda.percentual !== undefined) {
                            document.getElementById('percentualT').textContent = valoresCalculadosSegunda.percentual;
                            document.getElementById('valorSDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorBase).toLocaleString('pt-BR');
                            document.getElementById('valorCDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                        }
                        
                        const elementos = resultadoSegunda.querySelectorAll('.resultadoCalculeT, .wrapCalculeT');
                        elementos.forEach(el => {
                            el.style.display = 'block';
                            el.classList.add('active');
                        });
                    }
                }, 17000);
            }
        }
        
        // Verifica Transferência
        const hubspotTransf = document.getElementById('hubspotFormTransf');
        if (hubspotTransf && hubspotTransf.style.display !== 'none') {
            const textoTransf = hubspotTransf.textContent || hubspotTransf.innerText;
            if (textoTransf.includes('Formulário enviado') || textoTransf.includes('Obrigado') || textoTransf.includes('sucesso')) {
                setTimeout(function() {
                    hubspotTransf.style.display = 'none';
                    const resultadoTransf = document.getElementById('resultadoCalculoTransf');
                    if (resultadoTransf) {
                        resultadoTransf.style.display = 'block';
                        
                        // Aplica valores se existirem
                        if (typeof valoresCalculadosTransf !== 'undefined' && valoresCalculadosTransf.percentual !== undefined) {
                            document.getElementById('percentualTR').textContent = valoresCalculadosTransf.percentual;
                            document.getElementById('valorSDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorBase).toLocaleString('pt-BR');
                            document.getElementById('valorCDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                        }
                        
                        const elementos = resultadoTransf.querySelectorAll('.resultadoCalculeT, .wrapCalculeT');
                        elementos.forEach(el => {
                            el.style.display = 'block';
                            el.classList.add('active');
                        });
                    }
                }, 17000);
            }
        }
    }
    
    // Verifica a cada 2 segundos se algum formulário foi enviado
    setInterval(verificarEForcarTransicao, 2000);
    
    // Também verifica imediatamente após carregar
    setTimeout(verificarEForcarTransicao, 1000);
});
</script>

<script>
// Script para esconder elementos com classe "esconde169" se for digital (valor = 169) ou odontologia
document.addEventListener('DOMContentLoaded', function() {
    // Verifica se é página digital pela URL
    const isDigital = window.location.href.includes('-digital');
    
    // Verifica se é página de odontologia pela URL
    const isOdontologia = window.location.href.includes('odontologia');
    
    // Pega o valor do curso do elemento #valorCDesconto
    const valorCDescontoElement = document.getElementById('valorCDesconto');
    let valorCurso = 0;
    
    if (valorCDescontoElement) {
        // Remove formatação e converte para número
        const valorTexto = valorCDescontoElement.textContent.replace(/\./g, '').replace(',', '.');
        valorCurso = parseFloat(valorTexto);
    }
    
    // Se for odontologia OU (digital E valor = 169), esconde elementos com classe "esconde169"
    if (isOdontologia || (isDigital && valorCurso === 169)) {
        const elementosEsconde169 = document.querySelectorAll('.esconde169');
        elementosEsconde169.forEach(function(elemento) {
            elemento.style.display = 'none';
        });
        
        // Também esconde elementos com atributo div="esconde169"
        const elementosDivEsconde169 = document.querySelectorAll('[div="esconde169"]');
        elementosDivEsconde169.forEach(function(elemento) {
            elemento.style.display = 'none';
        });
        
    }
    
    // Garantir que valorSDesconto seja sempre o dobro do valorSaga ao carregar a página
    function atualizarValorSDescontoInicial() {
        const valorSaga = document.getElementById('valorSaga');
        const valorSDesconto = document.getElementById('valorSDesconto');
        if (valorSaga && valorSDesconto) {
            const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
            const valorSagaNumero = parseFloat(valorSagaText);
            const valorSDescontoNumero = valorSagaNumero * 2;
            valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    }
    
    // Executa a função imediatamente após carregar
    atualizarValorSDescontoInicial();
    
    // Ativar modalidade automaticamente baseada nos parâmetros da URL
    function ativarModalidadePorURL() {
        const url = window.location.href;
        const urlParams = new URLSearchParams(window.location.search);
        
        let botaoParaClicar = null;
        
        // Verificar se contém os termos na URL
        if (url.includes('?enem') || url.includes('&enem') || urlParams.has('enem')) {
            botaoParaClicar = document.querySelector('.btnModalidade.btnEnem');
        } else if (url.includes('?segunda_graduacao') || url.includes('&segunda_graduacao') || urlParams.has('segunda_graduacao')) {
            botaoParaClicar = document.querySelector('.btnModalidade.btnSegundaGrad');
        } else if (url.includes('?transferencia') || url.includes('&transferencia') || urlParams.has('transferencia')) {
            botaoParaClicar = document.querySelector('.btnModalidade.btnTransferencia');
        }
        
        if (botaoParaClicar) {
            // Simular clique no botão da modalidade
            botaoParaClicar.click();
        }
    }
    
    // Executar após um pequeno delay para garantir que todos os elementos estejam carregados
    setTimeout(ativarModalidadePorURL, 800);
});
</script>

<style>
	.sidesTwo .custom-hubspot-form input {
		height: 30px !important;
	}
	@media(max-width:768px) {
		.form-group-sobrenome {
			margin-top: 15px;
		}
	}
</style>


<script>
	// Modificar o script existente na linha 2865

if (btnIniciarMatricula && sidesOne && sidesTwo) {
    btnIniciarMatricula.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Função para capturar dados dos selects de forma dinâmica
        function capturarDadosFormulario() {
            // Detecta se é digital pela URL
            const isDigital = window.location.href.includes('-digital');
            
            // Captura modalidade
            let modalidade = 'presencial'; // padrão
            const modalidadeElement = document.getElementById('modalidadeBox');
            if (modalidadeElement) {
                const modalidadeTexto = modalidadeElement.textContent.trim();
                modalidade = modalidadeTexto.includes('Digital') ? 'ead' : 'presencial';
            } else if (isDigital) {
                modalidade = 'ead';
            }
            
            // Captura cidade (para cursos digitais)
            let cidade = '';
            const cidadeSelect = document.getElementById('cidade');
            if (cidadeSelect && cidadeSelect.value) {
                cidade = cidadeSelect.options[cidadeSelect.selectedIndex].text;
            }
            
            // Captura unidade
            let unidade = '';
            const unidadeSelect = document.getElementById('unidade');
            if (unidadeSelect && unidadeSelect.value) {
                unidade = unidadeSelect.options[unidadeSelect.selectedIndex].text;
            }
            
            // Captura turno/horário
            let turno = '';
            const horarioSelect = document.getElementById('horario');
            if (horarioSelect && horarioSelect.value) {
                turno = horarioSelect.options[horarioSelect.selectedIndex].text;
            }
            
            return {
                modalidade: modalidade,
                cidade: cidade || unidade, // Para cursos digitais usa cidade, presenciais usa unidade como cidade
                unidade: unidade,
                turno: turno
            };
        }
        
        // Captura dados dinamicamente
        const dados = capturarDadosFormulario();
        
        // Dispara PRIMEIRO evento GTM
        if (typeof dataLayer !== 'undefined') {
            dataLayer.push({
                event: "graduacao_iniciar_matricula",
                forma_ingresso: "vestibular",
                modalidade: dados.modalidade,
                cidade: dados.cidade,
                unidade: dados.unidade,
                turno: dados.turno
            });
        }
        
        // Esconde a primeira seção
        sidesOne.classList.add('hidden');
        
        // Mostra a segunda seção
        sidesTwo.classList.add('visible');
    });
}




// Modificar o script do formulário vestibular, substituindo a seção após response.ok

if (response.ok) {
    // Função para capturar dados dos selects de forma dinâmica (repetir aqui)
    function capturarDadosFormulario() {
        // Detecta se é digital pela URL
        const isDigital = window.location.href.includes('-digital');
        
        // Captura modalidade
        let modalidade = 'presencial'; // padrão
        const modalidadeElement = document.getElementById('modalidadeBox');
        if (modalidadeElement) {
            const modalidadeTexto = modalidadeElement.textContent.trim();
            modalidade = modalidadeTexto.includes('Digital') ? 'ead' : 'presencial';
        } else if (isDigital) {
            modalidade = 'ead';
        }
        
        // Captura cidade (para cursos digitais)
        let cidade = '';
        const cidadeSelect = document.getElementById('cidade');
        if (cidadeSelect && cidadeSelect.value) {
            cidade = cidadeSelect.options[cidadeSelect.selectedIndex].text;
        }
        
        // Captura unidade
        let unidade = '';
        const unidadeSelect = document.getElementById('unidade');
        if (unidadeSelect && unidadeSelect.value) {
            unidade = unidadeSelect.options[unidadeSelect.selectedIndex].text;
        }
        
        // Captura turno/horário
        let turno = '';
        const horarioSelect = document.getElementById('horario');
        if (horarioSelect && horarioSelect.value) {
            turno = horarioSelect.options[horarioSelect.selectedIndex].text;
        }
        
        return {
            modalidade: modalidade,
            cidade: cidade || unidade, // Para cursos digitais usa cidade, presenciais usa unidade como cidade
            unidade: unidade,
            turno: turno
        };
    }
    
    // Capturar dados para o SEGUNDO EVENTO GTM
    const dados = capturarDadosFormulario();
    
    // Dispara SEGUNDO evento GTM antes do redirecionamento
    if (typeof dataLayer !== 'undefined') {
        dataLayer.push({
            event: "graduacao_enviar_dados",
            forma_ingresso: "vestibular",
            modalidade: dados.modalidade,
            cidade: dados.cidade,
            unidade: dados.unidade,
            turno: dados.turno
        });
    }
    
    // Preparar dados extras do formulário vestibular para sendAPI_interna.php
    const firstnameVestibular = document.getElementById("firstname-vestibular").value;
    const lastnameVestibular = document.getElementById("lastname-vestibular").value;
    const emailVestibular = document.getElementById("email-vestibular").value;
    const phoneVestibular = document.getElementById("phone-vestibular").value;
    
    // Armazenar dados extras em variáveis globais para serem usados na sendAPI_interna.php
    window.vestibularExtraData = {
        nome: (firstnameVestibular + ' ' + lastnameVestibular).trim(),
        email: emailVestibular,
        telefone: phoneVestibular.replace(/\D/g, '') // Remove formatação
    };
    
    // Após sucesso no HubSpot, automaticamente clicar no #btnComprar
    const btnComprar = document.getElementById('btnComprar');
    if (btnComprar) {
        btnComprar.click();
    }
    
} else {
    // Reset em caso de erro para permitir nova tentativa
    hasSubmittedOnce = false;
}



</script>




<script>
document.addEventListener('DOMContentLoaded', function () {
  const btnIniciarMatricula = document.getElementById('btnIniciarMatricula');
  const btnVoltar = document.getElementById('btnVoltar');
  const sidesOne = document.getElementById('sidesOne');
  const sidesTwo = document.getElementById('sidesTwo');

  // utilidades
  function getSelectedText(id) {
    const el = document.getElementById(id);
    if (!el || el.selectedIndex < 0) return '';
    const opt = el.options[el.selectedIndex];
    return (opt && (opt.text || opt.label) ? (opt.text || opt.label).trim() : '').trim();
  }
  function getModalidade() {
    const box = document.getElementById('modalidadeBox');
    const t = (box ? box.textContent.trim().toLowerCase() : '');
    if (t.includes('digital')) return 'ead';
    if (t.includes('presencial')) return 'presencial';
    return window.location.href.indexOf('-digital') > -1 ? 'ead' : 'presencial';
  }
  function getFormaIngresso() {
    const ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
    // Exigido: usar o textContent do botão ativo
    return ativo ? ativo.textContent.trim() : '';
  }

  if (btnIniciarMatricula && sidesOne && sidesTwo) {
    btnIniciarMatricula.addEventListener('click', function (e) {
      e.preventDefault();

      // Disparo dinâmico no GTM
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: 'graduacao_iniciar_matricula',
        forma_ingresso: getFormaIngresso(),         // textContent do .btnModalidade.active
        modalidade: getModalidade(),                // 'ead' ou 'presencial'
        cidade: getSelectedText('cidade'),          // se existir
        unidade: getSelectedText('unidade'),
        turno: getSelectedText('horario')
      });

      // Fluxo original: troca das seções
      sidesOne.classList.add('hidden');
      sidesTwo.classList.add('visible');
    });
  }

  if (btnVoltar && sidesOne && sidesTwo) {
    btnVoltar.addEventListener('click', function (e) {
      e.preventDefault();
      sidesOne.classList.remove('hidden');
      sidesTwo.classList.remove('visible');
    });
  }
});
</script>


<script>
/*
Como testar rapidamente:
1) Abra a página do curso, abra o DevTools (F12) e clique na aba Console.
2) Clique em "INICIAR MATRÍCULA" e rode:
	- dataLayer.filter(d => d.event === 'graduacao_iniciar_matricula').pop()
	- window.__lastGraduacaoPayload
3) Troque a forma de ingresso (ENEM, 2ª Graduação, Transferência), selecione Cidade/Unidade/Turno e clique de novo.
	Confira os campos forma_ingresso/modalidade/cidade/unidade/turno.
4) Teste o fallback por URL:
	- Adicione ?enem, ?segunda_graduacao ou ?transferencia na URL e recarregue a página.
	- Sem clicar nos botões de forma de ingresso, clique "INICIAR MATRÍCULA" e verifique o campo forma_ingresso.
*/

document.addEventListener('DOMContentLoaded', function() {
	// Mantém a mesma detecção da camada PHP (URL/sessão)
	var formaIngressoDetectada = <?php echo json_encode($forma_ingresso_detectada); ?>; // 'enem' | 'segunda_graduacao' | 'transferencia' | null

	function getSelectedText(id) {
		var el = document.getElementById(id);
		if (!el || typeof el.selectedIndex === 'undefined' || el.selectedIndex < 0) return '';
		var opt = el.options[el.selectedIndex];
		return (opt && (opt.text || opt.label)) ? (opt.text || opt.label).trim() : '';
	}
	function getFirstNonEmptySelectedText(ids) {
		for (var i = 0; i < ids.length; i++) {
			var v = getSelectedText(ids[i]);
			if (v) return v;
		}
		return '';
	}
	function getModalidade() {
		var box = document.getElementById('modalidadeBox');
		var t = box ? box.textContent.trim().toLowerCase() : '';
		if (t.indexOf('digital') > -1) return 'ead';
		if (t.indexOf('presencial') > -1) return 'presencial';
		return window.location.href.indexOf('-digital') > -1 ? 'ead' : 'presencial';
	}
	function getFormaIngressoFromActiveButton() {
		var ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
		return ativo ? ativo.textContent.trim() : '';
	}
	function labelFromSlug(slug) {
		if (!slug) return '';
		var map = {
			'enem': 'ENEM',
			'segunda_graduacao': 'SEGUNDA GRADUAÇÃO',
			'transferencia': 'TRANSFERÊNCIA'
		};
		return map[slug] || '';
	}
	function resolveFormaIngressoText() {
		// 1) Preferir o texto do botão ativo (fica igual ao que o usuário vê)
		var fromBtn = getFormaIngressoFromActiveButton();
		if (fromBtn) return fromBtn;

		// 2) Senão, usar o detectado por URL/sessão (mantém a lógica do PHP)
		var fromSlug = labelFromSlug(formaIngressoDetectada);
		if (fromSlug) return fromSlug;

		// 3) Padrão: Vestibular
		return 'VESTIBULAR';
	}
	function normalizeSlug(text) {
		return (text || '')
			.toLowerCase()
			.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
			.replace(/\s+/g, '_');
	}
	function getCursoTitle() {
		var el = document.querySelector('.entry-title');
		return el ? el.textContent.trim() : '';
	}
	function getOfferId() {
		// Tenta #idCurso (preferido), depois inputs hidden
		var el = document.getElementById('idCurso');
		var v = el ? (el.textContent || '').trim() : '';
		if (v) return v;

		var byId = document.getElementById('offer-id'); // pode existir repetido, o primeiro serve
		if (byId && byId.value) return byId.value.trim();

		var vesti = document.getElementById('offer-id-vestibular');
		if (vesti && vesti.value) return vesti.value.trim();

		return '';
	}
	function safePushToDataLayer(obj) {
		try {
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push(obj);
			window.__lastGraduacaoPayload = obj; // atalho para testes no console
			if (window.console && console.log) console.log('GTM push:', obj);
		} catch (err) {
			if (window.console && console.error) console.error('Erro ao disparar evento GTM:', err);
		}
	}
	function buildPayload() {
		var formaText = resolveFormaIngressoText();
		var formaSlug = normalizeSlug(formaText);

		// Cidade/Unidade/Turno: considera selects principais e dos modais
		var cidade = getFirstNonEmptySelectedText(['cidade','cidadeEnem','cidadeSegunda','cidadeTransf']);
		var unidade = getFirstNonEmptySelectedText(['unidade','unidadeEnem','unidadeSegunda','unidadeTransf']);
		var turno = getFirstNonEmptySelectedText(['horario','horarioEnem','horarioSegunda','horarioTransf']);

		return {
			event: 'graduacao_iniciar_matricula',
			forma_ingresso: formaText,                 // Ex.: ENEM | VESTIBULAR | TRANSFERÊNCIA | SEGUNDA GRADUAÇÃO
			forma_ingresso_slug: formaSlug,            // Ex.: enem | vestibular | transferencia | segunda_graduacao
			modalidade: getModalidade(),               // 'ead' | 'presencial'
			cidade: cidade,
			unidade: unidade,
			turno: turno,
			curso: getCursoTitle(),
			offer_id: getOfferId(),
			mneumonico: '<?php echo esc_js($mneumonico); ?>',
			page_path: location.pathname + location.search,
			ts: Date.now()
		};
	}

	// Evita duplicar nosso próprio disparo em cliques rápidos
	var lastPushAt = 0;

	// Delegado: garante que funciona mesmo que o botão seja recriado no DOM
	document.addEventListener('click', function(e) {
		var target = e.target && e.target.closest ? e.target.closest('#btnIniciarMatricula') : null;
		if (!target) return;

		var now = Date.now();
		if (now - lastPushAt < 400) return; // debouncing simples
		lastPushAt = now;

		safePushToDataLayer(buildPayload());
	}, true);

	// Acessibilidade: Enter/Espaço no botão também disparam
	document.addEventListener('keydown', function(e) {
		if ((e.key === 'Enter' || e.key === ' ') && e.target && e.target.id === 'btnIniciarMatricula') {
			safePushToDataLayer(buildPayload());
		}
	}, true);
});

(function () {
	var pushedOnce = false;

	function cloneAndSetEvent(base) {
		var copy = {};
		for (var k in base) {
			if (Object.prototype.hasOwnProperty.call(base, k)) copy[k] = base[k];
		}
		copy.event = 'graduacao_enviar_dados';
		copy.ts_enviar = Date.now();
		return copy;
	}

	function getSelectedText(id) {
		var el = document.getElementById(id);
		if (!el || el.selectedIndex < 0) return '';
		var opt = el.options[el.selectedIndex];
		return (opt && (opt.text || opt.label) ? (opt.text || opt.label) : '').trim();
	}

	function getFirstNonEmpty(ids) {
		for (var i = 0; i < ids.length; i++) {
			var v = getSelectedText(ids[i]);
			if (v) return v;
		}
		return '';
	}

	function getModalidade() {
		var box = document.getElementById('modalidadeBox');
		var t = box ? box.textContent.trim().toLowerCase() : '';
		if (t.indexOf('digital') > -1) return 'ead';
		if (t.indexOf('presencial') > -1) return 'presencial';
		return window.location.href.indexOf('-digital') > -1 ? 'ead' : 'presencial';
	}

	function getFormaIngressoFromActiveButton() {
		var ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
		return ativo ? ativo.textContent.trim() : 'VESTIBULAR';
	}

	function normalizeSlug(text) {
		return (text || '')
			.toLowerCase()
			.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
			.replace(/\s+/g, '_');
	}

	function getCursoTitle() {
		var el = document.querySelector('.entry-title');
		return el ? el.textContent.trim() : '';
	}

	function getOfferId() {
		var el = document.getElementById('idCurso');
		var v = el ? (el.textContent || '').trim() : '';
		if (v) return v;
		var byId = document.getElementById('offer-id');
		if (byId && byId.value) return byId.value.trim();
		var vesti = document.getElementById('offer-id-vestibular');
		if (vesti && vesti.value) return vesti.value.trim();
		return '';
	}

	function buildFallbackPayload() {
		var formaText = getFormaIngressoFromActiveButton();
		return {
			event: 'graduacao_enviar_dados',
			forma_ingresso: formaText,
			forma_ingresso_slug: normalizeSlug(formaText),
			modalidade: getModalidade(),
			cidade: getFirstNonEmpty(['cidade', 'cidadeEnem', 'cidadeSegunda', 'cidadeTransf']),
			unidade: getFirstNonEmpty(['unidade', 'unidadeEnem', 'unidadeSegunda', 'unidadeTransf']),
			turno: getFirstNonEmpty(['horario', 'horarioEnem', 'horarioSegunda', 'horarioTransf']),
			curso: getCursoTitle(),
			offer_id: getOfferId(),
			mneumonico: '<?php echo esc_js($mneumonico); ?>',
			page_path: location.pathname + location.search,
			ts: Date.now()
		};
	}

	function pushEnviarDados() {
		if (pushedOnce) return;
		pushedOnce = true;

		var base = (window.__lastGraduacaoPayload && typeof window.__lastGraduacaoPayload === 'object')
			? window.__lastGraduacaoPayload
			: null;

		var payload = base ? cloneAndSetEvent(base) : buildFallbackPayload();

		try {
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push(payload);
			console.log('[GTM] dataLayer.push graduacao_enviar_dados:', payload);
		} catch (e) {
			try { console.error(e); } catch (_) {}
		}
	}

	// Intercepta o fetch do SAGA e dispara o evento antes do redirecionamento
	var originalFetch = window.fetch;
	if (typeof originalFetch === 'function') {
		window.fetch = function () {
			var input = arguments[0];
			var url = (typeof input === 'string') ? input : (input && input.url) ? input.url : '';
			var promise = originalFetch.apply(this, arguments);

			try {
				if (url && url.indexOf('/sendAPI_interna.php') !== -1) {
					promise.then(function (resp) {
						// Tenta ler o JSON para sincronizar o timing; independente do parse, disparamos
						resp.clone().json().then(function () {
							pushEnviarDados();
						}).catch(function () {
							pushEnviarDados();
						});
					});
				}
			} catch (e) {
				// silencioso
			}
			return promise;
		};
	}

	// Rede de segurança: também dispara no clique do #btnComprar (antes do fetch)
	var btnComprar = document.getElementById('btnComprar');
	if (btnComprar) {
		btnComprar.addEventListener('click', function () {
			// dispara já no clique; o fetch intercept acima garantirá o disparo "antes do redirect" também
			if (!pushedOnce) {
				var base = window.__lastGraduacaoPayload;
				var payload = base ? cloneAndSetEvent(base) : buildFallbackPayload();
				try {
					window.dataLayer = window.dataLayer || [];
					window.dataLayer.push(payload);
					console.log('[GTM] dataLayer.push (click) graduacao_enviar_dados:', payload);
				} catch (e) {}
			}
		}, { capture: true });
	}
})();

</script>


<style>
	section.ConteudoCurso.wrap-metodologias {
    	z-index: 0 !important;
	}
	input.nota {
		font-size: 20px;
	}
</style>

<style>
	#btnVoltar {
		height: 45px;
		top: auto;
		position: relative;
	}
	.apenasEnem,
	.apenasSegunda,
	.apenasTransferencia {
		display: none;
	}
	.wrapSides input {
		height: 28px;
		margin-bottom: 9px;
	}
	.halfside {
		position: relative;
		display: inline-block;
		width: 48%;
		/* margin-right: 10px; */
	}
	.halfside:last-child {
		float: right
	}

</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
	const btnEnem = document.querySelector('.btnEnem');
	const btnVestibular = document.querySelector('.btnVestibular');
	const btnSegunda = document.querySelector('.btnSegundaGrad');

	function esconderClasses(classes) {
		classes.forEach(function(nomeClasse) {
			document.querySelectorAll(nomeClasse).forEach(function(el) {
				el.style.display = 'none';
			});
		});
	}

	function mostrarClasse(nomeClasse) {
		document.querySelectorAll(nomeClasse).forEach(function(el) {
			el.style.display = 'block';
		});
	}

	if (btnEnem) {
		btnEnem.addEventListener('click', function() {
			esconderClasses(['.apenasVestibular', '.apenasSegunda', '.apenasTransferencia']);
			$("#btnIniciarMatricula").text("AVANÇAR");
			$("#disparaHub").text("CALCULAR");
			mostrarClasse('.apenasEnem');
		});
	}

	if (btnSegunda) {
		btnSegunda.addEventListener('click', function() {
			esconderClasses(['.apenasVestibular', '.apenasEnem', '.apenasTransferencia']);
			$("#btnIniciarMatricula").text("AVANÇAR");
			$("#disparaHub").text("CALCULAR");
			mostrarClasse('.apenasSegunda');
		});
	}

	const btnTransferencia = document.querySelector('.btnTransferencia');
	if (btnTransferencia) {
		btnTransferencia.addEventListener('click', function() {
			esconderClasses(['.apenasVestibular', '.apenasEnem', '.apenasSegunda']);
			$("#btnIniciarMatricula").text("AVANÇAR");
			$("#disparaHub").text("CALCULAR");
			mostrarClasse('.apenasTransferencia');
		});
	}

	if (btnVestibular) {
		btnVestibular.addEventListener('click', function() {
			esconderClasses(['.apenasEnem', '.apenasSegunda', '.apenasTransferencia']);
			$("#btnIniciarMatricula").text("INICIAR MATRÍCULA");
			$("#disparaHub").text("ENVIAR");
			mostrarClasse('.apenasVestibular');
		});
	}

	$(btnVestibular).trigger("click");
});
</script>



<!-- METRICA BOSS GTM CARD -->
 <script>
	document.addEventListener('DOMContentLoaded', function () {

		window.dataLayer = window.dataLayer || [];
		const payload = {
			event: 'forma_ingresso_selecionada',
			modalidade: getModalidadeAtual(),
			forma_ingresso: 'VESTIBULAR'
		};
		dataLayer.push(payload);
		// console.log('forma_ingresso_selecionada', payload);

		const buttons = document.querySelectorAll('.btnVestibular, .btnEnem, .btnSegundaGrad, .btnTransferencia');
		const btnIniciar = document.getElementById('btnIniciarMatricula');
		const btnVestibularApenas = document.querySelectorAll('.apenasVestibular');
		const btnCalcularEnem = document.getElementById('btnCalcularEnem');
		const btnCalcularSegunda = document.getElementById('btnCalcularSegunda');
		const btnCalcularTransferencia = document.getElementById('btnCalcularTransferencia');
		const btnComprarElements = document.querySelectorAll('.btnComprar');
		const hiddenBtnComprar = document.getElementById('btnComprar');

		// function logEvent(label, payload) {
		// 	console.log('[metrics-boss]', label, payload);
		// }

		function pushDataLayer(label, payload) {
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push(payload);
			// logEvent(label, payload);
		}

		function getInputValue(id) {
			const el = document.getElementById(id);
			return el && el.value ? el.value.trim() : '';
		}

		function enrichWithScores(payload, formaReferencia) {
			const formaContexto = formaReferencia || getFormaAtual();
			const notaEnem = getInputValue('mediaEnem');
			const mediaSegunda = getInputValue('mediaSegunda');
			const mediaTransferencia = getInputValue('mediaTransferencia');

			if (formaContexto === 'ENEM' && notaEnem) {
				payload.nota_enem = notaEnem;
			}

			if (formaContexto === '2ª GRADUAÇÃO' && mediaSegunda) {
				payload.cr = mediaSegunda;
			}

			if (formaContexto === 'TRANSFERÊNCIA' && mediaTransferencia) {
				payload.cr = mediaTransferencia;
			}

			return payload;
		}

		function getModalidadeAtual() {
			const box = document.getElementById('modalidadeBox');
			if (!box) return '';
			const texto = box.textContent.trim().toLowerCase();
			if (texto.includes('digital')) return 'Digital';
			if (texto.includes('presencial')) return 'Presencial';
			return 'Presencial';
		}

		function getFormaIngresso(btn) {
			if (btn.classList && btn.classList.contains('btnVestibular')) return 'VESTIBULAR';
			if (btn.classList && btn.classList.contains('btnEnem')) return 'ENEM';
			if (btn.classList && btn.classList.contains('btnSegundaGrad')) return '2ª GRADUAÇÃO';
			if (btn.classList && btn.classList.contains('btnTransferencia')) return 'TRANSFERÊNCIA';
			return (btn.textContent || '').trim().toUpperCase();
		}

		function getFormaAtual() {
			const ativo = document.querySelector('.wrap-modalidade-menu .btnModalidade.active');
			if (!ativo) return '';
			return getFormaIngresso(ativo);
		}

		function getCursoNome() {
			const el = document.querySelector('.entry-title');
			return el ? el.textContent.trim() : '';
		}

		function getSelectText(id) {
			const select = document.getElementById(id);
			if (!select || select.selectedIndex < 0) return '';
			const option = select.options[select.selectedIndex];
			return option ? option.text.trim() : '';
		}

		function getFirstSelectText(ids) {
			for (const id of ids) {
				const value = getSelectText(id);
				if (value) return value;
			}
			return '';
		}

		function buildCommonPayload(forma) {
			return {
				curso_nome: getCursoNome(),
				modalidade: getModalidadeAtual(),
				forma_ingresso: forma,
				cidade: getFirstSelectText(['cidade', 'cidadeEnem', 'cidadeSegunda', 'cidadeTransf']),
				unidade: getFirstSelectText(['unidade', 'unidadeEnem', 'unidadeSegunda', 'unidadeTransf']),
				turno: getFirstSelectText(['horario', 'horarioEnem', 'horarioSegunda', 'horarioTransf'])
			};
		}

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const forma = getFormaIngresso(btn);
				const eventoAtual = enrichWithScores({
					event: 'forma_ingresso_selecionada',
					modalidade: getModalidadeAtual(),
					forma_ingresso: forma
				}, forma);
				pushDataLayer('evento atual (forma_ingresso_selecionada)', eventoAtual);
			});
		});

		if (btnIniciar) {
			btnIniciar.addEventListener('click', function () {
				const forma = getFormaAtual();
				if (forma === 'VESTIBULAR') {
					const payload = enrichWithScores(Object.assign({
						event: 'cursos_vestibular_iniciar_matricula'
					}, buildCommonPayload(forma)), forma);
					pushDataLayer('evento atual (cursos_vestibular_iniciar_matricula)', payload);
				} else if (forma === 'ENEM') {
					const payload = enrichWithScores(Object.assign({
						event: 'cursos_enem_avancar'
					}, buildCommonPayload(forma)), forma);
					pushDataLayer('evento atual (cursos_enem_avancar)', payload);
				} else if (forma === '2ª GRADUAÇÃO') {
					const payload = enrichWithScores(Object.assign({
						event: 'cursos_segunda_grad_avancar'
					}, buildCommonPayload(forma)), forma);
					pushDataLayer('evento atual (cursos_segunda_grad_avancar)', payload);
				} else if (forma === 'TRANSFERÊNCIA') {
					const payload = enrichWithScores(Object.assign({
						event: 'cursos_transferencia_avancar'
					}, buildCommonPayload(forma)), forma);
					pushDataLayer('evento atual (cursos_transferencia_avancar)', payload);
				}
			});
		}

		if (btnVestibularApenas.length) {
			btnVestibularApenas.forEach(function (btn) {
				btn.addEventListener('click', function () {
					if (getFormaAtual() !== 'VESTIBULAR') return;
					const payload = enrichWithScores(Object.assign({
						event: 'cursos_vestibular_enviar'
					}, buildCommonPayload('VESTIBULAR')), 'VESTIBULAR');
					pushDataLayer('evento atual (cursos_vestibular_enviar)', payload);
				});
			});
		}

		if (btnCalcularEnem) {
			btnCalcularEnem.addEventListener('click', function () {
				if (getFormaAtual() !== 'ENEM') return;
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_enem_calcular'
				}, buildCommonPayload('ENEM')), 'ENEM');
				pushDataLayer('evento atual (cursos_enem_calcular)', payload);
			});
		}

		if (btnCalcularSegunda) {
			btnCalcularSegunda.addEventListener('click', function () {
				if (getFormaAtual() !== '2ª GRADUAÇÃO') return;
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_segunda_grad_calcular'
				}, buildCommonPayload('2ª GRADUAÇÃO')), '2ª GRADUAÇÃO');
				pushDataLayer('evento atual (cursos_segunda_grad_calcular)', payload);
			});
		}

		if (btnCalcularTransferencia) {
			btnCalcularTransferencia.addEventListener('click', function () {
				if (getFormaAtual() !== 'TRANSFERÊNCIA') return;
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_transferencia_calcular'
				}, buildCommonPayload('TRANSFERÊNCIA')), 'TRANSFERÊNCIA');
				pushDataLayer('evento atual (cursos_transferencia_calcular)', payload);
			});
		}

		function handleBtnComprarClick(event) {
			// Ignora disparos sintéticos (ex.: clique automático no #btnComprar após o HubSpot)
			if (event && event.isTrusted === false) {
				return;
			}
			const forma = getFormaAtual();
			if (forma === 'ENEM') {
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_enem_matricule_se'
				}, buildCommonPayload('ENEM')), 'ENEM');
				pushDataLayer('evento atual (cursos_enem_matricule_se)', payload);
			} else if (forma === '2ª GRADUAÇÃO') {
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_segunda_grad_matricule_se'
				}, buildCommonPayload('2ª GRADUAÇÃO')), '2ª GRADUAÇÃO');
				pushDataLayer('evento atual (cursos_segunda_grad_matricule_se)', payload);
			} else if (forma === 'TRANSFERÊNCIA') {
				const payload = enrichWithScores(Object.assign({
					event: 'cursos_transferencia_matricule_se'
				}, buildCommonPayload('TRANSFERÊNCIA')), 'TRANSFERÊNCIA');
				pushDataLayer('evento atual (cursos_transferencia_matricule_se)', payload);
			}
		}

		if (btnComprarElements.length) {
			btnComprarElements.forEach(function (btn) {
				btn.addEventListener('click', handleBtnComprarClick);
			});
		}

		if (hiddenBtnComprar) {
			hiddenBtnComprar.addEventListener('click', handleBtnComprarClick, true);
		}
	});
 </script>
<!-- METRICA BOSS GTM CARD -->


<?php
get_footer();