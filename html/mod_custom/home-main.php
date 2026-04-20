<?php defined('_JEXEC') or die;

// ── OG & Twitter Card Tags (Homepage) ─────────────────────────────────
$doc = JFactory::getDocument();
$ogImage = JURI::base() . 'templates/r9/images/logos/og.png';
$doc->addCustomTag('<meta property="og:title" content="' . htmlspecialchars($doc->getTitle(), ENT_QUOTES, 'UTF-8') . '" />');
$doc->addCustomTag('<meta property="og:description" content="' . htmlspecialchars($doc->getDescription(), ENT_QUOTES, 'UTF-8') . '" />');
$doc->addCustomTag('<meta property="og:image" content="' . $ogImage . '" />');
$doc->addCustomTag('<meta property="og:url" content="' . JURI::base() . '" />');
$doc->addCustomTag('<meta property="og:type" content="website" />');
$doc->addCustomTag('<meta property="og:site_name" content="Road9 Media" />');
$doc->addCustomTag('<meta name="twitter:card" content="summary_large_image" />');
$doc->addCustomTag('<meta name="twitter:title" content="' . htmlspecialchars($doc->getTitle(), ENT_QUOTES, 'UTF-8') . '" />');
$doc->addCustomTag('<meta name="twitter:description" content="' . htmlspecialchars($doc->getDescription(), ENT_QUOTES, 'UTF-8') . '" />');
$doc->addCustomTag('<meta name="twitter:image" content="' . $ogImage . '" />');

// ── Structured Data / Schema (Homepage) ────────────────────────────────
$siteUrl    = rtrim(JURI::base(), '/');
$siteName   = 'Road9 Media';
$siteDesc   = htmlspecialchars($doc->getDescription(), ENT_QUOTES, 'UTF-8');
$siteLogo   = $siteUrl . '/templates/r9/images/logo.webp';
$sitePhone  = '+201277731729';

$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'        => 'Organization',
            '@id'          => $siteUrl . '/#organization',
            'name'         => $siteName,
            'url'          => $siteUrl . '/',
            'logo'         => [
                '@type' => 'ImageObject',
                'url'   => $siteLogo,
            ],
            'description'  => $doc->getDescription(),
            'foundingDate' => '2008',
            'sameAs'       => [
                'https://www.facebook.com/road9media',
                'https://instagram.com/road9media',
                'https://www.linkedin.com/company/road9media/',
            ],
            'contactPoint' => [
                '@type'             => 'ContactPoint',
                'telephone'         => $sitePhone,
                'contactType'       => 'sales',
                'areaServed'        => ['EG', 'AE', 'SA', 'KW'],
                'availableLanguage' => ['English', 'Arabic'],
            ],
        ],
        [
            '@type'     => 'LocalBusiness',
            '@id'       => $siteUrl . '/#localbusiness',
            'name'      => $siteName,
            'image'     => $siteLogo,
            'url'       => $siteUrl . '/',
            'telephone' => $sitePhone,
            'address'   => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Cairo',
                'addressCountry'  => 'EG',
            ],
            'priceRange' => '$$',
        ],
        [
            '@type'     => 'WebSite',
            '@id'       => $siteUrl . '/#website',
            'url'       => $siteUrl . '/',
            'name'      => $siteName,
            'publisher' => ['@id' => $siteUrl . '/#organization'],
        ],
    ],
];

$doc->addCustomTag('<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>');
?>
		<!-- MAIN SEC-->
		<section class="home__main" id="home">
			<!--
				Video: hidden via CSS below 1200px.
				preload="none" prevents mobile from downloading the 1.9MB files.
				R9VideoAspectRatio.init() in main.js handles sizing on desktop.
				JS below starts playback only when the video is visible (desktop).
			-->
			<video class="home__main--video" loop muted playsinline preload="none"
				data-src-webm="<?php echo JURI::base(); ?>images/video.webm"
				data-src-mp4="<?php echo JURI::base(); ?>images/video.mp4"
				poster="<?php echo JURI::base(); ?>templates/r9/images/street-9.jpg">
			</video>

			<div class="home__main--container" >
				<a class="home__main--logo" href="<?php echo JURI::base(); ?>"><img src="<?php echo JURI::base(); ?>templates/r9/images/logo.webp" style="max-width: 115px;" alt="Road9 Media"></a>
				<h1 class="home__main--title">Driving Corporate Growth with Creative Web Design, Branding & Digital Marketing</h1>
				<div class="home__main--banner d-none d-md-block">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 473.999 29.999">
						<g transform="translate(0 0)">
							<text class="banner-3" transform="translate(237 20)">
								<tspan>Growing businesses since 2008</tspan>
							</text>
							<path class="banner-1" d="M473.5,15.5a10,10,0,0,1-10,10v4H10.5v-4a10,10,0,0,1,0-20V.5h453v5A10,10,0,0,1,473.5,15.5Z"></path>
							<rect class="banner-2" width="5.914" height="5.914" transform="translate(16.817 10.817) rotate(45)"></rect>
							<rect class="banner-2" width="5.914" height="5.914" transform="translate(457.814 10.814) rotate(45)"></rect>
						</g>
					</svg>
				</div>
				<div class="home__main--banner d-block d-md-none">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 267.897 57.999">
						<g transform="translate(-40.139 0.5)">
							<path class="banner-1" d="M307.4,29.5c0,5.52-5.286,10-9.334,10v18H49.833v-18c-4.048,0-9.334-4.48-9.334-10s5.286-10,9.334-10V.5h248.23v19C302.112,19.5,307.4,23.979,307.4,29.5Z" transform="translate(0.139 -0.5)"></path>
							<path class="banner-2" d="M0,0,5.534.38l.38,5.534L.38,5.534Z" transform="translate(54.719 24.499) rotate(45)"></path>
							<path class="banner-2" d="M0,0,5.534.38l.38,5.534L.38,5.534Z" transform="translate(292.265 24.499) rotate(45)"></path>
							<text class="banner-3" transform="translate(174.138 22.5)">
								<tspan x="0" y="0">Growing businesses</tspan>
								<tspan x="0" y="20">since 2008</tspan>
							</text>
						</g>
					</svg>
				</div><a class="home__main--down" href="#navbar">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 55.414 55.414">
						<g transform="translate(0 0)">
							<rect class="main-down-arrow-1"></rect>
							<path class="main-down-arrow-2" d="M38.707,30.707l-11,11-11-11"></path>
						</g>
					</svg></a>
			</div>
		</section>
		<!-- MAIN SEC END //-->
