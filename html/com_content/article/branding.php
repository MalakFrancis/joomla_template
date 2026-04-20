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
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 574.1 210.451" title="Branding Service">
          <g transform="translate(103.164 78.715)">
            <g>
              <path class="branding-1" d="M202.646,138.5c6.069,0,10.822,1.2,14.2,3.55s5.1,5.9,5.1,10.593a11.255,11.255,0,0,1-1.89,6.413,11.521,11.521,0,0,1-5.5,4.237,11.089,11.089,0,0,1,6.986,4.237,12.737,12.737,0,0,1,2.348,7.558c0,4.924-1.6,8.7-4.867,11.223s-7.9,3.836-13.857,3.836H179.8v-6.184l5.5-1.088V145.829l-5.5-1.088V138.5h22.846Zm-7.1,21.586h7.444a10.239,10.239,0,0,0,6.356-1.718,5.9,5.9,0,0,0,2.233-4.981,6.179,6.179,0,0,0-2.233-5.268q-2.233-1.718-6.7-1.718h-7.1v13.685Zm0,7.157v14.887h9.562c2.748,0,4.81-.573,6.3-1.775a6.577,6.577,0,0,0,2.176-5.325,8.339,8.339,0,0,0-1.832-5.783c-1.2-1.317-3.149-2-5.783-2H195.546Z" transform="translate(-179.8 -137.698)"></path>
              <path class="branding-1" d="M283.632,138.457c5.84,0,10.478,1.317,13.8,4.008a13.543,13.543,0,0,1,4.981,11.108,10.924,10.924,0,0,1-2.119,6.756,14.856,14.856,0,0,1-6.127,4.638,11.528,11.528,0,0,1,6.585,4.466,14.437,14.437,0,0,1,2,7.787v2.634a4.37,4.37,0,0,0,.687,2.634,2.994,2.994,0,0,0,2.233,1.088l1.26.172v6.241h-5.325c-3.378,0-5.726-.916-7.1-2.748a11.422,11.422,0,0,1-2.061-7.043v-2.92a8.358,8.358,0,0,0-2-5.9,7.572,7.572,0,0,0-5.669-2.233H276.3v13.627l5.554,1.088v6.184H260.5v-6.184l5.5-1.088V145.729l-5.5-1.088V138.4h23.132ZM276.3,161.189h7.157c2.863,0,5.039-.63,6.47-1.832a6.577,6.577,0,0,0,2.176-5.325,7.378,7.378,0,0,0-2.119-5.554c-1.431-1.374-3.55-2.061-6.3-2.061h-7.329v14.773Z" transform="translate(-214.292 -137.656)"></path>
              <path class="branding-1" d="M343.6,183.849l3.665-.515L362.953,138.5h10.593l15.574,44.833,3.664.515v6.184H375.207v-6.184l3.607-.63-2.29-7.1H359.861l-2.29,7.1,3.607.63v6.184H343.6ZM362.323,168.5h11.852l-5.783-18.151h-.229Z" transform="translate(-249.811 -137.698)"></path>
              <path class="branding-1" d="M485.235,138.457V144.7l-5.554,1.088v44.261H469.374l-20.842-34.7-.229.057v27.427l5.554,1.088V190.1H432.5V183.92l5.5-1.088V145.786l-5.5-1.088v-6.241h15.861l20.842,34.7.229-.057v-27.37l-5.554-1.088V138.4h21.357Z" transform="translate(-287.808 -137.656)"></path>
              <path class="branding-1" d="M550.59,138.457c6.3,0,11.509,2,15.574,6.069,4.065,4.008,6.127,9.219,6.127,15.517v8.474c0,6.356-2.061,11.509-6.127,15.517s-9.276,6.012-15.574,6.012H527.4v-6.184l5.5-1.088V145.729l-5.5-1.088V138.4h23.19Zm-7.386,7.959v35.672h6.814a10.639,10.639,0,0,0,8.7-3.779,14.682,14.682,0,0,0,3.149-9.791v-8.589a14.525,14.525,0,0,0-3.149-9.734,10.715,10.715,0,0,0-8.7-3.779Z" transform="translate(-328.37 -137.656)"></path>
              <path class="branding-1" d="M611.6,144.741V138.5h21.357v6.241l-5.554,1.088v37.046l5.554,1.088v6.184H611.6v-6.184l5.554-1.088V145.829Z" transform="translate(-364.358 -137.698)"></path>
              <path class="branding-1" d="M705.435,138.457V144.7l-5.554,1.088v44.261H689.574l-20.842-34.7-.229.057v27.427l5.554,1.088V190.1H652.7V183.92l5.5-1.088V145.786l-5.5-1.088v-6.241H668.56l20.842,34.7.229-.057v-27.37l-5.554-1.088V138.4h21.357Z" transform="translate(-381.925 -137.656)"></path>
              <path class="branding-1" d="M790.058,183.708a22.355,22.355,0,0,1-7.329,4.466,32.308,32.308,0,0,1-12.2,2c-6.986,0-12.654-2.348-17.006-6.986S747,172.486,747,164.985V163.21c0-7.73,2.176-14.028,6.47-18.838,4.294-4.867,9.963-7.272,16.891-7.272a29.664,29.664,0,0,1,11.051,1.947,24.135,24.135,0,0,1,8.36,5.211v10.364H782.1l-1.432-6.928a10.818,10.818,0,0,0-3.722-1.947,18.679,18.679,0,0,0-5.325-.744,12.448,12.448,0,0,0-10.536,4.981q-3.779,4.981-3.779,13.055v1.832c0,5.268,1.2,9.448,3.665,12.54,2.462,3.149,6.012,4.7,10.65,4.7a20.024,20.024,0,0,0,5.039-.515,10.081,10.081,0,0,0,3.035-1.26V171.57L772.308,171v-7.043h17.75v19.754Z" transform="translate(-422.23 -137.1)"></path>
            </g>
          </g>
          <g transform="translate(260.052 12.238)">
            <path class="branding-1" d="M463.763,31.687l-4.981,1.26.8,3.149,5.9-1.489.63,2.4-9.047,2.233L453.8,26.133l9.047-2.233.63,2.462-5.9,1.489.687,2.748,4.981-1.26Z" transform="translate(-453.8 -22.24)"></path>
            <path class="branding-1" d="M481.662,31.707a1.4,1.4,0,0,0-.63-1.031,5.5,5.5,0,0,0-1.832-.63c-.859-.172-1.6-.4-2.176-.573-1.832-.63-2.863-1.718-3.035-3.206a3.616,3.616,0,0,1,.4-2.061,3.811,3.811,0,0,1,1.718-1.546,7.121,7.121,0,0,1,2.634-.8,5.7,5.7,0,0,1,2.634.229,4.6,4.6,0,0,1,1.947,1.26,3.507,3.507,0,0,1,.859,2.119l-3.206.344a1.553,1.553,0,0,0-.63-1.2,2.227,2.227,0,0,0-1.431-.286,2.14,2.14,0,0,0-1.317.515,1.2,1.2,0,0,0-.4,1.031,1.243,1.243,0,0,0,.687.859,6.78,6.78,0,0,0,2.061.63,10.154,10.154,0,0,1,2.4.687,3.874,3.874,0,0,1,2.577,3.206,3.333,3.333,0,0,1-1.031,2.92,6.136,6.136,0,0,1-3.55,1.431,7.551,7.551,0,0,1-3.035-.229A4.461,4.461,0,0,1,475.135,34a3.912,3.912,0,0,1-.916-2.29l3.264-.344a2.1,2.1,0,0,0,.744,1.546,2.648,2.648,0,0,0,1.889.286,1.809,1.809,0,0,0,1.2-.515A1,1,0,0,0,481.662,31.707Z" transform="translate(-462.423 -21.343)"></path>
            <path class="branding-1" d="M505.637,23.806l-4.065-.115-.286,10.994-3.264-.057.286-10.994-4.008-.115L494.357,21l11.28.286Z" transform="translate(-471.11 -21)"></path>
            <path class="branding-1" d="M514.4,35.241,516.633,21.9l4.294.687a6.1,6.1,0,0,1,3.035,1.317,5.386,5.386,0,0,1,1.832,2.634,7.6,7.6,0,0,1,.286,3.436l-.115.63a7.093,7.093,0,0,1-1.317,3.149,5.616,5.616,0,0,1-2.577,1.89,6.273,6.273,0,0,1-3.264.286Zm4.982-10.307-1.374,8.36,1.145.172a2.517,2.517,0,0,0,2.29-.63,4.42,4.42,0,0,0,1.2-2.806l.114-.573a4.657,4.657,0,0,0-.286-3.035,2.434,2.434,0,0,0-2-1.317Z" transform="translate(-479.701 -21.385)"></path>
            <path class="branding-1" d="M535.319,44.144a1.878,1.878,0,0,1,1.088.744,1.477,1.477,0,0,1,.172,1.2,1.57,1.57,0,0,1-.744.973,1.716,1.716,0,0,1-1.317.115,1.877,1.877,0,0,1-1.088-.744,1.478,1.478,0,0,1-.172-1.2,1.434,1.434,0,0,1,.744-.973A1.716,1.716,0,0,1,535.319,44.144Z" transform="translate(-487.737 -30.86)"></path>
          </g>
          <g transform="translate(265.148 181.952)">
            <path class="branding-1" d="M471.976,333.64l-9.276-1.718.344-2,5.1-3.722c1.26-1.031,2-1.832,2.119-2.577a2.116,2.116,0,0,0-.114-1.374,1.22,1.22,0,0,0-1.031-.63,1.366,1.366,0,0,0-1.26.4,2.263,2.263,0,0,0-.687,1.431l-3.092-.573a4.6,4.6,0,0,1,1.031-2.119,4.4,4.4,0,0,1,2-1.317,5.936,5.936,0,0,1,5.669,1.489,3.529,3.529,0,0,1,.63,3.092,4.723,4.723,0,0,1-.573,1.489,6.456,6.456,0,0,1-1.2,1.374,24.95,24.95,0,0,1-2.4,1.832l-2.061,1.66,5.211.973Z" transform="translate(-462.7 -318.18)"></path>
            <path class="branding-1" d="M493.086,329.813a6.446,6.446,0,0,1-1.431,4.123,4.426,4.426,0,0,1-3.55,1.317,4.147,4.147,0,0,1-3.378-1.66A6.843,6.843,0,0,1,483.7,329.3l.115-2.462a6.445,6.445,0,0,1,1.431-4.123,4.426,4.426,0,0,1,3.55-1.317,4.147,4.147,0,0,1,3.378,1.661,6.5,6.5,0,0,1,.973,4.294Zm-2.978-3.035a4.521,4.521,0,0,0-.286-2.176,1.308,1.308,0,0,0-1.145-.8,1.2,1.2,0,0,0-1.2.63,4.231,4.231,0,0,0-.515,2l-.172,3.435a4.659,4.659,0,0,0,.286,2.233,1.253,1.253,0,0,0,1.145.744,1.2,1.2,0,0,0,1.2-.63,4.562,4.562,0,0,0,.515-2.119Z" transform="translate(-471.671 -319.106)"></path>
            <path class="branding-1" d="M512.4,329.03a6.506,6.506,0,0,1-.916,4.294,4.356,4.356,0,0,1-3.378,1.718,4.226,4.226,0,0,1-3.607-1.26,6.606,6.606,0,0,1-1.546-4.123l-.172-2.462a6.505,6.505,0,0,1,.916-4.294,4.356,4.356,0,0,1,3.378-1.718,4.226,4.226,0,0,1,3.607,1.26,6.294,6.294,0,0,1,1.546,4.123ZM509.08,326.4a4.559,4.559,0,0,0-.515-2.119,1.233,1.233,0,0,0-1.26-.63,1.356,1.356,0,0,0-1.145.744,4.244,4.244,0,0,0-.229,2.061l.229,3.436a4.633,4.633,0,0,0,.515,2.176,1.33,1.33,0,0,0,1.26.63,1.356,1.356,0,0,0,1.145-.744,4.65,4.65,0,0,0,.229-2.176Z" transform="translate(-479.821 -319.01)"></path>
            <path class="branding-1" d="M529.206,319.118l-2.634,12.6-3.264.63,2.748-11.91-6.3,1.26-.458-2.348,9.562-1.947Z" transform="translate(-486.892 -317.4)"></path>
          </g>
          <path class="branding-2" d="M339.3,47.853a113.856,113.856,0,0,1,184.83,0" transform="translate(-144.809)"></path>
          <path class="branding-2" d="M592.7,66.4a90.349,90.349,0,0,1,11.681,9.677" transform="translate(-253.116 -28.167)"></path>
          <path class="branding-2" d="M579.783,58.406c-1.889-1.145-3.836-2.233-5.783-3.206" transform="translate(-245.123 -23.38)"></path>
          <path class="branding-2" d="M423.083,55.1c-1.947,1.031-3.894,2.061-5.783,3.206" transform="translate(-178.147 -23.337)"></path>
          <path class="branding-2" d="M388.2,76.077A94.39,94.39,0,0,1,399.881,66.4" transform="translate(-165.709 -28.167)"></path>
          <path class="branding-2" d="M438.9,74.951a62.179,62.179,0,0,1,70.771,0" transform="translate(-187.379 -27.098)"></path>
          <path class="branding-2" d="M312.922,41.8h-71.63S224,55.37,224,65.791" transform="translate(-95.528 -17.652)"></path>
          <path class="branding-2" d="M623.7,42.4h71.63s17.292,13.57,17.292,23.991" transform="translate(-266.366 -17.909)"></path>
          <path class="branding-2" d="M573.6,110.024c0,12.368-11.681,11.681-11.681,11.681h-49.07c-33.038,0-37.9-37.905-37.9-37.905H99.156s-4.867,37.905-37.905,37.905H12.181S.5,122.392.5,110.024" transform="translate(0 -35.604)"></path>
          <path class="branding-2" d="M552.161,110.915l14.6,6.986H527.769c-8.36,0-14.6-14.6-14.6-14.6H101.194s-6.241,14.6-14.6,14.6H47.6l14.6-6.986" transform="translate(-20.131 -43.938)"></path>
          <path class="branding-2" d="M339.3,283.6a113.856,113.856,0,0,0,184.83,0" transform="translate(-144.809 -121.002)"></path>
          <path class="branding-2" d="M592.7,293.177a90.346,90.346,0,0,0,11.681-9.677" transform="translate(-253.116 -120.959)"></path>
          <path class="branding-2" d="M579.783,306c-1.889,1.145-3.836,2.233-5.783,3.206" transform="translate(-245.123 -130.576)"></path>
          <path class="branding-2" d="M423.083,309.306c-1.947-1.031-3.894-2.061-5.783-3.206" transform="translate(-178.147 -130.618)"></path>
          <path class="branding-2" d="M388.2,283.5a94.387,94.387,0,0,0,11.681,9.677" transform="translate(-165.709 -120.959)"></path>
          <path class="branding-2" d="M438.9,283.6a62.179,62.179,0,0,0,70.771,0" transform="translate(-187.379 -121.002)"></path>
          <path class="branding-2" d="M312.922,307.091h-71.63S224,293.521,224,283.1" transform="translate(-95.528 -120.788)"></path>
          <path class="branding-2" d="M623.7,306.391h71.63s17.292-13.57,17.292-23.991" transform="translate(-266.366 -120.489)"></path>
          <path class="branding-2" d="M573.6,228.376c0-12.368-11.681-11.681-11.681-11.681h-49.07c-33.038,0-37.9,37.905-37.9,37.905H99.156s-4.867-37.905-37.905-37.905H12.181S.5,216.008.5,228.376" transform="translate(0 -92.402)"></path>
          <path class="branding-2" d="M552.161,244.986l14.6-6.986H527.769c-8.36,0-14.6,14.6-14.6,14.6H101.194S94.953,238,86.593,238H47.6l14.6,6.986" transform="translate(-20.131 -101.511)"></path>
          <path class="branding-2" d="M85.128,150.6S58.674,165.888,57.3,188.906" transform="translate(-24.277 -64.155)"></path>
          <path class="branding-2" d="M51.87,150S31.2,170.556,31.2,188.649" transform="translate(-13.122 -63.899)"></path>
          <path class="branding-2" d="M85.128,188.306S58.674,173.018,57.3,150" transform="translate(-24.277 -63.899)"></path>
          <path class="branding-2" d="M51.87,188.649S31.2,168.094,31.2,150" transform="translate(-13.122 -63.899)"></path>
          <path class="branding-2" d="M896.5,188.306S922.953,173.018,924.328,150" transform="translate(-382.965 -63.899)"></path>
          <path class="branding-2" d="M935.2,188.649S955.87,168.094,955.87,150" transform="translate(-399.506 -63.899)"></path>
          <path class="branding-2" d="M896.5,150.6s26.453,15.288,27.828,38.306" transform="translate(-382.965 -64.155)"></path>
          <path class="branding-2" d="M935.2,150s20.67,20.556,20.67,38.649" transform="translate(-399.506 -63.899)"></path>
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
                    <tspan x="0" y="0">VIEW BRANDING PROJECTS</tspan>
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


      <main class="inner__main scrollify digital-main branding-main" id="web-service-main" role="main">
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