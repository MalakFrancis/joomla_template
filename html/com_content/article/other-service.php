<?php defined('_JEXEC') or die;
  use Joomla\CMS\Uri\Uri;
  $item   = $this->item;
  $atts   = json_decode($item->attribs);
  $images = json_decode($item->images);
  $text   = $item->introtext;
  $title  = $item->title;
  $img    = isset($images->image_intro) ? $images->image_intro : '';

  $uri = Uri::getInstance();
  $url = $uri->toString();
  $doc = JFactory::getDocument();

  // OG / Twitter meta
  $doc->setMetaData('og:title',       $doc->getTitle(),         'property');
  $doc->setMetaData('og:description', $doc->getDescription(),   'property');
  $doc->setMetaData('og:type',        'website',                'property');
  $doc->setMetaData('og:url',         $url,                     'property');
  $doc->setMetaData('og:image',       JURI::base() . $img,      'property');
  $doc->setMetaData('og:site_name',   'Road9 Media',            'property');
  $doc->setMetaData('twitter:card',        'summary_large_image');
  $doc->setMetaData('twitter:site',        '@Road9Media');
  $doc->setMetaData('twitter:title',       $doc->getTitle());
  $doc->setMetaData('twitter:description', $doc->getDescription());
  $doc->setMetaData('twitter:image',       JURI::base() . $img);
?>
<?php
  // ---- Service schema ----
  $schemaDesc = mb_substr(strip_tags($text), 0, 300);

  $schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    '@id'         => $url,
    'url'         => $url,
    'name'        => $title,
    'description' => $schemaDesc,
    'image'       => JURI::base() . $img,
    'areaServed'  => [
      ['@type' => 'Country', 'name' => 'Egypt'],
      ['@type' => 'Country', 'name' => 'United Arab Emirates']
    ],
    'provider'    => [
      '@type' => 'Organization',
      'name'  => 'Road9 Media',
      'url'   => 'https://road9.media',
      'sameAs' => [
        'https://www.facebook.com/Road9Media',
        'https://twitter.com/Road9Media',
        'https://www.linkedin.com/company/road9media'
      ]
    ]
  ];

  echo '<script type="application/ld+json">' . "\n";
  echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  echo "\n</script>\n";
?>
<header>

  <header class="inner__header" id="web-service-header">
    <div class="inner__header--container">
        <h1 class="inner__title"><?php echo $title ?></h1>
        <div class="inner__frame">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                <g transform="translate(145.064 31.002) rotate(180)">
                    <path class="frame-down-1" d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z" transform="translate(-134.05)" stroke-dasharray="43.891536712646484" style="stroke-dashoffset: 0px;"></path>
                    <path class="frame-down-2" d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139" transform="translate(0 -5.49)" stroke-dasharray="203.6651153564453" style="stroke-dashoffset: 0px;"></path>
                </g>
            </svg>
        </div>
    </div>
  </header>


      <main class="inner__main scrollify" id="other-service-main" role="main">
        <section class="section__service scrollify__section row w-100" id="other-service">
            <div class="col-4 other-service-img">
                <img  src="<?php echo JURI::base(); ?><?php echo $img ?>" alt="<?php echo $title ?>"  data-paroller-factor="-0.08" data-paroller-type="foreground" data-paroller-transition="all 0.9s ease-out" />
            </div>
            <div class="col-12 p-5 p-sm-2 col-sm-8 pb-5 pb-sm-5 mb-5 other-service-text">
                <?php echo $text ?>
            </div>
        </section>
        <?php if ($gallery):
          $document = JFactory::getDocument();
          $document->addScript('https://code.jquery.com/jquery-3.4.1.min.js');
          $gtext = "{gallery}portfolios/".$gallery."{/gallery}";
          echo JHtml::_('content.prepare', $gtext);
        endif; ?>
      </main>