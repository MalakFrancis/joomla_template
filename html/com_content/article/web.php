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
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 517.229 293.018" title="web design service">
<g transform="translate(0.5 0.5)">
<g transform="translate(38.976 73.671)">
<g>
<path class="web-design-1" d="M118.441,83.719c-2.158.749-3.235,1.129-5.389,1.9q-6.628,30.074-13.211,60.159c-4.844,1.234-7.262,1.876-12.087,3.209Q81.831,129.054,75.9,109.126l-.266.08q-5.929,23.45-11.805,46.913c-4.781,1.531-7.166,2.321-11.924,3.952q-6.5-26.168-13-52.333c-2.077.493-3.113.745-5.185,1.258v-7.923c9.33-3.526,14.023-5.192,23.452-8.329v7.923c-2.339,1.193-3.508,1.8-5.843,3.012l7.339,33.453.264-.042q6-24.385,12.046-48.761c3.8-1.167,5.71-1.735,9.528-2.84q6.123,20.759,12.236,41.522c.107-.047.16-.07.267-.116q3.7-18.927,7.411-37.854c-2.378.189-3.566.29-5.939.5V81.619c9.547-2.522,14.341-3.688,23.957-5.823C118.441,78.965,118.441,80.55,118.441,83.719Z" transform="translate(-33.721 -61.126)"></path>
<path class="web-design-1" d="M137.348,97.039c-6.4,1.076-9.6,1.657-15.974,2.9v13.423c6.081-1.187,9.127-1.742,15.228-2.776l.422-5.686c2.883-.487,4.325-.722,7.211-1.173v12.842c-12.515,2.1-24.87,4.422-37.29,7.016v-5.647c2-.827,3-1.235,5-2.046V82.175c-2,.036-3,.057-5,.11V76.607c2-.44,3-.656,5-1.078,12.841-2.715,19.292-3.9,32.228-5.928V82.474c-2.912.456-4.368.693-7.275,1.185l-.422-5.544c-6.049,1.027-9.069,1.577-15.1,2.754v11.81c6.378-1.245,9.574-1.826,15.974-2.9C137.348,92.684,137.348,94.135,137.348,97.039Z" transform="translate(-21.035 -62.199)"></path>
<path class="web-design-1" d="M162.771,66.777c5.592-.648,9.961,0,13.1,1.849s4.709,4.941,4.709,9.222a10.835,10.835,0,0,1-1.75,5.979,12.165,12.165,0,0,1-5.084,4.333,8.966,8.966,0,0,1,6.425,3.277,10.646,10.646,0,0,1,2.142,6.69c0,4.5-1.505,8.021-4.513,10.608s-7.269,4.151-12.777,4.768c-9.351,1.049-14.019,1.663-23.335,3.068v-5.647c2.017-.691,3.026-1.032,5.044-1.707V75.5c-2.018-.1-3.027-.145-5.044-.229V69.591c2.017-.3,3.026-.452,5.044-.739C153.14,67.936,156.349,67.522,162.771,66.777Zm-6.524,20.474c2.74-.347,4.11-.513,6.851-.829a10.733,10.733,0,0,0,5.878-2.2,5.917,5.917,0,0,0,2.058-4.732q0-3.259-2.074-4.592c-1.383-.886-3.447-1.181-6.188-.863-2.61.3-3.916.461-6.524.791C156.247,79.8,156.247,82.283,156.247,87.252Zm0,6.519v13.552c3.508-.445,5.264-.653,8.777-1.048a9.956,9.956,0,0,0,5.781-2.25A6.491,6.491,0,0,0,172.8,99q0-3.453-1.7-5.1c-1.133-1.1-2.92-1.523-5.357-1.252C161.942,93.063,160.042,93.289,156.247,93.77Z" transform="translate(-15.016 -62.731)"></path>
<path class="web-design-1" d="M212.1,63.355a19.25,19.25,0,0,1,14.433,5.354,18.886,18.886,0,0,1,5.675,14.151v7.776a18.658,18.658,0,0,1-5.675,14.084c-3.784,3.641-8.6,5.49-14.433,5.618-8.594.188-12.889.357-21.474.842v-5.647c2.031-.5,3.047-.749,5.08-1.234V70.579c-2.032-.289-3.048-.429-5.08-.7V64.2c2.031-.115,3.047-.169,5.08-.266C202.258,63.614,205.537,63.5,212.1,63.355ZM205.275,70.8V103.3c2.532-.083,3.8-.118,6.33-.176a10.322,10.322,0,0,0,8.07-3.551,13.379,13.379,0,0,0,2.919-8.959V82.769a13.107,13.107,0,0,0-2.919-8.852,9.777,9.777,0,0,0-8.07-3.29C209.073,70.683,207.807,70.718,205.275,70.8Z" transform="translate(-6.538 -63.282)"></path>
<path class="web-design-1" d="M259.507,90.866c-6.459-.422-9.691-.59-16.157-.844v13.423c6.163.242,9.244.4,15.4.8.171-2.235.256-3.353.426-5.587,2.908.189,4.362.291,7.268.514V112.01c-12.612-.832-25.123-1.407-37.757-1.738v-5.647c2.033-.355,3.05-.529,5.084-.868V70.038c-2.033-.435-3.05-.649-5.084-1.068V63.292c2.033.032,3.05.052,5.084.1,13.054.31,19.58.636,32.608,1.633V77.9c-2.933-.224-4.4-.329-7.334-.517-.171-2.256-.256-3.385-.426-5.642-6.105-.391-9.161-.548-15.272-.787v11.81c6.466.253,9.7.422,16.157.844C259.507,86.509,259.507,87.962,259.507,90.866Z" transform="translate(0.057 -63.292)"></path>
<path class="web-design-1" d="M299.761,83.9c-2.852-.4-4.279-.6-7.134-.968-.5-2.646-.744-3.968-1.239-6.612a14.329,14.329,0,0,0-3.62-1.807,21.819,21.819,0,0,0-5.059-1.176c-2.612-.3-4.632.034-6.059.973a4.511,4.511,0,0,0-2.14,3.994,5.174,5.174,0,0,0,2.239,4.149,34.162,34.162,0,0,0,7.724,4.093c5.127,2.1,9.215,4.482,11.918,7.215a13.57,13.57,0,0,1,4.055,9.89c0,4.023-1.606,6.96-4.82,8.85s-7.454,2.5-12.719,1.9a31.242,31.242,0,0,1-10.208-2.851,24.39,24.39,0,0,1-7.6-5.6v-9.81c2.958.25,4.435.385,7.39.67.4,2.711.608,4.066,1.014,6.779a13.357,13.357,0,0,0,3.9,2.316,20.422,20.422,0,0,0,5.5,1.36c2.612.3,4.6.013,5.955-.874a4.426,4.426,0,0,0,2.038-3.971,6.169,6.169,0,0,0-1.941-4.6,21.889,21.889,0,0,0-6.8-3.9c-5.6-2.266-9.909-4.57-12.808-7.051A11.914,11.914,0,0,1,265,77.4a10.059,10.059,0,0,1,4.907-8.907c3.27-2.118,7.413-2.984,12.319-2.463a29.41,29.41,0,0,1,9.983,2.852,27,27,0,0,1,7.558,5.412C299.761,78.132,299.761,80.055,299.761,83.9Z" transform="translate(6.347 -62.844)"></path>
<path class="web-design-1" d="M297.01,74.474V68.795c7.849,1.149,11.767,1.786,19.585,3.187V77.66c-2.023.025-3.034.041-5.059.083v33.719c2.025.733,3.036,1.1,5.059,1.853v5.647c-7.818-1.4-11.736-2.038-19.585-3.187v-5.647c2.03-.09,3.046-.131,5.074-.2V76.205C300.056,75.5,299.041,75.159,297.01,74.474Z" transform="translate(11.893 -62.339)"></path>
<path class="web-design-1" d="M354.367,121.539a15.885,15.885,0,0,1-6.643,2.46,29.23,29.23,0,0,1-11.07-.706,26.392,26.392,0,0,1-15.5-9.558,27.532,27.532,0,0,1-5.989-17.69V94.431c0-7.035,1.972-12.407,5.91-16.061s9.072-4.836,15.388-3.455A31.642,31.642,0,0,1,346.52,78.96a29.761,29.761,0,0,1,7.559,6.594v9.454c-2.77-.691-4.157-1.028-6.933-1.686-.527-2.642-.791-3.962-1.317-6.6a12.923,12.923,0,0,0-3.393-2.545,18.456,18.456,0,0,0-4.846-1.75c-4.1-.9-7.3-.05-9.582,2.517s-3.425,6.313-3.425,11.219v1.678a21.082,21.082,0,0,0,3.36,12.114,15.09,15.09,0,0,0,9.678,6.328,18.363,18.363,0,0,0,4.589.547,8.42,8.42,0,0,0,2.75-.494v-7.97c-2.675-.831-4.014-1.239-6.695-2.039V99.708c6.455,1.431,9.677,2.19,16.1,3.8C354.367,110.716,354.367,114.324,354.367,121.539Z" transform="translate(15.039 -61.375)"></path>
<path class="web-design-1" d="M416.988,100.4v7.933c-2.718-.487-4.08-.722-6.81-1.176v56.351c-5.088-1.855-7.642-2.754-12.759-4.495q-12.815-26.284-26-52.386l-.267-.033v34.894c2.774,1.348,4.158,2.031,6.923,3.412v7.889c-10.691-3.249-16.065-4.751-26.858-7.505V137.4c2.774.168,4.159.259,6.928.46V90.75c-2.768-1.282-4.154-1.915-6.928-3.164V79.652c2.774.709,4.159,1.071,6.928,1.811,5.214,1.4,7.816,2.122,13.007,3.634q13.16,26.106,26,52.374l.264.045V102.668c-2.744-1.474-4.118-2.2-6.869-3.643V91.091c7.885,2.579,11.812,3.936,19.63,6.786C412.908,98.871,414.269,99.375,416.988,100.4Z" transform="translate(21.285 -60.458)"></path>
</g>
</g>
<g transform="translate(149.838 227.97)">
<path class="web-design-1" d="M136.092,205.183h-1.359v-4.74h-5.169v4.74h-1.352V194.929h1.352v4.409h5.169v-4.409h1.359Z" transform="translate(-128.212 -194.786)"></path>
<path class="web-design-1" d="M138.844,205.183h-1.352V194.929h1.352Z" transform="translate(-126.604 -194.786)"></path>
<path class="web-design-1" d="M148.8,203.86a3.131,3.131,0,0,1-1.455,1.116,5.873,5.873,0,0,1-2.173.37,4.208,4.208,0,0,1-2.225-.588,3.922,3.922,0,0,1-1.5-1.673,5.782,5.782,0,0,1-.546-2.515v-.894a5.4,5.4,0,0,1,1.081-3.592,3.766,3.766,0,0,1,3.04-1.275,3.9,3.9,0,0,1,2.585.82,3.585,3.585,0,0,1,1.2,2.328h-1.353a2.236,2.236,0,0,0-2.422-2.043,2.4,2.4,0,0,0-2.06.955,4.658,4.658,0,0,0-.709,2.767v.839a4.373,4.373,0,0,0,.79,2.745,2.554,2.554,0,0,0,2.133,1.018,4.705,4.705,0,0,0,1.332-.169,2.074,2.074,0,0,0,.944-.569v-2.3h-2.373V200.1h3.719v3.764Z" transform="translate(-126.014 -194.807)"></path>
<path class="web-design-1" d="M157.869,205.183H156.51v-4.74H151.34v4.74h-1.352V194.929h1.352v4.409h5.169v-4.409h1.359Z" transform="translate(-124.439 -194.786)"></path>
</g>
<g transform="translate(335.396 227.973)">
<path class="web-design-1" d="M294.623,200.408a6.332,6.332,0,0,1-.472,2.56,3.965,3.965,0,0,1-1.323,1.68l1.831,1.437-.922.853-2.163-1.719a4.4,4.4,0,0,1-1.07.127,3.822,3.822,0,0,1-3.6-2.292,6.09,6.09,0,0,1-.532-2.553v-.739a6.277,6.277,0,0,1,.514-2.614,3.8,3.8,0,0,1,3.605-2.338,3.969,3.969,0,0,1,2.179.6,3.856,3.856,0,0,1,1.447,1.722,6.326,6.326,0,0,1,.508,2.622v.655Zm-1.352-.662a4.658,4.658,0,0,0-.722-2.792,2.606,2.606,0,0,0-4.071-.007,4.506,4.506,0,0,0-.758,2.708v.754a4.632,4.632,0,0,0,.737,2.775,2.6,2.6,0,0,0,4.074.06,4.569,4.569,0,0,0,.74-2.736v-.761Z" transform="translate(-286.37 -194.809)"></path>
<path class="web-design-1" d="M302.862,194.929V201.9a3.269,3.269,0,0,1-.912,2.372,3.681,3.681,0,0,1-2.454,1.036l-.359.014a3.837,3.837,0,0,1-2.683-.908,3.25,3.25,0,0,1-1.014-2.5v-6.987h1.338v6.944a2.367,2.367,0,1,0,4.726.007v-6.951Z" transform="translate(-284.799 -194.788)"></path>
<path class="web-design-1" d="M309.694,202.5h-4.3l-.964,2.683h-1.394l3.916-10.254h1.183l3.923,10.254h-1.388Zm-3.888-1.105h3.486l-1.746-4.8Z" transform="translate(-283.482 -194.788)"></path>
<path class="web-design-1" d="M313.7,204.078h4.86v1.105h-6.218V194.929H313.7Z" transform="translate(-281.871 -194.788)"></path>
<path class="web-design-1" d="M320.82,205.183h-1.352V194.929h1.352Z" transform="translate(-280.636 -194.788)"></path>
<path class="web-design-1" d="M330.194,196.034h-3.3v9.149h-1.344v-9.149h-3.29v-1.105h7.93Z" transform="translate(-280.151 -194.788)"></path>
<path class="web-design-1" d="M334.137,200.077l2.676-5.149h1.536l-3.536,6.429v3.825h-1.352v-3.825l-3.536-6.429h1.549Z" transform="translate(-278.824 -194.788)"></path>
</g>
<path class="web-design-2" d="M222.366,37.02l11.686-12.174L222.366.5h-.244L210.436,24.846,222.122,37.02Z" transform="translate(35.871 -0.5)"></path>
<path class="web-design-2" d="M256.411,178.3c157.062,0,243.191,57.252,243.191,57.252V192.988c0-23.486-19.327-39.876-19.327-39.876,7.6,7.6,12.766,2.412,15.788-3.366a29.8,29.8,0,0,0,3.294-13.824V96.843l.245.245s-86.13-57.252-243.191-57.252S13.22,97.088,13.22,97.088l.245-.245v39.079a29.809,29.809,0,0,0,3.294,13.824c3.022,5.778,8.192,10.962,15.788,3.366,0,0-19.327,16.391-19.327,39.876v42.568S99.349,178.3,256.411,178.3Z" transform="translate(1.704 6.315)"></path>
<path class="web-design-2" d="M470.683,96.752S394.576,52.8,252.69,52.8,34.7,96.752,34.7,96.752" transform="translate(5.425 8.561)"></path>
<path class="web-design-2" d="M102.9,128.874a602.322,602.322,0,0,1,274.979-.235" transform="translate(17.24 18.965)"></path>
<path class="web-design-2" d="M470.683,189.752S394.576,145.8,252.69,145.8,34.7,189.752,34.7,189.752" transform="translate(5.425 24.673)"></path>
<g transform="translate(0 40.285)">
<path class="web-design-2" d="M9.074,56.854a4.4,4.4,0,0,1,0-8.806h92.965c-20.551,0-58.714,17.614-58.714,17.614V34.836H148.032" transform="translate(0.223 -34.836)"></path>
<path class="web-design-2" d="M9.308,78.649a4.4,4.4,0,0,0-8.808,0V248.921a4.4,4.4,0,0,0,8.806,0" transform="translate(-0.5 -28.008)"></path>
<path class="web-design-2" d="M77.513,181.868v48.164s-51.291-5.871-64.5-19.082" transform="translate(1.668 -9.363)"></path>
<path class="web-design-2" d="M140.8,229.892a4.4,4.4,0,1,1,0,8.806H116.576c15.168-18.592,54.8-24.954,54.8-24.954,3.425,11.743,14.678,29.357,14.678,29.357-57.246-35.718-108.3-28.868-108.3-28.868a4.4,4.4,0,0,0,0,8.806" transform="translate(12.122 -3.847)"></path>
<path class="web-design-2" d="M122.312,179a4.4,4.4,0,0,0-2.2,8.216s4.36,4.015,17.127,4.015h26.911c0-8.808,7.829-19.082,7.829-19.082-6.219-2.9-20.551,3.035-20.551,3.035a4.4,4.4,0,0,0,2.2,8.217" transform="translate(19.841 -11.184)"></path>
<path class="web-design-2" d="M326.572,179.04a4.4,4.4,0,0,1,2.2,8.216s-4.36,4.015-17.127,4.015H284.737c0-8.808-7.829-19.082-7.829-19.082,6.219-2.9,20.551,3.035,20.551,3.035a4.4,4.4,0,0,1-2.2,8.217" transform="translate(47.387 -11.178)"></path>
<line class="web-design-2" x2="16.146" transform="translate(93.469 190.817)"></line>
<path class="web-design-2" d="M453.1,56.854a4.4,4.4,0,0,0,0-8.806H360.13c20.551,0,58.714,17.614,58.714,17.614V34.836H314.137" transform="translate(53.837 -34.836)"></path>
<path class="web-design-2" d="M432.993,78.649a4.4,4.4,0,1,1,8.806,0V248.921a4.4,4.4,0,1,1-8.806,0" transform="translate(74.429 -28.008)"></path>
<path class="web-design-2" d="M373.012,181.868v48.164s51.291-5.871,64.5-19.082" transform="translate(64.037 -9.363)"></path>
<path class="web-design-2" d="M316.846,229.892a4.4,4.4,0,0,0,0,8.806h24.219c-15.168-18.592-54.8-24.954-54.8-24.954-3.425,11.743-14.678,29.357-14.678,29.357,57.246-35.718,108.3-28.868,108.3-28.868a4.4,4.4,0,1,1,0,8.806" transform="translate(46.465 -3.847)"></path>
<line class="web-design-2" x1="16.146" transform="translate(406.614 190.817)"></line>
</g>
<path class="web-design-2" d="M261.665,158.629a58.225,58.225,0,1,1-65.134,0" transform="translate(29.017 26.896)"></path>
<circle class="web-design-2" cx="43.057" cy="43.057" r="43.057" transform="translate(215.058 190.735)"></circle>
<g transform="translate(121.03 140.876)">
<g>
<path class="web-design-1" d="M111.171,141.658l-.055.012c-.434,4.292-.651,6.438-1.086,10.729-1.682.358-2.523.54-4.2.909-.868-7.691-1.3-11.535-2.169-19.223,1.19-.266,1.786-.4,2.977-.658.645,6.074.968,9.111,1.613,15.188l.055-.012c.58-6.34.868-9.509,1.449-15.848,1.18-.251,1.77-.375,2.952-.622.6,6.135.9,9.2,1.505,15.339l.055-.012c.624-6.388.936-9.582,1.562-15.969,1.071-.217,1.606-.325,2.678-.537-.872,8.054-1.307,12.082-2.176,20.139-1.628.329-2.443.5-4.07.837C111.823,147.822,111.606,145.767,111.171,141.658Z" transform="translate(-103.658 -118.775)"></path>
<path class="web-design-1" d="M117.623,130.784c1.228-.241,1.843-.359,3.072-.594v19.7c-1.23.235-1.844.353-3.073.594C117.623,142.606,117.623,138.666,117.623,130.784Z" transform="translate(-101.239 -118.907)"></path>
<path class="web-design-1" d="M121.386,130.227c3.8-.716,5.7-1.058,9.513-1.715v2.816c-1.288.222-1.932.334-3.219.563v16.888c-1.231.219-1.847.33-3.077.555V132.446c-1.286.236-1.93.354-3.215.6C121.386,131.917,121.386,131.354,121.386,130.227Z" transform="translate(-100.587 -119.198)"></path>
<path class="web-design-1" d="M133.722,147.735c-1.233.2-1.85.307-3.082.516v-19.7c1.233-.21,1.849-.313,3.082-.516v8.445c1.4-.231,2.1-.345,3.506-.569v-8.445c1.257-.2,1.885-.3,3.142-.493,0,7.882,0,11.822,0,19.7-1.258.194-1.885.292-3.142.493v-8.444c-1.4.223-2.1.337-3.506.568Z" transform="translate(-98.983 -119.465)"></path>
<path class="web-design-1" d="M147.533,125.9v15.2c0,1.407.618,1.828,1.6,1.694s1.6-.722,1.6-2.129v-15.2c1.17-.156,1.755-.232,2.925-.382v15c0,3.153-1.576,5.151-4.613,5.564s-4.61-1.158-4.61-4.309v-15C145.678,126.159,146.3,126.072,147.533,125.9Z" transform="translate(-96.593 -119.792)"></path>
<path class="web-design-1" d="M156.924,130.112l-.056.007v14.27c-1.116.134-1.673.2-2.788.343v-19.7c1.553-.195,2.331-.289,3.886-.473,1.25,4.57,1.875,6.855,3.126,11.431l.056-.006V124.186c1.1-.126,1.657-.187,2.762-.307v19.7c-1.274.138-1.91.21-3.184.356C159.2,138.4,158.444,135.637,156.924,130.112Z" transform="translate(-94.922 -120.001)"></path>
<path class="web-design-1" d="M164.36,123.721c1.24-.13,1.861-.195,3.1-.319,0,7.882,0,11.823,0,19.7-1.241.124-1.861.189-3.1.319Z" transform="translate(-93.141 -120.083)"></path>
<path class="web-design-1" d="M168.711,128.066c0-3.153,1.666-5.121,4.714-5.395s4.715,1.4,4.715,4.55v10.245a6.077,6.077,0,0,1-.594,2.809c.142.354.367.391.876.35l.283-.023v2.758l-.425.035a2.5,2.5,0,0,1-2.682-1.126,6.775,6.775,0,0,1-2.175.557c-3.048.273-4.713-1.361-4.713-4.515Zm3.1,10.147c0,1.408.622,1.884,1.608,1.8s1.609-.676,1.609-2.084V127.287c0-1.407-.621-1.889-1.609-1.8s-1.608.682-1.608,2.088Z" transform="translate(-92.388 -120.215)"></path>
<path class="web-design-1" d="M181.448,122.246c0,6.08,0,9.12,0,15.2,0,1.407.622,1.868,1.611,1.8s1.611-.619,1.611-2.026v-15.2c1.176-.081,1.763-.12,2.939-.2,0,6,0,9,0,15,0,3.153-1.583,5.05-4.634,5.268s-4.633-1.452-4.633-4.6v-15C179.582,122.385,180.2,122.339,181.448,122.246Z" transform="translate(-90.719 -120.358)"></path>
<path class="web-design-1" d="M191.159,129.9c1.708-.1,2.562-.14,4.271-.223v2.815c-1.708.083-2.562.128-4.271.223v5.771c2.149-.12,3.224-.175,5.375-.277v2.815c-3.4.16-5.092.251-8.485.458v-19.7c3.393-.206,5.091-.3,8.485-.458v2.816c-2.151.1-3.225.157-5.375.277Z" transform="translate(-89.037 -120.445)"></path>
<path class="web-design-1" d="M203.655,121.029v15.2c0,1.407.623,1.894,1.613,1.864s1.613-.553,1.613-1.959v-15.2c1.177-.032,1.766-.047,2.944-.073v15c0,3.153-1.585,4.984-4.643,5.075s-4.641-1.645-4.641-4.8v-15C201.787,121.09,202.41,121.069,203.655,121.029Z" transform="translate(-86.873 -120.524)"></path>
<path class="web-design-1" d="M214.529,120.574c3.029-.038,4.586,1.761,4.586,4.914v.618c-1.178.006-1.767.011-2.945.022v-.817c0-1.407-.565-1.937-1.557-1.925s-1.557.556-1.557,1.964c0,1.435.63,2.492,2.662,4.244,2.6,2.246,3.426,3.887,3.426,6.137,0,3.154-1.585,4.957-4.643,5s-4.642-1.726-4.642-4.88v-1.21c1.178-.023,1.767-.034,2.944-.052v1.407c0,1.408.623,1.905,1.614,1.892s1.613-.524,1.613-1.934c0-1.435-.63-2.5-2.662-4.245-2.6-2.235-3.426-3.854-3.426-6.106C209.942,122.449,211.5,120.612,214.529,120.574Z" transform="translate(-85.259 -120.574)"></path>
<path class="web-design-1" d="M222.408,129.031c1.711,0,2.566.009,4.275.026v2.815c-1.711-.016-2.566-.021-4.275-.026v5.771c2.152.006,3.228.013,5.379.038v2.815c-3.4-.039-5.1-.046-8.494-.039v-19.7c3.4-.007,5.1,0,8.494.039v2.816c-2.152-.025-3.228-.032-5.379-.038Z" transform="translate(-83.624 -120.547)"></path>
<path class="web-design-1" d="M234.689,140.609a6.069,6.069,0,0,1-.284-2.427v-3.1c0-1.83-.623-2.521-2.038-2.551l-1.076-.022v8.022c-1.246-.023-1.868-.034-3.114-.053v-19.7c1.88.027,2.819.043,4.7.084,3.226.07,4.614,1.61,4.614,4.65v1.549c0,2.026-.651,3.3-2.039,3.913v.056c1.557.687,2.066,2.168,2.066,4.223v3.04a5.854,5.854,0,0,0,.34,2.4C236.59,140.659,235.957,140.641,234.689,140.609Zm-3.4-16.963v6.05l1.218.025c1.16.025,1.868-.465,1.868-2.04v-1.943c0-1.407-.481-2.039-1.586-2.063C232.191,123.665,231.89,123.658,231.291,123.647Z" transform="translate(-82.085 -120.538)"></path>
<path class="web-design-1" d="M244.731,129.574c1.708.076,2.564.116,4.272.2v2.815c-1.708-.088-2.564-.128-4.272-.2v5.771c2.151.1,3.225.148,5.375.262v2.815c-3.394-.179-5.092-.258-8.487-.392v-19.7c3.4.134,5.094.212,8.487.392v2.816c-2.149-.114-3.225-.167-5.375-.262Z" transform="translate(-79.757 -120.475)"></path>
<path class="web-design-1" d="M260.973,122.237c-1.3,3.733-1.95,5.6-3.251,9.343,1.39,4.147,2.086,6.223,3.476,10.377-1.311-.1-1.966-.142-3.278-.231-1.007-3.187-1.509-4.78-2.515-7.963l-.056,0c-1.018,3.054-1.526,4.582-2.545,7.64-1.165-.069-1.748-.1-2.913-.167,1.391-3.977,2.088-5.964,3.479-9.933-1.3-3.907-1.951-5.858-3.252-9.759,1.289.072,1.935.109,3.224.187.927,2.961,1.392,4.442,2.318,7.407l.056,0c.95-2.844,1.425-4.265,2.376-7.105C259.244,122.112,259.82,122.152,260.973,122.237Z" transform="translate(-78.323 -120.406)"></path>
<path class="web-design-1" d="M270.062,127.881v2.561c0,3.153-1.525,4.726-4.63,4.468-.588-.049-.881-.073-1.47-.12v7.4c-1.242-.1-1.863-.149-3.107-.243v-19.7c1.83.138,2.747.211,4.576.363C268.538,122.866,270.062,124.728,270.062,127.881Zm-6.1-2.576v6.671l1.47.12c.988.082,1.524-.323,1.524-1.729V127.41c0-1.408-.537-1.9-1.524-1.986C264.845,125.376,264.552,125.351,263.963,125.3Z" transform="translate(-76.424 -120.284)"></path>
<path class="web-design-1" d="M273.036,131.609c1.7.167,2.556.252,4.259.431v2.815c-1.7-.178-2.555-.264-4.259-.431v5.771c2.145.21,3.216.319,5.359.547v2.815c-3.384-.36-5.077-.528-8.463-.842v-19.7c3.387.314,5.08.482,8.463.842v2.816c-2.142-.228-3.215-.337-5.359-.547Z" transform="translate(-74.851 -120.151)"></path>
<path class="web-design-1" d="M285.262,144.351a6.353,6.353,0,0,1-.281-2.454v-3.1c0-1.83-.62-2.58-2.027-2.744-.428-.049-.643-.075-1.071-.123v8.021c-1.239-.142-1.858-.211-3.1-.347V123.9c1.871.205,2.808.311,4.678.53,3.211.375,4.591,2.046,4.591,5.087v1.549c0,2.026-.648,3.239-2.027,3.719v.056c1.549.835,2.056,2.363,2.056,4.418v3.04a6.107,6.107,0,0,0,.338,2.434C287.154,144.58,286.524,144.5,285.262,144.351Zm-3.38-17.284v6.05l1.212.14c1.154.135,1.858-.287,1.858-1.863v-1.943c0-1.407-.479-2.084-1.578-2.213Z" transform="translate(-73.318 -119.996)"></path>
<path class="web-design-1" d="M288.435,125.05c1.238.158,1.856.239,3.094.4v19.7c-1.238-.164-1.856-.245-3.094-.4Z" transform="translate(-71.646 -119.798)"></path>
<path class="web-design-1" d="M296.082,134.386c1.7.241,2.546.364,4.242.616v2.815c-1.7-.252-2.545-.376-4.242-.616v5.771c2.137.3,3.2.459,5.337.779v2.815c-3.37-.507-5.055-.749-8.429-1.21v-19.7c3.373.461,5.059.7,8.429,1.21v2.816c-2.134-.321-3.2-.476-5.337-.779Z" transform="translate(-70.856 -119.694)"></path>
<path class="web-design-1" d="M304.615,132.8l-.056-.009v14.27c-1.111-.176-1.666-.263-2.778-.433v-19.7c1.55.238,2.324.359,3.873.607,1.245,4.917,1.868,7.376,3.111,12.3l.056.009V128.048c1.1.182,1.648.273,2.747.46v19.7c-1.266-.215-1.9-.32-3.165-.529C306.887,141.725,306.13,138.75,304.615,132.8Z" transform="translate(-69.334 -119.473)"></path>
<path class="web-design-1" d="M320.971,142.5v2.617c0,3.154-1.565,4.654-4.585,4.109s-4.591-2.613-4.591-5.767V133.22c0-3.153,1.57-4.688,4.591-4.143s4.585,2.647,4.585,5.8v1.914c-1.163-.219-1.745-.327-2.907-.541v-2.111c0-1.407-.615-2.056-1.594-2.233s-1.594.249-1.594,1.657V144.2c0,1.408.616,2.024,1.594,2.2s1.594-.216,1.594-1.625v-2.815C319.226,142.179,319.808,142.287,320.971,142.5Z" transform="translate(-67.599 -119.119)"></path>
<path class="web-design-1" d="M324.284,139.177c1.686.331,2.528.5,4.213.844v2.815c-1.685-.343-2.527-.512-4.213-.844v5.771c2.121.417,3.182.63,5.3,1.065v2.815c-3.345-.687-5.02-1.021-8.371-1.661v-19.7c3.352.642,5.026.974,8.371,1.661v2.816c-2.119-.435-3.178-.649-5.3-1.065Z" transform="translate(-65.967 -118.892)"></path>
<path class="web-design-1" d="M334.158,132.6c2.978.643,4.506,2.791,4.506,5.944v.618c-1.157-.258-1.735-.386-2.893-.639v-.815c0-1.407-.556-2.065-1.53-2.275s-1.53.206-1.53,1.614c0,1.435.618,2.633,2.615,4.842,2.56,2.831,3.365,4.655,3.365,6.907,0,3.154-1.555,4.6-4.562,3.953s-4.568-2.769-4.568-5.923v-1.21c1.159.241,1.739.363,2.9.61v1.407c0,1.408.614,2.045,1.586,2.255s1.587-.162,1.587-1.571c0-1.435-.617-2.642-2.616-4.843-2.562-2.822-3.371-4.624-3.371-6.875C329.646,133.451,331.18,131.963,334.158,132.6Z" transform="translate(-64.521 -118.515)"></path>
</g>
</g>
<g transform="translate(235.836 214.313)">
<g transform="translate(1.113)">
<path class="web-design-1" d="M206.18,189.106a6.5,6.5,0,0,1-2.582-1.253,2.4,2.4,0,0,1-.807-1.835,2.529,2.529,0,0,1,.988-2.044,3.927,3.927,0,0,1,2.567-.807,4.293,4.293,0,0,1,1.923.416,3.149,3.149,0,0,1,1.307,1.149,2.939,2.939,0,0,1,.463,1.6h-1.387a1.911,1.911,0,0,0-.6-1.5,2.454,2.454,0,0,0-1.7-.544,2.505,2.505,0,0,0-1.59.451,1.5,1.5,0,0,0-.571,1.248,1.35,1.35,0,0,0,.543,1.083,5.332,5.332,0,0,0,1.845.81,8.606,8.606,0,0,1,2.04.807,3.108,3.108,0,0,1,1.092,1.031,2.645,2.645,0,0,1,.356,1.387,2.443,2.443,0,0,1-.991,2.037,4.224,4.224,0,0,1-2.652.764,4.906,4.906,0,0,1-2.011-.413,3.382,3.382,0,0,1-1.441-1.132,2.756,2.756,0,0,1-.507-1.631h1.387a1.8,1.8,0,0,0,.7,1.5,2.95,2.95,0,0,0,1.871.55,2.707,2.707,0,0,0,1.674-.446,1.445,1.445,0,0,0,.582-1.213,1.425,1.425,0,0,0-.538-1.19A6.279,6.279,0,0,0,206.18,189.106Z" transform="translate(-202.46 -183.166)"></path>
<path class="web-design-1" d="M212.35,193.747h-1.38v-10.46h1.38Z" transform="translate(-200.986 -183.145)"></path>
<path class="web-design-1" d="M222.774,193.747h-1.387l-5.264-8.06v8.06h-1.387v-10.46h1.387l5.28,8.1v-8.1h1.372Z" transform="translate(-200.333 -183.145)"></path>
<path class="web-design-1" d="M231.862,190.448a3.846,3.846,0,0,1-1.225,2.562,4.012,4.012,0,0,1-2.74.9,3.685,3.685,0,0,1-2.971-1.328,5.348,5.348,0,0,1-1.117-3.556v-1.005a5.963,5.963,0,0,1,.521-2.565,3.888,3.888,0,0,1,1.476-1.7,4.11,4.11,0,0,1,2.213-.592,3.78,3.78,0,0,1,2.672.93,3.89,3.89,0,0,1,1.171,2.575h-1.387a3,3,0,0,0-.779-1.816,2.36,2.36,0,0,0-1.678-.562,2.469,2.469,0,0,0-2.073.979,4.485,4.485,0,0,0-.751,2.782v1.014a4.621,4.621,0,0,0,.711,2.711,2.3,2.3,0,0,0,1.99,1.005,2.658,2.658,0,0,0,1.763-.52,2.891,2.891,0,0,0,.814-1.815h1.389Z" transform="translate(-198.761 -183.166)"></path>
<path class="web-design-1" d="M238.631,188.913H234.1v3.706h5.266v1.128h-6.644v-10.46h6.573v1.129H234.1v3.368h4.533v1.129Z" transform="translate(-197.218 -183.145)"></path>
</g>
<g transform="translate(0 14.662)">
<path class="web-design-1" d="M206.281,198.625c-1.037,0-1.688.562-1.688,2.044v2.222h-3.082v-2.014c0-3.318,1.66-5.214,4.86-5.214s4.86,1.9,4.86,5.214c0,2.756-1.007,4.977-4.03,8.207-1.925,2.074-2.459,3.052-2.459,4.147a2.271,2.271,0,0,0,.029.445h6.163v2.962h-9.422V214.09c0-2.311.829-4.059,3.259-6.608,2.488-2.636,3.2-4.266,3.2-6.488C207.971,199.128,207.319,198.625,206.281,198.625Z" transform="translate(-201.511 -195.663)"></path>
<path class="web-design-1" d="M211.284,200.877c0-3.318,1.747-5.214,4.948-5.214s4.949,1.9,4.949,5.214v10.785c0,3.318-1.748,5.214-4.949,5.214s-4.948-1.9-4.948-5.214Zm3.259,10.992c0,1.482.652,2.044,1.688,2.044s1.688-.562,1.688-2.044v-11.2c0-1.482-.652-2.044-1.688-2.044s-1.688.562-1.688,2.044Z" transform="translate(-199.818 -195.663)"></path>
<path class="web-design-1" d="M221.283,200.877c0-3.318,1.747-5.214,4.948-5.214s4.949,1.9,4.949,5.214v10.785c0,3.318-1.748,5.214-4.949,5.214s-4.948-1.9-4.948-5.214Zm3.259,10.992c0,1.482.652,2.044,1.688,2.044s1.688-.562,1.688-2.044v-11.2c0-1.482-.652-2.044-1.688-2.044s-1.688.562-1.688,2.044Z" transform="translate(-198.086 -195.663)"></path>
<path class="web-design-1" d="M241.111,195.863v2.845l-4.8,17.9h-3.259l4.77-17.777h-6.489v-2.962h9.778Z" transform="translate(-196.344 -195.628)"></path>
</g>
</g>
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
                    <tspan x="0" y="0">VIEW WEB DESIGN PROJECTS</tspan>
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


      <main class="inner__main scrollify" id="web-service-main" role="main">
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

          
          <div class="brochure" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block3->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block3->text ?></p>
            </div>
          </div>

