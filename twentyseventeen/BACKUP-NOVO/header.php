<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since Twenty Seventeen 1.0
 * @version 1.0
 */

$unisuam_can_render_home_countdown_bar = false;
$unisuam_countdown_left_text = 'Vantagens para quem chega primeiro na Graduação Presencial';
$unisuam_countdown_variant = 'presencial';
$unisuam_countdown_cta_text = 'QUERO SER VIP';
$unisuam_countdown_cta_url = 'https://hs.unisuam.edu.br/lista-vip-26.2';
if (!defined('UNISUAM_HOME_BAR_ACTIVE')) {
	if (function_exists('is_front_page') && (is_front_page() || is_home())) {
		$unisuam_countdown_left_text = 'Vantagens para quem chega primeiro na Graduação Presencial';
		$unisuam_countdown_variant = 'home';
	}

	$unisuam_request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash((string) $_SERVER['REQUEST_URI']) : '';
	$unisuam_normalized_uri = function_exists('remove_accents') ? remove_accents($unisuam_request_uri) : $unisuam_request_uri;
	$unisuam_normalized_uri = strtolower($unisuam_normalized_uri);

	$unisuam_modalidade_param = '';
	if (isset($_GET['modalidade'])) {
		$unisuam_modalidade_param = wp_unslash((string) $_GET['modalidade']);
		$unisuam_modalidade_param = function_exists('remove_accents') ? remove_accents($unisuam_modalidade_param) : $unisuam_modalidade_param;
		$unisuam_modalidade_param = strtolower($unisuam_modalidade_param);
	}

	$unisuam_is_non_presencial = (
		strpos($unisuam_normalized_uri, 'digital') !== false ||
		strpos($unisuam_normalized_uri, 'ead') !== false ||
		strpos($unisuam_normalized_uri, 'semipres') !== false ||
		strpos($unisuam_normalized_uri, 'semi-pres') !== false ||
		strpos($unisuam_normalized_uri, 'webconferencia') !== false ||
		strpos($unisuam_normalized_uri, 'web-conferencia') !== false ||
		($unisuam_modalidade_param !== '' && (
			strpos($unisuam_modalidade_param, 'digital') !== false ||
			strpos($unisuam_modalidade_param, 'ead') !== false ||
			strpos($unisuam_modalidade_param, 'semipres') !== false ||
			strpos($unisuam_modalidade_param, 'semi-pres') !== false ||
			strpos($unisuam_modalidade_param, 'webconferencia') !== false ||
			strpos($unisuam_modalidade_param, 'web-conferencia') !== false
		))
	);

	// detect specific non-presencial subtypes so we can render tailored banners
	$unisuam_is_digital = (
		strpos($unisuam_normalized_uri, 'digital') !== false ||
		strpos($unisuam_normalized_uri, 'ead') !== false ||
		($unisuam_modalidade_param !== '' && (
			strpos($unisuam_modalidade_param, 'digital') !== false ||
			strpos($unisuam_modalidade_param, 'ead') !== false
		))
	);

	$unisuam_is_semipresencial = (
		strpos($unisuam_normalized_uri, 'semipres') !== false ||
		strpos($unisuam_normalized_uri, 'semi-pres') !== false ||
		($unisuam_modalidade_param !== '' && (
			strpos($unisuam_modalidade_param, 'semipres') !== false ||
			strpos($unisuam_modalidade_param, 'semi-pres') !== false
		))
	);

	// activate bar for presencial OR for the specific digital / semipresencial cases
	if (!$unisuam_is_non_presencial || $unisuam_is_digital || $unisuam_is_semipresencial) {
		define('UNISUAM_HOME_BAR_ACTIVE', true);
		$unisuam_can_render_home_countdown_bar = true;

		if ($unisuam_is_digital) {
			$unisuam_countdown_variant = 'digital';
			$unisuam_countdown_left_text = 'ÚLTIMAS VAGAS PARA A GRADUAÇÃO DIGITAL';
			$unisuam_countdown_cta_text = '';
			$unisuam_countdown_cta_url = '';
		} elseif ($unisuam_is_semipresencial) {
			$unisuam_countdown_variant = 'semipresencial';
			$unisuam_countdown_left_text = 'ÚLTIMAS VAGAS PARA A GRADUAÇÃO SEMIPRESENCIAL';
			$unisuam_countdown_cta_text = '';
			$unisuam_countdown_cta_url = '';
		}
	}
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js no-svg">


<!-- mantem qualquer URI presete em toda a navegação  -->
	<?php
	add_action('wp_head', function () {
		?>
		<script>
		(function () {
			if (typeof URL === 'undefined' || typeof URLSearchParams === 'undefined') {
				return;
			}
			var storageKey = 'unisuamPersistentQuery';
			var currentSearch = window.location.search;
			var persistedQuery = '';
			try {
				if (currentSearch) {
					sessionStorage.setItem(storageKey, currentSearch);
				}
				persistedQuery = sessionStorage.getItem(storageKey) || '';
			} catch (error) {
				persistedQuery = currentSearch;
			}
			var queryToApply = currentSearch || persistedQuery;
			if (!queryToApply) {
				return;
			}
			if (!currentSearch && persistedQuery) {
				var updatedUrl = window.location.pathname + persistedQuery + window.location.hash;
				window.history.replaceState(null, '', updatedUrl);
			}
			var origin = window.location.origin || (window.location.protocol + '//' + window.location.host);
			document.addEventListener('DOMContentLoaded', function () {
				var persistentParams = new URLSearchParams(queryToApply);
				document.querySelectorAll('a[href]').forEach(function (anchor) {
					var href = anchor.getAttribute('href');
					if (!href || href.indexOf('#') === 0 || href.indexOf('mailto:') === 0 || href.indexOf('tel:') === 0 || href.indexOf('javascript:') === 0) {
						return;
					}
					var url;
					try {
						url = new URL(href, origin);
					} catch (err) {
						return;
					}
					if (url.origin !== origin) {
						return;
					}
					var linkParams = new URLSearchParams(url.search);
					persistentParams.forEach(function (value, key) {
						if (!linkParams.has(key)) {
							linkParams.append(key, value);
						}
					});
					var newSearch = linkParams.toString();
					url.search = newSearch ? '?' + newSearch : '';
					anchor.href = url.pathname + url.search + url.hash;
				});
			});
		})();
		</script>
		<?php
	});
	?>
<!-- mantem qualquer URI presete em toda a navegação  -->

<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/3462868.js"></script>
<!-- End of HubSpot Embed Code -->



<head>

<?php $unisuam_home_url = esc_url(home_url('/')); ?>
<script>
(function () {
	var path = (window.location.pathname || '').toLowerCase();
	if (path.indexOf('/blog') !== -1) {
		window.location.replace('https://www.unisuam.edu.br/blog/');
	}
})();
</script>

	<!-- Google Tag Manager -->
	<script>
		(function(w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({
				'gtm.start': new Date().getTime(),
				event: 'gtm.js'
			});
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src =
				'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-5CDT7BP');
	</script>

	
	<!-- End Google Tag Manager -->

	<!-- Start of HubSpot Embed Code -->
	<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/3462868.js"></script>
	<!-- End of HubSpot Embed Code -->

	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="google-site-verification" content="gtFDKDWKW6m0TRSSAipNyAJ1G1n_bMSU-npr3LQa72Q" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Ubuntu:400,700&display=swap" rel="stylesheet">
	<link rel="icon" href="https://www.unisuam.edu.br/wp-content/themes/unisuam/favicon.png" type="image/x-icon">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<title>UNISUAM | Graduação</title>

	<!-- Font Awesome CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-papm6b+1kQw6QZkQ0r6u8z6Qw6QZkQ0r6u8z6Qw6QZkQ0r6u8z6Qw6QZkQ0r6u8z6Qw6QZkQ0r6u8z6Qw6Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- jQuery CDN via Google -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<?php wp_head(); ?>

	<?php if ($unisuam_can_render_home_countdown_bar) : ?>
	<!-- INICIO BLOCO EDITAVEL: BARRA FIXA HOME (ESTILO + SCRIPT) -->
	<style>
		/* Barra no topo apenas para paginas presenciais (nao fixa) */
		#unisuam-home-countdown-bar {
			/* Variaveis para customizacao rapida */
			--unisuam-bar-text-color: #FFFFFF;
			--unisuam-bar-left-text-size: 19px;
			--unisuam-bar-cta-bg: #ef7d00;
			--unisuam-bar-cta-text-color: #ffffff;
			--unisuam-bar-padding: 10px 18px;

			position: relative;
			display: none !important;
			width: 100%;
			background-image: url('https://cursos.unisuam.edu.br/wp-content/uploads/2026/04/LISTA-VIP-26.2-HEADER-CATALOGO.png');
			background-size: cover;
			background-position: center;
			background-attachment: fixed;
			color: var(--unisuam-bar-text-color);
			box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18);
			font-family: 'Ubuntu', sans-serif;
		}

		/*
		 * Personalize por versao:
		 * - .unisuam-home-countdown-bar--home
		 * - .unisuam-home-countdown-bar--presencial
		 */
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--home {
			/* Exemplo: --unisuam-bar-left-text-size: 18px; */
		}

		
		#unisuam-home-countdown-bar .unisuam-home-countdown-inner {
			max-width: 690px;
			margin: 0 auto;
			padding: var(--unisuam-bar-padding);
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
		}
		
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--presencial .unisuam-home-countdown-inner {
			max-width: 660px;
		}

		#unisuam-home-countdown-bar .unisuam-home-countdown-text {
			font-size: var(--unisuam-bar-left-text-size);
			font-weight: 700;
			line-height: 1.2;
			letter-spacing: 0.2px;
			color: var(--unisuam-bar-text-color);
		}

		.unisuam-home-countdown-text.unisuam-home-countdown-text--presencial {
			font-size: 22px !important;
		}

		.unisuam-home-countdown-text--home {
			/* Estilo exclusivo do texto da home */
		}

		.unisuam-home-countdown-text--presencial {
			/* Estilo exclusivo do texto das paginas presenciais */
		}

		#unisuam-home-countdown-bar .unisuam-home-countdown-cta {
			min-width: 170px;
			text-align: right;
		}

		#unisuam-home-countdown-bar .unisuam-home-countdown-btn {
			display: inline-block;
			background: var(--unisuam-bar-cta-bg);
			color: var(--unisuam-bar-cta-text-color);
			text-decoration: none;
			font-size: 16px;
			font-weight: 800;
			line-height: 1;
			padding: 12px 18px;
			border-radius: 8px;
			white-space: nowrap;
			transition: opacity .2s ease;
		}

		#unisuam-home-countdown-bar .unisuam-home-countdown-btn:hover {
			opacity: 0.88;
		}

		.unisuam-home-countdown-cta--home {
			/* Estilo exclusivo do CTA da home */
		}

		.unisuam-home-countdown-cta--presencial {
			/* Estilo exclusivo do CTA das paginas presenciais */
		}

		@media (max-width: 991px) {
			#unisuam-home-countdown-bar .unisuam-home-countdown-inner {
				padding: 10px 14px;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-text {
				font-size: 15px;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-cta {
				min-width: 145px;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-btn {
				font-size: 14px;
				padding: 10px 14px;
			}
		}

		@media (max-width: 640px) {
			#unisuam-home-countdown-bar .unisuam-home-countdown-inner {
				flex-direction: column;
				align-items: flex-start;
				gap: 6px;
				padding: 10px 12px;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-text {
				font-size: 14px;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-cta {
				text-align: center;
				width: 100%;
			}

			#unisuam-home-countdown-bar .unisuam-home-countdown-btn {
				width: 100%;
				text-align: center;
			}
		}

		@media (max-width: 380px) {
			#unisuam-home-countdown-bar .unisuam-home-countdown-btn {
				font-size: 13px;
				padding: 10px 12px;
			}
		}

		/* Variantes para digital e semipresencial: imagem e centralização */
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--digital,
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--semipresencial {
			background-image: url('https://cursos.unisuam.edu.br/wp-content/uploads/2026/04/bg-nando.png');
			background-size: cover;
			background-position: center;
			background-attachment: fixed;
		}

		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--digital .unisuam-home-countdown-inner,
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--semipresencial .unisuam-home-countdown-inner {
			justify-content: center;
		}

		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--digital .unisuam-home-countdown-cta,
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--semipresencial .unisuam-home-countdown-cta {
			display: none;
		}

		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--digital .unisuam-home-countdown-text,
		#unisuam-home-countdown-bar.unisuam-home-countdown-bar--semipresencial .unisuam-home-countdown-text {
			text-align: center;
			width: 100%;
		}
	</style>
	<!-- FIM BLOCO EDITAVEL: BARRA FIXA HOME (ESTILO + SCRIPT) -->
	<?php endif; ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<?php if ($unisuam_can_render_home_countdown_bar) : ?>
	<!-- INICIO BLOCO EDITAVEL: BARRA FIXA HOME (HTML) -->
	<div id="unisuam-home-countdown-bar" class="unisuam-home-countdown-bar unisuam-home-countdown-bar--<?php echo esc_attr($unisuam_countdown_variant); ?>" role="status" aria-live="polite">
		<div class="unisuam-home-countdown-inner">
			<div class="unisuam-home-countdown-text unisuam-home-countdown-text--<?php echo esc_attr($unisuam_countdown_variant); ?>"><?php echo esc_html($unisuam_countdown_left_text); ?></div>
			<?php if ($unisuam_countdown_variant !== 'digital' && $unisuam_countdown_variant !== 'semipresencial' && !empty($unisuam_countdown_cta_text)) : ?>
				<div class="unisuam-home-countdown-cta unisuam-home-countdown-cta--<?php echo esc_attr($unisuam_countdown_variant); ?>">
					<a class="unisuam-home-countdown-btn" href="<?php echo esc_url($unisuam_countdown_cta_url); ?>"><?php echo esc_html($unisuam_countdown_cta_text); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<!-- FIM BLOCO EDITAVEL: BARRA FIXA HOME (HTML) -->
	<?php endif; ?>

