<?php defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
$document = JFactory::getDocument();
$document->addStyleSheet("https://unpkg.com/aos@2.3.1/dist/aos.css");

  $item = $this->item;
  $atts = json_decode($item->attribs);
  $title = $item->title;
  $cover = $atts->web_cover;
  $segment = $atts->web_segment;
  $services = $atts->web_services;

// === URL ===
$uri = Uri::getInstance();
$url = $uri->toString();

// === OG / Twitter meta ===
$ogDescription = $document->getDescription();
if (empty($ogDescription) && !empty($atts->web_intro)) {
    $ogDescription = mb_substr(strip_tags($atts->web_intro), 0, 300);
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
$schemaDescription = mb_substr(strip_tags($atts->web_intro ?? ''), 0, 300);
$schemaKeywords    = !empty($atts->web_services) ? implode(', ', $atts->web_services) : '';

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CreativeWork',
    '@id'         => $url,
    'name'        => $title,
    'url'         => $url,
    'description' => $schemaDescription,
    'image'       => $atts->web_cover ?? '',
    'genre'       => $atts->web_segment ?? '',
    'keywords'    => $schemaKeywords,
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
<main class="inner__main scrollify" id="" role="main">
  <section class="scrollify__section web-app">
    <header class="web-app__header jarallax" data-jarallax-speed="0.5" style="background-image: url('<?php echo $cover ?>');\" >
      <div class="container">
        <div class="row">
          <div class="col-12 col-md-5 offset-md-7">
            <div class="web-app__info">
              <h1 class="web-app__title pb-0 mb-0"><?php echo $title ?></h1>
              <div class="digital_services mb-5">
                <?php foreach ($services as $key => $service):?>
                  <div class="digital_service_item">
                  <?php echo $service ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <p class="web-app__desc"><?php echo $atts->web_intro ?></p>
	<?php if ($atts->web_url): ?>
              <a class="web-app__launch-button aos-init" href="<?php echo $atts->web_url ?>" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
                  <g transform="translate(0.5 0.5)">
                    <path class="web-app__launch-button--1" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(135.5 -0.501)"></path>
                    <path class="web-app__launch-button--2" d="M-139.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H52.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-131.649C-131.649,6.445-135.164,9.644-139.5,9.644Z" transform="translate(144.837 2.13)"></path>
                    <g>
                      <text class="web-app__launch-button--3" transform="translate(80 34)">
                        <?php if ($atts->web_url_text){
                          $ctatext = $atts->web_url_text;
                        }else{
                          $ctatext = "Visit website";
                        }
                        ?>
                        <tspan x="0" y="0"><?php echo $ctatext ?></tspan>
                      </text>
                      <g transform="translate(1092.649 1249.356) rotate(180)">
                        <g transform="translate(981.624 1226.352) rotate(180)">
                          <path class="web-app__launch-button--2" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                          <path class="web-app__launch-button--4" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                        </g>
                      </g>
                    </g>
                  </g>
                </svg></a>
	<?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </header>
    <main class="web-app__content" role="main">
      <div class="container">
        <div class="row">
          <div class="col-12 col-md-7">
            <div class="web-app__screenshot">
              <img src="<?php echo $atts->web_screenshot ?>" alt="<?php echo $title ?>" data-paroller-factor="0.1" data-paroller-factor-sm="0.0001" data-paroller-factor-xs="0.0001" data-paroller-type="foreground" data-paroller-transition="all 0.7s ease-out">
            </div>
          </div>
          <?php if ($atts->web_client_text): ?>
          <div class="col-12 col-sm-10 offset-sm-0 col-md-5 offset-md-0">
            <div class="web-app__client aos-init">
              <h3 data-aos="fade-up" data-aos-once="true"><?php echo $atts->web_client_title ?></h3>
              <p data-aos="fade-up" data-aos-once="true"><?php echo $atts->web_client_text ?></p>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </section>
  <section class="scrollify__section web-app__data d-none d-md-block">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
          <div class="row web-app__data--content">
            <div class="col-6 offset-3 col-sm-4 offset-sm-0">
              <h4 data-aos="fade-in">segment</h4>
              <p data-aos="fade-in"><?php echo $atts->web_segment ?></p>
            </div>
            <div class="col-6 offset-3 col-sm-4 offset-sm-0">
              <h4 data-aos="fade-in">type</h4>
              <p data-aos="fade-in"><?php echo $atts->web_type ?></p>
            </div>
            <div class="col-6 offset-3 col-sm-4 offset-sm-0">
              <h4 data-aos="fade-in">market</h4>
              <p data-aos="fade-in"><?php echo $atts->web_market ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  <section class="scrollify__section web-app__challenge" data-scrollify-bg="<?php echo $atts->web_color ?>" data-scrollify-bg-type="color">
    <div class="web-app__challenge--content">
      <div class="section__image section__image--right">
        <img src="<?php echo $atts->web_about_img ?>" alt="challenges"></div>
      <div class="brochure brochure__float--left brochure__bg--green shadow__md--left-bottom text-left align-items-start" data-paroller-factor="-0.1" data-paroller-factor-sm="0.0001" data-paroller-factor-xs="0.0001" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
        <h2 class="brochure__title font-weight-light"><?php echo $atts->web_about_title ?></h2>
        <div class="brochure__content">
          <p class=""><?php echo $atts->web_about_text ?></p>
        </div>
      </div>
    </div>
  </section>
 




  <section class="scrollify__section web-app__ui-components" data-scrollify-bg="<?php echo $atts->web_color ?>" data-scrollify-bg-type="color">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-7 col-lg-6 col-xl-7">
          <div data-paroller-direction="vertical" data-paroller-factor="-0.075"  data-paroller-factor-md="-0.05" data-paroller-factor-sm="0.0001" data-paroller-factor-xs="0.0001" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img class="img-fluid" src="<?php echo $atts->web_desktop1 ?>" alt="<?php echo $title ?>">
          </div>
        </div>
        <div class="col-12 col-md-5 col-lg-6 col-xl-5 pl-lg-5 p-sm-5">
          <div class="brochure text-left align-items-start p-0">
            <h2 class="brochure__title font-weight-light"  data-aos="fade-up"><?php echo $atts->web_block1_title ?></h2>
            <div class="brochure__content"  data-aos="fade-up">
              <p class=""><?php echo $atts->web_block1_text ?></p>
            </div>
            <div class="responsive-screen-wrapper mt-5" data-aos="fade-up">
              <div class="responsive-screen">
                <img class="img-fluid" src="<?php echo $atts->web_responsive ?>" alt="<?php echo $title ?>">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mb-0 d-flex flex-column-reverse">
        <?php if ($atts->web_gif): ?>
        <div class="col-12">
            <!-- <img class="img-fluid" src="<?php echo $atts->web_gif ?>" alt="<?php echo $title ?>"> -->
            <?php
            $vlink = $atts->web_gif;
            $vid = substr(parse_url($vlink, PHP_URL_PATH), 1); 
            ?>
               
          <div class="ux-video-container">
            <div class="web_video_container" style="padding:55.9% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/<?php echo $vid ?>?autoplay=1&loop=1&color=ffffff&title=0&byline=0&portrait=0&quality=720p" style="position:absolute;top:0;left:0;width:100%;height:100%;" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe></div><script src="https://player.vimeo.com/api/player.js"></script>
               
          </div>
        </div>
        <?php endif; ?>
        <div class="px-5">
          <div class="brochure text-left mt-2">
            <h2 class="brochure__title font-weight-light" data-aos="fade-up"><?php echo $atts->web_block2_title ?></h2>
            <div class="brochure__content" data-aos="fade-up">
              <p class=""><?php echo $atts->web_block2_text ?></p>
            </div>
          </div>
        </div>
      </div>
      <div class="row smallmargin">
        <div class="flex-column col-12 col-md-12 col-lg-5 col-xl-4 px-5">
          <div class="brochure pl-5 pl-sm-0 mb-5 text-left align-items-start">
            <h2 class="brochure__title font-weight-light" data-aos="fade-up"><?php echo $atts->web_block3_title ?></h2>
            <div class="brochure__content bottom-web-text" data-aos="fade-up">
              <?php echo $atts->web_block3_text ?>
            </div>
          </div>
          <?php if ($atts->web_ui):?>
          <div data-aos="fade-up" class="w-100 text-center">
            <img class="img-fluid ui-img mt-5 pt-5" src="<?php echo $atts->web_ui ?>" alt="<?php echo $title ?>">
          </div>
          <?php endif; ?>
        </div>
        <div class="col-12 col-md-12 col-lg-7 col-xl-8">
          <div data-aos="fade-up">
            <img class="img-fluid mb-5" src="<?php echo $atts->web_desktop2 ?>" alt="<?php echo $title ?>">
          </div>
        </div>
      </div>
      <div class="text-center">
	<?php if ($atts->web_url):?>
        <a class="web-app__launch-button justify-content-center bottombtn" href="<?php echo $atts->web_url ?>" target="_blank" data-aos="fade-up">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 211.471 60.314">
            <g transform="translate(0.5 0.5)">
              <path class="web-app__launch-button--1" d="M-135.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h193.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-193.1C-126.885,4.829-130.742,8.339-135.5,8.339Z" transform="translate(135.5 -0.501)"></path>
              <g>
                <text class="web-app__launch-button--3" transform="translate(80 34)">
                  <tspan x="0" y="0"><?php echo $ctatext ?></tspan>
                </text>
                <g transform="translate(1092.649 1249.356) rotate(180)">
                  <g transform="translate(981.624 1226.352) rotate(180)">
                    <path class="web-app__launch-button--2" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                    <path class="web-app__launch-button--4" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                  </g>
                </g>
              </g>
            </g>
          </svg>
        </a>
	<?php endif; ?>
      </div>
    </div>
  </section>







<!--   <section class="scrollify__section more-projects" data-scrollify-bg="#312723">
    <div class="container">
      <div class="row">
        <div class="col-12 col-sm-10 offset-sm-1 col-md-6 offset-md-3 col-lg-4 offset-lg-4">
          <h3 class="more-projects__title">more projects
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
    <?php echo JHtml::_('content.prepare', "{loadposition moreprojects, none}");?>
  </section> -->
  
  <section class="scrollify__section item-navigation">
    <?php echo $this->item->pagination; ?>
  </section>
</main>
