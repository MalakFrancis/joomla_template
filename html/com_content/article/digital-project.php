<?php defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
  $document = JFactory::getDocument(); 
  $document->addStyleSheet("https://unpkg.com/aos@2.3.1/dist/aos.css");
  $item = $this->item;
  $atts = json_decode($item->attribs);
  $title = $item->title;
  $services = $atts->digital_services;
  function getVimeoId($url) {
      // Remove protocol
      $url = trim($url);

      // Match digits after vimeo.com/
      if (preg_match('~vimeo\.com/([0-9]+)~', $url, $m)) {
          return $m[1];
      }

      return null; // No valid ID
  }

// === URL ===
$uri = Uri::getInstance();
$url = $uri->toString();

// === OG / Twitter meta ===
$ogDescription = $document->getDescription();
if (empty($ogDescription) && !empty($atts->digital_intro)) {
    $ogDescription = mb_substr(strip_tags($atts->digital_intro), 0, 300);
}

$document->setMetaData('og:type',        'article',                    'property');
$document->setMetaData('og:site_name',   'Road9 Media',                'property');
$document->setMetaData('og:title',       $document->getTitle(),        'property');
$document->setMetaData('og:description', $ogDescription,               'property');
$document->setMetaData('og:url',         $url,                         'property');
$document->setMetaData('og:image',       $atts->digital_cover ?? '',   'property');

$document->setMetaData('twitter:card',        'summary_large_image');
$document->setMetaData('twitter:site',        '@Road9Media');
$document->setMetaData('twitter:title',       $document->getTitle());
$document->setMetaData('twitter:description', $ogDescription);
$document->setMetaData('twitter:image',       $atts->digital_cover ?? '');

// === JSON-LD Schema: CreativeWork ===
$schemaDescription = mb_substr(strip_tags($atts->digital_intro ?? ''), 0, 300);
$schemaKeywords    = !empty($atts->digital_services) ? implode(', ', $atts->digital_services) : '';

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'CreativeWork',
    '@id'         => $url,
    'name'        => $title,
    'url'         => $url,
    'description' => $schemaDescription,
    'image'       => $atts->digital_cover ?? '',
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



<main class="inner__main new-innder" id="" role="main">
  <section class="mb-0 pb-0">
    <header class="web-app__header jarallax text-center digital__header scrollify__section pb-5"  data-jarallax-speed="0.5" style="background-image: url('<?php echo $atts->digital_cover ?>'); min-height: auto;" >
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="web-app__info">
              <div class="digital_logo mb-2 story-ring">
                  <div class="story-inner">
                    <img alt="<?php echo $title." logo"; ?>" src="<?php echo $atts->digital_logo ?>" />
                  </div>
              </div>

              <h1 class="brochure__title"><?php echo $title ?></h1>
                <div class="inner__frame mt-1 d-none">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                        <g transform="translate(145.064 31.002) rotate(180)">
                            <path class="frame-down-1"
                                d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z"
                                transform="translate(-134.05)"></path>
                            <path class="frame-down-2"
                                d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139"
                                transform="translate(0 -5.49)"></path>
                        </g>
                    </svg>
                </div>

            </div>
          </div>
          <div class="col-12 m-0 p-0 container d-flex justify-content-center" style="z-index:1">
            <div class="w-100 mt-2 px-4 px-lg-5 px-xl-5" style="max-width: 750px; font-size: 1rem; color: #ccc;">
              <?php echo $atts->digital_intro ?><br/><br/>  
            </div>
          </div>
          <?php if (!empty($atts->digital_facts)) : ?>
          <div class="col-12 mt-2">
              <div class="d-flex justify-content-center flex-wrap gap-3" style="z-index: 1; position: relative;">
                <?php foreach ($atts->digital_facts as $key => $fact): ?>
                  <div class="item flex-fill" style="max-width:300px;">
                    <div class="brochure__title">
                      <span class="counter" style="font-size: 4rem; color: #d17e33; font-weight: 100" data-target="<?php echo $fact->number ?>"><?php echo $fact->number ?></span>
                      <span style="font-size: 4rem; color: #d17e33; font-weight: 100"><?php echo $fact->mark ?></span>
                    </div>
                    <div class="brochure__content m-0">
                      <p style="text-transform: uppercase;"><?php echo $fact->metric ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
          </div>
          <?php endif;?>
          <div class="col-12 mt-2 digital_services">
          <?php foreach ($services as $key => $service):?>
            <div class="digital_service_item">
              <?php echo $service ?>
            </div>
          <?php endforeach; ?>
          </div>
      </div>
    </header>
    <main class="web-app__content" role="main">