<!-- SCRIPT: detecta #modalidadeBox e ajusta a barra para digital/semipresencial quando necessário -->
<script>
(function () {
	function normalize(s) {
		if (!s) return '';
		try {
			if (typeof s.normalize === 'function') s = s.normalize('NFD');
			return s.replace(/[ -]/g, '')
				.replace(/[\u0300-\u036f]/g, '')
				.toLowerCase();
		} catch (e) {
			return ('' + s).toLowerCase();
		}
	}

	function setVariant(bar, variant, text) {
		bar.classList.remove('unisuam-home-countdown-bar--presencial', 'unisuam-home-countdown-bar--home', 'unisuam-home-countdown-bar--digital', 'unisuam-home-countdown-bar--semipresencial');
		bar.classList.add('unisuam-home-countdown-bar--' + variant);
		var textEl = bar.querySelector('.unisuam-home-countdown-text');
		if (textEl) textEl.textContent = text;
		var ctaEl = bar.querySelector('.unisuam-home-countdown-cta');
		if (ctaEl) ctaEl.style.display = 'none';
		var inner = bar.querySelector('.unisuam-home-countdown-inner');
		if (inner) inner.style.justifyContent = 'center';
	}

	function findModalidadeValue() {
		// 1) elemento com id 'modalidadeBox'
		var el = document.getElementById('modalidadeBox');
		if (el) {
			var txt = normalize(el.textContent || el.innerText || '');
			var m = txt.match(/modalidade\s*[:\-]\s*(.+)/i);
			if (m && m[1]) return m[1].trim();
			// tentar filhos que contenham o valor
			for (var i = 0; i < el.children.length; i++) {
				var ctxt = normalize(el.children[i].textContent || el.children[i].innerText || '');
				if (ctxt && ctxt.indexOf('modalidade') === -1) return ctxt;
			}
			return txt;
		}

		// 2) elementos com id/class contendo 'modalidade'
		var nodeList = document.querySelectorAll('[id], [class]');
		for (var i = 0; i < nodeList.length; i++) {
			var n = nodeList[i];
			var id = (n.id || '').toLowerCase();
			var cls = (n.className || '').toLowerCase();
			if (id.indexOf('modalidade') !== -1 || cls.indexOf('modalidade') !== -1) {
				var t = normalize(n.textContent || n.innerText || '');
				var m2 = t.match(/modalidade\s*[:\-]\s*(.+)/i);
				if (m2 && m2[1]) return m2[1].trim();
				for (var j = 0; j < n.children.length; j++) {
					var ct = normalize(n.children[j].textContent || n.children[j].innerText || '');
					if (ct && ct.indexOf('modalidade') === -1) return ct;
				}
				if (t && t.indexOf('modalidade') === -1) return t;
			}
		}

		// 3) procurar por nós que contenham o texto "Modalidade" e tentar extrair valor
		var candidates = document.querySelectorAll('span,div,p,li,dd,dt,strong,b,label');
		for (var k = 0; k < candidates.length; k++) {
			var node = candidates[k];
			var text = (node.textContent || node.innerText || '').trim();
			if (!text) continue;
			var lower = normalize(text);
			if (lower.indexOf('modalidade') !== -1) {
				var mm = lower.match(/modalidade\s*[:\-]\s*(.+)/i);
				if (mm && mm[1]) return mm[1].trim();
				var next = node.nextElementSibling;
				if (next) {
					var nt = normalize(next.textContent || next.innerText || '');
					if (nt) return nt;
				}
				var p = node.parentElement;
				if (p) {
					var children = p.children;
					for (var c = 0; c < children.length; c++) {
						var ct = normalize(children[c].textContent || children[c].innerText || '');
						if (ct && ct.indexOf('modalidade') === -1) return ct;
					}
				}
			}
		}

		return '';
	}

	function detectAndApply() {
		var val = findModalidadeValue();
		if (!val) return false;
		var bar = document.getElementById('unisuam-home-countdown-bar');
		if (!bar) return false;

		if (val.indexOf('semipresencial') !== -1 || val.indexOf('semipres') !== -1 || val.indexOf('semi-pres') !== -1) {
			setVariant(bar, 'semipresencial', 'ÚLTIMAS VAGAS PARA A GRADUAÇÃO SEMIPRESENCIAL');
			return true;
		}

		if (val.indexOf('digital') !== -1 || val.indexOf('ead') !== -1) {
			setVariant(bar, 'digital', 'ÚLTIMAS VAGAS PARA A GRADUAÇÃO DIGITAL');
			return true;
		}

		return false;
	}

	function waitForModalidade() {
		if (detectAndApply()) return;
		var observer;
		var stopTimer = setTimeout(function () { if (observer) observer.disconnect(); }, 10000);
		observer = new MutationObserver(function (mutations, obs) {
			if (detectAndApply()) {
				obs.disconnect();
				clearTimeout(stopTimer);
			}
		});
		observer.observe(document.body || document.documentElement, { childList: true, subtree: true, characterData: true });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', waitForModalidade);
	} else {
		waitForModalidade();
	}
})();
</script>


	<!-- contador infinito	 -->
