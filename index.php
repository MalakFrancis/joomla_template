<?php

// ── 1. DOCUMENT SETUP ──────────────────────────────────────────────────
$doc = JFactory::getDocument();
$doc->setGenerator('');
require_once __DIR__ . '/r9_image.php';

// Remove legacy Joomla scripts (MooTools, jQuery, Bootstrap 2)
unset($doc->_scripts[JURI::root(true) . '/media/system/js/mootools-more.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/mootools-core.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/core.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/modal.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery.min.js']);
unset($doc->_scripts[JURI::root(true) . '/media/system/js/caption.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery-noconflict.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/bootstrap.min.js']);
unset($doc->_scripts[JURI::root(true) . '/media/jui/js/jquery-migrate.min.js']);
$this->_script['text/javascript'] = preg_replace('%jQuery\(window\)\.on\(\'load\',\s*function\(\)\s*\{\s*new\s*JCaption\(\'img.caption\'\)\;\s*\}\)\;\s*%', '', "");

// ── 2. CSS ─────────────────────────────────────────────────────────────
$doc->addStyleSheet('https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css');
$doc->addStyleSheet('https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css');
$doc->addStyleSheet(JURI::base() . '/templates/' . $this->template . '/css/style.css', $type = 'text/css', $media = 'screen,projection');

