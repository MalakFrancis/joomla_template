<?php defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
$document = JFactory::getDocument();

  $item = $this->item;
  $atts = json_decode($item->attribs);
  $title = $item->title;
  $cover = $atts->web_cover;
  $segment = $atts->web_segment;
  if ($atts->branding_color_text){
    $text_color= "style='color:".$atts->branding_color_text.";'";
  }else{
    $text_color="";
  }

// === URL ===
$uri = Uri::getInstance();
$url = $uri->toString();

// === OG / Twitter meta ===
$ogDescription = $document->getDescription();
if (empty($ogDescription) && !empty($atts->branding_intro)) {
    $ogDescription = mb_substr(strip_tags($atts->branding_intro), 0, 300);
}

$document->setMetaData('og:type',        'article',               'property');
$document->setMetaData('og:site_name',   'Road9 Media',           'property');
$document->setMetaData('og:title',       $document->getTitle(),   'property');
$document->setMetaData('og:description', $ogDescription,          'property');
$document->setMetaData('og:url',         $url,                    'property');
$document->setMetaData('og:image',       $atts->web_cover ?? '',  'property');

$document->setMetaData('twitter:card',        'summary_large_image');
$document->setMetaData('twitter:site',        '@Road9Media');
$document->setMetaData('twitter:title',       $document->getTitle());
$document->setMetaData('twitter:description', $ogDescription);
$document->setMetaData('twitter:image',       $atts->web_cover ?? '');

// === JSON-LD Schema: CreativeWork ===
$schemaDescription = mb_substr(strip_tags($atts->branding_intro ?? ''), 0, 300);

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CreativeWork',
    '@id'         => $url,
    'name'        => $title,
    'url'         => $url,
    'description' => $schemaDescription,
    'image'       => $atts->web_cover ?? '',
    'genre'       => $atts->web_segment ?? '',
    'author'      => [
        '@type' => 'Organization',
        'name'  => 'Road9 Media',
        'url'   => 'https://www.road9.media',
    ],
    'creator'     => [
        '@type' => 'Organization',
        'name'  => 'Road9 Media',
        'url'   => 'https://www.road9.media',
    ],
];
?>
<script type="application/ld+json">
<?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<main class="inner__main scrollify" id="branding-single-project" role="main">
  <section class="scrollify__section web-app">
    <header class="web-app__header branding-header jarallax" data-jarallax-speed="0.5" style="background-image: url('<?php echo $cover ?>');\" >
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <div class="web-app__info">
              <div class="branding-logo mb-5">
              	<img  class="img-fluid" src="<?php echo $atts->branding_logo ?>" alt="<?php echo $title ?>">
              </div>/
              <h1 class="web-app__title"><?php echo $title ?></h1>
              <p class="web-app__desc px-5"><?php echo $atts->branding_intro ?></p>
            </div>
          </div>
        </div>
      </div>
    </header>
  </section>
  
  <section class="pb-0 pb-md-5 section__service scrollify__section branding-story" style="background-image: url('<?php echo $atts->branding_background ?>');">
    <div class="container branding-story-container">
		<div class="row">
			<div class="col-12 col-md-12 col-lg-6 col-xl-5 text-center mb-sm-5 mb-lg-0">
				<div class="branding-progress">
					<img src="<?php echo $atts->branding_process ?>" alt="<?php echo $title ?>">
				</div>
			</div>
			<div class="col-12 col-md-12 offset-lg-0 col-lg-6 col-xl-7 d-flex flex-column justify-content-center px-5" data-paroller-factor="-0.1" data-paroller-factor-md="0.05" data-paroller-factor-sm="0.003" data-paroller-factor-xs="0.0001" data-paroller-type="foreground" data-paroller-transition="all 0.6s ease-out">
				<h3 data-aos="fade-up"><?php echo $atts->branding_story_title ?></h3>
				<div data-aos="fade-up" class="branding-progress-text"><?php echo $atts->branding_story_text; ?></div>
			</div>
		</div>
    </div>
  </section>
  

  <section class="scrollify__section branding-prototypes" data-scrollify-bg="<?php echo $atts->branding_color ?>" data-scrollify-bg-type="color">
		<div class="row p-0 mx-0 smallmargin py-5 my-5">
			<div class="text-center text-sm-left col-12 col-md-12 col-lg-6 col-xl-5 p-0 pr-sm-3 pr-0 mb-5 m-lg-0">
				<div class="text-block">
					<h2 <?php echo $text_color ?> class="inner__title" data-aos="fade-up"><?php echo $atts->branding_block1_title; ?></h2>
					<div <?php echo $text_color ?> class="inner__description m-0 mb-5 pb-0 pb-sm-5 px-5 px-sm-0" data-aos="fade-up" <?php echo $text_color ?>><?php echo $atts->branding_block1_text ?></div>
				</div>
				<img src="<?php echo $atts->branding_block1_mockup2 ?>" class="mt-0 mt-lg-5 img-fluid mb-5 py-5" alt="<?php echo $title ?>" data-aos="fade-up"/>
			</div>
			<div class="col-12 col-md-12 col-lg-6 col-xl-7 p-0 pl-0 pl-sm-3 m-lg-0 mt-5 text-sm-right text-center" >
				<img class="img-fluid" src="<?php echo $atts->branding_block1_mockup1 ?>" alt="<?php echo $title ?>" data-paroller-direction="vertical" data-paroller-factor="-0.12" data-paroller-factor-md="-0.08" data-paroller-factor-sm="-0.005" data-paroller-factor-xs="-0.0003" data-paroller-type="foreground" data-paroller-transition="all 0.6s ease-out">
			</div>
		</div>
    <div class="row smallmargin w-100 m-0 p-0 d-flex flex-column-reverse flex-lg-column py-5">
      <div class="col-12 text-center w-100 m-0 p-0 mb-5">
        <div>
          <img class="img-fluid " data-aos="fade-up" src="<?php echo $atts->branding_block2_mockup1 ?>" alt="<?php echo $title ?>">
          <?php if ($atts->branding_block2_mockup2): ?>
            <img class="img-fluid  mt-5 pt-5" data-aos="fade-up" src="<?php echo $atts->branding_block2_mockup2 ?>" alt="<?php echo $title ?>">
          <?php endif; ?>
        </div>
      </div>
      <div class="col-12 col-sm-8 col-md-7 px-0 px-sm-5">
        <div class="brochure text-left mt-2">
          <h2 class="brochure__title font-weight-light" data-aos="fade-up" <?php echo $text_color ?>><?php echo $atts->branding_block2_title ?></h2>
          <div class="brochure__content">
            <p class="font-size-sm pb-5 mb-5" data-aos="fade-up" <?php echo $text_color ?>><?php echo $atts->branding_block2_text ?></p>
          </div>
        </div>
      </div>
    </div>
    <div class="row mt-5 pt-5 w-100 m-0 p-0 py-5 my-5">
        <div class="flex-column col-12 col-md-9 offset-md-1 col-lg-5 offset-lg-0 col-xl-4 pr-5 p-5">
          <div class="brochure mb-5 text-left align-items-start p-0">
            <h2 class="brochure__title font-weight-light" data-aos="fade-up" <?php echo $text_color ?>><?php echo $atts->branding_block3_title ?></h2>
            <div class="brochure__content">
              <p class="font-size-sm" data-aos="fade-up" <?php echo $text_color ?>><?php echo $atts->branding_block3_text ?></p>
            </div>
          </div>
          <div data-aos="fade-up" class="w-100">
            <img class="img-fluid pt-5" src="<?php echo $atts->branding_elements ?>" alt="<?php echo $title ?>">
          </div>          
        </div>
        <div class="col-12 col-lg-7 col-xl-8 text-md-right text-center p-0 m-0 mt-5 mt-lg-0">
          <div data-paroller-direction="vertical" data-paroller-factor="-0.075" data-paroller-factor-md="-0.05" data-paroller-factor-sm="-0.0025" data-paroller-factor-xs="-0.0001" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img class="img-fluid mb-5" src="<?php echo $atts->branding_block3_mockup1 ?>" alt="<?php echo $title ?>">
            <?php if ($atts->branding_block3_mockup2): ?>
              <img class="img-fluid mb-5" src="<?php echo $atts->branding_block3_mockup2 ?>" alt="<?php echo $title ?>">
            <?php endif; ?>
          </div>
        </div>
    </div>
  </section>
 