<!-- <a href="https://cursos.unisuam.edu.br/" target="_blank" style="text-decoration: none;"> -->
	<div class="wrapContadorInfinito unisuamDay" id="wrapContadorInfinito" style="display: none;">
		<div class="innerCOntadorInfinito">
			<div class="contadorInfinito">
				<p class="txt-contador-before">Faltam&nbsp;&nbsp;</p>
					<div class="diasInfinito boxNumbers">
						<span id="diasInfinito"></span>
						<span class="textNumber">DIAS</span>
					</div>
					<div class="horaInfinita boxNumbers">
						<span id="horaInfinita"></span>
						<span class="textNumber">HORAS</span>
					</div>
					<div class="minutosInfinito boxNumbers">
						<span id="minutosInfinito"></span>
						<span class="textNumber">MINUTOS</span>
					</div>
					<!-- <div class="segundosInfinito boxNumbers">
						<span id="segundosInfinito"></span>
						<span class="textNumber">SEGUNDOS</span>
					</div> -->
				<p class="txt-contador-next">para o início das aulas da Graduação Digital!</p>
			</div>
		</div>
	</div>
	<script>
	(function() {
		const targetDate = new Date('2026-02-02T09:00:00-03:00'); // Data final correta
		const wrap = document.getElementById('wrapContadorInfinito');
		const dias = document.getElementById('diasInfinito');
		const hora = document.getElementById('horaInfinita');
		const min = document.getElementById('minutosInfinito');
		const seg = document.getElementById('segundosInfinito');

		function pad(n) { return String(n).padStart(2, '0'); }

		function updateCountdown() {
			const now = new Date();
			const diff = targetDate - now;
			if (diff <= 0) {
				if (wrap) wrap.style.display = 'none';
				clearInterval(timer);
				return;
			}
			const totalSeconds = Math.floor(diff / 1000);
			const days = Math.floor(totalSeconds / (60 * 60 * 24));
			const hours = Math.floor((totalSeconds % (60 * 60 * 24)) / 3600);
			const minutes = Math.floor((totalSeconds % 3600) / 60);
			const seconds = totalSeconds % 60;
			if (dias) dias.textContent = pad(days);
			if (hora) hora.textContent = pad(hours);
			if (min) min.textContent = pad(minutes);
			if (seg) seg.textContent = pad(seconds);
		}
		updateCountdown();
		const timer = setInterval(updateCountdown, 1000);
	})();
	</script>
	<!-- </a> -->

	<style>
		span.laranja {
			color: #000;
		}
		.imgClock {
			display: inline-block;
			width: 270px;
			vertical-align: center;
			/* float: left; */
			margin-left: 10%;
			margin-right: 10%;
		}
		.wrapContadorInfinito {
			display: none;
			/* background: url(https://www.unisuam.edu.br/wp-content/uploads/2026/01/bg-contador-lista-desejos-1.png); */
			background-color: #F05200;
			/* padding-top: 10px; */
			/* padding-bottom: 5px; */
			background-position: 100%;
		    background-size: 100%;
		    background-repeat: no-repeat;
		}
		.contandorEAD {
			background: linear-gradient(to bottom left, rgba(26, 26, 26, 1), rgba(47, 53, 66, 1));
			padding-top: 3px;
			padding-right: 0px;
			padding-bottom: 3px;
			padding-left: 0px;
			font-family: Ubuntu, sans-serif;
			font-style: normal;
			font-weight: normal;
			text-decoration: none;
			font-size: 16px;
			color: #F1F2F6;
			display: block;
			flex-direction: column;
			align-items: center;
			justify-content: center;
		}
		.innerContadorInfinito {
			width: 90%;
			margin: 0 auto;
			text-align: center;
		}
		.unisuamDay {
			/* background: url(https://www.unisuam.edu.br/wp-content/uploads/2026/01/bg-contador-lista-desejos-1.png) !important; */
			background-color: #F05200;
			background-size: cover !important;
		}
		.alinhamento-direita {
			text-align: right;
			margin-right: 15px;
			position: relative;
			display: inline-block;
			vertical-align: middle;
		}
		.alinhamento-esquerda {
			text-align: left;
			margin-left: 15px;
			position: relative;
			display: inline-block;
			vertical-align: middle;
		}
		.innerCOntadorInfinito {
		    display: flex;
		    margin: 0 auto;
		    max-width: 1300px;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
		}
		.innerCOntadorInfinito img {
			width: 200px;			
			display: inline-block;			
		}
		.contadorInfinito {			
			margin: 0 auto;
			width: 100%;
			text-align: center;
			padding-top: 10px;
			padding-bottom: 10px;
		}
		.contadorInfinito p {
			/* color: #fff;
		    position: relative;
		    display: inline-block;
		    width: 40%;
		    font-weight: 600;
		    font-size: 20px;
		    font-family: 'Ubuntu';
			text-align: left;	
			top: -5px;		 */
		}
		.txt-contador-before {
			color: #fff;
			width: 25%;
			font-weight: 600;
			font-size: 21px;
			font-family: 'Ubuntu';
			text-align: right;
			position: relative;
			display: inline-block;
			vertical-align: middle;
			top: 12px;
		}
		.txt-contador-next{
			font-weight: 600;
			font-size: 21px;
			font-family: 'Ubuntu';
			text-align: left;
			position: relative;
			display: inline-block;
			width: 45%;
			color: #fff;
			vertical-align: middle;
			top: 12px;
			left: 8px;
		}
		.boxNumbers {
			position: relative;
			display: inline-flex;
			width: auto;
			padding: 10px;
			padding-top: 11px;
			padding-bottom: 2px;
			margin: auto 2px;
			border-radius: 8px;
			color: #000;
			font-weight: 600;
			top: 0;
			line-height: 20px;
			background: #fff;
		}
		.boxNumbers span {
			font-size: 25px;
			font-family: 'Ubuntu';
			display: block;
			text-align: center;
			font-weight: 500;
		}
		span.textNumber {
		    font-size: 10px;
		    position: relative;
		    top: -5px;
			font-family: 'Ubuntu';
			padding-top: 6px;
    		padding-left: 4px;
		}
		.wrapDatas {
			position: relative;
			display: inline-block;
			width: 40%;
			text-align: right;
		}
		@media(max-width:1260px) {
			.innerContadorInfinito {
				height: 160px;
			}
			.wrapContadorInfinito {
				background-position: 100% 90%;
			    background-repeat: no-repeat;
				padding-bottom: 15px;
			}
			.contandorEAD {
				padding-top: 5px;
				padding-bottom: 5px;
			    background-size: cover;
			}
			.txt-contador-before {
				top: 12px;
			}
			.unisuamDay {
				/* background: url(https://www.unisuam.edu.br/wp-content/uploads/2026/01/bg-contador-lista-desejos-mobile.jpg) !important; */
				background-color: #F05200;
				background-size: cover !important;
			}
			/* .unisuamDay {
				background: url(https://www.unisuam.edu.br/wp-content/uploads/2025/03/bg-contador-volta-as-aulas-mobile-2.png) !important;
				background-size: cover !important;
				background-repeat: no-repeat !important;
			} */
			.alinhamento-direita {
				margin-right: 0;
				display: block;
				margin-top: 15px;
			}
			.alinhamento-esquerda {
				margin-left: 0;
				display: block;
				margin-top: 15px;
			}
			.innerCOntadorInfinito img {
			    display: block;
			    width: 38%;
			    margin: 0 auto;
			}
			.contadorInfinito {
				width: 100%;
				text-align: center;
			}
			.contadorInfinito p {
				width: 100%;
				text-align: center;
				font-size: 16px;
			}
			.wrapDatas {
				text-align: center;
			}

			.txt-contador-next{
				color: #fff;		    
				width: 88%;
				font-size: 18px;
				text-align: center;
				margin: 0 auto;
    			margin-top: 10px;
			}
		}
		@media(max-width:768px) {
			.unisuamDay {
				/* background: url(https://www.unisuam.edu.br/wp-content/uploads/2026/01/bg-contador-lista-desejos-mobile.jpg) !important; */
				background-color: #F05200;
				background-size: cover !important;
			}
			.contadorInfinito {
				padding-top: 0;
				padding-bottom: 0;
			}
			.txt-contador-before {
				padding-bottom: 10px;
			}
			.contandorEAD {
				padding-top: 5px;
				padding-bottom: 5px;
			    background-size: cover;
			}
		}
	</style>
