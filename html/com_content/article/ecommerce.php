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
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496.958 302.45" title="E-commerce development Egypt">
          <g transform="translate(0 0.5)">
            <g transform="translate(0 122.329)">
              <path class="e-commerce-2" d="M36.731,158.989H18.595v15.3H35.886l.478-6.4H44.53v14.641H2.15v-6.438l5.7-1.1V136.548l-5.7-1.1V128.97H44.456v14.678H36.214l-.478-6.4H18.595v13.465H36.732v8.278Z" transform="translate(-2.15 -128.198)"></path>
              <path class="e-commerce-2" d="M74.108,164.928H53.359V156.65H74.107v8.278Z" transform="translate(-4.29 -129.354)"></path>
              <path class="e-commerce-2" d="M123.765,147h-7.983l-1.1-7.137a11.189,11.189,0,0,0-3.992-2.5,15.917,15.917,0,0,0-5.684-.92q-6.99,0-10.76,5.077t-3.772,13.243v1.876q0,8.168,3.752,13.281a12.373,12.373,0,0,0,10.6,5.113,17.435,17.435,0,0,0,5.794-.92,9.671,9.671,0,0,0,4.065-2.5l1.1-7.137h7.983v10.6a23.031,23.031,0,0,1-8.259,5.977,27.434,27.434,0,0,1-11.239,2.226,22.931,22.931,0,0,1-17.659-7.468q-6.879-7.467-6.88-19.167v-1.8q0-11.661,6.844-19.167t17.7-7.5a26.937,26.937,0,0,1,11.221,2.262,24.07,24.07,0,0,1,8.277,5.977Z" transform="translate(-5.392 -128.164)"></path>
              <path class="e-commerce-2" d="M177.927,156.123q0,11.772-6.732,19.461t-17.621,7.689q-10.853,0-17.53-7.689t-6.678-19.461v-.81q0-11.7,6.659-19.424t17.51-7.725q10.889,0,17.641,7.725t6.751,19.424v.81Zm-10.706-.883q0-8.313-3.457-13.5t-10.228-5.187q-6.768,0-10.1,5.15t-3.33,13.538v.883q0,8.461,3.366,13.631t10.1,5.169q6.8,0,10.227-5.169t3.421-13.631Z" transform="translate(-7.466 -128.164)"></path>
              <path class="e-commerce-2" d="M234.337,142.913l-.22-.037-14.347,39.658h-7.211l-14.273-39.51-.22.036,1.03,23.508v8.425l5.739,1.1v6.438H182.651V176.1l5.7-1.1V136.549l-5.7-1.1v-6.475h19.718l13.648,39.473h.22L230,128.971h19.792v6.475l-5.739,1.1v38.444l5.739,1.1v6.438H227.6V176.1l5.7-1.1v-8.425Z" transform="translate(-9.693 -128.198)"></path>
              <path class="e-commerce-2" d="M306.509,142.913l-.22-.037-14.347,39.658h-7.211l-14.274-39.51-.22.036,1.03,23.508v8.425l5.739,1.1v6.438H254.823V176.1l5.7-1.1V136.549l-5.7-1.1v-6.475h19.718l13.648,39.473h.22l13.759-39.473H321.96v6.475l-5.739,1.1v38.444l5.739,1.1v6.438H299.777V176.1l5.7-1.1v-8.425Z" transform="translate(-12.709 -128.198)"></path>
              <path class="e-commerce-2" d="M361.575,158.989H343.438v15.3h17.291l.478-6.4h8.166v14.641h-42.38v-6.438l5.7-1.1V136.548l-5.7-1.1V128.97H369.3v14.678h-8.242l-.478-6.4H343.436v13.465h18.137v8.278Z" transform="translate(-15.725 -128.198)"></path>
              <path class="e-commerce-2" d="M399.384,128.97q9.124,0,14.311,4.175t5.187,11.533a11.613,11.613,0,0,1-2.17,7.027,15.179,15.179,0,0,1-6.364,4.819,11.561,11.561,0,0,1,6.823,4.653,14.722,14.722,0,0,1,2.079,8.076v2.722a4.635,4.635,0,0,0,.7,2.74,3.113,3.113,0,0,0,2.317,1.158l1.325.184v6.475h-5.556q-5.26,0-7.395-2.832a11.842,11.842,0,0,1-2.134-7.322v-3.054a8.631,8.631,0,0,0-2.078-6.126,7.98,7.98,0,0,0-5.868-2.336h-8.792v14.127l5.739,1.1v6.438H375.323v-6.438l5.7-1.1V136.545l-5.7-1.1v-6.475h24.061Zm-7.616,23.617H399.2q4.489,0,6.732-1.913a6.849,6.849,0,0,0,2.244-5.518,7.642,7.642,0,0,0-2.225-5.758q-2.228-2.152-6.568-2.152h-7.615v15.341Z" transform="translate(-17.745 -128.198)"></path>
              <path class="e-commerce-2" d="M471.375,147h-7.983l-1.1-7.137a11.19,11.19,0,0,0-3.992-2.5,15.917,15.917,0,0,0-5.684-.92q-6.99,0-10.76,5.077t-3.772,13.243v1.876q0,8.168,3.752,13.281a12.373,12.373,0,0,0,10.6,5.113,17.435,17.435,0,0,0,5.794-.92,9.671,9.671,0,0,0,4.065-2.5l1.1-7.137h7.983v10.6a23.031,23.031,0,0,1-8.259,5.977,27.434,27.434,0,0,1-11.239,2.226,22.931,22.931,0,0,1-17.659-7.468q-6.879-7.467-6.88-19.167v-1.8q0-11.661,6.843-19.167t17.7-7.5a26.937,26.937,0,0,1,11.221,2.262,24.069,24.069,0,0,1,8.277,5.977Z" transform="translate(-19.919 -128.164)"></path>
              <path class="e-commerce-2" d="M511.136,158.989H493v15.3H510.29l.478-6.4h8.166v14.641h-42.38v-6.438l5.7-1.1V136.548l-5.7-1.1V128.97H518.86v14.678h-8.241l-.478-6.4H493v13.465h18.137v8.278Z" transform="translate(-21.976 -128.198)"></path>
            </g>
            <g transform="translate(121 15.082)">
              <circle class="e-commerce-1" cx="127.693" cy="127.693" r="127.693" transform="translate(0 7.395)"></circle>
              <path class="e-commerce-2" d="M213.206,33.115a9.069,9.069,0,0,1,.841,3.776,5.712,5.712,0,0,1-.944,3.163,5.855,5.855,0,0,1-2.58,2.1,5.561,5.561,0,0,1-4.847-.017A7.846,7.846,0,0,1,202,37.962l-.649-1.478a8.986,8.986,0,0,1-.829-3.775,5.995,5.995,0,0,1,6.784-5.767,5.716,5.716,0,0,1,2.945,1.4,8.879,8.879,0,0,1,2.2,3.062Zm-1.9-1.024a6.916,6.916,0,0,0-2.953-3.543,4.6,4.6,0,0,0-6.394,2.811,6.977,6.977,0,0,0,.618,4.633l.658,1.5a6.921,6.921,0,0,0,2.956,3.525,4.607,4.607,0,0,0,6.431-2.8,7.1,7.1,0,0,0-.649-4.608Z" transform="translate(-130.85 -16.685)"></path>
              <path class="e-commerce-2" d="M225.393,35.074a4.185,4.185,0,0,1-3.026,2.732,3.6,3.6,0,0,1-3.023-.175,4.734,4.734,0,0,1-1.911-2.751l-2.29-7.217,1.22-.387,2.24,7.064q1,3.168,3.568,2.355a3.3,3.3,0,0,0,2.674-3.274L222.3,25.392l1.23-.39L227.049,36.1l-1.189.378Z" transform="translate(-131.461 -16.606)"></path>
              <path class="e-commerce-2" d="M233.07,23.866a4.837,4.837,0,0,0-.864.126,3.142,3.142,0,0,0-1.831,1.12,3.678,3.678,0,0,0-.712,2.172l1.824,7.781-1.247.292-2.655-11.331,1.226-.287.443,1.8a3.423,3.423,0,0,1,2.723-2.76,2.143,2.143,0,0,1,.859-.058Z" transform="translate(-131.981 -16.51)"></path>
              <path class="e-commerce-2" d="M253.17,26.639a5.616,5.616,0,0,1-1.372,3.948,5.855,5.855,0,0,1-3.84,1.715,5.529,5.529,0,0,1-3.154-.55,5.685,5.685,0,0,1-2.313-2.243,8.787,8.787,0,0,1-1.113-3.557l-.209-2.022a8.872,8.872,0,0,1,.348-3.755,5.63,5.63,0,0,1,1.836-2.694,5.742,5.742,0,0,1,3.051-1.2,5.607,5.607,0,0,1,4.093.94,5.679,5.679,0,0,1,2.071,3.561l-1.327.137q-.9-3.92-4.722-3.525a4.1,4.1,0,0,0-3.212,1.934,6.906,6.906,0,0,0-.806,4.509l.2,1.9a6.95,6.95,0,0,0,1.669,4.178,3.965,3.965,0,0,0,3.477,1.265,4.405,4.405,0,0,0,3.012-1.311,4.77,4.77,0,0,0,.988-3.1Z" transform="translate(-132.546 -16.24)"></path>
              <path class="e-commerce-2" d="M261.753,21.031a4.907,4.907,0,0,0-.873-.059,3.143,3.143,0,0,0-2.025.71,3.676,3.676,0,0,0-1.152,1.974l.148,7.991-1.279.024-.218-11.636,1.258-.023.057,1.849a3.424,3.424,0,0,1,3.242-2.126,2.106,2.106,0,0,1,.853.125Z" transform="translate(-133.183 -16.386)"></path>
              <path class="e-commerce-2" d="M268.007,32.028a5.061,5.061,0,0,1-2.642-.871,4.981,4.981,0,0,1-1.757-2.133,6.356,6.356,0,0,1-.513-2.962l.024-.462a6.845,6.845,0,0,1,.808-2.984,5.181,5.181,0,0,1,1.92-2.016,4.482,4.482,0,0,1,2.554-.636,4.2,4.2,0,0,1,3.282,1.62,5.864,5.864,0,0,1,1.034,4.012l-.037.721-8.292-.434-.013.247a4.882,4.882,0,0,0,.961,3.352,3.608,3.608,0,0,0,2.783,1.464,4.185,4.185,0,0,0,1.841-.281,4.029,4.029,0,0,0,1.5-1.128l.773.654A4.7,4.7,0,0,1,268.007,32.028Zm.336-10.969a3.212,3.212,0,0,0-2.5.936,4.925,4.925,0,0,0-1.358,2.794l6.971.364.008-.14a4.275,4.275,0,0,0-.814-2.778A2.96,2.96,0,0,0,268.344,21.059Z" transform="translate(-133.464 -16.395)"></path>
              <path class="e-commerce-2" d="M281.917,33.335a6.1,6.1,0,0,1-.014-1.642,4.485,4.485,0,0,1-1.9,1.1,5.3,5.3,0,0,1-2.266.158,3.9,3.9,0,0,1-2.556-1.312,3.051,3.051,0,0,1-.691-2.49,3.113,3.113,0,0,1,1.781-2.461,6.794,6.794,0,0,1,4.043-.42l2.31.332.188-1.309a2.548,2.548,0,0,0-.482-2.052,3.18,3.18,0,0,0-2.119-1.027,3.5,3.5,0,0,0-2.3.366,2.043,2.043,0,0,0-1.108,1.514l-1.276-.195a3,3,0,0,1,1.618-2.2,4.975,4.975,0,0,1,3.286-.555,4.531,4.531,0,0,1,2.9,1.4,3.5,3.5,0,0,1,.759,2.854l-.783,5.45A6.839,6.839,0,0,0,283.3,33.4l-.019.127Zm-3.872-1.489a4.331,4.331,0,0,0,2.374-.29,3.657,3.657,0,0,0,1.7-1.44l.364-2.534-2.279-.327a5.766,5.766,0,0,0-3.082.269,2.113,2.113,0,0,0-1.341,1.7,2.076,2.076,0,0,0,.489,1.71A2.729,2.729,0,0,0,278.045,31.846Z" transform="translate(-133.939 -16.442)"></path>
              <path class="e-commerce-2" d="M291.339,20.177l-.641,2.91,2.353.518-.226,1.029-2.353-.518L288.8,31.7a2.427,2.427,0,0,0,.032,1.484,1.353,1.353,0,0,0,1.038.714,7.928,7.928,0,0,0,1.042.119l-.172,1.032a4.2,4.2,0,0,1-1.383-.119,2.3,2.3,0,0,1-1.715-1.165,3.618,3.618,0,0,1-.1-2.34l1.669-7.584-2.091-.46.226-1.029,2.091.459.641-2.909Z" transform="translate(-134.469 -16.393)"></path>
              <path class="e-commerce-2" d="M294.414,35.956l-1.247-.337,3.038-11.235,1.246.337Zm2.45-14.874a.864.864,0,0,1,.389-.532.844.844,0,0,1,.689-.075.859.859,0,0,1,.562.413.85.85,0,0,1,.073.657.831.831,0,0,1-.392.525.87.87,0,0,1-.693.067.829.829,0,0,1-.629-1.056Z" transform="translate(-134.721 -16.415)"></path>
              <path class="e-commerce-2" d="M301.614,36.432l6.505-8.215,1.254.423-7.838,9.64-.988-.334-.419-12.423,1.254.423Z" transform="translate(-135.012 -16.628)"></path>
              <path class="e-commerce-2" d="M311.235,42.392a5.065,5.065,0,0,1-2.169-1.743,4.986,4.986,0,0,1-.9-2.614,6.348,6.348,0,0,1,.56-2.953l.184-.424a6.86,6.86,0,0,1,1.8-2.511,5.174,5.174,0,0,1,2.506-1.214,4.477,4.477,0,0,1,2.615.3,4.2,4.2,0,0,1,2.5,2.669,5.873,5.873,0,0,1-.44,4.12l-.287.66L310,35.365l-.1.226a4.876,4.876,0,0,0-.277,3.475,3.61,3.61,0,0,0,2.093,2.349,4.181,4.181,0,0,0,1.822.382,4.041,4.041,0,0,0,1.8-.531l.494.884A4.688,4.688,0,0,1,311.235,42.392ZM315.4,32.239a3.218,3.218,0,0,0-2.669,0,4.913,4.913,0,0,0-2.252,2.139l6.4,2.788.057-.128a4.276,4.276,0,0,0,.214-2.888A2.969,2.969,0,0,0,315.4,32.239Z" transform="translate(-135.348 -16.851)"></path>
            </g>
            <g transform="translate(121 22.478)">
              <circle class="e-commerce-1" cx="127.693" cy="127.693" r="127.693"></circle>
              <path class="e-commerce-2" d="M166.126,252.137a9.011,9.011,0,0,1-3.3,2.019,5.689,5.689,0,0,1-3.3.132,5.844,5.844,0,0,1-2.819-1.762,5.566,5.566,0,0,1-1.554-4.591,7.847,7.847,0,0,1,2.757-4.828l1.187-1.092a8.986,8.986,0,0,1,3.3-2.008,5.633,5.633,0,0,1,6.136,1.612,5.845,5.845,0,0,1,1.517,2.937,5.718,5.718,0,0,1-.368,3.239,8.878,8.878,0,0,1-2.184,3.075Zm.356-2.124a6.926,6.926,0,0,0,2.4-3.941,4.6,4.6,0,0,0-4.733-5.139,6.979,6.979,0,0,0-4.183,2.086l-1.2,1.106a6.919,6.919,0,0,0-2.376,3.938,4.61,4.61,0,0,0,4.732,5.178,7.11,7.11,0,0,0,4.149-2.106Z" transform="translate(-128.952 -32.973)"></path>
              <path class="e-commerce-2" d="M172.8,252.06l-1.284,1.522a4.613,4.613,0,0,1,2.311-.149,4.241,4.241,0,0,1,1.995,1.005,3.49,3.49,0,0,1,1.394,2.632,4.757,4.757,0,0,1-1.4,2.985l-5.049,5.729-.96-.846,5.055-5.738a3.555,3.555,0,0,0,1.039-2.181,2.585,2.585,0,0,0-1.057-1.948,3.248,3.248,0,0,0-2.08-.836,4.384,4.384,0,0,0-2.354.614l-5.268,5.98-.961-.847,7.693-8.731Z" transform="translate(-129.331 -33.457)"></path>
              <path class="e-commerce-2" d="M175.394,269.191l-1.022-.787,10.075-13.095,1.022.787Z" transform="translate(-129.757 -33.626)"></path>
              <path class="e-commerce-2" d="M179.787,272.424l-1.053-.747,6.738-9.489,1.052.747Zm7.446-13.108a.863.863,0,0,1,.549-.364.84.84,0,0,1,.672.169.864.864,0,0,1,.384.582.855.855,0,0,1-.158.641.834.834,0,0,1-.55.356.873.873,0,0,1-.673-.176.829.829,0,0,1-.224-1.207Z" transform="translate(-129.939 -33.778)"></path>
              <path class="e-commerce-2" d="M190.407,265.731l-1.005,1.718a4.629,4.629,0,0,1,2.253-.542,4.248,4.248,0,0,1,2.137.651,3.5,3.5,0,0,1,1.823,2.356,4.761,4.761,0,0,1-.866,3.178l-4,6.508-1.091-.67,4-6.517a3.559,3.559,0,0,0,.653-2.326,2.591,2.591,0,0,0-1.374-1.739,3.246,3.246,0,0,0-2.192-.47,4.389,4.389,0,0,0-2.215,1.007l-4.171,6.792-1.091-.67,6.089-9.917Z" transform="translate(-130.129 -34.035)"></path>
              <path class="e-commerce-2" d="M198.785,284.05a5.059,5.059,0,0,1-2.083-1.845,4.993,4.993,0,0,1-.771-2.654,6.352,6.352,0,0,1,.7-2.923l.205-.415a6.859,6.859,0,0,1,1.921-2.422,5.181,5.181,0,0,1,2.561-1.093,4.483,4.483,0,0,1,2.6.424,4.2,4.2,0,0,1,2.374,2.785,5.869,5.869,0,0,1-.635,4.094l-.319.646-7.446-3.675-.109.221a4.871,4.871,0,0,0-.442,3.458,3.613,3.613,0,0,0,1.977,2.445,4.2,4.2,0,0,0,1.8.47,4.036,4.036,0,0,0,1.821-.445l.452.906A4.689,4.689,0,0,1,198.785,284.05Zm4.644-9.943a3.223,3.223,0,0,0-2.666-.128,4.919,4.919,0,0,0-2.351,2.03l6.26,3.09.061-.126a4.284,4.284,0,0,0,.351-2.874A2.969,2.969,0,0,0,203.43,274.107Z" transform="translate(-130.658 -34.351)"></path>
              <path class="e-commerce-2" d="M218.41,275.084,219.9,289.99l9.583-11.524,1.687.515-4.575,14.978-1.265-.386,1.992-6.523,2.145-6.655L219.852,291.9l-.977-.3-1.536-14.854-1.911,6.626-2.006,6.563-1.265-.386,4.575-14.978Z" transform="translate(-131.336 -34.431)"></path>
              <path class="e-commerce-2" d="M239.21,296.524a6.074,6.074,0,0,1,.039-1.642,4.493,4.493,0,0,1-1.937,1.04,5.3,5.3,0,0,1-2.271.085,3.9,3.9,0,0,1-2.512-1.394,3.045,3.045,0,0,1-.61-2.51,3.115,3.115,0,0,1,1.86-2.4,6.791,6.791,0,0,1,4.053-.288l2.3.405.23-1.3a2.553,2.553,0,0,0-.417-2.067,3.177,3.177,0,0,0-2.084-1.094,3.507,3.507,0,0,0-2.312.29,2.044,2.044,0,0,0-1.157,1.478l-1.269-.236a2.992,2.992,0,0,1,1.689-2.143,4.974,4.974,0,0,1,3.3-.449,4.53,4.53,0,0,1,2.854,1.494,3.5,3.5,0,0,1,.666,2.876l-.958,5.423a6.851,6.851,0,0,0-.09,2.551l-.022.127Zm-3.821-1.615a4.317,4.317,0,0,0,2.38-.214,3.674,3.674,0,0,0,1.746-1.384l.446-2.521-2.267-.4a5.764,5.764,0,0,0-3.088.171,2.113,2.113,0,0,0-1.4,1.659,2.083,2.083,0,0,0,.432,1.726A2.735,2.735,0,0,0,235.388,294.91Z" transform="translate(-132.159 -34.834)"></path>
              <path class="e-commerce-2" d="M251.139,287.279a4.758,4.758,0,0,0-.859-.161,3.141,3.141,0,0,0-2.1.466,3.681,3.681,0,0,0-1.377,1.823l-.8,7.952-1.273-.127,1.158-11.58,1.253.126-.163,1.843a3.425,3.425,0,0,1,3.47-1.729,2.125,2.125,0,0,1,.832.223Z" transform="translate(-132.697 -34.894)"></path>
              <path class="e-commerce-2" d="M255.971,291.983l-1.514,1.377-.128,4.441-1.291-.037.477-16.515,1.291.037-.3,10.569,1.253-1.276,4.577-4.248,1.623.047-5.078,4.76,5.171,6.886-1.537-.044Z" transform="translate(-133.044 -34.71)"></path>
              <path class="e-commerce-2" d="M269.222,298.112a5.05,5.05,0,0,1-2.719-.584,4.983,4.983,0,0,1-1.976-1.934,6.344,6.344,0,0,1-.826-2.89l-.025-.462a6.851,6.851,0,0,1,.484-3.054,5.167,5.167,0,0,1,1.7-2.21,4.46,4.46,0,0,1,2.47-.906,4.2,4.2,0,0,1,3.436,1.26,5.872,5.872,0,0,1,1.457,3.879l.039.72-8.291.455.014.247a4.867,4.867,0,0,0,1.314,3.229,3.611,3.611,0,0,0,2.924,1.159,4.182,4.182,0,0,0,1.8-.475,4.042,4.042,0,0,0,1.368-1.282l.839.568A4.707,4.707,0,0,1,269.222,298.112Zm-.837-10.942a3.215,3.215,0,0,0-2.384,1.2,4.917,4.917,0,0,0-1.052,2.923l6.97-.382-.008-.14a4.273,4.273,0,0,0-1.106-2.675A2.963,2.963,0,0,0,268.384,287.17Z" transform="translate(-133.488 -34.912)"></path>
              <path class="e-commerce-2" d="M277.19,282.365l.377,2.956,2.39-.3.133,1.045-2.39.3.98,7.7a2.432,2.432,0,0,0,.529,1.387,1.354,1.354,0,0,0,1.218.323,7.837,7.837,0,0,0,1.022-.239l.185,1.03a4.228,4.228,0,0,1-1.342.354,2.3,2.3,0,0,1-2.007-.52,3.625,3.625,0,0,1-.884-2.17l-.98-7.7-2.123.27-.134-1.046,2.123-.27-.377-2.955Z" transform="translate(-133.927 -34.757)"></path>
              <path class="e-commerce-2" d="M298.779,288.861a2.538,2.538,0,0,0-1.391-1.773,9.645,9.645,0,0,0-3.6-.577,11.71,11.71,0,0,1-3.807-.573,3.613,3.613,0,0,1-1.56-5.7,6.073,6.073,0,0,1,3.389-2.017,6.274,6.274,0,0,1,2.854-.1,4.568,4.568,0,0,1,2.262,1.158,4.407,4.407,0,0,1,1.246,2.159l-1.294.328a3.287,3.287,0,0,0-1.7-2.235,4.264,4.264,0,0,0-3.1-.223,4.643,4.643,0,0,0-2.577,1.48,2.505,2.505,0,0,0-.517,2.293,2.368,2.368,0,0,0,1.407,1.656,8.877,8.877,0,0,0,3.3.539,14.343,14.343,0,0,1,3.389.375,4.545,4.545,0,0,1,1.948,1.032,3.694,3.694,0,0,1,1.03,1.836,3.542,3.542,0,0,1-.7,3.242,6.3,6.3,0,0,1-3.505,2.041,7.64,7.64,0,0,1-3.091.172,4.637,4.637,0,0,1-2.441-1.091,4.281,4.281,0,0,1-1.293-2.191l1.283-.325a3.125,3.125,0,0,0,1.841,2.231,5.227,5.227,0,0,0,3.425.12,4.884,4.884,0,0,0,2.649-1.5A2.527,2.527,0,0,0,298.779,288.861Z" transform="translate(-134.488 -34.575)"></path>
              <path class="e-commerce-2" d="M302.068,285.851a6.846,6.846,0,0,1-.42-3.063,4.891,4.891,0,0,1,3.294-4.215,4.784,4.784,0,0,1,4.095.248,6.285,6.285,0,0,1,2.828,3.567l.092.254a6.917,6.917,0,0,1,.425,3.078,4.851,4.851,0,0,1-1.015,2.582,5.032,5.032,0,0,1-2.288,1.608,4.788,4.788,0,0,1-4.091-.249,6.264,6.264,0,0,1-2.832-3.566Zm1.334-.106a5.287,5.287,0,0,0,2.184,2.852,3.658,3.658,0,0,0,5.319-1.929,5.463,5.463,0,0,0-.189-3.691l-.084-.232a5.946,5.946,0,0,0-1.3-2.127,3.971,3.971,0,0,0-1.89-1.138,3.535,3.535,0,0,0-2.128.126,3.437,3.437,0,0,0-2.178,2.226,5.467,5.467,0,0,0,.183,3.693Z" transform="translate(-135.074 -34.584)"></path>
              <path class="e-commerce-2" d="M318.481,285.706l-1.181.522-6.68-15.111,1.181-.522Z" transform="translate(-135.451 -34.265)"></path>
              <path class="e-commerce-2" d="M328.368,279.247a4.18,4.18,0,0,1-2.5,3.22,3.594,3.594,0,0,1-3.007.357,4.731,4.731,0,0,1-2.364-2.374l-3.518-6.705,1.134-.594,3.443,6.563q1.545,2.942,3.926,1.693a3.3,3.3,0,0,0,2.059-3.692l-3.913-7.458,1.142-.6,5.408,10.306-1.1.58Z" transform="translate(-135.716 -34.226)"></path>
              <path class="e-commerce-2" d="M327.9,264.237l1.578,2.527,2.044-1.276.559.894-2.044,1.277,4.114,6.584a2.43,2.43,0,0,0,1.061,1.039,1.356,1.356,0,0,0,1.241-.218,7.87,7.87,0,0,0,.828-.644l.6.859a4.2,4.2,0,0,1-1.071.883,2.3,2.3,0,0,1-2.041.368,3.621,3.621,0,0,1-1.71-1.6l-4.115-6.587-1.816,1.136-.559-.9,1.816-1.135-1.578-2.527Z" transform="translate(-136.117 -33.999)"></path>
              <path class="e-commerce-2" d="M331.814,261.178a.862.862,0,0,1-.155-.64.847.847,0,0,1,.387-.574.863.863,0,0,1,.678-.164.854.854,0,0,1,.549.368.829.829,0,0,1,.147.638.873.873,0,0,1-.395.573.827.827,0,0,1-1.211-.2Zm9.783,11.47-1.061.735-6.623-9.57,1.061-.735Z" transform="translate(-136.329 -33.813)"></path>
              <path class="e-commerce-2" d="M340.94,265.994a6.856,6.856,0,0,1-1.375-2.769,4.889,4.889,0,0,1,1.777-5.046,4.79,4.79,0,0,1,3.96-1.071,6.28,6.28,0,0,1,3.818,2.479l.168.211a6.9,6.9,0,0,1,1.384,2.782,4.861,4.861,0,0,1-.137,2.771,5.03,5.03,0,0,1-1.657,2.255,4.791,4.791,0,0,1-3.956,1.068A6.269,6.269,0,0,1,341.1,266.2Zm1.23-.527a5.278,5.278,0,0,0,2.98,2.006,3.658,3.658,0,0,0,4.426-3.525,5.447,5.447,0,0,0-1.357-3.437l-.153-.194a5.909,5.909,0,0,0-1.909-1.6,3.963,3.963,0,0,0-2.154-.477,3.546,3.546,0,0,0-1.977.8,3.438,3.438,0,0,0-1.354,2.806,5.46,5.46,0,0,0,1.352,3.44Z" transform="translate(-136.655 -33.698)"></path>
              <path class="e-commerce-2" d="M348.469,252.344l1.413,1.4a4.628,4.628,0,0,1,.036-2.316,4.247,4.247,0,0,1,1.163-1.908,3.5,3.5,0,0,1,2.736-1.177,4.751,4.751,0,0,1,2.862,1.632l5.3,5.493-.921.889-5.311-5.5a3.566,3.566,0,0,0-2.091-1.212,2.591,2.591,0,0,0-2.026.9,3.252,3.252,0,0,0-1,2.006,4.378,4.378,0,0,0,.422,2.4l5.536,5.733-.921.889-8.084-8.372Z" transform="translate(-136.995 -33.335)"></path>
              <path class="e-commerce-2" d="M367.478,244.948a1.831,1.831,0,0,0-1.666-.424,5.944,5.944,0,0,0-2.2,1.16,10.435,10.435,0,0,1-2.141,1.327,3.2,3.2,0,0,1-1.616.283,2.585,2.585,0,0,1-1.394-.657,2.77,2.77,0,0,1-.97-2.358,4.651,4.651,0,0,1,1.247-2.817,4.792,4.792,0,0,1,2.771-1.735,3.088,3.088,0,0,1,2.671.749l-.843.977a2.082,2.082,0,0,0-1.845-.463,3.858,3.858,0,0,0-2.828,3.1,1.743,1.743,0,0,0,.609,1.541,1.584,1.584,0,0,0,1.439.4,6.754,6.754,0,0,0,2.189-1.193,10.944,10.944,0,0,1,2.3-1.366,3.3,3.3,0,0,1,1.641-.238,2.989,2.989,0,0,1,2.438,3.135,5.078,5.078,0,0,1-1.362,2.925,5.216,5.216,0,0,1-2.9,1.852,3.031,3.031,0,0,1-2.711-.671l.843-.977a2.237,2.237,0,0,0,1.954.428,3.892,3.892,0,0,0,1.991-1.342,3.666,3.666,0,0,0,.973-2.03A1.775,1.775,0,0,0,367.478,244.948Z" transform="translate(-137.409 -32.973)"></path>
            </g>
            <path class="e-commerce-3" d="M440.857,76.3c3.85-7.7,14.551-7.522,14.551-7.522a17.552,17.552,0,0,1,0,35.1h-173.8s-29.947-2.976-29.947-30.373c0,27.4-29.833,30.575-29.833,30.575H48.029a17.552,17.552,0,0,1,0-35.1S58.73,68.8,62.58,76.5" transform="translate(-2.976 -3.353)"></path>
            <g transform="translate(88 81.279)">
              <line class="e-commerce-3" x2="119.78"></line>
              <line class="e-commerce-3" x2="119.781" transform="translate(200.632)"></line>
            </g>
            <path class="e-commerce-3" d="M128.019,65.951a157.448,157.448,0,0,1,255.551,0" transform="translate(-7.519 -0.5)"></path>
            <path class="e-commerce-3" d="M343.016,53.563a137.258,137.258,0,0,1,17.372,14.373" transform="translate(-16.395 -2.718)"></path>
            <path class="e-commerce-3" d="M334.952,48.354q-4.2-2.544-8.586-4.791" transform="translate(-15.699 -2.3)"></path>
            <path class="e-commerce-3" d="M195.992,43.563q-4.384,2.242-8.586,4.791" transform="translate(-9.892 -2.3)"></path>
            <path class="e-commerce-3" d="M161.6,67.936a137.174,137.174,0,0,1,17.363-14.373" transform="translate(-8.813 -2.718)"></path>
            <path class="e-commerce-3" d="M198.427,67.985a106.029,106.029,0,0,1,120.619,0" transform="translate(-9.927 -2.534)"></path>
            <path class="e-commerce-3" d="M440.857,237.754c3.85,7.7,14.551,7.522,14.551,7.522a17.552,17.552,0,0,0,0-35.1h-173.8s-29.947,2.976-29.947,30.373c0-27.4-29.833-30.575-29.833-30.575H48.029a17.552,17.552,0,0,0,0,35.1s10.7.178,14.551-7.522" transform="translate(-2.976 -9.254)"></path>
            <g transform="translate(88 220.171)">
              <line class="e-commerce-3" x2="119.78"></line>
              <line class="e-commerce-3" x2="119.781" transform="translate(200.632)"></line>
            </g>
            <path class="e-commerce-3" d="M128.019,246.791a157.448,157.448,0,0,0,255.551,0" transform="translate(-7.519 -10.793)"></path>
            <path class="e-commerce-3" d="M198.427,246.791a106.029,106.029,0,0,0,120.619,0" transform="translate(-9.927 -10.793)"></path>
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
                    <tspan x="0" y="0">VIEW eCommerce PROJECTS</tspan>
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


      <main class="inner__main scrollify e-commerce-main" id="web-service-main" role="main">
        <!-- RESEARCH SERVICE SEC-->
        <section class="section__service scrollify__section" id="research-service">
          
          <div class="connector connector-short connector-center connector-top"></div>
          
          <div class="section__service--item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block0->img ?>">
          </div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block0->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block0->text ?></p>
            </div>
          </div>

          <div class="connector connector-short connector-center connector-bottom-more"></div>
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

          <div class="connector connector-center connector-short connector-bottom-more connector-sm-bottom d-none d-sm-block"></div>
        </section>
        <!-- DATA STRUCTURE SEC END //-->
        <!-- UI DESIGN SEC-->
        <section class="section__service scrollify__section" id="ux-design-service" data-scrollify-bg="#221810" data-scrollify-bg-type="color">
          
          <div class="section__service--item" data-paroller-factor="-0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block2->img ?>">
          </div>

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block2->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block2->text ?></p>
            </div>
          </div>


          <div class="connector connector-center connector-medium connector-bottom-more connector-sm-long connector-sm-center">
          </div>
        </section>
        <!-- UI DESIGN SEC END //-->
        
        <!-- CMS CUSTOMIZING SEC-->
        <section class="section__service scrollify__section" id="cms-customizing-service" data-scrollify-bg="#332213" data-scrollify-bg-type="color">
          <div class="brochure brochure__bg--white shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block3->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block3->text ?></p>
              <div class="logos">
                <?php foreach ($atts->service_logos as $key => $logo): ?>
                  <img alt="<?php echo $item->title ?>" src="<?php echo $logo->img ?>" />
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <div class="connector connector-center connector-medium connector-bottom-more" >
          </div>
        </section>
        <!-- CMS CUSTOMIZING SEC END //-->
        <!-- TESTING & LAUNCHING SEC-->
        <section class="section__service scrollify__section" id="testing-launching-service" style="background-color: #284E48"  data-scrollify-bg-type="color">     
          

          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block4->title ?></h2>
            <div class="brochure brochure brochure__bg--orange shadow__md--right-bottom">
              <div class="testimonial__slider">
                <div class="swiper-container swiper newslider"               
               data-slides-desktop="1"
               data-slides-tablet="1"
               data-slides-mobile="1"
               data-autoplay="1000"
               data-loop="1"
               data-speed="2000">
                  <div class="swiper-wrapper">
                    <?php foreach ($atts->service_slider as $key => $feature): ?>
                    <div class="swiper-slide">
                      <figure class="testimonial__card">
                        <figcaption class="testimonal__info">
                          <img class="testimonial__logo" src="<?php echo $feature->img; ?>" alt="Testimonial Client Logo" data-swiper-parallax="-100">
                          <p class="testimonial__name" data-swiper-parallax="-150"><?php echo $feature->title ?></p>
                        </figcaption>
                        <blockquote class="testimonial__quote" data-swiper-parallax="-250">
                          <p><?php echo $feature->text ?></p>
                        </blockquote>
                      </figure>
                    </div>
                    <?php endforeach; ?>
                  </div>
                  <div class="slider-controls">
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-prev swiper-button-white"></div>
                    <div class="swiper-button-next swiper-button-white"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="connector connector5 section__service--line-4 d-none">
          </div>
        </section>
        <!-- TESTING & LAUNCHING SEC END //-->
      </main>