<!--   <section class="scrollify__section more-projects" data-scrollify-bg="#312723">
    <div class="container">
      <div class="row">
        <div class="col-12 col-sm-10 offset-sm-1 col-md-6 offset-md-3 col-lg-4 offset-lg-4">
          <h3 class="more-projects__title">more brands
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 186.268 10.205">
              <g transform="translate(1023.828 -3564)">
                <line class="more-projects__title-line-1" x2="161.632" transform="translate(-1011.809 3569.051)"></line>
                <g class="more-projects__title-line-1" transform="translate(-1018.726 3564) rotate(45)">
                  <rect class="more-projects__title-line-2" width="7.216" height="7.216"></rect>
                  <rect class="more-projects__title-line-3" x="0.5" y="0.5" width="6.216" height="6.216"></rect>
                </g>
                <g class="more-projects__title-line-1" transform="translate(-842.663 3564) rotate(45)">
                  <rect class="more-projects__title-line-2" width="7.216" height="7.216"></rect>
                  <rect class="more-projects__title-line-3" x="0.5" y="0.5" width="6.216" height="6.216"></rect>
                </g>
              </g>
            </svg>
          </h3>
        </div>
      </div>
    </div>
    <div class="container p-0 p-sm-5">
        <div class="mx-5 brochure text-left brochure__bg--white shadow__md--right-bottom mt-2 p-0 p-sm-5" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.6s ease-out">
          <div class="brochure__content">
            <?php echo JHtml::_('content.prepare', "{loadposition moreprojects, none}");?>
          </div>
        </div>
    </div>
  </section> -->
  
  <section class="scrollify__section item-navigation">
    <?php echo $this->item->pagination; ?>
  </section>
</main>