<!-- 
	<script>
		function startDailyCountdown() {
			const pad = (num) => String(num).padStart(2, '0');
			const diasEl = document.getElementById("diasInfinito");
			const horasEl = document.getElementById("horaInfinita");
			const minutosEl = document.getElementById("minutosInfinito");
			const segundosEl = document.getElementById("segundosInfinito") || document.getElementById("segundosEad");

			const getDeadline = () => {
				const now = new Date();
				const deadline = new Date(now);
				deadline.setHours(23, 0, 0, 0);
				if (now >= deadline) {
					deadline.setDate(deadline.getDate() + 1);
				}
				return deadline;
			};

			let deadline = getDeadline();

			const tick = () => {
				const now = new Date();
				let diff = deadline - now;

				if (diff <= 0) {
					deadline = getDeadline();
					diff = deadline - now;
				}

				const totalSeconds = Math.floor(diff / 1000);
				const hours = Math.floor(totalSeconds / 3600);
				const minutes = Math.floor((totalSeconds % 3600) / 60);
				const seconds = totalSeconds % 60;

				if (diasEl) diasEl.textContent = "00";
				if (horasEl) horasEl.textContent = pad(hours);
				if (minutosEl) minutosEl.textContent = pad(minutes);
				if (segundosEl) segundosEl.textContent = pad(seconds);
			};

			tick();
			setInterval(tick, 1000);
		}

		startDailyCountdown();


		// startCountdown();
	</script> -->

	<!-- contador infinito   -->


	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5CDT7BP"
			height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<!-- BARRA SUPERIOR VIP -->
	<!-- <a href="https://cursos.unisuam.edu.br" target="_blank">
		<section class="topBar" style="position:relative;display:block;background: url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/img/topbar-texture.png') repeat center top; padding: 10px 82px; text-align: center; color: #fff; font-size: 20px; font-family: 'Ubuntu', Arial, sans-serif; letter-spacing: 0.02em; border-top: 6px solid #181818; line-height: 25px; margin-top: -5px;">
			<span>VOCÊ TEM [<span id="cd-h">00</span>h<span id="cd-m">00</span>m] PARA GARANTIR PREÇO FIXO + 70% OFF
		</section>
	</a>

	<script>
		// Contagem regressiva até 00:00 (meia-noite), reinicia diariamente
		document.addEventListener('DOMContentLoaded', function () {
			const hEl = document.getElementById('cd-h');
			const mEl = document.getElementById('cd-m');

			function updateCountdown() {
				const now = new Date();
				const target = new Date(now);
				// próximo 00:00 local
				target.setHours(24, 0, 0, 0);

				let diff = target - now;
				if (diff < 0) diff = 0;

				const totalSeconds = Math.floor(diff / 1000);
				const hours = Math.floor(totalSeconds / 3600);
				const minutes = Math.floor((totalSeconds % 3600) / 60);

				if (hEl) hEl.textContent = String(hours).padStart(2, '0');
				if (mEl) mEl.textContent = String(minutes).padStart(2, '0');
			}

			updateCountdown();
			setInterval(updateCountdown, 1000);
		});
	</script>
