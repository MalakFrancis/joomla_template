<?php defined('_JEXEC') or die; 
  $item = $this->item;
  $caturl = JRoute::_(ContentHelperRoute::getCategoryRoute($item->catid));
  $title = $item->title;
  $images = json_decode($item->images);
  $img = "/images/about/history/history3.jpg";
  $text = $item->introtext;
  $date = date("d M Y", strtotime($item->publish_up));
  $atts = json_decode($item->attribs);
    $status = (isset($atts->status)) ? $atts->status : "";
    if ($status == 0){
        $status = "Status: Closed";
        $sclass = "closed";
    }else{
        $status = "Status: Open";
        $sclass = "open";
    }
    $experience = (isset($atts->experience)) ? "Minimum years of experience: ".$atts->experience : "";
    $contract = (isset($atts->contract)) ? "Contract: ".$atts->contract : "";
    $workfrom = (isset($atts->workfrom)) ? "Workplace: ".$atts->workfrom : "";
    $team = (isset($atts->team)) ? "Team: ".$atts->team : "";
    $location = (isset($atts->location)) ? "Location: ".$atts->location : "";
    $salary = (isset($atts->salary)) ? $atts->salary : "";

use Joomla\CMS\Uri\Uri;
$uri = Uri::getInstance();
$url = $uri->toString();

$document = JFactory::getDocument();

// === OG / Twitter meta ===
$ogDescription = $document->getDescription();
if (empty($ogDescription)) {
    $ogDescription = mb_substr(strip_tags($text), 0, 300);
}

$document->setMetaData('og:type',        'website',                              'property');
$document->setMetaData('og:site_name',   'Road9 Media',                          'property');
$document->setMetaData('og:title',       $document->getTitle(),                  'property');
$document->setMetaData('og:description', $ogDescription,                         'property');
$document->setMetaData('og:url',         $url,                                   'property');
$document->setMetaData('og:image',       JURI::base() . ltrim($img, '/'),        'property');
$document->setMetaData('image',          JURI::base() . ltrim($img, '/'),        'property');

$document->setMetaData('twitter:card',        'summary_large_image');
$document->setMetaData('twitter:site',        '@Road9Media');
$document->setMetaData('twitter:title',       $document->getTitle());
$document->setMetaData('twitter:description', $ogDescription);
$document->setMetaData('twitter:image',       JURI::base() . ltrim($img, '/'));

// === JSON-LD Schema: JobPosting ===
$datePosted = date('c', strtotime($item->publish_up));

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'JobPosting',
    '@id'         => $url,
    'title'       => $item->title,
    'description' => mb_substr(strip_tags($text), 0, 300),
    'datePosted'  => $datePosted,
    'hiringOrganization' => [
        '@type'  => 'Organization',
        'name'   => 'Road9 Media',
        'sameAs' => 'https://www.road9.media',
    ],
];

// Optional fields — only add if attribute exists and is non-empty
if (!empty($atts->contract)) {
    $schema['employmentType'] = $atts->contract;
}

if (!empty($atts->location)) {
    $schema['jobLocation'] = [
        '@type'   => 'Place',
        'address' => $atts->location,
    ];
}

if (!empty($atts->experience)) {
    $schema['experienceRequirements'] = $atts->experience;
}

if (!empty($atts->workfrom)) {
    $schema['jobLocationType'] = $atts->workfrom;
}

if (!empty($atts->salary)) {
    $schema['baseSalary'] = [
        '@type'    => 'MonetaryAmount',
        'currency' => 'USD',
        'value'    => [
            '@type' => 'QuantitativeValue',
            'value' => $atts->salary,
        ],
    ];
}
?>
<script type="application/ld+json">
<?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<main class="inner__main scrollify" role="main">
    <!--BLog main section-->
    <div class="blog-data-contain blog-details-contain job-details">
        <div class="blog-data-wrap">

            <div class="blog-intro-bg" style="background-image: url('<?php echo JURI::base(); ?><?php echo $img ?>')" data-paroller-direction="vertical" data-paroller-factor="0.2" data-paroller-type="background" data-paroller-transition="all 0.7s ease-out">
            </div>

            <div class="blog-body-wrap container">
                <div class="article-data-wrap" data-paroller-direction="vertical" data-paroller-factor="0.2" data-paroller-type="foreground" data-paroller-transition="all 0.4s ease-out">
                    <div class="article-data">
                        <div class="inner__frame">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145.064 31.002">
                                <g class="contact-link-frame-top-1">
                                    <path class="contact-link-frame-top-2"
                                        d="M206.648,18.673l5.782-6.08L206.648.5h-.132L200.7,12.593l5.815,6.08Z"
                                        transform="translate(-134.05)"></path>
                                    <path class="contact-link-frame-top-3"
                                        d="M13.849,11.806C12.23,8.634,7.8,8.7,7.8,8.7a7.286,7.286,0,1,0,.066,14.572H58.192a16.577,16.577,0,0,1,7.633,1.85A11.688,11.688,0,0,1,72.5,35.993h.066A11.6,11.6,0,0,1,79.24,25.122a16.478,16.478,0,0,1,7.633-1.85H137.2A7.286,7.286,0,1,0,137.262,8.7s-4.461-.066-6.047,3.139"
                                        transform="translate(0 -5.49)"></path>
                                </g>
                            </svg>
                        </div>
                        <a href="<?php echo $caturl ?>"><?php echo $item->category_title?></a>
                        <h1 class="brochure__title"><?php echo $title ?></h1>
                        <time><?php echo $date ?></time>
                        <div class="inner__frame">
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
                <div class="article-details-body" style="padding-top: 2rem;">
                    <div class="blog-details-social-media" style="display: block; margin-top: 0;">
                                    <div class="careers-data">
                                        <div class="careers-info <?php echo "s-".strtolower($sclass) ?>"><?php echo $status ?></div>
                                        <div class="careers-info"><?php echo $contract ?></div>
                                        <div class="careers-info"><?php echo $experience ?></div>
                                    </div>
                                    <div class="careers-data">
                                        <div class="careers-info"><?php echo $workfrom ?></div>
                                        <div class="careers-info"><?php echo $team ?></div>
                                        <div class="careers-info"><?php echo $location ?></div>
                                    </div>
                    </div>
                    
                    <div class="article-details-body-inner">
						<?php echo $text ?>
                        <a class="applybtn" href="<?php echo JURI::base(); ?>application-form?job=<?php echo $title ?>">Apply Now</a>
                    </div>

                    <div class="blog-details-social-media sharebtns">
                        <a class="fblink">
                            <img alt="Facebook" src="<?php echo JURI::base(); ?>templates/r9/images/icons/facebook-orange.svg" class="facebook-icon">
                        </a>
                        <a class="twlink">
                            <img alt="X" src="<?php echo JURI::base(); ?>templates/r9/images/icons/twitter-orange.svg" class="twitter-icon">
                        </a>
                        <a class="lnlink">
                            <img alt="Linkedin" src="<?php echo JURI::base(); ?>templates/r9/images/icons/linkedin-orange.svg" class="googlePlus-icon">
                        </a>
                    </div>
                    
                </div>



                

            </div>
        </div>
    </div>
    <!-- contact us section-->
</main>
