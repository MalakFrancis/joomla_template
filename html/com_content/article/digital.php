<?php defined('_JEXEC') or die;
  use Joomla\CMS\Uri\Uri;
  $item   = $this->item;
  $atts   = json_decode($item->attribs);
  $images = json_decode($item->images);

  $uri      = Uri::getInstance();
  $url      = $uri->toString();
  $introimg = isset($images->image_intro) ? $images->image_intro : '';

  $doc = JFactory::getDocument();

  // OG / Twitter meta
  $doc->setMetaData('og:title',       $doc->getTitle(),             'property');
  $doc->setMetaData('og:description', $doc->getDescription(),       'property');
  $doc->setMetaData('og:type',        'website',                    'property');
  $doc->setMetaData('og:url',         $url,                         'property');
  $doc->setMetaData('og:image',       JURI::base() . $introimg,     'property');
  $doc->setMetaData('og:site_name',   'Road9 Media',                'property');
  $doc->setMetaData('twitter:card',        'summary_large_image');
  $doc->setMetaData('twitter:site',        '@Road9Media');
  $doc->setMetaData('twitter:title',       $doc->getTitle());
  $doc->setMetaData('twitter:description', $doc->getDescription());
  $doc->setMetaData('twitter:image',       JURI::base() . $introimg);
?>
<?php
  // ---- Service schema (+ optional FAQPage) ----
  $schemaItems = [];

  $serviceSchema = [
    '@type'       => 'Service',
    '@id'         => $url,
    'url'         => $url,
    'name'        => isset($atts->service_h1)    ? $atts->service_h1    : '',
    'description' => isset($atts->service_intro) ? $atts->service_intro : '',
    'image'       => JURI::base() . $introimg,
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
  $schemaItems[] = $serviceSchema;

  if (!empty($atts->landing_faqs)) {
    $faqEntities = [];
    foreach ($atts->landing_faqs as $faq) {
      $faqEntities[] = [
        '@type'          => 'Question',
        'name'           => isset($faq->title) ? $faq->title : '',
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => isset($faq->text) ? strip_tags($faq->text) : ''
        ]
      ];
    }
    $schemaItems[] = [
      '@type'      => 'FAQPage',
      '@id'        => $url . '#faq',
      'mainEntity' => $faqEntities
    ];
  }

  $graph = [
    '@context' => 'https://schema.org',
    '@graph'   => $schemaItems
  ];

  echo '<script type="application/ld+json">' . "\n";
  echo json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  echo "\n</script>\n";