</span>
	</section></a> -->
	<!-- BARRA SUPERIOR VIP -->


	<div id="page" class="site">

		<a class="skip-link screen-reader-text" href="#content">
			<?php
			/* translators: Hidden accessibility text. */
			_e('Skip to content', 'twentyseventeen');
			?>
		</a>

		<header id="masthead" class="site-header">
			<?php include 'icons.php' ?>
			<?php if (has_nav_menu('top')) : ?>
				<div class="navigation-top">
					<div class="wrap">
						<div class="left">
							<a href="https://www.unisuam.edu.br/">
								<div class="logoHeader"><?php echo $logoUnisuam ?></div>
							</a>
						</div>
						<div class="right">
							<div class="btnMenuMobileTop"><?php echo $menuMobile; ?></div>
							<div class="wrapContentTop">
								<div class="oMenu">
									<?php get_template_part('template-parts/navigation/navigation', 'top'); ?>
									<div class="extras">
										<a href="https://matricula.unisuam.edu.br/">
											<div class="btAmbiente btnMenu btLaranja">&nbsp;&nbsp;&nbsp;CONTINUAR MATRÍCULA&nbsp;&nbsp;&nbsp;</div>
										</a>
										<a href="https://cursos.unisuam.edu.br/selecao">
											<div class="btAmbiente btnMenu btLaranja">&nbsp;&nbsp;&nbsp;INSCREVA-SE&nbsp;&nbsp;&nbsp;</div>
										</a>
										<style>
											.btLaranja {
												background: #fff !important;
												color: #EF7D00 !important;
												border: 2px solid #EF7D00 !important;
												transition: all 0.3s !important;
											}

											.btLaranja:hover {
												background: #EF7D00 !important;
												color: #fff !important;
												border: 2px solid #EF7D00 !important;
												/* sempre laranja */
												transition: all 0.3s !important;
											}
										</style>
										<!-- 
										<div class="btnMenu menuAcess" style="cursor:pointer; opacity: 1;">
											<?php echo $logoAcessTopo ?>
										</div>
										<style>
											.menuAcess:hover {
												opacity: 0.8 !important;
												transition: all 0.3s !important;
											}
										</style>

										<script>
											$(".menuAcess").click(function(){
												window.open("https://login.unisuam.edu.br/login", "_blank");
											});
										</script> -->
										<!-- <div class="wrapLinguas">
											<?php echo do_shortcode('[gtranslate]'); ?>
										</div> -->
									</div>
								</div>
							</div>
						</div>
					</div><!-- .wrap -->
				</div><!-- .navigation-top -->
			<?php endif; ?>
		</header><!-- #masthead -->


		<?php
		if (twentyseventeen_should_show_featured_image()) :
			echo '<div class="single-featured-image-header">';
			echo get_the_post_thumbnail(get_queried_object_id(), 'twentyseventeen-featured-image');
			echo '</div><!-- .single-featured-image-header -->';
		endif;
		?>

		<style>
			#site-navigation {
				position: relative !important;
				text-align: center !important;
				margin: 0 auto !important;
				left: auto !important;
				float: none !important;
			}

			.gt_float_switcher {
				box-shadow: rgba(0, 0, 0, 0) 0 5px 15px !important;
				background: transparent !important;
			}

			.gt_float_switcher .gt-selected {
				background: transparent !important;
			}

			.gt_options a {
				color: #fff !important;
				font-size: 12px;
			}

			.gt_options a img {
				width: 22px;
			}

			.gt-current-lang {
				font-size: 12px;
			}

			.gt-lang-code {
				position: absolute !important;
				display: none !important;
			}

			.gt_float_switcher-arrow {
				display: none !important;
				position: absolute !important;
			}

			.gt_float_switcher .gt_options {
				position: absolute !important;
				top: 45px !important;
				left: 0px !important;
				transition: all .4s;
				width: 140px;
			}

			.wrapLinguas {
				position: relative;
				top: 9px;
				left: 11px;
			}

			.wrapLinguas.lMobile {
				top: 0;
				margin-left: -20px;
			}

			.gt_float_switcher .gt_options a {
				padding-bottom: 10px !important;
			}

			.gt_float_switcher-arrow .gt_arrow_rotate {
				display: none !important;
				position: absolute !important;
			}

			.gt-current-lang img {
				width: 22px;
				float: right;
			}

			@media(max-width:600px) {
				.gt_float_switcher .gt_options {
					position: fixed !important;
					top: 74px !important;
					right: 0px !important;
					transition: all.4s;
					width: 140px;
					left: auto !important;
				}

				.gtranslate_wrapper {
					margin-left: -22px;
					margin-right: -10px;
				}

				.gt-current-lang img {
					width: 25px;
					float: right;
				}

				.OpenMenuMoblile {
					position: relative;
				}

				.wrapBtnMobile {
					width: 50px;
					text-align: center;
					height: 50px;
					background-color: #747b8c;
					line-height: 60px;
					transition: all .4s;
					border-radius: 2px;
					margin-right: -20px;
				}

				.HeaderMobile ul li a i {
					color: #747b8c !important;
				}

				.OpenMenuMoblile i.fal.fa-bars {
					color: #fff !important;
				}

				.LogoMobile img {
					top: 12px;
					width: 65px;
					position: relative;
				}

				.HeaderMobile ul {
					margin-right: -24px;
					position: relative;
				}

			}

			.gt_float_switcher .gt-selected .gt-current-lang span.gt_float_switcher-arrow {
				background-size: 8px;
				margin-left: -4px;
			}

			.gt_options.gt-open {
				background: rgba(0, 0, 0, .3);
				border-radius: 2px;
			}



			a:hover {
				transition: all .3s;
				opacity: 0.8;
			}

			.btAmbiente {
				border: 2px solid #57606F;
				padding: 5px 5px;
				padding-top: 8px;
				padding-bottom: 8px;
				margin-right: 5px;
				position: relative;
				border-radius: 5px;
				top: -2px;
				transition: all 0.3s;
				cursor: pointer;
			}

			.btAmbiente:hover {
				background: #fff;
				color: #000;
				transition: all 0.3s;
			}

			.navigation-top {
				/* background: var(--Expand-Palete-US-Grayscale-US-Dark-Gray-3-US, #20242D);
			box-shadow: 0px 8px 8px 0px rgba(0, 0, 0, 0.16); */
				/* position: fixed; */
			}

			.navigation-top .wrap .left {
				position: relative;
				display: inline-block;
				width: 14%;
				vertical-align: middle;
			}

			.navigation-top .wrap .right {
				position: relative;
				display: inline-block;
				width: 85%;
				vertical-align: middle;
				color: #57606F;
			}

			.navigation-top .wrap .right a {
				color: #57606F;
				font-weight: 400;
			}

			.main-navigation {
				width: 50%;
				display: inline-block;
				text-align: right;
			}

			#top-menu {
				text-align: right;
			}

			.extras {
				display: flex;
				justify-content: space-between;
				align-items: center;
				float: right;
				top: 9px !important;
				position: relative;
				width: 33% !important;
			}

			@media(max-width:490px) {
				.navigation-top .wrap .right a {
					color: #fff;
					font-weight: 400;
					float: none;
				}
				.main-navigation {
					width: 100%;
				}
				.oMenu {
					padding-bottom: 102px;
				}
			}
		</style>

		<div class="topo" id="btnTopo" style="display:none; cursor:pointer;">&#8593;</div>
		<script>
			jQuery(document).ready(function($) {
				let shown = false;
				$(window).on('scroll', function() {
					if (!shown && $(window).scrollTop() > 50) {
						$('#btnTopo').fadeIn();
						shown = true;
					}
				});
				$('#btnTopo').on('click', function() {
					$('html, body').animate({
						scrollTop: 0
					}, 500);
				});
			});
		</script>
		<style>
			.topo#btnTopo {
				width: 50px;
				height: 50px;
				position: fixed;
				right: 20px;
				bottom: 90px;
				background: rgba(255, 140, 0, 0.8);
				color: #fff;
				padding: 12px 18px;
				border-radius: 50%;
				font-size: 28px;
				z-index: 9999;
				transition: opacity .3s;
				opacity: 0.8;
				box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
				line-height: 24px;

			}

			.topo#btnTopo:hover {
				opacity: 1;
			}
		</style>

		<script>
			// btn mobbile
			$(".btnMenuMobileTop").click(function() {
				$(".wrapContentTop").slideToggle();
			});
		</script>

		<style>
			.btnMenuMobileTop {
				top: 2% !important;
			}
			@media (max-width: 768px) {
			    .wrapInfos {
			        margin-top: 0px !important;
			    }
			    .oMenu {
			        top: 0px;
			    }
		        .extras {
			        display: inline-block !important;
			        float: right;
			        position: absolute !important;
			        bottom: 0 !important;
			        top: auto !important;
			        left: auto !important;
			        margin-bottom: -5px;
			    }
			}
		</style>

		<div class="site-content-contain">
			<div id="content" class="site-content">