<div class="connector connector-center connector-medium connector-bottom connector-sm-center connector-short connector-bottom connector-sm-long connector-sm-bottom-medium">
          </div>
        </section>
        <!-- UI DESIGN SEC END //-->
        
        <!-- CMS CUSTOMIZING SEC-->
        <section class="section__service scrollify__section" id="cms-customizing-service" data-scrollify-bg="#332213" data-scrollify-bg-type="color">
          <div class="brochure brochure__bg--orange shadow__md--right-bottom" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block4->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block4->text ?></p>
            </div>
          </div>
          <div class="connector connector-center connector-long connector-bottom-more" >
          </div>
        </section>
        <!-- CMS CUSTOMIZING SEC END //-->
        <!-- TESTING & LAUNCHING SEC-->
        <section class="section__service scrollify__section" id="testing-launching-service" style="background-color: #284E48"  data-scrollify-bg-type="color">
          
          <div class="section__service--item" data-paroller-direction="horizontal" data-paroller-factor="-0.075" data-paroller-factor-md="-0.04" data-paroller-factor-sm="-0.02" data-paroller-factor-xs="-0.01" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <img alt="<?php echo $item->title ?>" src="<?php echo $atts->service_block->service_block5->img ?>">
          </div>

          <div class="brochure brochure__bg--white shadow__md--right-bottom" data-paroller-factor="0.1" data-paroller-type="foreground" data-paroller-transition="all 0.3s ease-out">
            <h2 class="brochure__title"><?php echo $atts->service_block->service_block5->title ?></h2>
            <div class="brochure__content">
              <p><?php echo $atts->service_block->service_block5->text ?></p>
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