?>

  <header class="inner__header" id="web-service-header">
    <div class="inner__header--container">
      <div class="inner__logo">
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 572.668 337.455" title="Digital Marketing Service">
<g transform="translate(109.952 122.356)">
<g>
<path class="digital-marketing-1" d="M159.034,98.19a17.56,17.56,0,0,1,12.86,4.983,17.181,17.181,0,0,1,5.056,12.786V123a17.121,17.121,0,0,1-5.056,12.786,17.614,17.614,0,0,1-12.86,4.953H139.892v-5.114l4.529-.878V104.211l-4.529-.876V98.19h19.142Zm-6.079,6.575V134.2h5.64a8.876,8.876,0,0,0,7.19-3.1,12.164,12.164,0,0,0,2.6-8.095v-7.1a12.074,12.074,0,0,0-2.6-8.036,8.885,8.885,0,0,0-7.19-3.1Z" transform="translate(-74.594 -97.576)"></path>
<path class="digital-marketing-1" d="M171.616,103.334V98.19h17.623v5.145l-4.56.876V134.75l4.56.878v5.114H171.616v-5.114l4.56-.878V104.211Z" transform="translate(-66.547 -97.576)"></path>
<path class="digital-marketing-1" d="M222.442,136.132a18.925,18.925,0,0,1-6.049,3.7,26.41,26.41,0,0,1-10.054,1.65,18.341,18.341,0,0,1-14.027-5.772q-5.406-5.771-5.406-15.008v-1.462q0-9.557,5.333-15.547A17.764,17.764,0,0,1,206.165,97.7a25.218,25.218,0,0,1,9.133,1.593,19.721,19.721,0,0,1,6.883,4.31v8.562h-6.313l-1.2-5.7a8.765,8.765,0,0,0-3.084-1.593,14.717,14.717,0,0,0-4.4-.6,10.236,10.236,0,0,0-8.68,4.121q-3.1,4.12-3.1,10.785V120.7q0,6.488,3.04,10.36t8.767,3.873a16.093,16.093,0,0,0,4.165-.439,9.233,9.233,0,0,0,2.5-1.022v-7.22l-6.079-.468v-5.99h14.642v16.338Z" transform="translate(-62.668 -97.7)"></path>
<path class="digital-marketing-1" d="M217.486,103.334V98.19h17.623v5.145l-4.56.876V134.75l4.56.878v5.114H217.486v-5.114l4.56-.878V104.211Z" transform="translate(-54.912 -97.576)"></path>
<path class="digital-marketing-1" d="M270.546,98.19v11.339H264l-.351-4.764h-7.832V134.75l4.56.878v5.114H242.724v-5.114l4.56-.878V104.765h-7.8l-.351,4.764h-6.517V98.19Z" transform="translate(-51.074 -97.576)"></path>
<path class="digital-marketing-1" d="M259.395,135.628l3.039-.44,12.947-37h8.739l12.859,37,3.04.44v5.114H285.524v-5.114l2.951-.527-1.87-5.845H272.81l-1.87,5.845,2.951.527v5.114H259.4v-5.114Zm15.43-12.656h9.761l-4.793-14.993h-.176Z" transform="translate(-44.281 -97.576)"></path>
<path class="digital-marketing-1" d="M292.89,140.742v-5.114l4.529-.878V104.211l-4.529-.876V98.19h17.623v5.145l-4.56.876V134.2h12.011l.41-5.349h6.516v11.895Z" transform="translate(-35.785 -97.576)"></path>
<path class="digital-marketing-1" d="M128.867,147.476l-.176-.029-11.4,31.5h-5.728l-11.339-31.388-.176.029.817,18.674v6.692l4.56.878v5.114H87.806v-5.114l4.529-.878V142.42l-4.529-.876V136.4H103.47l10.842,31.359h.176L125.418,136.4h15.723v5.145l-4.56.876v30.539l4.56.878v5.114H123.519v-5.114l4.529-.878v-6.692Z" transform="translate(-87.806 -87.884)"></path>
<path class="digital-marketing-1" d="M131.278,173.837l3.039-.44,12.947-37H156l12.859,37,3.04.44v5.114H157.407v-5.114l2.951-.527-1.87-5.845H144.693l-1.87,5.845,2.951.527v5.114H131.279v-5.114Zm15.431-12.656h9.761l-4.793-14.992H151.5Z" transform="translate(-76.779 -87.884)"></path>
<path class="digital-marketing-1" d="M183.889,136.4q7.247,0,11.368,3.317a11.118,11.118,0,0,1,4.12,9.162,9.224,9.224,0,0,1-1.724,5.583,12.068,12.068,0,0,1-5.056,3.829,9.179,9.179,0,0,1,5.421,3.7,11.691,11.691,0,0,1,1.651,6.414v2.164a3.678,3.678,0,0,0,.555,2.176,2.471,2.471,0,0,0,1.842.92l1.052.147v5.144H198.7q-4.18,0-5.875-2.25a9.41,9.41,0,0,1-1.695-5.816v-2.427a6.852,6.852,0,0,0-1.651-4.865,6.328,6.328,0,0,0-4.662-1.855h-6.984v11.222l4.56.878v5.114H164.773v-5.114l4.53-.878V142.419l-4.53-.876V136.4h19.116Zm-6.051,18.762h5.9a8.072,8.072,0,0,0,5.349-1.521,5.444,5.444,0,0,0,1.783-4.383,6.073,6.073,0,0,0-1.768-4.573,7.224,7.224,0,0,0-5.216-1.71h-6.05v12.187Z" transform="translate(-68.283 -87.884)"></path>
<path class="digital-marketing-1" d="M196.451,173.837l4.529-.878V142.42l-4.529-.876V136.4H213.84v5.145l-4.325.876v11.368h3.712l8.183-11.895-2.514-.35V136.4h16.863v5.145l-4.618.789L220.677,156.3l11.748,16.8,4.267.731v5.114H219.829v-5.114l2.63-.351-8.183-12.3h-4.764v11.778l4.325.878v5.114H196.45v-5.116Z" transform="translate(-60.248 -87.884)"></path>
<path class="digital-marketing-1" d="M256.905,160.246H242.5V172.4h13.736l.38-5.086H263.1V178.95H229.435v-5.114l4.529-.878V142.419l-4.529-.876V136.4h33.608V148.06H256.5l-.381-5.086H242.5v10.7h14.408Z" transform="translate(-51.881 -87.884)"></path>
<path class="digital-marketing-1" d="M296.807,136.4v11.339h-6.547l-.351-4.764h-7.832v29.985l4.56.878v5.114H268.985v-5.114l4.56-.878V142.974h-7.8l-.351,4.764h-6.517V136.4Z" transform="translate(-44.413 -87.884)"></path>
<path class="digital-marketing-1" d="M290.178,141.543V136.4H307.8v5.145l-4.559.876v30.539l4.559.878v5.114H290.178v-5.114l4.56-.878V142.419Z" transform="translate(-36.473 -87.884)"></path>
<path class="digital-marketing-1" d="M349.162,136.4v5.145l-4.56.876v36.532h-8.5l-17.185-28.641-.176.029v22.62l4.56.878v5.114H305.675v-5.114l4.529-.878V142.42l-4.529-.876V136.4h13.063l17.185,28.641.176-.029V142.42l-4.56-.876V136.4h17.623Z" transform="translate(-32.542 -87.884)"></path>
<path class="digital-marketing-1" d="M376.737,174.341a18.924,18.924,0,0,1-6.049,3.7,26.409,26.409,0,0,1-10.054,1.65,18.342,18.342,0,0,1-14.027-5.772q-5.406-5.773-5.406-15.008v-1.462q0-9.557,5.333-15.547a17.764,17.764,0,0,1,13.926-5.991,25.218,25.218,0,0,1,9.133,1.593,19.719,19.719,0,0,1,6.883,4.31v8.563h-6.313l-1.2-5.7a8.764,8.764,0,0,0-3.084-1.593,14.719,14.719,0,0,0-4.4-.6,10.236,10.236,0,0,0-8.68,4.121q-3.1,4.12-3.1,10.785v1.519q0,6.488,3.04,10.36t8.767,3.873a16.092,16.092,0,0,0,4.165-.439,9.234,9.234,0,0,0,2.5-1.022v-7.22l-6.079-.468V158h14.641v16.338Z" transform="translate(-23.53 -88.008)"></path>
</g>
</g>
<line class="digital-marketing-2" y1="5.965" x2="9.834" transform="translate(96.019 89.847)"></line>
<line class="digital-marketing-2" y1="13.755" x2="22.344" transform="translate(213.113 16.096)"></line>
<path class="digital-marketing-2" d="M31.159,96.7a5.813,5.813,0,1,0,6.029,9.94L78.544,81.562" transform="translate(7.067 20.562)"></path>
<line class="digital-marketing-2" y1="28.122" transform="translate(127.78 65.695)"></line>
<line class="digital-marketing-2" x1="7.158" y1="19.43" transform="translate(272.273 24.277)"></line>
<line class="digital-marketing-2" x1="10.227" y1="10.226" transform="translate(257.955 33.481)"></line>
<line class="digital-marketing-2" x2="9.834" y2="5.965" transform="translate(96.019 241.616)"></line>
<line class="digital-marketing-2" x2="22.344" y2="13.754" transform="translate(213.113 307.579)"></line>
<path class="digital-marketing-2" d="M31.159,177.9a5.813,5.813,0,0,1,6.029-9.94l41.357,25.083" transform="translate(7.067 42.263)"></path>
<line class="digital-marketing-2" y2="28.123" transform="translate(127.78 243.611)"></line>
<line class="digital-marketing-2" x1="7.158" y2="19.43" transform="translate(272.273 293.721)"></line>
<line class="digital-marketing-2" x1="10.227" y2="10.227" transform="translate(257.955 293.721)"></line>
<line class="digital-marketing-2" x1="9.834" y1="5.965" transform="translate(466.816 89.847)"></line>
<line class="digital-marketing-2" x1="22.344" y1="13.755" transform="translate(337.211 16.096)"></line>
<path class="digital-marketing-2" d="M435.995,96.7a5.813,5.813,0,0,1-6.029,9.94L388.61,81.562" transform="translate(98.447 20.562)"></path>
<path class="digital-marketing-2" d="M260.88,99.577c93.573,0,158.512-40.907,158.512-40.907l-57-30.481A274.162,274.162,0,0,1,260.88,47.421h-.512A274.162,274.162,0,0,1,158.852,28.189l-57,30.483S166.8,99.579,260.369,99.579h.512Z" transform="translate(25.71 7.024)"></path>
<line class="digital-marketing-2" y1="28.122" transform="translate(444.888 65.695)"></line>
<line class="digital-marketing-2" y1="28.123" transform="translate(286.334 15.584)"></line>
<line class="digital-marketing-2" y1="19.43" x2="7.158" transform="translate(293.237 24.277)"></line>
<line class="digital-marketing-2" y1="10.226" x2="10.227" transform="translate(304.486 33.481)"></line>
<line class="digital-marketing-2" x1="9.834" y2="5.965" transform="translate(466.816 241.616)"></line>
<line class="digital-marketing-2" x1="22.344" y2="13.754" transform="translate(337.211 307.579)"></line>
<path class="digital-marketing-2" d="M435.995,177.9a5.813,5.813,0,1,0-6.029-9.94l-41.357,25.083" transform="translate(98.447 42.263)"></path>
<g transform="translate(145.17 229.057)">
<path class="digital-marketing-2" d="M122.447,195.954a6.571,6.571,0,0,1,.044-13.142l54.678.184" transform="translate(-115.898 -182.812)"></path>
<path class="digital-marketing-2" d="M346.95,195.954a6.571,6.571,0,1,0-.044-13.142L292.228,183" transform="translate(-71.17 -182.812)"></path>
</g>
<path class="digital-marketing-2" d="M260.88,236.38A274.161,274.161,0,0,1,362.4,255.613l57-30.483s-64.939-40.907-158.512-40.907h-.512c-93.573,0-158.513,40.907-158.513,40.907l57,30.483A274.162,274.162,0,0,1,260.369,236.38Z" transform="translate(25.71 46.603)"></path>
<line class="digital-marketing-2" y2="28.123" transform="translate(444.888 243.611)"></line>
<line class="digital-marketing-2" y2="28.123" transform="translate(286.334 293.721)"></line>
<line class="digital-marketing-2" x2="7.158" y2="19.43" transform="translate(293.237 293.721)"></line>
<line class="digital-marketing-2" x2="10.227" y2="10.227" transform="translate(304.486 293.721)"></line>
<path class="digital-marketing-2" d="M318.139,44.378,243.585.5,169.031,44.378" transform="translate(42.749 0)"></path>
<path class="digital-marketing-2" d="M334.606,242.834l152.821-89.942L334.578,62.933" transform="translate(84.742 15.837)"></path>
<path class="digital-marketing-2" d="M169.006,233.864l74.585,43.9,74.584-43.9" transform="translate(42.743 59.195)"></path>
<path class="digital-marketing-2" d="M153.349,62.932.5,152.892l152.821,89.942" transform="translate(0 15.836)"></path>
<g transform="translate(84.495 120.303)">
<path class="digital-marketing-2" d="M94.947,96.063a6.571,6.571,0,1,0,.044,13.142l42.142-.184" transform="translate(-62.199 -96.063)"></path>
<path class="digital-marketing-2" d="M371.914,96.063a6.571,6.571,0,1,1-.044,13.142l-42.142-.184" transform="translate(-0.984 -96.063)"></path>
<line class="digital-marketing-2" x1="75.219" transform="translate(0 27.658)"></line>
<line class="digital-marketing-2" x1="75.219" transform="translate(328.458 27.658)"></line>
</g>
<g transform="translate(36.856 169.274)">
<line class="digital-marketing-2" x1="62.683" transform="translate(436.273)"></line>
<line class="digital-marketing-2" x1="31.341" transform="translate(436.273 15.044)"></line>
<line class="digital-marketing-2" x1="6.268" transform="translate(436.273 27.58)"></line>
<line class="digital-marketing-2" x2="62.683"></line>
<line class="digital-marketing-2" x2="31.341" transform="translate(31.341 15.044)"></line>
<line class="digital-marketing-2" x2="6.268" transform="translate(56.415 27.58)"></line>
</g>
<g transform="translate(163.769 248.178)">
<g>
<path class="digital-marketing-1" d="M130.734,216.606c3.657-1.383,5.494-2.046,9.178-3.322.344,1,.516,1.492.86,2.487-1.237.429-1.855.646-3.089,1.086,2.122,5.95,3.186,8.925,5.307,14.875-1.126.4-1.687.605-2.811,1.018l-5.442-14.826c-1.231.453-1.845.681-3.074,1.145C131.292,218.084,131.106,217.592,130.734,216.606Z" transform="translate(-130.734 -194.203)"></path>
<path class="digital-marketing-1" d="M152.509,228.212c-1.147.361-1.721.544-2.866.916-.608-1.209-.914-1.812-1.527-3.018-1.405.459-2.107.692-3.509,1.167.232,1.333.349,2,.584,3.331-1.038.354-1.556.533-2.591.9-1.286-7.359-1.9-11.046-3.051-18.438,1.748-.594,2.623-.885,4.375-1.454C147.421,218.226,149.14,221.546,152.509,228.212Zm-8.339-3.426c1.109-.375,1.665-.56,2.778-.925-1.707-3.362-2.568-5.041-4.305-8.391l-.055.019C143.2,219.212,143.522,221.07,144.17,224.785Z" transform="translate(-128.498 -194.627)"></path>
<path class="digital-marketing-1" d="M157.515,226.787a5.542,5.542,0,0,1-.9-2.1c-.325-1.112-.488-1.667-.812-2.779-.48-1.642-1.242-2.08-2.569-1.684-.4.12-.6.182-1.007.3.869,2.872,1.3,4.309,2.171,7.181-1.14.345-1.709.52-2.847.875-2.2-7.036-3.3-10.552-5.492-17.588,1.813-.567,2.72-.842,4.539-1.384,3.122-.928,4.849.046,5.623,2.782.158.557.236.836.394,1.393.515,1.824.227,3.162-.913,4.122.006.02.009.03.014.05,1.637.157,2.487,1.343,3.01,3.191l.774,2.736a5.314,5.314,0,0,0,.921,2.066C159.26,226.28,158.678,226.447,157.515,226.787Zm-7.684-14.193c.654,2.166.983,3.249,1.637,5.416.459-.139.688-.208,1.148-.345,1.1-.327,1.634-.975,1.22-2.391-.2-.7-.306-1.046-.51-1.744-.37-1.264-1-1.685-2.055-1.369C150.695,212.333,150.408,212.42,149.831,212.594Z" transform="translate(-126.845 -195.221)"></path>
<path class="digital-marketing-1" d="M160.809,215.19c1.659-.438,2.49-.652,4.152-1.068.568,2.268.851,3.4,1.419,5.668.716,2.86-.341,4.852-3.158,5.6s-4.725-.46-5.517-3.3c-1.03-3.691-1.547-5.536-2.578-9.228-.792-2.84.292-4.9,3.271-5.692s4.938.468,5.654,3.327c.174.695.261,1.042.435,1.736-1.13.283-1.694.426-2.821.72l-.5-1.911c-.331-1.275-1.061-1.6-2.018-1.349s-1.43.9-1.087,2.171l2.589,9.606c.344,1.272,1.044,1.571,1.964,1.328s1.382-.85,1.051-2.126l-.853-3.286-1.338.35C161.213,216.717,161.078,216.208,160.809,215.19Z" transform="translate(-124.61 -195.813)"></path>
<path class="digital-marketing-1" d="M167.211,213.309c1.636-.387,2.455-.575,4.094-.943.229,1.028.345,1.541.574,2.569-1.627.364-2.44.55-4.063.935l1.244,5.252c2.01-.475,3.016-.706,5.031-1.15.227,1.028.34,1.542.567,2.571-3.157.7-4.731,1.063-7.874,1.837-1.763-7.156-2.645-10.734-4.407-17.891,3.318-.817,4.982-1.206,8.316-1.939.227,1.028.34,1.542.567,2.571-2.095.461-3.142.7-5.23,1.2C166.5,210.312,166.738,211.311,167.211,213.309Z" transform="translate(-122.707 -196.419)"></path>
<path class="digital-marketing-1" d="M169.278,204.882c3.779-.829,5.672-1.216,9.466-1.938.2,1.034.295,1.552.491,2.586-1.274.242-1.911.366-3.183.622,1.239,6.194,1.859,9.291,3.1,15.486-1.161.232-1.74.351-2.9.593-1.3-6.183-1.943-9.275-3.238-15.458-1.27.266-1.906.4-3.173.681Z" transform="translate(-120.957 -196.826)"></path>
<path class="digital-marketing-1" d="M181.4,202.1c2.993-.527,4.805.9,5.277,3.807.038.228.055.342.093.572-1.148.186-1.723.282-2.868.478-.051-.3-.078-.451-.129-.752-.222-1.3-.861-1.7-1.834-1.527s-1.437.762-1.2,2.06c.238,1.32,1.032,2.189,3.275,3.486,2.872,1.662,3.89,3.059,4.227,5.137.471,2.91-.743,4.8-3.6,5.307s-4.649-.863-5.2-3.76c-.084-.444-.127-.667-.211-1.112,1.118-.212,1.677-.316,2.8-.518.094.518.14.776.234,1.294.234,1.3.906,1.655,1.839,1.489s1.442-.73,1.219-2.028c-.227-1.323-.988-2.211-3.228-3.5-2.87-1.645-3.96-2.99-4.351-5.058C177.186,204.581,178.408,202.624,181.4,202.1Z" transform="translate(-118.844 -197.068)"></path>
<path class="digital-marketing-1" d="M196.211,209l-.054.006c.069,3.95.11,5.925.2,9.874-1.607.211-2.411.321-4.016.55-1.875-7.177-2.836-10.76-4.8-17.919,1.2-.179,1.8-.267,3-.436,1.462,5.664,2.18,8.5,3.588,14.171l.054-.007c-.223-5.836-.323-8.753-.5-14.593,1.191-.157,1.788-.233,2.98-.379,1.32,5.737,1.968,8.606,3.239,14.351l.054-.006c-.084-5.885-.113-8.827-.143-14.717,1.081-.123,1.621-.182,2.7-.3-.105,7.424-.134,11.131-.143,18.549-1.557.174-2.334.267-3.889.46C197.591,214.759,197.135,212.837,196.211,209Z" transform="translate(-116.324 -197.675)"></path>
<path class="digital-marketing-1" d="M204.018,207.1c1.665-.157,2.5-.229,4.163-.366.085,1.049.129,1.573.214,2.624-1.652.134-2.48.207-4.131.362.2,2.149.3,3.223.505,5.372,2.045-.192,3.068-.281,5.115-.441.083,1.049.124,1.575.206,2.624-3.206.252-4.808.4-8.008.727-.757-7.331-1.135-11-1.889-18.328,3.38-.349,5.072-.5,8.458-.767.083,1.049.123,1.575.206,2.625-2.129.167-3.192.258-5.318.458C203.73,204.039,203.826,205.06,204.018,207.1Z" transform="translate(-113.115 -197.849)"></path>
<path class="digital-marketing-1" d="M218.211,216.738a5.609,5.609,0,0,1-.372-2.249c-.054-1.157-.08-1.735-.133-2.892-.079-1.71-.71-2.316-2.079-2.244l-1.039.055c.166,3,.247,4.494.412,7.491-1.177.065-1.765.1-2.942.176-.473-7.355-.707-11.031-1.178-18.387,1.875-.12,2.813-.174,4.689-.268,3.221-.163,4.659,1.193,4.765,4.034.021.578.033.868.054,1.447.07,1.893-.522,3.125-1.842,3.789,0,.02,0,.031,0,.051,1.537.54,2.08,1.893,2.151,3.812.043,1.136.064,1.7.105,2.841a5.317,5.317,0,0,0,.4,2.225C220.009,216.661,219.41,216.684,218.211,216.738Zm-4.079-15.607c.124,2.26.187,3.39.311,5.65l1.186-.064c1.131-.058,1.8-.56,1.73-2.033-.034-.726-.05-1.089-.084-1.815-.06-1.315-.563-1.873-1.657-1.817C215.023,201.083,214.726,201.1,214.132,201.132Z" transform="translate(-110.404 -197.977)"></path>
<path class="digital-marketing-1" d="M222.7,205.925c1.67-.04,2.5-.055,4.175-.075.013,1.053.019,1.58.031,2.631-1.657.02-2.486.035-4.142.075.053,2.158.078,3.237.13,5.394,2.051-.05,3.076-.066,5.129-.084.009,1.053.014,1.58.023,2.633-3.213.028-4.82.061-8.032.168-.246-7.367-.366-11.047-.611-18.415,3.392-.113,5.09-.148,8.483-.178.009,1.053.014,1.58.023,2.633-2.132.019-3.2.036-5.332.088C222.624,202.848,222.649,203.873,222.7,205.925Z" transform="translate(-108.243 -198.061)"></path>
<path class="digital-marketing-1" d="M236.928,216.583c-1.188-.028-1.783-.04-2.971-.058-.183-1.34-.277-2.01-.465-3.349-1.462-.019-2.191-.025-3.653-.029-.208,1.336-.312,2-.515,3.341-1.082,0-1.624,0-2.705.009,1.145-7.379,1.75-11.065,3.03-18.434,1.822,0,2.733.01,4.555.038C235.36,205.492,235.9,209.185,236.928,216.583Zm-6.7-5.935c1.155,0,1.733.009,2.887.023-.522-3.733-.79-5.6-1.344-9.331h-.055C231.1,205.061,230.806,206.922,230.227,210.648Z" transform="translate(-106.412 -198.064)"></path>
<path class="digital-marketing-1" d="M244.319,210.063c-.051.978-.077,1.467-.128,2.445-.153,2.944-1.738,4.54-4.626,4.428s-4.345-1.824-4.27-4.771c.1-3.831.145-5.746.243-9.578.075-2.947,1.7-4.6,4.756-4.483s4.549,1.893,4.4,4.837c-.038.715-.055,1.072-.093,1.788-1.155-.06-1.731-.088-2.886-.138.035-.789.051-1.183.086-1.972.058-1.316-.537-1.843-1.519-1.881s-1.616.441-1.661,1.758c-.137,3.977-.2,5.965-.341,9.942-.045,1.316.53,1.808,1.476,1.844s1.557-.409,1.615-1.725c.046-1.052.069-1.578.114-2.629C242.614,209.978,243.182,210,244.319,210.063Z" transform="translate(-104.212 -198.056)"></path>
<path class="digital-marketing-1" d="M246.069,217.064c-1.176-.077-1.765-.112-2.942-.177.409-7.359.614-11.036,1.023-18.4,1.242.069,1.864.107,3.107.187-.2,3.153-.306,4.729-.509,7.88,1.38.089,2.07.137,3.449.241.236-3.149.353-4.725.589-7.874,1.265.094,1.9.144,3.16.251-.617,7.345-.926,11.016-1.543,18.36-1.2-.1-1.8-.148-2.992-.237.236-3.15.354-4.725.589-7.874-1.369-.1-2.052-.15-3.422-.238C246.375,212.335,246.274,213.911,246.069,217.064Z" transform="translate(-102.225 -197.956)"></path>
<path class="digital-marketing-1" d="M255.693,207.161c1.665.163,2.5.248,4.158.431l-.288,2.616c-1.65-.182-2.475-.267-4.127-.429-.209,2.149-.315,3.222-.525,5.371,2.045.2,3.065.307,5.107.539-.119,1.046-.178,1.57-.3,2.615-3.2-.362-4.8-.524-8-.807.651-7.341.978-11.011,1.627-18.354,3.384.3,5.075.47,8.452.852-.118,1.047-.178,1.57-.3,2.615-2.122-.241-3.186-.352-5.311-.56C255.993,204.1,255.893,205.118,255.693,207.161Z" transform="translate(-100.045 -197.79)"></path>
<path class="digital-marketing-1" d="M261.182,199.939c1.958.229,2.937.351,4.893.608,3.09.406,4.375,2.227,3.952,5.144-.535,3.688-.8,5.532-1.338,9.219-.424,2.917-2.087,4.289-5.015,3.905-1.852-.243-2.778-.359-4.634-.575C259.9,210.919,260.327,207.26,261.182,199.939Zm2.764,2.987c-.658,5.224-.988,7.834-1.647,13.057.666.084,1,.127,1.664.214.938.123,1.566-.27,1.743-1.573.517-3.8.775-5.7,1.291-9.494.177-1.3-.345-1.854-1.32-1.982C264.985,203.058,264.639,203.014,263.947,202.926Z" transform="translate(-98.188 -197.588)"></path>
<path class="digital-marketing-1" d="M281.152,207.594c-.177.942-.264,1.412-.441,2.353-.543,2.9-2.3,4.193-5.269,3.677-.563-.1-.844-.145-1.407-.241-.461,2.729-.693,4.094-1.155,6.825-1.166-.2-1.749-.293-2.916-.48,1.163-7.279,1.746-10.916,2.909-18.194,1.815.29,2.722.441,4.534.756C280.483,202.824,281.694,204.7,281.152,207.594Zm-5.638-2.957-1.041,6.152c.567.1.85.144,1.418.243.954.165,1.545-.157,1.776-1.453.194-1.088.291-1.632.484-2.72.231-1.3-.222-1.805-1.193-1.973C276.38,204.785,276.092,204.735,275.514,204.637Z" transform="translate(-95.417 -197.184)"></path>
<path class="digital-marketing-1" d="M283.489,222.224a5.556,5.556,0,0,1,.2-2.272c.236-1.135.355-1.7.59-2.835.35-1.676-.114-2.42-1.463-2.693l-1.025-.206c-.586,2.944-.879,4.414-1.464,7.358-1.161-.231-1.741-.343-2.9-.564,1.373-7.241,2.062-10.86,3.433-18.1,1.853.351,2.778.533,4.627.91,3.174.647,4.237,2.319,3.633,5.1-.123.565-.184.849-.308,1.414-.4,1.852-1.285,2.9-2.737,3.209,0,.02-.006.03-.011.05,1.363.908,1.555,2.353,1.146,4.23-.242,1.111-.364,1.666-.606,2.778a5.33,5.33,0,0,0-.16,2.255C285.259,222.6,284.67,222.471,283.489,222.224Zm-.081-16.136c-.441,2.22-.662,3.33-1.1,5.55l1.168.234c1.116.226,1.892-.094,2.193-1.537.148-.711.222-1.067.37-1.779.268-1.289-.084-1.954-1.161-2.174C284.288,206.264,283.994,206.206,283.408,206.088Z" transform="translate(-93.526 -196.835)"></path>
<path class="digital-marketing-1" d="M288.047,208.777c.637-2.878,2.64-4.171,5.634-3.465s4.216,2.757,3.5,5.618c-.929,3.718-1.4,5.576-2.324,9.295-.716,2.86-2.665,4.1-5.5,3.433s-4.019-2.646-3.382-5.525C286.806,214.39,287.219,212.52,288.047,208.777Zm.817,10.195c-.3,1.284.176,1.9,1.1,2.122s1.623-.128,1.932-1.408c.93-3.869,1.4-5.8,2.327-9.673.308-1.281-.182-1.913-1.143-2.14s-1.682.12-1.978,1.4C290.207,213.156,289.759,215.095,288.864,218.972Z" transform="translate(-91.398 -196.273)"></path>
<path class="digital-marketing-1" d="M300.441,207.351c-1.446,5.5-2.171,8.248-3.619,13.745-.336,1.272.124,1.883,1.043,2.129s1.622-.051,1.97-1.32c1.5-5.485,2.251-8.227,3.748-13.711,1.145.313,1.716.471,2.859.795-1.524,5.4-2.289,8.1-3.816,13.5-.8,2.837-2.714,4.037-5.529,3.282s-3.866-2.751-3.14-5.608c1.382-5.44,2.072-8.159,3.45-13.6C298.622,206.875,299.229,207.031,300.441,207.351Z" transform="translate(-89.388 -195.908)"></path>
<path class="digital-marketing-1" d="M306.018,208.817c1.911.549,2.863.83,4.768,1.407,3.009.911,3.994,2.92,3.1,5.73-1.127,3.552-1.693,5.328-2.821,8.88-.893,2.809-2.771,3.888-5.62,3.025-1.8-.547-2.705-.812-4.514-1.331C302.965,219.443,303.986,215.9,306.018,208.817Zm2.267,3.4c-1.5,5.047-2.248,7.57-3.748,12.615.648.193.973.29,1.62.485.914.277,1.6-.007,1.988-1.265,1.127-3.663,1.691-5.495,2.818-9.158.387-1.257-.043-1.887-.994-2.174C309.3,212.523,308.959,212.421,308.285,212.221Z" transform="translate(-87.562 -195.336)"></path>
<path class="digital-marketing-1" d="M314.508,211.367c1.2.386,1.8.582,2.994.978-1.987,6-2.984,8.994-4.973,14.99,1.879.623,2.816.942,4.687,1.593-.346.994-.52,1.492-.866,2.486-2.985-1.041-4.482-1.542-7.484-2.507C311.122,221.89,312.254,218.384,314.508,211.367Z" transform="translate(-85.55 -194.69)"></path>
<path class="digital-marketing-1" d="M318.206,225.849c.2-5.159.268-7.743.351-12.922,1.249.426,1.87.642,3.117,1.081-.217,3.484-.336,5.224-.6,8.7l.053.019c2.013-2.845,3.031-4.261,5.085-7.084,1.132.416,1.7.627,2.826,1.054-3.234,4.044-4.829,6.082-7.966,10.182l-2.094,5.737c-1.123-.41-1.686-.612-2.812-1.012C316.981,229.3,317.39,228.152,318.206,225.849Z" transform="translate(-83.698 -194.294)"></path>
</g>
</g>
<g transform="translate(246.342 70.909)">
<path class="digital-marketing-1" d="M199.495,64.6h3.975V67.23h-3.975v5.4h5v2.633h-7.9V56.831h7.9v2.633h-5V64.6Z" transform="translate(-196.6 -56.62)"></path>
<path class="digital-marketing-1" d="M206.719,65.019h3.737v2.633h-3.737v7.606h-2.9V56.831h7.66v2.633h-4.765v5.555Z" transform="translate(-194.768 -56.62)"></path>
<path class="digital-marketing-1" d="M213.439,65.019h3.737v2.633h-3.737v7.606h-2.9V56.831H218.2v2.633h-4.764v5.555Z" transform="translate(-193.063 -56.62)"></path>
<path class="digital-marketing-1" d="M220.159,64.6h3.975V67.23h-3.975v5.4h5v2.633h-7.9V56.831h7.9v2.633h-5Z" transform="translate(-191.359 -56.62)"></path>
<path class="digital-marketing-1" d="M232.933,68.43v2.447c0,2.949-1.474,4.632-4.316,4.632s-4.316-1.685-4.316-4.632V61.3c0-2.949,1.474-4.632,4.316-4.632s4.316,1.685,4.316,4.632v1.79h-2.738V61.111c0-1.315-.58-1.815-1.5-1.815s-1.5.5-1.5,1.815v9.95c0,1.315.58,1.79,1.5,1.79s1.5-.475,1.5-1.79V68.429h2.738Z" transform="translate(-189.574 -56.663)"></path>
<path class="digital-marketing-1" d="M231.417,56.831h8.95v2.633h-3.028V75.257h-2.895V59.464h-3.028Z" transform="translate(-187.768 -56.62)"></path>
<path class="digital-marketing-1" d="M239.061,56.831h2.9V75.256h-2.9Z" transform="translate(-185.829 -56.62)"></path>
<path class="digital-marketing-1" d="M247.046,71.862h.051l2.185-15.03h2.658L249.1,75.257H244.78l-2.843-18.425h2.922Z" transform="translate(-185.1 -56.62)"></path>
<path class="digital-marketing-1" d="M253.38,64.6h3.975V67.23H253.38v5.4h5v2.633h-7.9V56.831h7.9v2.633h-5Z" transform="translate(-182.932 -56.62)"></path>
</g>
<g transform="translate(158.649 49.549)">
<path class="digital-marketing-2" d="M272.5,54.995a310.736,310.736,0,0,0,47.338-15.37" transform="translate(-89.654 -39.625)"></path>
<path class="digital-marketing-2" d="M146.74,39.625a310.736,310.736,0,0,0,47.338,15.37" transform="translate(-121.554 -39.625)"></path>
<path class="digital-marketing-2" d="M272.5,65.417c30.953-6.883,52.528-17.476,59.925-20.422" transform="translate(-89.654 -38.263)"></path>
<path class="digital-marketing-2" d="M136.7,44.995c7.4,2.946,28.972,13.54,59.925,20.422" transform="translate(-124.101 -38.263)"></path>
<path class="digital-marketing-2" d="M272.5,75.99c41.321-8.6,68.5-24.02,72.524-25.625" transform="translate(-89.654 -36.901)"></path>
<path class="digital-marketing-2" d="M126.65,50.365c4.024,1.6,31.2,17.025,72.524,25.625" transform="translate(-126.65 -36.901)"></path>
</g>
</svg>
      </div>
      <div class="inner__info">
        <div class="inner__description">
          <h1><?php echo $atts->service_h1 ?></h1>
          <p><?php echo $atts->service_intro ?></p>
        </div>
        <div class="inner__view-all">
          <a href="<?php echo JURI::base(); ?><?php echo $atts->portfolio_link ?>">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 271.471 60.314">
              <g transform="translate(30.5 0.5)">
                <g>
                  <text class="view-all-projects-3" transform="translate(83.963 34)">
                    <tspan x="0" y="0">DIGITAL MARKETING WORK</tspan>
                  </text>
                  <g transform="translate(1138.649 1249.356) rotate(180)">
                    <g transform="translate(981.624 1226.352) rotate(180)">
                      <path class="view-all-projects-2" id="Path_522" d="M6.141,12.282,0,6.141,6.141,0" transform="translate(54.498 12.282) rotate(180)"></path>
                      <path class="view-all-projects-4" id="Path_523" d="M53.743,0H20" transform="translate(0 6.194)"></path>
                    </g>
                  </g>
                </g>
                <path class="view-all-projects-1" d="M-165.5,8.339V51.976c4.758,0,8.615,3.51,8.615,7.839h253.1c0-4.329,3.857-7.839,8.615-7.839.049,0,.1.006.145.007V8.333c-.049,0-.1.007-.145.007-4.758,0-8.615-3.51-8.615-7.839h-253.1C-156.885,4.829-160.742,8.339-165.5,8.339Z" transform="translate(135.5 -0.501)"></path>
                <path class="view-all-projects-2" d="M-169.5,9.644V45.409c4.336,0,7.851,3.2,7.851,7.144H82.315c0-3.945,3.515-5.144,7.851-5.144.045,0,.087.005.132.006V9.638c-.045,0-.087.006-.132.006-4.336,0-7.851-3.2-7.851-7.144H-161.649C-161.649,6.445-165.164,9.644-169.5,9.644Z" transform="translate(144.837 2.13)"></path>
              </g>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </header>


      <main class="inner__main scrollify digital-main" id="web-service-main" role="main">
        <!-- RESEARCH SERVICE SEC-->
        <section class="section__service scrollify__section" id="research-service">
          <div class="connector connector-short connector-center connector-top"></div>
          <div class="connector section__service--line-1"></div>
          
          <div class="section__service--item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block0->img ?>">
          </div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block0->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block0->text ?></p>
            </div>
          </div>

          <div class="connector connector-medium connector-center connector-bottom-extra connector-md-center"></div>
        </section>
        <!-- RESEARCH SERVICE SEC END //-->
        <!-- DATA STRUCTURE SEC-->
        <section class="section__service scrollify__section" id="data-structure-service" data-scrollify-bg="#312723" data-scrollify-bg-type="color">
          <div class="brochure brochure__bg--green shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block1->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block1->text; ?></p>
            </div>
          </div>

          <div class="connector connector-center connector-bottom-more connector-medium connector-sm-bottom"></div>
        </section>
        <!-- DATA STRUCTURE SEC END //-->
        <!-- UI DESIGN SEC-->
        <section class="section__service scrollify__section" id="ux-design-service" data-scrollify-bg="#221810" data-scrollify-bg-type="color">
          
          <div class="section__service--item" data-paroller-factor="-0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img  alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block2->img ?>">
          </div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block2->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block2->text ?></p>
            </div>
          </div>

          <div class="connector connector-center connector-medium connector-bottom connector-sm-bottom-more connector-sm-long">
          </div>
        </section>
        <!-- UI DESIGN SEC END //-->
        
        <!-- CMS CUSTOMIZING SEC-->
        <section class="section__service scrollify__section" id="cms-customizing-service" data-scrollify-bg="#332213" data-scrollify-bg-type="color">
          <div class="brochure brochure__bg--orange shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block3->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block3->text ?></p>
            </div>
          </div>
          <div class="connector connector-center connector-long connector-bottom-more" >
          </div>
        </section>
        <!-- CMS CUSTOMIZING SEC END //-->
        <!-- TESTING & LAUNCHING SEC-->
        <section class="section__service scrollify__section" id="testing-launching-service" style="background-color: #284E48"  data-scrollify-bg-type="color">
          
          <div class="section__service--item" data-paroller-direction="horizontal" data-paroller-factor="-0.075" data-paroller-factor-md="-0.04" data-paroller-factor-sm="-0.02" data-paroller-factor-xs="-0.01" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block4->img ?>">
          </div>

          <div class="brochure brochure__bg--white shadow__md--right-bottom" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block4->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block4->text ?></p>
            </div>
          </div>
          <div class="connector section__service--line-4 d-none">
          </div>
        
          <!-- SERVICE FAQS //-->
          <?php if (!empty($atts->landing_faqs)) : ?>
          <section style="width:100%" class="faqs-landing scrollify__section mt-5 pt-0 pb-0 mb-0" data-scrollify-bg-type="color" data-scrollify-bg="">
            <div class="faqs-container">
              <h2>FAQs</h2>
              <div class="faqs-accordion">
                <?php foreach ($atts->landing_faqs as $key => $faq): ?>
                  <div class="faq-item">
                    <div class="faq-head" role="button" tabindex="0" aria-expanded="false">
                      <span class="faq-q"><?php echo $faq->title ?></span>
                      <span class="faq-icon" aria-hidden="true">+</span>
                    </div>
                    <div class="faq-body" aria-hidden="true">
                      <div class="faq-body__inner">
                        <?php echo $faq->text ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach;?>
              </div>
            </div>
          </section>
          <script>
            (function () {
              const items = document.querySelectorAll(".faqs-accordion .faq-item");

              function toggleItem(item) {
                const head = item.querySelector(".faq-head");
                const body = item.querySelector(".faq-body");
                const icon = item.querySelector(".faq-icon");

                const isOpen = head.getAttribute("aria-expanded") === "true";

                // close
                if (isOpen) {
                  head.setAttribute("aria-expanded", "false");
                  body.setAttribute("aria-hidden", "true");
                  icon.textContent = "+";
                  body.style.maxHeight = "0px";
                  return;
                }

                // open
                head.setAttribute("aria-expanded", "true");
                body.setAttribute("aria-hidden", "false");
                icon.textContent = "-";
                body.style.maxHeight = body.scrollHeight + "px";
              }

              // init: all closed
              items.forEach((item) => {
                const body = item.querySelector(".faq-body");
                body.style.maxHeight = "0px";
              });

              // click + keyboard
              items.forEach((item) => {
                const head = item.querySelector(".faq-head");
                const body = item.querySelector(".faq-body");

                head.addEventListener("click", () => toggleItem(item));

                head.addEventListener("keydown", (e) => {
                  if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    toggleItem(item);
                  }
                });

                // keep height correct on resize if an item is open
                window.addEventListener("resize", () => {
                  if (head.getAttribute("aria-expanded") === "true") {
                    body.style.maxHeight = body.scrollHeight + "px";
                  }
                });
              });
            })();
          </script>
          <?php endif; ?>
          <!-- SERVICE FAQS END //-->

        </section>
        <!-- TESTING & LAUNCHING SEC END //-->
      </main>