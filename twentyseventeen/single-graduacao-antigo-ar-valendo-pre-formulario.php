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
if (!session_id()) {
    session_start();
}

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
					background: linear-gradient(90deg, #0F96AE, #E5457A, #0F96AE);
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
												<label for="firstname-enem">Primeiro Nome*</label>
												<input type="text" id="firstname-enem" name="firstname" required>
											</div>
											<div class="form-group">
												<label for="lastname-enem">Último Nome*</label>
												<input type="text" id="lastname-enem" name="lastname" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="email-enem">Email*</label>
												<input type="email" id="email-enem" name="email" required>
											</div>
										</div>
										<div class="form-row">
											<div class="form-group full-width">
												<label for="phone-enem">Número de celular*</label>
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
												{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-enem").value }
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
												{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-segunda").value }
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
							<!-- ... -->
							 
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
									<style>
										.custom-hubspot-form {
											font-family: Arial, sans-serif;
											max-width: 500px;
											margin: 0 auto;
										}
										.custom-hubspot-form .form-row {
											display: flex;
											gap: 10px;
											margin-bottom: 15px;
										}
										.custom-hubspot-form .form-group {
											flex: 1;
											display: flex;
											flex-direction: column;
										}
										.custom-hubspot-form .form-group.full-width {
											flex: none;
											width: 100%;
										}
										.custom-hubspot-form label {
											font-weight: bold;
											margin-bottom: 5px;
											color: #333;
										}
										.custom-hubspot-form input {
											padding: 10px;
											border: 1px solid #ccc;
											border-radius: 4px;
											font-size: 14px;
											box-sizing: border-box;
										}
										.custom-hubspot-form button {
											background-color: #6c757d;
											color: white;
											padding: 12px 30px;
											border: none;
											border-radius: 4px;
											font-size: 16px;
											font-weight: 600;
											cursor: pointer;
											transition: background-color 0.3s ease;
											width: 100%;
											margin-top: 10px;
										}
										.custom-hubspot-form button:hover {
											background-color: #5a6268;
										}
										@media (max-width: 768px) {
											.custom-hubspot-form .form-row {
												flex-direction: column;
												gap: 0;
											}
										}
									</style>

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
												{ name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-transf").value }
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
												
												// Aplica os valores calculados (igual ao código original)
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
												
												// Força a exibição dos elementos de resultado (mantém lógica original)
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
					margin: 20px auto 10px auto;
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
					margin: 20px auto 10px auto;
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
							btnEnem: document.getElementById('modalEnem'),
							btnSegundaGrad: document.getElementById('modalSegundaGrad'),
							btnTransferencia: document.getElementById('modalTransferencia')
						};
						
						btns.forEach(btn => {
							btn.addEventListener('click', function() {
								btns.forEach(b => b.classList.remove('active'));
								this.classList.add('active');
								const btnClass = this.classList.contains('btnEnem') ? 'btnEnem'
									: this.classList.contains('btnSegundaGrad') ? 'btnSegundaGrad'
									: this.classList.contains('btnTransferencia') ? 'btnTransferencia'
									: '';
								
								// Se for o botão Vestibular (quando btnClass está vazio), resetar valores do box
								if (!btnClass && this.classList.contains('btnVestibular')) {
									// Pegar valor original do valorSaga (valor base do curso)
									var valorSaga = document.getElementById('valorSaga');
									if (valorSaga) {
										var valorSagaText = valorSaga.textContent || valorSaga.innerText;
										var valorSagaNumero = parseFloat(valorSagaText.replace(/\./g, '').replace(',', '.'));
										
										// Resetar valorSDesconto para o dobro do valorSaga (valor original)
										var valorSDesconto = document.getElementById('valorSDesconto');
										if (valorSDesconto) {
											var valorSDescontoOriginal = valorSagaNumero * 2;
											valorSDesconto.textContent = valorSDescontoOriginal.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
										}
										
										// Resetar valorCDesconto para o valor original do curso
										var valorCDesconto = document.getElementById('valorCDesconto');
										if (valorCDesconto) {
											valorCDesconto.textContent = valorSagaNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
										}
									}
									
									// Limpar os campos de seleção para estado inicial
									const selects = document.querySelectorAll('#box select, .box select');
									selects.forEach(select => {
										if (select.options && select.options.length > 0) {
											select.selectedIndex = 0;
										}
									});
									
									// Limpar o idCurso
									const idCursoElement = document.getElementById('idCurso');
									if (idCursoElement) {
										idCursoElement.textContent = '';
									}
									
									// Forçar atualização dos campos hidden
									setTimeout(() => {
										if (typeof atualizarTodosOsCampos === 'function') {
											atualizarTodosOsCampos();
										}
									}, 100);
								}
								
								// Abrir modal se não for Vestibular
								if (btnClass && modals[btnClass]) {
									Object.values(modals).forEach(m => m.classList.remove('active'));
									modals[btnClass].classList.add('active');
									
									// Reset para mostrar formulário HubSpot e ocultar conteúdo
									resetModalToHubSpotForm(btnClass);
								} else {
									Object.values(modals).forEach(m => m.classList.remove('active'));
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
							});
						});
						document.querySelectorAll('.custom-modal').forEach(modal => {
							modal.addEventListener('click', function(e) {
								if (e.target === modal) {
									modal.classList.remove('active');
									modal.classList.remove('showing-result'); // Remove classe de resultado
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
					background: <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? '#E5457A' : '#0F96AE'; ?>;
					color: #fff;
				}
				.wrap-modalidade-menu .btnModalidade:hover {
					opacity: 0.8;
				}
			</style>
			<!-- menu btn -->



			<div class="innerBox">
				<span id="valorSaga" style="position:absolute;none;opacity:0;z-index:-999999;"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span>
	
				<p class="nameCurso">
					<?php
						if ( is_single() ) {
							the_title( '<span class="entry-title">', '</span>' );
						}
					?>
				</p>

				<p class="dePor">A partir de:<span><br>
				R$</span> <span id="valorSDesconto"><?php echo number_format($valorSemDesconto, 2, ',', '.'); ?></span></p>

				<p class="valorParcela"><span>R$</span><span id="valorCDesconto"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span><span class="ateFinal"> até o Final do curso</span></p>

				<div class="wrapSides">
					<div class="left">
						<h3>Modalidade:</h3>
                        <?php
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) {
                            foreach ( $categories as $cat ) {
                                if ( $cat->name === 'Presencial' || $cat->name === 'Digital (EaD)' ) {
                                    echo '<p class="conteudoBox"><span id="modalidadeBox">' . esc_html( $cat->name ) . '</span></p>';
                                }
                            }
                        }
                        ?>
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
						if (modalidadeBox && modalidadeBox.textContent.trim() === 'Digital (EaD)') {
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

						<div class="idCurso" id="idCurso"></div>

						<script>
						const investimentos = <?php echo json_encode($data['investimentos']); ?>;

						function atualizarValorCDesconto() {
							const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
							let localizacao = '';
							let segundoParametro = '';
							
							if (isDigital) {
								localizacao = document.getElementById('cidade') ? document.getElementById('cidade').value : '';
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
									notaScore = document.getElementById('mediaT') ? document.getElementById('mediaT').value : '';
								} else if (btnAtivo.classList.contains('btnTransferencia')) {
									modalidadeAtiva = 'transferencia';
									notaScore = document.getElementById('mediaTR') ? document.getElementById('mediaTR').value : '';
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
						const inputMediaTR = document.getElementById('mediaTR');
						
						if (inputMedia) {
							inputMedia.addEventListener('input', atualizarTodosOsCampos);
							inputMedia.addEventListener('change', atualizarTodosOsCampos);
						}
						
						if (inputMediaT) {
							inputMediaT.addEventListener('input', atualizarTodosOsCampos);
							inputMediaT.addEventListener('change', atualizarTodosOsCampos);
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
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalculeT').classList.remove('active');
								document.getElementById('btnCalculeT').classList.add('active');
								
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
								
								// Reset do resultado e botão
								document.querySelector('.resultadoCalculeT').classList.remove('active');
								document.getElementById('btnCalculeT').classList.add('active');
								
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

				</div>

				<a href="#" id="btnComprar"><div class="btnComprar">
					<span>MATRICULE-SE JÁ!</span>
				</div></a>
			</div>
		</section>

		<?php 
			} elseif ($investimento['parcelas'] == 12) {
				$valorSemDesconto = ceil($investimento['valor'] * 2);
		?>
		
		<section class="box" id="box" style="display:block">

			<div class="innerBox">
				<div class="btnNovo btnAluno active" id="btnNovo"><span>NOVO ALUNO</span></div>
				<div class="btnEx btnAluno" id="btnEx"><span>EX ALUNO</span></div>
				<span id="valorSaga" style="position:absolute;none;opacity:0;z-index:-999999;"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span>
	
				<p class="nameCurso">
					<?php
						if ( is_single() ) {
							the_title( '<span class="entry-title">', '</span>' );
						}
					?>
				</p>

				<p class="dePor">A partir de:<span><br>
				12x de R$</span> <span id="valorSDesconto"><?php echo number_format($valorSemDesconto, 2, ',', '.'); ?></span></p>

				<p class="valorParcela"><span><?php echo $investimento['parcelas']; ?>x de R$</span>
					<span id="valorCDesconto"><?php echo number_format($investimento['valor'], 2, ',', '.'); ?></span>
					<script>
					document.addEventListener('DOMContentLoaded', function() {
						// Array de investimentos vindos do PHP
						var investimentos = <?php echo json_encode($data['investimentos']); ?>;
						var unidadeSelect = document.getElementById('unidade2');
						var valorCDesconto = document.getElementById('valorCDesconto');
						var valorPadrao = "<?php echo number_format($investimento['valor'], 2, ',', '.'); ?>";

						function atualizarValor() {
							var unidade = unidadeSelect ? unidadeSelect.value : '';
							var encontrado = investimentos.find(function(item) {
								return item.unidade === unidade;
							});
							if (valorCDesconto) {
								valorCDesconto.textContent = ''; // Esconde valor antes de atualizar
								if (encontrado && encontrado.valor) {
									setTimeout(function() {
										valorCDesconto.textContent = Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
									}, 100);
								} else {
									// Se não encontrou, mostra o valor padrão
									setTimeout(function() {
										valorCDesconto.textContent = valorPadrao;
									}, 100);
								}
							}
						}

						if (unidadeSelect) {
							unidadeSelect.addEventListener('change', atualizarValor);
						}
						// Mostra o valor padrão ao carregar a página
						if (valorCDesconto) {
							valorCDesconto.textContent = valorPadrao;
						}
						// Atualiza o valor ao carregar a página com o valor padrão do PHP
						document.addEventListener('DOMContentLoaded', function() {
							if (valorCDesconto) {
								valorCDesconto.textContent = valorPadrao;
							}
						});
					</script>


				<select name="unidade" id="unidade2" class="unidade">
					<option value="">Selecione a Unidade em que deseja estudar</option>
					<option value="<?php echo $investimento['unidade']; ?>"><?php echo $investimento['unidade']; ?></option>
				</select>

				<div class="wrapSides">
					<div class="left">
						<h3>Modalidade:</h3>
						<p class="conteudoBox"><span id="modalidadeBox">Online</span></p>
						<h3>Dias e horários:</h3>
						<p class="conteudoBox"><span id="dias">Flexível</span></p>
					</div>
					<div class="right">
						<h3>Carga horária:</h3>
						<p class="conteudoBox"><span id="cargaHoraria"><?php echo get_post_meta(get_the_ID(), 'carga_horaria', true); ?></span></p>
						<h3>Próxima Turma:</h3>
						<p class="conteudoBox"><span id="dataTurma"><?php echo $investimento['datainicio']; ?></span></p>
					</div>
				</div>

				<a href="#"><div class="btnComprar">
					<span>INSCREVA-SE JÁ!</span>
				</div></a>
			</div>
		</section>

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
						<div class="innerFormas">
							<h3>ENEM</h3>
							<p>Quero usar a minha nota do ENEM para fazer a matrícula</p>
						</div>
					</div>



					<div class="forma-ingresso vestibular">
						<div class="innerIcon"><?php echo $vestInterna; ?></div>
						<div class="innerFormas">
							<h3>VESTIBULAR</h3>
							<p>Quero fazer a prova do vestibular UNISUAM</p>
						</div>
					</div>


                	<div class="forma-ingresso segunda-graduacao">
						<div class="innerIcon"><?php echo $segundaInterna; ?></div>
			  			<div class="innerFormas">
							<h3>SEGUNDA GRADUAÇÃO</h3>
							<p>Quero usar o meu diploma em outra Graduação para fazer a matrícula.</p>
						</div>
					</div>



                  	<div class="forma-ingresso transferencia">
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
</style>


<!-- diferencas do Digital -->
<script>
	window.onload = function() {
		modalidade = window.location.href;
		if(modalidade.match('-digital')) {
			$("#innerMod").css("color", "#E5457A");
			$(".box.azul").css("border-top", "8px solid #E5457A");
			$(".wrapSides h3").css("color", "#E5457A");
			$(".comBarra").addClass("barra-rosa");
			$(".wrapDocentes .left").css("color", "#E5457A");
			$(".certificacoes-intermediarias").remove();
		} else {
            $("#innerMod").css("color", "#0F96AE");
			$(".box.azul").css("border-top", "8px solid #0F96AE");
			$(".wrapSides h3").css("color", "#0F96AE");
			$(".wrapDocentes .left").css("color", "#0F96AE");
        }
	}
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
        const valorComDesconto = valorBase * (100 - percentual) / 100;
        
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
        if (mediaT >= 9.0) percentualT = 30;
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
        if (mediaTR >= 9.0) percentualT = 30;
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
    document.querySelectorAll('.btnComprar-modal').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const oferta = document.getElementById('idCurso') ? document.getElementById('idCurso').textContent.trim() : '';
            const descricao_curso = [...new Set(Array.from(document.querySelectorAll('.entry-title'))
                .map(function(el) { return el.textContent.trim(); }))].join(' ');
            
            // Usar exatamente a mesma lógica do botão original
            fetch('https://cursos.unisuam.edu.br/wp-content/themes/twentyseventeen/sendAPI_interna.php', {   
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    oferta: oferta,
                    descricao_curso: descricao_curso
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.data.redirect_url) {
                    window.location.href = data.data.redirect_url;
                } else {
                    console.error("No redirect_url in response");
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
            console.log('Ativando modalidade automaticamente:', botaoParaClicar.textContent);
            // Simular clique no botão da modalidade
            botaoParaClicar.click();
        }
    }
    
    // Executar após um pequeno delay para garantir que todos os elementos estejam carregados
    setTimeout(ativarModalidadePorURL, 800);
});
</script>

<?php
get_footer();