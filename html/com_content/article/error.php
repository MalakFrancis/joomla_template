<?php defined('_JEXEC') or die; 
  $item = $this->item;
  $title = $item->title;
  $text = strip_tags($item->introtext);
  $images = json_decode($item->images);
  $img1 = $images->image_intro;
  $img2 = $images->image_fulltext;

use Joomla\CMS\Uri\Uri;
$uri = Uri::getInstance();
$url = $uri->toString();

$doc = JFactory::getDocument();

// === OG meta (no schema for error page) ===
$doc->setMetaData('og:type',      'website',          'property');
$doc->setMetaData('og:site_name', 'Road9 Media',      'property');
$doc->setMetaData('og:title',     $doc->getTitle(),   'property');
$doc->setMetaData('og:url',       $url,               'property');

if (!empty($img2)) {
    $doc->setMetaData('og:image', JURI::base() . ltrim($img2, '/'), 'property');
}

$doc->setMetaData('twitter:card',  'summary');
$doc->setMetaData('twitter:site',  '@Road9Media');
$doc->setMetaData('twitter:title', $doc->getTitle());
?>
<main class="inner__main" id="about-main" role="main"> 
  <section class="section__service scrollify__section text-center mt-5" id="error_page">
    <h1 class="inner__title"><?php echo $title ?></h1>
    <div class="brochure__content"><p><?php echo $text ?></p></div>
    <div class="links">
      <a class="brochure__link" href="<?php echo JURI::base(); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
          <g transform="translate(0 0.7)">
            <path class="brochure-button-arrow-1" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(136 -0.701)"></path>
            <path class="brochure-button-arrow-2" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(145 2.299)"></path>
            <g transform="translate(1.037 0.3)">
              <text class="brochure-button-arrow-3" transform="translate(120 34)">
                <tspan x="-43.127" y="0">check around</tspan>
              </text>
              <g transform="translate(1105 1249.356) rotate(180)">
                <g transform="translate(981.624 1226.352) rotate(180)">
                  <path class="brochure-button-arrow-5" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                  <path class="brochure-button-arrow-4" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                </g>
              </g>
            </g>
          </g>
        </svg>
      </a>
    </div>
    <img src="<?php echo $img2 ?>" alt="Page not found" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out" />
  </section>
</main>