// ── 3. JS (load order matters) ─────────────────────────────────────────
$doc->addScript('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), array('defer' => true));
$doc->addScript('https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js',              array(), array('defer' => true));
$doc->addScript('https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js',                array(), array('defer' => true));
$doc->addScript('https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js',                        array(), array('defer' => true));
$doc->addScript(JURI::base() . '/templates/' . $this->template . '/js/plugins.js', 'text/javascript');
$doc->addScript(JURI::base() . '/templates/' . $this->template . '/js/main.js',    'text/javascript');

// ── 4. MENU / PAGE CLASS ───────────────────────────────────────────────
$app        = JFactory::getApplication();
$menus      = $app->getMenu();
$activeMenu = $menus->getActive();
$cls        = $activeMenu->params->get('menu-anchor_css');

// ── 5. CANONICAL TAG (SEO) ─────────────────────────────────────────────
$uri       = JUri::getInstance();
$canonical = $uri->getScheme() . '://' . $uri->getHost() . $uri->getPath();
$canonical = str_replace('/index.php', '', $canonical);
if ($canonical !== $uri->getScheme() . '://' . $uri->getHost()) {
    $canonical = rtrim($canonical, '/');
}
$headData     = $doc->getHeadData();
$hasCanonical = false;
if (!empty($headData['links'])) {
    foreach ($headData['links'] as $link => $attrs) {
        if (isset($attrs['relation']) && $attrs['relation'] === 'canonical') {
            $hasCanonical = true;
            break;
        }
    }
}
if (!$hasCanonical) {
    $doc->addCustomTag('<link rel="canonical" href="' . htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') . '" />');
}

// ── 6. SVG INCLUDE HELPER ──────────────────────────────────────────────
$svgDir = __DIR__ . '/svg';
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="preload" as="style" href="https://fonts.googleapis.com/css?family=Cairo:400,600,700|Roboto:400,700|Roboto+Slab:100,200,400,700&display=swap" onload="this.rel='stylesheet'">
	<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cairo:400,600,700|Roboto:400,700|Roboto+Slab:400,700&display=swap"></noscript>

	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-N8Q2F9');</script>
	<!-- End Google Tag Manager -->

	<jdoc:include type="head" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
</head>

<body class="body-<?php echo $cls ?>">
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N8Q2F9"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<!-- ── PRELOADER ──────────────────────────────────────────────── -->
	<div id="site-preloader" aria-hidden="true">
		<img src="<?php echo JUri::root(); ?>templates/r9/images/preloader.gif" alt="Loading" />
	</div>

	<!-- ── HEADER ─────────────────────────────────────────────────── -->
	<jdoc:include type="modules" name="header" style="none" />

	<!-- ── OVERLAY NAVIGATION ─────────────────────────────────────── -->
	<div class="overlay">
		<span class="lnr lnr-cross menu-close"><img src="<?php echo JURI::base(); ?>templates/r9/images/cancel.png" alt="Close menu" /></span>

		<!-- Main menu -->
		<nav class="overlay__single" data-nav="main-nav">
			<img class="overlay__single--item" src="<?php echo JURI::base(); ?>templates/r9//images/furnitures/lamp-3.png" alt="Navigation lamp">
			<jdoc:include type="modules" name="mainmenu" style="none" />
			<div class="overlay__single--r9-logo"><a href="<?php echo JURI::base(); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 19.493 33.378">
					<g class="overlay__r9-logo--1" transform="translate(-23 -3.13)">
						<path class="overlay__r9-logo--2" d="M24.293,7.752V33.574a3.356,3.356,0,0,1,3.43,3.277H39.3a3.357,3.357,0,0,1,3.43-3.277l.058,0V7.749l-.058,0A3.356,3.356,0,0,1,39.3,4.474H27.723A3.357,3.357,0,0,1,24.293,7.752Z" transform="translate(-0.793 -0.844)"></path>
						<g transform="translate(29.123 11.271)">
							<path class="overlay__r9-logo--3" d="M115.027,27.573a2.048,2.048,0,0,1-.826.588,3.7,3.7,0,0,1-1.423.229,3.4,3.4,0,0,1-2.235-.6,2.5,2.5,0,0,1-.7-1.993V20.956q0-2.789,3.644-2.79a4.477,4.477,0,0,1,2.79.717,2.46,2.46,0,0,1,.911,2.053v11.2a2.5,2.5,0,0,1-.911,2.053,4.388,4.388,0,0,1-2.79.737,4.248,4.248,0,0,1-2.676-.737,2.463,2.463,0,0,1-.94-2.053v-2.83h2.107v2.83a1.209,1.209,0,0,0,.384.957,1.65,1.65,0,0,0,1.125.339,1.7,1.7,0,0,0,1.153-.339,1.209,1.209,0,0,0,.384-.957V27.573Zm0-6.6a1.185,1.185,0,0,0-.37-.977,1.849,1.849,0,0,0-1.167-.3,1.882,1.882,0,0,0-1.153.279,1.2,1.2,0,0,0-.356,1V25.72q0,1.176,1.509,1.176,1.423,0,1.537-.977V20.976Z" transform="translate(-109.846 -18.166)"></path>
						</g>
					</g>
				</svg></a>
			</div>
		</nav>

		<!-- Our Services sub-nav -->
		<nav class="overlay__single d-none our-services-nav" data-nav="our-services-nav">
			<img class="overlay__single--item" src="<?php echo JURI::base(); ?>templates/r9//images/furnitures/lamp-3.png" alt="Navigation lamp">
			<a class="overlay__single--back" href="#" data-target="main-nav">
				<span class="lnr lnr-chevron-left"><img alt="Back" src="<?php echo JURI::base(); ?>templates/r9/images/left-arrow.png"></span>
				our services
			</a>
			<ul class="overlay__single--list-svgs">
				<li class="overlay__single--list-svg service-web">
					<a href="#">
						<?php include $svgDir . '/icon-web.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg service-branding">
					<a href="#">
						<?php include $svgDir . '/icon-branding.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg service-digital">
					<a href="#">
						<?php include $svgDir . '/icon-digital.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg service-ecommerce">
					<a href="#">
						<?php include $svgDir . '/icon-ecommerce.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg service-apps">
					<a href="#">
						<?php include $svgDir . '/icon-apps.svg.php'; ?>
					</a>
				</li>
			</ul>
			<div class="other-services">
				<h5 class="overlay__single--back">we also provide</h5>
				<jdoc:include type="modules" name="other-services" style="none" />
			</div>
		</nav>

		<!-- Our Work sub-nav (reuses the same SVG icons) -->
		<nav class="overlay__single d-none our-works-nav" data-nav="our-works-nav">
			<img class="overlay__single--item" src="<?php echo JURI::base(); ?>templates/r9//images/furnitures/lamp-3.png" alt="Navigation lamp">
			<a class="overlay__single--back" data-target="main-nav" href="#">
				<span class="lnr lnr-chevron-left"><img alt="Back" src="<?php echo JURI::base(); ?>templates/r9/images/left-arrow.png"></span>
				our work
			</a>
			<ul class="overlay__single--list-svgs">
				<li class="overlay__single--list-svg work-web">
					<a title="Web design Portfolio" href="#">
						<?php include $svgDir . '/icon-web.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg work-branding">
					<a title="Branding and logos Portfolio" href="#">
						<?php include $svgDir . '/icon-branding.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg work-digital">
					<a title="Digital Marketing Portfolio" href="#">
						<?php include $svgDir . '/icon-digital.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg work-ecommerce">
					<a title="Ecommerce development Portfolio" href="#">
						<?php include $svgDir . '/icon-ecommerce.svg.php'; ?>
					</a>
				</li>
				<li class="overlay__single--list-svg work-apps">
					<a title="Mobile App Development Portfolio" href="#">
						<?php include $svgDir . '/icon-apps.svg.php'; ?>
					</a>
				</li>
			</ul>
		</nav>
	</div>
	<!-- ── END OVERLAY NAVIGATION ─────────────────────────────────── -->

	<div class="side-open"></div>

	<!-- ── MAIN CONTENT ───────────────────────────────────────────── -->
	<main class="scrollify" id="home-main-content" role="main">
		<span id="top"></span>
		<div class="scrollify__buttons">
			<span class="scrollify__buttons--prev"></span><span class="scrollify__buttons--center"></span>
			<span class="scrollify__buttons--next"></span>
		</div>
		<div class="scrollify__content">
			<!-- NOTE: This <div> must be empty in case of [data-scrollify-bg-type="color"], unless it's [data-scrollify-bg-type="image"] then place images as a direct childs to cach them in the browser-->
			<div class="scrollify__background"></div>
			<!-- WEB DESIGN SERVICE SEC-->
			<jdoc:include type="modules" name="content-top" style="none" />
			<jdoc:include type="message" />
			<jdoc:include type="component" />
		</div>
	</main>
	<!-- ── END MAIN CONTENT ───────────────────────────────────────── -->

	<jdoc:include type="modules" name="content-bottom" style="none" />
	<jdoc:include type="modules" name="footer" style="none" />

</body>
</html>