<?php if (!empty($atts->digital_gallery)) : ?>
      <div class="section__service--content pb-0 strategic_content_section scrollify__section mt-0" id="home-digital-marketing">
        <div class="brochure brochure__float--left brochure__bg--orange-dark shadow__md--left-bottom digital_portfolio_brochure">
            <h2 class="brochure__title">Strategic Content</h2>
            <div class="brochure__content">
                <p><?php echo $atts->digital_content_intro; ?></p>
            </div>
        </div>
        <div class="section__showcase section__showcase--right d-lg-block mr-4 digital_portfolio_content" >
            <div class="row digital_portfolio_scroll">
                <div class="col-12 col-md-6 col-lg-6" data-paroller-factor="0.05" data-paroller-type="foreground" data-paroller-transition="all 0.6s ease-out">
                    <?php $i = 0; foreach ($atts->digital_gallery as $key => $g):
                        if ($i % 2 !== 0): ?>

                            <div class="showcase">
                              <?php if ($g->img!=""):?>
                                <img alt="<?php echo $title ?>" src="<?php echo $g->img ?>" style="width:100%; height: auto;" />
                              <?php else:
                                $vid = getVimeoId($g->video);
                                ?>
                                <div class="video-wrapper">
                                  <iframe
                                      src="https://player.vimeo.com/video/<?php echo $vid ?>?title=0&byline=0&portrait=0&dnt=1&controls=1&muted=1&autoplay=1&loop=1&autopause=0"
                                      class="case-card__video"
                                      frameborder="0"
                                      allow="autoplay; fullscreen; picture-in-picture"
                                      allowfullscreen
                                  ></iframe>

                                </div>
                              <?php endif;?>
                            </div>

                        <?php endif; ?>
                    <?php $i++; endforeach; ?>
                </div>
                <div class="col-12 col-md-6 col-lg-6 pl-md-0" data-paroller-factor="-0.05" data-paroller-type="foreground" data-paroller-transition="all 0.6s ease-out">
                    <?php $i = 0; foreach ($atts->digital_gallery as $key => $g):
                        if ($i % 2 === 0): ?>
                            <div class="showcase">
                              <?php if ($g->img!=""):?>
                                <img alt="<?php echo $title ?>" src="<?php echo $g->img ?>" style="width:100%; height: auto;" />
                              <?php else:
                                $vid = getVimeoId($g->video);?>
                                <div class="video-wrapper">
                                  <iframe
                                      src="https://player.vimeo.com/video/<?php echo $vid ?>?title=0&byline=0&portrait=0&dnt=1&controls=1&muted=1&autoplay=1&loop=1&autopause=0"
                                      class="case-card__video"
                                      frameborder="0"
                                      allow="autoplay; fullscreen; picture-in-picture"
                                      allowfullscreen
                                  ></iframe>
                                </div>
                              <?php endif;?>
                            </div>
                        <?php endif; ?>
                    <?php $i++; endforeach; ?>
                </div>
            </div>
        </div>
      </div>
<?php endif; ?>

<?php if (!empty($atts->digital_media)) : ?>
      <div class="digital_media_production section-2026 scrollify__section">
        <h2 class="section-2026-title" data-aos="fade-up">Creative Video & Media Production</h2>
        <p class="section-2026-intro" data-aos="fade-up"><?php echo $atts->digital_production_intro ?></p>
        <div class="swiper case-study-swiper newslider px-2 px-sm-3 px-md-4 px-lg-5" 
        data-slides-desktop="1" data-slides-tablet="1" data-slides-mobile="1" data-autoplay="0" data-loop="0" data-speed="3000" data-aos="fade-up">
          <div class="swiper-wrapper">
            <?php foreach ($atts->digital_media as $key => $media): ?>
            <div class="swiper-slide">
              <div class="slider-image-container">
                <iframe src="https://player.vimeo.com/video/<?php echo getVimeoId($media->link) ?>"
                        frameborder="0"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen>
                </iframe>
              </div>
            </div>
          <?php endforeach; ?>
          </div>
          <div class="slider-controls">
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev swiper-button-white" ></div>
            <div class="swiper-button-next swiper-button-white" ></div>
          </div>
        </div>
      </div>
<?php endif;?>

<?php if (!empty($atts->digital_articles)) : ?>
      <div class="digital_articles section-2026 scrollify__section">
        <h2 class="section-2026-title" data-aos="fade-up">Thought Leadershipt Content</h2>
        <div class="swiper case-study-swiper newslider text-only" 
        data-slides-desktop="3" data-slides-tablet="2" data-slides-mobile="1" data-autoplay="0" data-loop="0" data-speed="3000">
          <div class="swiper-wrapper">
            <?php foreach ($atts->digital_articles as $key => $article): ?>
            <div class="swiper-slide">
              <div class="slider-info">
                <h3 data-aos="fade-up"><?php echo $article->title ?></h3>
                <p data-aos="fade-up"><?php echo $article->text ?></p>
                <?php if ($article->link):?><a data-aos="fade-up" href="<?php echo $article->link ?>" target="_blank">Read The Full Article</a><?php endif;?>
              </div>
            </div>
          <?php endforeach; ?>
          </div>
          <div class="slider-controls">
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev swiper-button-white" ></div>
            <div class="swiper-button-next swiper-button-white" ></div>
          </div>
        </div>
      </div>
<?php endif;?>

<?php if (!empty($atts->digital_highlights)) : ?>
      <div class="digital_growth section-2026 scrollify__section mb-5 pb-5">
        <h2 class="section-2026-title" data-aos="fade-up">Growth Highlights</h2>
        <div class="swiper graphs newslider px-2 px-sm-3 px-md-4 px-lg-5" data-aos="fade-up"
        data-slides-desktop="1" data-slides-tablet="1" data-slides-mobile="1" data-autoplay="0" data-loop="0" data-speed="3000">
          <div class="swiper-wrapper">
            <?php foreach ($atts->digital_highlights as $key => $graph): ?>
            <div class="swiper-slide">
              <div class="slider-image-container">
                <img src="<?php echo $graph->img ?>" />
              </div>
              <div class="slider-info">
                <h3><?php echo $graph->title ?></h3>
                <p><?php echo $graph->text ?></p>
              </div>
            </div>
          <?php endforeach; ?>
          </div>
          <div class="slider-controls">
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev swiper-button-white" ></div>
            <div class="swiper-button-next swiper-button-white" ></div>
          </div>
        </div>
      </div>
<?php endif;?>

    </main>
  </section>

  <section class="scrollify__section item-navigation">
    <?php echo $this->item->pagination; ?>
  </section>
</main>
